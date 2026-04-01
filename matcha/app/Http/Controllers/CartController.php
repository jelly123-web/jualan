<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Notification;
use App\Models\User;
use App\Support\AccessControl;

class CartController extends Controller
{
    protected function resolvePostCheckoutRoute(): string
    {
        return route('dashboard');
    }

    protected function sendNewOrderNotificationsToOwners(Transaction $transaction, array $itemsSummary, Request $request): void
    {
        $recipients = User::whereIn('role', ['superadmin', 'pemilik'])->get();

        if ($recipients->isEmpty()) {
            return;
        }

        $paymentLabel = match ($request->payment_method) {
            'cash' => 'Bayar Langsung',
            'transfer' => 'Transfer',
            'e-wallet' => 'E-Wallet',
            default => $request->payment_method,
        };

        $deliveryLabel = $request->delivery_type === 'delivery' ? 'Delivery' : 'Pickup';
        $addressInfo = $request->delivery_type === 'delivery' && $request->address
            ? "\nAlamat: {$request->address}"
            : '';
        $itemsList = implode(', ', $itemsSummary);
        $buyerName = Auth::user()->name ?? Auth::user()->username;

        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'title' => 'Pesanan Baru!',
                'message' => "Pembeli {$buyerName} membuat pesanan #{$transaction->invoice_number}.\nTotal: Rp " . number_format($transaction->total_amount, 0, ',', '.') . "\nPembayaran: {$paymentLabel}\nPengiriman: {$deliveryLabel}{$addressInfo}\nProduk: {$itemsList}",
                'type' => 'order',
            ]);
        }
    }

    protected function ensurePermission(string $permissionKey): void
    {
        if (!AccessControl::allows(Auth::user(), $permissionKey)) {
            abort(403, 'Anda tidak memiliki hak akses untuk fitur ini.');
        }
    }

    public function index(Request $request)
    {
        $this->ensurePermission('cart.access');
        $cart = session()->get('cart', []);
        if ($request->ajax()) {
            return response()->json($cart);
        }
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $this->ensurePermission('cart.access');
        if (!$product->is_available || $product->stock <= 0) {
            return response()->json(['error' => 'Maaf, stok habis!'], 400);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            if ($cart[$product->id]['quantity'] + 1 > $product->stock) {
                return response()->json(['error' => 'Maaf, stok tidak mencukupi!'], 400);
            }
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => 'Berhasil ditambahkan ke keranjang!',
            'cart' => $cart,
            'cart_count' => count($cart)
        ]);
    }

    public function update(Request $request)
    {
        $this->ensurePermission('cart.access');
        if ($request->id && $request->quantity) {
            $product = Product::find($request->id);
            if ($request->quantity > $product->stock) {
                return response()->json(['error' => 'Stok tidak mencukupi!'], 400);
            }

            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return response()->json([
                'success' => 'Keranjang diperbarui!',
                'cart' => $cart
            ]);
        }
    }

    public function remove(Request $request)
    {
        $this->ensurePermission('cart.access');
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return response()->json([
                'success' => 'Produk dihapus!',
                'cart' => $cart
            ]);
        }
    }

    public function checkout()
    {
        $this->ensurePermission('cart.access');
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('dashboard')->with('error', 'Keranjang masih kosong!');
        }
        return view('cart.checkout', compact('cart'));
    }

    public function processCheckout(Request $request)
    {
        $this->ensurePermission('cart.access');
        $request->validate([
            'payment_method' => 'required|in:cash,transfer,e-wallet',
            'delivery_type' => 'required|in:pickup,delivery',
            'address' => 'required_if:delivery_type,delivery|nullable|string|min:5',
            'payment_proof' => 'required_if:payment_method,transfer,e-wallet|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $cart = session()->get('cart');
        if (empty($cart)) {
            return response()->json(['error' => 'Keranjang kosong!'], 400);
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $itemsSummary = [];
            foreach ($cart as $id => $details) {
                $totalAmount += $details['price'] * $details['quantity'];
                $itemsSummary[] = "{$details['name']} (x{$details['quantity']})";
            }

            $invoiceNumber = 'INV-' . strtoupper(Str::random(10));

            $imagePath = null;
            if ($request->hasFile('payment_proof')) {
                $imagePath = $request->file('payment_proof')->store('payments', 'public');
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount,
                'pay_amount' => $totalAmount,
                'change_amount' => 0,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cash' ? 'confirmed' : 'pending',
                'payment_proof' => $imagePath,
                'delivery_type' => $request->delivery_type,
                'address' => $request->delivery_type === 'delivery' ? $request->address : null,
                'status' => 'pending'
            ]);

            foreach ($cart as $id => $details) {
                $subtotal = $details['price'] * $details['quantity'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok produk
                $product = Product::find($id);
                if ($product) {
                    $product->decrement('stock', $details['quantity']);
                }
            }

            // Log Activity
            ActivityLog::create([
                'user_id' => Auth::id(),
                'activity' => 'Checkout',
                'description' => "User " . Auth::user()->username . " melakukan checkout pesanan #{$invoiceNumber}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            session()->forget('cart');
            
            $this->sendNewOrderNotificationsToOwners($transaction, $itemsSummary, $request);

            DB::commit();

            if ($request->ajax()) {
                $statusLabel = match ($transaction->status) {
                    'diproses' => 'Diproses',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => 'Menunggu',
                };

                return response()->json([
                    'success' => 'Pesanan berhasil dibuat!',
                    'redirect' => $this->resolvePostCheckoutRoute(),
                    'order' => [
                        'invoice_number' => $transaction->invoice_number,
                        'status' => $transaction->status,
                        'status_label' => $statusLabel,
                        'total_amount' => $transaction->total_amount,
                        'items_count' => count($cart),
                    ],
                ]);
            }

            return redirect()->to($this->resolvePostCheckoutRoute())->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi.');
        } catch (\Exception $e) {
            DB::rollback();
            if ($request->ajax()) {
                return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function myOrders()
    {
        $this->ensurePermission('buyer.orders');
        $orders = Transaction::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return view('cart.history', compact('orders'));
    }
}
