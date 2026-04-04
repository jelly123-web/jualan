<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\ActivityLog;
use App\Models\RolePermission;
use App\Exports\TransactionsReportExport;
use App\Support\AccessControl;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

use App\Models\Notification;

class UserController extends Controller
{
    protected array $managementRoles = ['superadmin', 'pemilik', 'admin', 'manager'];
    protected array $verificationBypassRoles = ['superadmin', 'pemilik', 'admin'];

    protected function noCacheView(string $view, array $data = [])
    {
        return response()
            ->view($view, $data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }

    protected function ensureSuperadmin()
    {
        if (Auth::user()->role !== 'superadmin') {
            abort(403, 'Hanya super admin yang dapat mengakses halaman ini.');
        }
    }

    protected function ensurePermission(string $permissionKey): void
    {
        if (!AccessControl::allows(Auth::user(), $permissionKey)) {
            abort(403, 'Anda tidak memiliki hak akses untuk fitur ini.');
        }
    }

    protected function resolveLandingRoute(User $user): string
    {
        $priorityMap = [
            'dashboard.view' => 'dashboard',
            'buyer.orders' => 'buyer.orders',
            'cart.access' => 'cart.index',
            'products.manage' => 'products.index',
            'orders.manage' => 'orders.index',
            'reports.view' => 'reports.index',
            'profile.manage' => 'profile.edit',
        ];

        foreach ($priorityMap as $permissionKey => $routeName) {
            if (AccessControl::allows($user, $permissionKey)) {
                return route($routeName);
            }
        }

        return route('profile.edit');
    }

    protected function requiresEmailVerification(User $user): bool
    {
        return !in_array($user->role, $this->verificationBypassRoles, true);
    }

    protected function normalizeWhatsappNumber(?string $value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    protected function resolvePasswordResetUser(string $identity): ?User
    {
        $identity = trim($identity);
        $usernameMatch = User::where('username', $identity)->first();

        if ($usernameMatch) {
            return $usernameMatch;
        }

        $nameMatches = User::where('name', $identity)->get();

        return $nameMatches->count() === 1 ? $nameMatches->first() : null;
    }

    protected function hasActiveManualResetSession(Request $request): bool
    {
        $expiresAt = $request->session()->get('manual_password_reset_expires_at');

        return $request->session()->has('manual_password_reset_user_id')
            && $expiresAt
            && now()->lt(Carbon::parse($expiresAt));
    }

    protected function getManualResetTokenRecord(Request $request): ?object
    {
        if (!$this->hasActiveManualResetSession($request)) {
            return null;
        }

        $user = User::find($request->session()->get('manual_password_reset_user_id'));

        if (!$user) {
            return null;
        }

        return DB::table('password_reset_tokens')->where('email', $user->email)->first();
    }

    protected function getCaptchaConfig(): array
    {
        if (!Schema::hasTable('settings')) {
            return [
                'mode' => 'offline',
                'site_key' => null,
                'secret_key' => null,
            ];
        }

        return [
            'mode' => Setting::where('key', 'captcha_mode')->value('value') ?: 'offline',
            'site_key' => Setting::where('key', 'captcha_site_key')->value('value'),
            'secret_key' => Setting::where('key', 'captcha_secret_key')->value('value'),
        ];
    }

    protected function generateOfflineCaptcha(Request $request): string
    {
        $first = random_int(1, 9);
        $second = random_int(1, 9);

        $request->session()->put('captcha_question', "{$first} + {$second}");
        $request->session()->put('captcha_answer_expected', (string) ($first + $second));

        return "{$first} + {$second}";
    }

    protected function getRegisterCaptchaViewData(Request $request): array
    {
        $config = $this->getCaptchaConfig();
        $question = null;

        if ($config['mode'] === 'offline') {
            $question = $this->generateOfflineCaptcha($request);
        }

        return [
            'captchaMode' => $config['mode'],
            'captchaQuestion' => $question,
            'captchaSiteKey' => $config['site_key'],
        ];
    }

    protected function validateRegisterCaptcha(Request $request): ?\Illuminate\Http\RedirectResponse
    {
        $config = $this->getCaptchaConfig();

        if ($config['mode'] === 'google') {
            $request->validate([
                'g-recaptcha-response' => 'required|string',
            ], [
                'g-recaptcha-response.required' => 'Google reCAPTCHA wajib dicentang.',
            ]);

            if (blank($config['site_key']) || blank($config['secret_key'])) {
                return back()->withErrors(['captcha' => 'Google reCAPTCHA belum dikonfigurasi lengkap.'])->withInput();
            }

            try {
                $response = Http::asForm()
                    ->timeout(10)
                    ->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => $config['secret_key'],
                        'response' => $request->input('g-recaptcha-response'),
                        'remoteip' => $request->ip(),
                    ])
                    ->json();
            } catch (\Throwable $exception) {
                return back()->withErrors(['captcha' => 'Google reCAPTCHA tidak dapat diverifikasi saat ini.'])->withInput();
            }

            if (!($response['success'] ?? false)) {
                return back()->withErrors(['captcha' => 'Verifikasi Google reCAPTCHA gagal.'])->withInput();
            }

            return null;
        }

        $request->validate([
            'captcha_answer' => 'required|string',
        ], [
            'captcha_answer.required' => 'Jawaban captcha wajib diisi.',
        ]);

        $expected = (string) $request->session()->get('captcha_answer_expected', '');
        $actual = trim((string) $request->input('captcha_answer'));

        if ($expected === '' || $actual !== $expected) {
            $this->generateOfflineCaptcha($request);

            return back()->withErrors(['captcha_answer' => 'Jawaban captcha salah.'])->withInput();
        }

        return null;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->to($this->resolveLandingRoute(Auth::user()));
        }

