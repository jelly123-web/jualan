<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\Notification;

class UserController extends Controller
{
    protected function ensureSuperadmin()
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Hanya super admin yang dapat mengakses halaman ini.');
        }
    }

    public function getNotifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->latest()
            ->get();
        return response()->json($notifications);
    }

    public function markNotificationRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    protected function ensureAdminOrPemilik()
    {
        if (Auth::user()->role !== 'superadmin' && Auth::user()->role !== 'pemilik') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // Log activity
            ActivityLog::create([
                'user_id' => $user->id,
                'activity' => 'Login',
                'description' => "User {$user->username} berhasil login ke sistem.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            if ($user->role === 'superadmin' || $user->role === 'pemilik') {
                return redirect()->route('dashboard'); // Admin / Pemilik dashboard
            }
            
            return redirect()->intended('dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:1',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role untuk pendaftar baru
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'activity' => 'Logout',
                'description' => "User {$user->username} melakukan logout.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function dashboard()
    {
        $products = Product::with('category')->latest()->take(8)->get();
        
        // Data untuk Admin/Pemilik
        $todayRevenue = Transaction::whereDate('created_at', now())->sum('total_amount');
        $totalOrders = Transaction::count();
        
        $topProductItem = \App\Models\TransactionItem::select('product_id', \DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->first();
            
        $topProductName = $topProductItem ? Product::find($topProductItem->product_id)->name : 'N/A';

        // Data khusus Pembeli
        $activeOrders = [];
        $completedOrders = [];
        if (Auth::user()->role === 'user') {
            $activeOrders = Transaction::where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'diproses'])
                ->with('items.product')
                ->latest()
                ->get();
            
            $completedOrders = Transaction::where('user_id', Auth::id())
                ->where('status', 'completed')
                ->with('items.product')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard.index', compact('products', 'todayRevenue', 'totalOrders', 'topProductName', 'activeOrders', 'completedOrders'));
    }

    public function addAccount()
    {
        $this->ensureSuperadmin();

        $users = User::all();
        return view('dashboard.add-account', compact('users'));
    }

    public function storeAccount(Request $request)
    {
        $this->ensureSuperadmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:1',
            'role' => 'required|string|in:superadmin,pemilik,user',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Akun berhasil dibuat!', 'user' => $user]);
        }

        return redirect()->back()->with('success', 'Akun berhasil dibuat!');
    }

    public function updateAccount(Request $request, User $user)
    {
        $this->ensureSuperadmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255',
            'role' => 'required|string|in:superadmin,pemilik,user',
            'password' => 'nullable|string|min:1',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Akun berhasil diperbarui!');
    }

    public function destroyAccount(User $user)
    {
        $this->ensureSuperadmin();
        
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Akun berhasil dihapus!');
    }

    public function categories()
    {
        $this->ensureSuperadmin();
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $this->ensureSuperadmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon ?? 'fas fa-coffee',
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Kategori berhasil ditambahkan!', 'category' => $category]);
        }

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function categoriesDestroy(Category $category)
    {
        $this->ensureSuperadmin();
        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    public function products()
    {
        $this->ensureAdminOrPemilik();
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function productsStore(Request $request)
    {
        $this->ensureAdminOrPemilik();
        $request->validate([
            'category_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cari kategori berdasarkan nama, jika tidak ada maka buat baru
        $category = Category::firstOrCreate(
            ['name' => $request->category_name],
            ['slug' => Str::slug($request->category_name), 'icon' => 'fas fa-tag']
        );

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $category->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => null, // Deskripsi dihilangkan
            'image' => $imagePath,
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Tambah Produk',
            'description' => "User " . Auth::user()->username . " menambah menu baru: {$product->name}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Menu berhasil ditambahkan!', 'product' => $product->load('category')]);
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function productsUpdate(Request $request, Product $product)
    {
        $this->ensureAdminOrPemilik();
        $request->validate([
            'category_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cari kategori berdasarkan nama, jika tidak ada maka buat baru
        $category = Category::firstOrCreate(
            ['name' => $request->category_name],
            ['slug' => Str::slug($request->category_name), 'icon' => 'fas fa-tag']
        );

        $data = [
            'category_id' => $category->id,
            'name' => $request->name,
            'price' => $request->price,
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Update Produk',
            'description' => "User " . Auth::user()->username . " memperbarui menu: {$product->name}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui!');
    }

    public function productsDestroy(Product $product)
    {
        $this->ensureAdminOrPemilik();
        
        $productName = $product->name;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Hapus Produk',
            'description' => "User " . Auth::user()->username . " menghapus menu: {$productName}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    public function orders()
    {
        $this->ensureAdminOrPemilik();
        $orders = Transaction::with(['user', 'items.product'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function ordersUpdateStatus(Request $request, Transaction $transaction)
    {
        $this->ensureAdminOrPemilik();
        
        $request->validate([
            'status' => 'required|in:pending,diproses,completed,cancelled'
        ]);

        $oldStatus = $transaction->status;
        $transaction->update(['status' => $request->status]);

        // Notifikasi untuk Pembeli
        Notification::create([
            'user_id' => $transaction->user_id,
            'title' => 'Update Pesanan',
            'message' => "Pesanan #{$transaction->invoice_number} kamu sekarang berstatus: " . strtoupper($request->status),
            'type' => 'order'
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Update Status Pesanan',
            'description' => "User " . Auth::user()->username . " mengubah status pesanan #{$transaction->invoice_number} dari {$oldStatus} menjadi {$request->status}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function payments()
    {
        $this->ensureAdminOrPemilik();
        $payments = Transaction::where('payment_method', 'transfer')
            ->with('user')
            ->latest()
            ->get();
        return view('payments.index', compact('payments'));
    }

    public function paymentsConfirm(Request $request, Transaction $transaction)
    {
        $this->ensureAdminOrPemilik();
        
        $request->validate([
            'payment_status' => 'required|in:confirmed,rejected'
        ]);

        $transaction->update([
            'payment_status' => $request->payment_status
        ]);

        // Notifikasi untuk Pembeli
        $statusMsg = $request->payment_status === 'confirmed' ? 'DITERIMA' : 'DITOLAK';
        Notification::create([
            'user_id' => $transaction->user_id,
            'title' => 'Konfirmasi Pembayaran',
            'message' => "Pembayaran untuk pesanan #{$transaction->invoice_number} telah {$statusMsg}.",
            'type' => 'payment'
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Konfirmasi Pembayaran',
            'description' => "User " . Auth::user()->username . " mengonfirmasi pembayaran untuk pesanan #{$transaction->invoice_number} menjadi {$request->payment_status}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function stock()
    {
        $this->ensureAdminOrPemilik();
        $products = Product::with('category')->get();
        return view('stock.index', compact('products'));
    }

    public function stockUpdate(Request $request, Product $product)
    {
        $this->ensureAdminOrPemilik();
        
        $request->validate([
            'stock' => 'required|integer|min:0',
            'is_available' => 'required|boolean'
        ]);

        $product->update([
            'stock' => $request->stock,
            'is_available' => $request->is_available
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Update Stok',
            'description' => "User " . Auth::user()->username . " memperbarui stok menu {$product->name} menjadi {$request->stock}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => 'Stok berhasil diperbarui!',
                'stock' => $product->stock,
                'is_available' => $product->is_available
            ]);
        }

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }

    public function reports()
    {
        $this->ensureAdminOrPemilik();
        
        // Data Laporan
        $dailyRevenue = Transaction::whereDate('created_at', now())->sum('total_amount');
        $monthlyRevenue = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
            
        $recentTransactions = Transaction::with('user')->latest()->take(10)->get();
        
        return view('reports.index', compact('dailyRevenue', 'monthlyRevenue', 'recentTransactions'));
    }

    public function settings()
    {
        $this->ensureSuperadmin();
        $settings = Setting::all();
        
        $carouselSetting = Setting::where('key', 'carousel_images')->first();
        $carouselImages = $carouselSetting ? json_decode($carouselSetting->value, true) : [];
        
        return view('settings.index', compact('settings', 'carouselImages'));
    }

    public function settingsUpdate(Request $request)
    {
        $this->ensureSuperadmin();
        
        if ($request->has('settings')) {
            foreach ($request->settings as $key => $value) {
                Setting::where('key', $key)->update(['value' => $value]);
            }
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('settings', 'public');
            Setting::where('key', 'app_logo')->update(['value' => $logoPath]);
        }

        if ($request->has('carousel_section_submitted')) {
            $paths = $request->existing_carousel ?? [];
            
            if ($request->hasFile('carousel')) {
                foreach ($request->file('carousel') as $file) {
                    $paths[] = $file->store('carousel', 'public');
                }
            }
            
            Setting::updateOrCreate(
                ['key' => 'carousel_images'],
                ['value' => json_encode(array_values($paths)), 'type' => 'json', 'label' => 'Carousel Images', 'group' => 'general']
            );
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan berhasil diperbarui!',
                'app_logo' => $logoPath
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }

    public function monitoringTransactions()
    {
        $this->ensureSuperadmin();
        $transactions = Transaction::with('user')->latest()->get(); 
        return view('monitoring.transactions', compact('transactions'));
    }

    public function monitoringReports()
    {
        $this->ensureSuperadmin();
        
        // Data Statistik Bulanan (untuk diagram batang)
        $monthlyStats = Transaction::select(
            \DB::raw('strftime("%m", created_at) as month'),
            \DB::raw('SUM(total_amount) as total')
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Data Statistik Kategori (untuk diagram lingkaran)
        $categoryStats = \App\Models\TransactionItem::join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', \DB::raw('SUM(transaction_items.quantity) as total_qty'))
            ->groupBy('categories.name')
            ->get();

        $reportData = [
            'total_sales' => Transaction::sum('total_amount'),
            'total_orders' => Transaction::count(),
            'popular_products' => Product::withCount('transactionItems')
                                ->orderBy('transaction_items_count', 'desc')
                                ->take(5)
                                ->get(),
            'monthly_labels' => $monthlyStats->map(fn($item) => date("F", mktime(0, 0, 0, $item->month, 1))),
            'monthly_values' => $monthlyStats->pluck('total'),
            'category_labels' => $categoryStats->pluck('name'),
            'category_values' => $categoryStats->pluck('total_qty'),
        ];
        
        return view('monitoring.reports', compact('reportData'));
    }

    public function monitoringActivity()
    {
        $this->ensureSuperadmin();
        $activities = ActivityLog::with('user')->latest()->take(50)->get();
        return view('monitoring.activity', compact('activities'));
    }

    public function profileEdit()
    {
        return view('profile.edit');
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => "required|string|max:255|unique:users,username,{$user->id}",
            'email' => "required|string|email|max:255",
            'password' => 'nullable|string|min:1|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        // Log activity
        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Edit Profile',
            'description' => "User {$user->username} memperbarui profilnya.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return redirect()->back()->with('success', 'Profil kamu berhasil diperbarui!');
    }
}