        return $this->noCacheView('auth.login');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return redirect()->to($this->resolveLandingRoute(Auth::user()));
        }

        return $this->noCacheView('auth.register', $this->getRegisterCaptchaViewData($request));
    }

    public function showForgotPassword()
    {
        return $this->noCacheView('auth.forgot-password');
    }

    public function startPasswordReset(Request $request)
    {
        $method = $request->input('reset_method', 'email');

        $request->validate([
            'reset_method' => 'required|in:email,whatsapp',
            'account_identity' => 'required|string|max:255',
            'email' => $method === 'email' ? 'required|email|max:255' : 'nullable',
            'whatsapp_number' => $method === 'whatsapp' ? 'required|string|max:30' : 'nullable',
        ], [
            'account_identity.required' => 'Nama atau username wajib diisi.',
            'email.required' => 'Email wajib diisi untuk reset via email.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi untuk reset via WhatsApp.',
        ]);

        $user = $this->resolvePasswordResetUser($request->input('account_identity'));

        if (!$user) {
            return back()->withErrors([
                'account_identity' => 'Akun tidak ditemukan. Gunakan username yang benar, atau nama yang unik.',
            ])->withInput();
        }

        if ($method === 'email') {
            if (strcasecmp((string) $user->email, (string) $request->input('email')) !== 0) {
                return back()->withErrors([
                    'email' => 'Kombinasi nama/username dan email tidak cocok.',
                ])->withInput();
            }
        } else {
            if (
                blank($user->whatsapp_number)
                || $this->normalizeWhatsappNumber($user->whatsapp_number) !== $this->normalizeWhatsappNumber($request->input('whatsapp_number'))
            ) {
                return back()->withErrors([
                    'whatsapp_number' => 'Kombinasi nama/username dan nomor WhatsApp tidak cocok.',
                ])->withInput();
            }
        }

        $request->session()->put('manual_password_reset_user_id', $user->id);
        $request->session()->put('manual_password_reset_method', $method);
        $request->session()->put('manual_password_reset_expires_at', now()->addMinutes(15)->toIso8601String());
        $request->session()->put('manual_password_reset_email', $user->email);

        $plainToken = (string) random_int(100000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        Mail::raw(
            "Kode reset password Anda untuk {$user->username} adalah: {$plainToken}. Kode ini berlaku 15 menit.",
            function ($message) use ($user) {
                $message->to($user->email)->subject('Kode Reset Password');
            }
        );

        return redirect()->route('password.reset.manual')->with(
            'status',
            $method === 'email'
                ? 'Verifikasi email berhasil. Kode token sudah dikirim ke email akun.'
                : 'Verifikasi WhatsApp berhasil. Kode token sudah dikirim ke email akun.'
        );
    }

    public function showManualResetPassword(Request $request)
    {
        if (!$this->hasActiveManualResetSession($request) || !$this->getManualResetTokenRecord($request)) {
            return redirect()->route('password.request')->with('error', 'Sesi reset password sudah habis. Silakan verifikasi ulang.');
        }

        return view('auth.reset-password', [
            'maskedEmail' => $request->session()->get('manual_password_reset_email'),
        ]);
    }

    public function resetPasswordManually(Request $request)
    {
        if (!$this->hasActiveManualResetSession($request)) {
            return redirect()->route('password.request')->with('error', 'Sesi reset password sudah habis. Silakan verifikasi ulang.');
        }

        $request->validate([
            'token' => 'required|string|size:6',
            'password' => 'required|string|confirmed',
        ]);

        $tokenRecord = $this->getManualResetTokenRecord($request);

        if (!$tokenRecord) {
            return redirect()->route('password.request')->with('error', 'Token reset tidak ditemukan. Silakan mulai ulang.');
        }

        if (Carbon::parse($tokenRecord->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $tokenRecord->email)->delete();

            return redirect()->route('password.request')->with('error', 'Token reset sudah kedaluwarsa. Silakan minta ulang.');
        }

        if (!Hash::check($request->token, $tokenRecord->token)) {
            return back()->withErrors(['token' => 'Token reset salah.'])->withInput();
        }

        $user = User::findOrFail($request->session()->get('manual_password_reset_user_id'));
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Reset Password',
            'description' => "User {$user->username} mengganti password melalui verifikasi {$request->session()->get('manual_password_reset_method')}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        $request->session()->forget([
            'manual_password_reset_user_id',
            'manual_password_reset_method',
            'manual_password_reset_expires_at',
            'manual_password_reset_email',
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui. Silakan login.');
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

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $identity = $request->username;
        // Paksa persistent login agar user tetap terautentikasi saat lanjut checkout/dashboard.
        $remember = true;

        // Coba login dengan username
        $authByUsername = Auth::attempt(['username' => $identity, 'password' => $request->password], $remember);
        
        // Jika gagal, coba login dengan email
        $authByEmail = false;
        if (!$authByUsername) {
            $authByEmail = Auth::attempt(['email' => $identity, 'password' => $request->password], $remember);
        }

        if ($authByUsername || $authByEmail) {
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

            return redirect()->to($this->resolveLandingRoute($user));
        }

        return back()->with('error', 'Username/Email atau password salah!');
    }

    public function register(Request $request)
    {
        if ($captchaRedirect = $this->validateRegisterCaptcha($request)) {
            return $captchaRedirect;
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'password' => 'required|string|min:1|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role untuk pendaftar baru
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice')->with('status', 'Akun berhasil dibuat. Silakan cek email untuk verifikasi.');
    }

    public function showEmailVerificationNotice()
    {
        $user = Auth::user();

        if (!$this->requiresEmailVerification($user) || $user->hasVerifiedEmail()) {
            return redirect()->to($this->resolveLandingRoute($user));
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        if (!$request->user()->hasVerifiedEmail()) {
            $request->fulfill();
        }

        return redirect()->to($this->resolveLandingRoute($request->user()))
            ->with('success', 'Email berhasil diverifikasi.');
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
        $currentUser = Auth::user();
        $products = Product::with('category')->latest()->take(8)->get();
        $today = now()->startOfDay();
        $yesterday = now()->subDay()->startOfDay();
        $startOfMonth = now()->startOfMonth();
        $startOfLastMonth = now()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = now()->subMonthNoOverflow()->endOfMonth();
        
        // Data untuk Admin/Pemilik
        $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $yesterdayRevenue = Transaction::whereDate('created_at', $yesterday)->sum('total_amount');
        $totalOrders = Transaction::count();
        $yesterdayTransactions = Transaction::whereDate('created_at', $yesterday)->count();
        $thisMonthTransactions = Transaction::whereBetween('created_at', [$startOfMonth, now()])->count();
        $lastMonthTransactions = Transaction::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $thisMonthRevenue = Transaction::whereBetween('created_at', [$startOfMonth, now()])->sum('total_amount');
        $lastMonthRevenue = Transaction::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total_amount');

        $todayHourlyRows = Transaction::selectRaw('HOUR(created_at) as hour_slot, COUNT(*) as total_transactions, COALESCE(SUM(total_amount), 0) as total_revenue')
            ->whereDate('created_at', $today)
            ->groupBy('hour_slot')
            ->orderBy('hour_slot')
            ->get()
            ->keyBy('hour_slot');

        $todayHourlyLabels = [];
        $todayHourlyTransactionSeries = [];
        $todayHourlyRevenueSeries = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $slot = str_pad((string) $hour, 2, '0', STR_PAD_LEFT) . ':00';
            $row = $todayHourlyRows->get($hour);

            $todayHourlyLabels[] = $slot;
            $todayHourlyTransactionSeries[] = (int) ($row->total_transactions ?? 0);
            $todayHourlyRevenueSeries[] = (float) ($row->total_revenue ?? 0);
        }
        
        $topProductItem = \App\Models\TransactionItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->first();
            
        $topProductName = $topProductItem ? Product::find($topProductItem->product_id)->name : 'N/A';

        // Data khusus Pembeli
        $activeOrders = [];
        $completedOrders = [];
        if (AccessControl::allows($currentUser, 'buyer.orders') || AccessControl::allows($currentUser, 'cart.access')) {
            $activeOrders = Transaction::where('user_id', $currentUser->id)
                ->whereIn('status', ['pending', 'diproses', 'dimasak'])
                ->with('items.product')
                ->latest()
                ->get();
            
            $completedOrders = Transaction::where('user_id', $currentUser->id)
                ->where('status', 'completed')
                ->with('items.product')
                ->latest()
                ->take(5)
                ->get();
        }

        $dashboardNotifications = collect();
        if (in_array($currentUser->role, ['superadmin', 'pemilik'])) {
            $dashboardNotifications = Notification::where('user_id', $currentUser->id)
                ->where('type', 'order')
                ->where('is_read', false)
                ->latest()
                ->take(6)
                ->get();
        }

        $storeConfig = [
            'pickup_location' => Setting::where('key', 'pickup_location')->value('value') ?: 'Lokasi pickup belum diatur.',
            'bank_name' => Setting::where('key', 'bank_name')->value('value') ?: 'Bank belum diatur',
            'bank_account_number' => Setting::where('key', 'bank_account_number')->value('value') ?: '-',
            'bank_account_name' => Setting::where('key', 'bank_account_name')->value('value') ?: 'Nama rekening belum diatur',
            'ewallet_name' => Setting::where('key', 'ewallet_name')->value('value') ?: 'E-Wallet belum diatur',
            'ewallet_number' => Setting::where('key', 'ewallet_number')->value('value') ?: '-',
            'ewallet_account_name' => Setting::where('key', 'ewallet_account_name')->value('value') ?: 'Nama akun belum diatur',
        ];

        return view('dashboard.index', compact(
            'products',
            'todayRevenue',
            'yesterdayRevenue',
            'totalOrders',
            'topProductName',
            'activeOrders',
            'completedOrders',
            'yesterdayTransactions',
            'thisMonthTransactions',
            'lastMonthTransactions',
            'thisMonthRevenue',
            'lastMonthRevenue',
            'todayHourlyLabels',
            'todayHourlyTransactionSeries',
            'todayHourlyRevenueSeries',
            'storeConfig',
            'dashboardNotifications'
        ));
    }

    public function addAccount()
    {
        $this->ensurePermission('users.manage');

        $users = User::all();
        return view('dashboard.add-account', compact('users'));
    }

    public function storeAccount(Request $request)
    {
        $this->ensurePermission('users.manage');

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'password' => 'required|string|min:1',
            'role' => 'required|string|in:superadmin,pemilik,admin,manager,user',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email_verified_at' => now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Akun berhasil dibuat!', 'user' => $user]);
        }

        return redirect()->back()->with('success', 'Akun berhasil dibuat!');
    }

    public function updateAccount(Request $request, User $user)
    {
        $this->ensurePermission('users.manage');

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'role' => 'required|string|in:superadmin,pemilik,admin,manager,user',
            'password' => 'nullable|string|min:1',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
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
        $this->ensurePermission('users.manage');
        
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Akun berhasil dihapus!');
    }

    public function categories()
    {
        $this->ensurePermission('categories.manage');
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $this->ensurePermission('categories.manage');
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
        $this->ensurePermission('categories.manage');
        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    public function products()
    {
        $this->ensurePermission('products.manage');
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function productsStore(Request $request)
    {
        $this->ensurePermission('products.manage');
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
        $this->ensurePermission('products.manage');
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
        $this->ensurePermission('products.manage');
        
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
        $this->ensurePermission('orders.manage');
        $orders = Transaction::with(['user', 'items.product'])->latest()->get();
        return $this->noCacheView('orders.index', compact('orders'));
    }

    public function ordersUpdateStatus(Request $request, Transaction $transaction)
    {
        $this->ensurePermission('orders.manage');
        
        $request->validate([
            'status' => 'required|in:pending,diproses,dimasak,completed,cancelled'
        ]);

        $oldStatus = $transaction->status;
        $allowedTransitions = [
            'pending' => ['diproses', 'cancelled'],
            'diproses' => ['dimasak', 'cancelled'],
            'dimasak' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array($request->status, $allowedTransitions[$oldStatus] ?? [], true)) {
            $message = 'Perubahan status tidak valid untuk pesanan ini.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                    'transaction_id' => $transaction->id,
                    'status' => $oldStatus,
                ], 422);
            }

            return redirect()->back()->with('error', $message);
        }

        $updatePayload = ['status' => $request->status];

        if (
            in_array($request->status, ['diproses', 'dimasak', 'completed'], true)
            && $transaction->payment_status === 'pending'
        ) {
            $updatePayload['payment_status'] = 'confirmed';
        }

        $transaction->update($updatePayload);

        $statusLabelMap = [
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'dimasak' => 'Sedang Dimasak',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $statusLabel = $statusLabelMap[$request->status] ?? strtoupper($request->status);

        // Notifikasi untuk Pembeli
        Notification::create([
            'user_id' => $transaction->user_id,
            'title' => 'Update Pesanan',
            'message' => "Pesanan #{$transaction->invoice_number} kamu sekarang berstatus: " . $statusLabel,
            'type' => 'order'
        ]);

        try {
            $this->mailBuyerStatusUpdate($transaction, $statusLabel);
        } catch (\Throwable $exception) {
            report($exception);
        }

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Update Status Pesanan',
            'description' => "User " . Auth::user()->username . " mengubah status pesanan #{$transaction->invoice_number} dari {$oldStatus} menjadi {$request->status}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Status pesanan berhasil diperbarui.',
                'transaction_id' => $transaction->id,
                'status' => $request->status,
                'status_label' => $statusLabel,
                'payment_status' => $transaction->payment_status,
            ]);
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function ordersDestroy(Request $request, Transaction $transaction)
    {
        $this->ensurePermission('orders.manage');

        $invoiceNumber = $transaction->invoice_number;
        $transactionId = $transaction->id;

        DB::transaction(function () use ($transaction) {
            $transaction->items()->delete();
            $transaction->delete();
        });

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Hapus Pesanan',
            'description' => 'User ' . Auth::user()->username . " menghapus pesanan #{$invoiceNumber}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dihapus.',
                'transaction_id' => $transactionId,
            ]);
        }

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus.');
    }

    public function ordersBulkDestroy(Request $request)
    {
        $this->ensurePermission('orders.manage');

        $validated = $request->validate([
            'transaction_ids' => 'required|array|min:1',
            'transaction_ids.*' => 'integer|exists:transactions,id',
        ]);

        $transactionIds = array_values(array_unique($validated['transaction_ids']));

        $selectedOrders = Transaction::whereIn('id', $transactionIds)
            ->get(['id', 'invoice_number']);

        if ($selectedOrders->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada pesanan yang bisa dihapus.',
            ], 422);
        }

        $idsToDelete = $selectedOrders->pluck('id')->all();

        DB::transaction(function () use ($idsToDelete) {
            TransactionItem::whereIn('transaction_id', $idsToDelete)->delete();
            Transaction::whereIn('id', $idsToDelete)->delete();
        });

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Hapus Pesanan (Bulk)',
            'description' => 'User ' . Auth::user()->username . ' menghapus ' . count($idsToDelete) . ' pesanan sekaligus.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return response()->json([
            'message' => count($idsToDelete) . ' pesanan berhasil dihapus.',
            'deleted_ids' => $idsToDelete,
            'deleted_count' => count($idsToDelete),
        ]);
    }

    protected function mailBuyerStatusUpdate(Transaction $transaction, string $statusLabel): void
    {
        $buyer = $transaction->user ?? User::find($transaction->user_id);

        if (!$buyer || !$buyer->email) {
            return;
        }

        $subject = "Status Pesanan #{$transaction->invoice_number} - {$statusLabel}";
        $body = "Halo {$buyer->name},\n\nStatus pesanan #{$transaction->invoice_number} kamu sekarang: {$statusLabel}.\nSilakan cek dashboard atau notifikasi email untuk informasi selengkapnya.\n\nTerima kasih.";

        Mail::raw($body, function ($message) use ($buyer, $subject) {
            $message->to($buyer->email)->subject($subject);
        });
    }

    public function payments()
    {
        $this->ensurePermission('payments.manage');
        $payments = Transaction::whereIn('payment_method', ['transfer', 'e-wallet'])
            ->with('user')
            ->latest()
            ->get();
        return view('payments.index', compact('payments'));
    }

    public function paymentsConfirm(Request $request, Transaction $transaction)
    {
        $this->ensurePermission('payments.manage');
        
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
        $this->ensurePermission('stock.manage');
        $products = Product::with('category')->get();
        return view('stock.index', compact('products'));
    }

    public function stockUpdate(Request $request, Product $product)
    {
        $this->ensurePermission('stock.manage');
        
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
        $this->ensurePermission('reports.view');

        $report = $this->buildTransactionReport($this->getReportFilters(request()));

        return view('reports.index', $report);
    }

    public function reportsPrint(Request $request)
    {
        $this->ensurePermission('reports.view');

        return view('reports.print', $this->buildTransactionReport($this->getReportFilters($request)));
    }

    public function reportsExportPdf(Request $request)
    {
        $this->ensurePermission('reports.view');

        $report = $this->buildTransactionReport($this->getReportFilters($request));
        $fileName = 'laporan-transaksi-' . $report['filters']['period_type'] . '-' . now()->format('Ymd-His') . '.pdf';

        return Pdf::loadView('reports.pdf', $report)
            ->setPaper('a4', 'landscape')
            ->download($fileName);
    }

    public function reportsExportExcel(Request $request)
    {
        $this->ensurePermission('reports.view');

        $report = $this->buildTransactionReport($this->getReportFilters($request));
        $fileName = 'laporan-transaksi-' . $report['filters']['period_type'] . '-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new TransactionsReportExport($report), $fileName);
    }

    public function settings()
    {
        $this->ensurePermission('settings.manage');
        $settings = Setting::all();
        $settingsByKey = $settings->keyBy('key');
        
        $carouselImages = json_decode($settingsByKey->get('carousel_images')->value ?? '[]', true) ?: [];
        $captchaSettingMap = [
            'captcha_mode' => $settingsByKey->get('captcha_mode')?->value ?? 'offline',
            'captcha_site_key' => $settingsByKey->get('captcha_site_key')?->value,
            'captcha_secret_key' => $settingsByKey->get('captcha_secret_key')?->value,
        ];
        
        return view('settings.index', compact('settings', 'settingsByKey', 'carouselImages', 'captchaSettingMap'));
    }

    public function settingsUpdate(Request $request)
    {
        $this->ensurePermission('settings.manage');
        
        if ($request->has('settings')) {
            foreach ($request->settings as $key => $value) {
                $existingSetting = Setting::where('key', $key)->first();

                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
                        'type' => $existingSetting?->type ?? 'string',
                        'label' => $existingSetting?->label ?? ucwords(str_replace('_', ' ', $key)),
                        'group' => $existingSetting?->group ?? 'general',
                    ]
                );
            }
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('settings', 'public');
            Setting::updateOrCreate(
                ['key' => 'app_logo'],
                ['value' => $logoPath, 'type' => 'image', 'label' => 'Logo Aplikasi', 'group' => 'general']
            );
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
        $this->ensurePermission('monitoring.transactions');
        $transactions = Transaction::with('user')->latest()->get(); 
        return view('monitoring.transactions', compact('transactions'));
    }

    public function monitoringReports()
    {
        $this->ensurePermission('monitoring.reports');

        $monthExpression = \DB::connection()->getDriverName() === 'sqlite'
            ? 'strftime("%m", created_at)'
            : 'MONTH(created_at)';
        
        // Data Statistik Bulanan (untuk diagram batang)
        $monthlyStats = Transaction::select(
            \DB::raw($monthExpression . ' as month'),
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
        $this->ensurePermission('monitoring.activity');
        $activities = ActivityLog::with('user')->latest()->take(50)->get();
        return view('monitoring.activity', compact('activities'));
    }

    public function tableAccess()
    {
        $this->ensureSuperadmin();
        AccessControl::ensureDefaults();

        $roles = AccessControl::editableRoles();
        $permissions = AccessControl::groupedPermissions();
        $matrix = [];

        foreach ($roles as $role) {
            $matrix[$role] = AccessControl::permissionsForRole($role);
        }

        return view('access-control.index', compact('roles', 'permissions', 'matrix'));
    }

    public function tableAccessUpdate(Request $request)
    {
        $this->ensureSuperadmin();
        AccessControl::ensureDefaults();

        foreach (AccessControl::editableRoles() as $role) {
            $submitted = $request->input("permissions.$role", []);

            foreach (array_keys(AccessControl::permissions()) as $permissionKey) {
                RolePermission::updateOrCreate(
                    ['role' => $role, 'permission_key' => $permissionKey],
                    ['allowed' => array_key_exists($permissionKey, $submitted)]
                );
            }
        }

        AccessControl::clearCache();

        return redirect()->route('table-access.index')->with('success', 'Hak akses berhasil diperbarui.');
    }

    public function profileEdit()
    {
        $this->ensurePermission('profile.manage');
        return view('profile.edit');
    }

    public function profileUpdate(Request $request)
    {
        $this->ensurePermission('profile.manage');
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => "required|string|max:255|unique:users,username,{$user->id}",
            'email' => "required|string|email|max:255",
            'whatsapp_number' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:1|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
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

    protected function getReportFilters(Request $request): array
    {
        $periodType = $request->get('period_type', 'monthly');
        if (!in_array($periodType, ['monthly', 'yearly'], true)) {
            $periodType = 'monthly';
        }

        $month = $request->get('month', now()->format('Y-m'));
        $year = (int) $request->get('year', now()->year);

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        if ($year < 2000 || $year > 2100) {
            $year = (int) now()->year;
        }

        return [
            'period_type' => $periodType,
            'month' => $month,
            'year' => $year,
        ];
    }

    protected function buildTransactionReport(array $filters): array
    {
        [$startDate, $endDate, $label] = $this->resolveReportDateRange($filters);

        $transactions = Transaction::with(['user', 'items.product.category'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $summary = [
            'total_revenue' => $transactions->sum('total_amount'),
            'total_transactions' => $transactions->count(),
            'average_transaction' => $transactions->count() > 0 ? $transactions->avg('total_amount') : 0,
            'completed_transactions' => $transactions->where('status', 'completed')->count(),
            'pending_transactions' => $transactions->where('status', 'pending')->count(),
        ];

        $chartData = $this->buildReportCharts($filters, $startDate, $endDate);
        $topProducts = $this->buildTopProducts($startDate, $endDate);

        return [
            'filters' => $filters,
            'reportLabel' => $label,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $summary,
            'transactions' => $transactions,
            'chartData' => $chartData,
            'topProducts' => $topProducts,
            'logoPath' => $this->resolveLogoPath(),
        ];
    }

    protected function resolveReportDateRange(array $filters): array
    {
        if ($filters['period_type'] === 'yearly') {
            $startDate = now()->setYear($filters['year'])->startOfYear();
            $endDate = now()->setYear($filters['year'])->endOfYear();
            $label = 'Laporan Tahunan ' . $filters['year'];

            return [$startDate, $endDate, $label];
        }

        $startDate = Carbon::createFromFormat('Y-m-d', $filters['month'] . '-01')->startOfMonth();
        $endDate = (clone $startDate)->endOfMonth();
        $label = 'Laporan Bulanan ' . $startDate->translatedFormat('F Y');

        return [$startDate, $endDate, $label];
    }

    protected function buildReportCharts(array $filters, $startDate, $endDate): array
    {
        $driver = \DB::connection()->getDriverName();
        $monthExpression = $driver === 'sqlite' ? 'strftime("%m", created_at)' : 'DATE_FORMAT(created_at, "%m")';
        $dayExpression = $driver === 'sqlite' ? 'strftime("%d", created_at)' : 'DATE_FORMAT(created_at, "%d")';
        $trendMap = collect();

        if ($filters['period_type'] === 'yearly') {
            $trendMap = collect(range(1, 12))->mapWithKeys(fn($month) => [
                str_pad((string) $month, 2, '0', STR_PAD_LEFT) => [
                    'label' => now()->setMonth($month)->translatedFormat('M'),
                    'amount' => 0,
                ],
            ]);

            $rows = Transaction::selectRaw($monthExpression . ' as period_key, SUM(total_amount) as total_amount')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('period_key')
                ->orderBy('period_key')
                ->get();
        } else {
            $days = $startDate->daysInMonth;
            $trendMap = collect(range(1, $days))->mapWithKeys(fn($day) => [
                str_pad((string) $day, 2, '0', STR_PAD_LEFT) => [
                    'label' => (string) $day,
                    'amount' => 0,
                ],
            ]);

            $rows = Transaction::selectRaw($dayExpression . ' as period_key, SUM(total_amount) as total_amount')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('period_key')
                ->orderBy('period_key')
                ->get();
        }

        foreach ($rows as $row) {
            if ($trendMap->has($row->period_key)) {
                $item = $trendMap->get($row->period_key);
                $item['amount'] = (float) $row->total_amount;
                $trendMap->put($row->period_key, $item);
            }
        }

        $statusCollection = Transaction::select('status', \DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $statusLabels = [
            'pending' => 'Pending',
            'diproses' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $categoryCollection = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', \DB::raw('SUM(transaction_items.quantity) as total_qty'))
            ->whereBetween('transactions.created_at', [$startDate, $endDate])
            ->groupBy('categories.name')
            ->orderByDesc('total_qty')
            ->get();

        return [
            'trend_labels' => $trendMap->pluck('label')->values(),
            'trend_values' => $trendMap->pluck('amount')->values(),
            'trend_title' => $filters['period_type'] === 'yearly' ? 'Grafik Pendapatan per Bulan' : 'Grafik Pendapatan per Hari',
            'status_labels' => collect($statusLabels)->values(),
            'status_values' => collect($statusLabels)->keys()->map(fn($status) => (int) ($statusCollection[$status] ?? 0)),
            'category_labels' => $categoryCollection->pluck('name'),
            'category_values' => $categoryCollection->pluck('total_qty'),
        ];
    }

    protected function buildTopProducts($startDate, $endDate)
    {
        return TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('products.name', \DB::raw('SUM(transaction_items.quantity) as total_qty'))
            ->whereBetween('transactions.created_at', [$startDate, $endDate])
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();
    }

    protected function resolveLogoPath(): ?string
    {
        $logo = Setting::where('key', 'app_logo')->value('value');

        if (!$logo) {
            return null;
        }

        $absolutePath = storage_path('app/public/' . $logo);

        return file_exists($absolutePath) ? $absolutePath : null;
    }
}
