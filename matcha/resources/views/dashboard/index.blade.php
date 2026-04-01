@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .slider-container {
            position: relative;
            width: 100%;
            height: 450px; /* Ukuran besar seperti KFC */
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px var(--shadow-soft);
        }
        
        .slider-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform: scale(1.1);
        }

        .slider-slide.active {
            opacity: 1;
            transform: scale(1);
        }

        .slider-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px;
            background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
            color: white;
        }

        .stat-card-new {
            background: linear-gradient(135deg, var(--accent-pastel) 0%, var(--cream) 100%);
            border-radius: 24px;
            padding: 24px;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-card-new:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px var(--shadow-soft);
        }

        .insight-panel {
            background: linear-gradient(180deg, #ffffff 0%, #f7fbf8 100%);
            border-radius: 28px;
            border: 2px solid #e3f1e8;
            box-shadow: 0 18px 40px rgba(63, 143, 99, 0.08);
        }

        .insight-chart-shell {
            min-height: 360px;
        }

        .insight-mini-card {
            background: #f9fdf9;
            border: 1px solid #dbeee0;
            border-radius: 22px;
            padding: 18px;
        }

        .insight-mini-card strong {
            display: block;
            font-size: 1.4rem;
            line-height: 1.1;
            color: #16351f;
            margin-top: 8px;
        }

        .insight-revenue-card {
            background: linear-gradient(135deg, #2f8f53 0%, #6cbc80 100%);
            color: white;
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 16px 32px rgba(47, 143, 83, 0.2);
        }

        .insight-revenue-card p,
        .insight-revenue-card span {
            color: rgba(255, 255, 255, 0.88);
        }

        .insight-revenue-card strong {
            display: block;
            font-size: 1.75rem;
            line-height: 1.1;
            margin: 8px 0 12px;
            color: white;
        }

        /* Styles for Buyer UI on Dashboard */
        .floating-cart-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            border-radius: 25px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--matcha-dark) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(123, 174, 127, 0.4);
            cursor: pointer;
            z-index: 99;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .floating-cart-btn:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 35px rgba(123, 174, 127, 0.5);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #FF7043;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
        }

        .order-status-card {
            background: white;
            border-radius: 24px;
            border: 2px solid var(--border);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .order-status-card:hover {
            border-color: var(--accent);
            transform: translateX(5px);
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.5; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
@endpush

@section('content')
<div id="dashboard-root" x-data="{ 
    cartOpen: false, 
    checkoutStep: 1, 
    paymentMethod: 'cash',
    deliveryType: 'pickup',
    address: '',
    isProcessing: false,
    recentOrder: null,
    cart: {{ json_encode(session('cart', [])) }},
    get cartTotal() {
        return Object.values(this.cart).reduce((t, item) => t + (item.price * item.quantity), 0);
    },
    get cartCount() {
        return Object.keys(this.cart).length;
    },
    copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Berhasil disalin ke clipboard!', 'success');
        });
    }
}" @cart-updated.window="cart = $event.detail.cart">
    @php
        $pickupLocation = $storeConfig['pickup_location'] ?? 'Lokasi pickup belum diatur.';
        $bankName = $storeConfig['bank_name'] ?? 'Bank belum diatur';
        $bankAccountNumber = $storeConfig['bank_account_number'] ?? '-';
        $bankAccountName = $storeConfig['bank_account_name'] ?? 'Nama rekening belum diatur';
        $ewalletName = $storeConfig['ewallet_name'] ?? 'E-Wallet belum diatur';
        $ewalletNumber = $storeConfig['ewallet_number'] ?? '-';
        $ewalletAccountName = $storeConfig['ewallet_account_name'] ?? 'Nama akun belum diatur';
    @endphp

    <!-- Welcome Header -->
    <div class="mb-8 reveal"> 
        <p class="text-green-600 font-medium">Selamat datang kembali!</p> 
        <h2 class="font-display text-3xl md:text-4xl font-bold text-green-900">Hai, {{ Auth::user()->name ?? Auth::user()->username }}!</h2> 
        @if(\App\Support\AccessControl::allows(Auth::user(), 'cart.access'))
            <p class="text-green-700 font-bold mt-2">Mau minum Matcha apa hari ini?</p>
        @endif
    </div>

    @if(\App\Support\AccessControl::allows(Auth::user(), 'buyer.orders'))
    <div x-show="recentOrder" x-cloak class="mb-10 reveal">
        <h3 class="font-display text-2xl font-bold text-green-900 mb-6 flex items-center gap-3">
            <i class="fas fa-bell-concierge text-green-600"></i>
            Pesanan Baru Saja Dibuat
        </h3>
        <div class="order-status-card border-2 border-green-200 bg-green-50/70">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-green-600">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="flex-1">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <h4 class="font-bold text-green-900 text-sm" x-text="'#' + recentOrder.invoice_number"></h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase" x-text="recentOrder.items_count + ' Produk • Rp ' + Number(recentOrder.total_amount).toLocaleString('id-ID')"></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="status-dot" :class="recentOrder.status === 'diproses' ? 'bg-blue-400' : 'bg-orange-400'"></div>
                        <span class="text-[10px] font-bold uppercase" :class="recentOrder.status === 'diproses' ? 'text-blue-500' : 'text-orange-500'" x-text="recentOrder.status_label"></span>
                    </div>
                </div>
                <p class="text-xs text-green-700 font-semibold mt-3">Pesanan kamu sudah masuk. Status akan tampil di dashboard ini tanpa perlu login ulang.</p>
            </div>
        </div>
    </div>
    @endif

    @if(\App\Support\AccessControl::allows(Auth::user(), 'buyer.orders') && count($activeOrders) > 0)
    <div class="mb-10 reveal">
        <h3 class="font-display text-2xl font-bold text-green-900 mb-6 flex items-center gap-3">
            <i class="fas fa-truck-loading text-green-600"></i>
            Pesanan Berlangsung
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($activeOrders as $order)
                <div class="order-status-card">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h4 class="font-bold text-green-900 text-sm">#{{ $order->invoice_number }}</h4>
                            <div class="flex items-center gap-2">
                                <div class="status-dot {{ $order->status === 'pending' ? 'bg-orange-400' : 'bg-blue-400' }}"></div>
                                <span class="text-[10px] font-bold uppercase {{ $order->status === 'pending' ? 'text-orange-500' : 'text-blue-500' }}">
                                    {{ $order->status === 'pending' ? 'Menunggu' : 'Diproses' }}
                                </span>
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase">{{ count($order->items) }} Produk • Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(\App\Support\AccessControl::allows(Auth::user(), 'buyer.orders') && count($completedOrders) > 0)
    <div class="mb-10 reveal">
        <h3 class="font-display text-2xl font-bold text-green-900 mb-6 flex items-center gap-3">
            <i class="fas fa-check-double text-green-600"></i>
            Pesanan Selesai
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($completedOrders as $order)
                <div class="card-cute p-4 flex items-center gap-4 border-green-100 bg-green-50/20">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-green-500 shadow-sm">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-green-900 text-xs">#{{ $order->invoice_number }}</p>
                        <p class="text-[9px] text-gray-400 font-bold uppercase">{{ $order->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-700 text-xs">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <span class="text-[8px] font-bold text-green-500 uppercase">Selesai</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif


    <!-- Image Slider Section -->
    <div class="mb-10" x-data="{ 
        activeSlide: 0, 
        slides: {{ count($carouselImages) > 0 ? json_encode(array_map(fn($img) => ['image' => asset('storage/' . $img), 'title' => '', 'desc' => ''], $carouselImages)) : "[
            { image: 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=1200&h=600&fit=crop', title: 'Premium Matcha Latte', desc: 'Nikmati kelembutan matcha asli dengan susu pilihan.' },
            { image: 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=1200&h=600&fit=crop', title: 'Matcha Frappe Special', desc: 'Segarkan harimu dengan perpaduan matcha dingin yang mewah.' },
            { image: 'https://images.unsplash.com/photo-1553909489-cd47e0907980?w=1200&h=600&fit=crop', title: 'Healthy Matcha Smoothie', desc: 'Pilihan sehat untuk energi sepanjang hari.' }
        ]" }},
        next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length },
        init() { if(this.slides.length > 1) setInterval(() => this.next(), 5000) }
    }">
        <div class="slider-container group">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="slider-slide" :class="{ 'active': activeSlide === index }">
                    <img :src="slide.image" class="w-full h-full object-cover" :alt="slide.title">
                    <div class="slider-content">
                        <h3 class="font-display text-3xl font-bold mb-2" x-text="slide.title"></h3>
                        <p class="text-green-50 text-sm md:text-base max-w-xl" x-text="slide.desc"></p>
                    </div>
                </div>
            </template>

            <!-- Navigation Buttons -->
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-md rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-all duration-300">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-md rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-all duration-300">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Indicators -->
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index" 
                        class="h-1.5 rounded-full transition-all duration-300"
                        :class="activeSlide === index ? 'w-8 bg-white' : 'w-2 bg-white/50'">
                    </button>
                </template>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="mb-10">
        <h3 class="font-display text-2xl font-bold text-green-900 mb-6">Menu</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="card-cute overflow-hidden group">
                    <div class="relative h-40 overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-green-50 flex items-center justify-center text-green-200 text-4xl">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3">
                            <span class="bg-white/90 backdrop-blur-sm text-green-700 text-[10px] font-bold px-3 py-1 rounded-full shadow-sm">
                                {{ $product->category->name }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="font-bold text-green-900 text-sm truncate flex-1">{{ $product->name }}</h4>
                            @if(!$product->is_available || $product->stock <= 0)
                                <span class="text-[9px] font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-md flex-shrink-0">Habis</span>
                            @elseif($product->stock <= 3)
                                <span class="text-[9px] font-bold text-orange-500 bg-orange-50 px-2 py-0.5 rounded-md flex-shrink-0">Stok Menipis</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-green-600 font-bold text-base">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-gray-400 font-medium">Sisa: <span class="font-bold {{ $product->stock <= 3 ? 'text-orange-500' : 'text-green-700' }}">{{ $product->stock }}</span></p>
                        </div>
                        
                        @if(\App\Support\AccessControl::allows(Auth::user(), 'cart.access') && $product->is_available && $product->stock > 0)
                            <div class="flex gap-2">
                                <button onclick="addToCart({{ $product->id }})" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white text-[11px] font-bold rounded-xl transition-all flex items-center justify-center gap-2 shadow-sm active:scale-95">
                                    <i class="fas fa-cart-plus"></i>
                                    Masuk Keranjang
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-green-50/30 rounded-[30px] border-2 border-dashed border-green-100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-300 text-3xl mx-auto mb-4">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <p class="text-green-600 font-medium italic">Belum ada menu yang ditambahkan</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-4 text-sm font-bold text-green-700 hover:underline">Tambah Menu Sekarang</a>
                </div>
            @endforelse
        </div>
    </div>

    @if(in_array(Auth::user()->role, ['superadmin', 'pemilik', 'admin', 'manager']) && $totalOrders > 0)
    <!-- Admin Stats Section -->
    <div class="mb-10 grid grid-cols-1 md:grid-cols-3 gap-6 reveal">
        <div class="stat-card-new flex items-center gap-4">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-green-600 shadow-sm text-2xl">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <p class="text-xs text-green-600 font-bold uppercase tracking-wider">Omzet Hari Ini</p>
                <p class="text-xl font-bold text-green-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="stat-card-new flex items-center gap-4">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-sm text-2xl">
                <i class="fas fa-receipt"></i>
            </div>
            <div>
                <p class="text-xs text-green-600 font-bold uppercase tracking-wider">Total Pesanan</p>
                <p class="text-xl font-bold text-green-900">{{ $totalOrders }} Pesanan</p>
            </div>
        </div>
        <div class="stat-card-new flex items-center gap-4">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-orange-500 shadow-sm text-2xl">
                <i class="fas fa-star"></i>
            </div>
            <div>
                <p class="text-xs text-green-600 font-bold uppercase tracking-wider">Menu Terlaris</p>
                <p class="text-xl font-bold text-green-900">{{ $topProductName }}</p>
            </div>
        </div>
    </div>
    @endif

    @if(in_array(Auth::user()->role, ['superadmin', 'pemilik']))
    <div class="mb-10 grid grid-cols-1 xl:grid-cols-[minmax(0,1.6fr)_minmax(320px,0.9fr)] gap-6 reveal">
        <section class="insight-panel p-6 md:p-7">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.25em] text-green-500">Analitik Hari Ini</p>
                    <h3 class="font-display text-2xl md:text-3xl font-bold text-green-950">Grafik Transaksi Harian</h3>
                    <p class="text-sm text-green-700 mt-2">Pantau jumlah transaksi dan omzet per jam untuk hari ini.</p>
                </div>
                <div class="px-4 py-3 rounded-2xl bg-green-50 border border-green-100">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-green-500">Total Hari Ini</p>
                    <p class="text-lg font-bold text-green-900">{{ number_format(array_sum($todayHourlyTransactionSeries), 0, ',', '.') }} transaksi</p>
                </div>
            </div>
            <div class="insight-chart-shell">
                <canvas id="dailyDashboardChart"></canvas>
            </div>
        </section>

        <aside class="space-y-5">
            <section class="insight-revenue-card">
                <p class="text-xs font-black uppercase tracking-[0.25em]">Ringkasan Keuangan</p>
                <strong>Debit Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                <span class="text-sm">Debit diambil dari total transaksi masuk yang tercatat hari ini.</span>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="bg-white/10 rounded-2xl px-4 py-3 backdrop-blur-sm">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em]">Debit Hari Ini</p>
                        <p class="text-base font-bold text-white mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl px-4 py-3 backdrop-blur-sm">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em]">Kredit Hari Ini</p>
                        <p class="text-base font-bold text-white mt-1">Rp 0</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl px-4 py-3 backdrop-blur-sm">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em]">Debit Bulan Ini</p>
                        <p class="text-base font-bold text-white mt-1">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl px-4 py-3 backdrop-blur-sm">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em]">Debit Bulan Lalu</p>
                        <p class="text-base font-bold text-white mt-1">Rp {{ number_format($lastMonthRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="text-[11px] mt-4">Kredit masih Rp 0 karena modul pengeluaran/kredit belum ada di sistem.</p>
            </section>

            <div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-1 gap-4">
                <section class="insight-mini-card">
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-green-500">Transaksi Kemarin</p>
                    <strong>{{ number_format($yesterdayTransactions, 0, ',', '.') }}</strong>
                    <span class="text-sm text-green-700">Total transaksi tanggal kemarin.</span>
                </section>

                <section class="insight-mini-card">
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-green-500">Transaksi Bulan Ini</p>
                    <strong>{{ number_format($thisMonthTransactions, 0, ',', '.') }}</strong>
                    <span class="text-sm text-green-700">Akumulasi transaksi sejak awal bulan ini.</span>
                </section>

                <section class="insight-mini-card">
                    <p class="text-[11px] font-black uppercase tracking-[0.2em] text-green-500">Transaksi Bulan Lalu</p>
                    <strong>{{ number_format($lastMonthTransactions, 0, ',', '.') }}</strong>
                    <span class="text-sm text-green-700">Perbandingan total transaksi bulan sebelumnya.</span>
                </section>
            </div>
        </aside>
    </div>
    @endif

    @if(\App\Support\AccessControl::allows(Auth::user(), 'cart.access'))
    <!-- Floating Cart Button (Hanya Pembeli) -->
    <div class="floating-cart-btn" @click="cartOpen = true">
        <i class="fas fa-shopping-basket text-2xl"></i>
        <div class="cart-badge" x-show="cartCount > 0" x-text="cartCount"></div>
    </div>

    <!-- Cart & Checkout Sidebar (Alpine.js) -->
    <div x-show="cartOpen" 
         class="fixed inset-0 z-[100] overflow-hidden" 
         x-cloak>
        <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" @click="cartOpen = false"></div>
        <div class="absolute inset-y-0 right-0 max-w-full flex">
            <div class="w-screen max-w-md bg-white shadow-2xl flex flex-col"
                 x-show="cartOpen"
                 x-transition:enter="transform transition ease-in-out duration-500"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-500"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">
                
                <!-- Header Sidebar -->
                <div class="p-6 border-b-2 border-green-50 flex items-center justify-between">
                    <h3 class="font-display text-2xl font-bold text-green-900">
                        <span x-show="checkoutStep === 1">Keranjang Kamu</span>
                        <span x-show="checkoutStep === 2">Pilih Pembayaran</span>
                    </h3>
                    <button @click="cartOpen = false" class="text-gray-400 hover:text-green-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Content Sidebar -->
                <div class="flex-1 overflow-y-auto p-6">
                    <!-- Step 1: List Produk -->
                    <template x-if="checkoutStep === 1">
                        <div class="space-y-4">
                            <template x-if="cartCount === 0">
                                <div class="text-center py-20">
                                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                                        <i class="fas fa-shopping-basket"></i>
                                    </div>
                                    <p class="text-green-600 font-bold">Keranjangmu masih kosong nih...</p>
                                </div>
                            </template>
                            <template x-for="(item, id) in cart" :key="id">
                                <div class="flex items-center gap-4 bg-green-50/30 p-4 rounded-2xl border-2 border-white shadow-sm">
                                    <div class="w-16 h-16 bg-white rounded-xl overflow-hidden flex-shrink-0">
                                        <img :src="item.image ? '/storage/' + item.image : 'https://cdn-icons-png.flaticon.com/512/9133/9133190.png'" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-green-900 text-sm" x-text="item.name"></h4>
                                        <p class="text-xs font-bold text-green-600" x-text="'Rp ' + parseInt(item.price).toLocaleString('id-ID')"></p>
                                        <div class="flex items-center gap-3 mt-2">
                                            <!-- Optimistic Update: Langsung kurangi di UI -->
                                            <button @click="const oldQty = item.quantity; item.quantity--; if(item.quantity < 1) { removeFromCart(id); } else { updateCartQty(id, item.quantity).catch(() => item.quantity = oldQty); }" 
                                                    class="w-8 h-8 rounded-full bg-white text-green-700 flex items-center justify-center text-xs shadow-sm active:scale-90 transition-transform">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <span class="text-sm font-bold text-green-900 w-6 text-center" x-text="item.quantity"></span>
                                            <!-- Optimistic Update: Langsung tambah di UI -->
                                            <button @click="const oldQty = item.quantity; item.quantity++; updateCartQty(id, item.quantity).catch(() => item.quantity = oldQty);" 
                                                    class="w-8 h-8 rounded-full bg-white text-green-700 flex items-center justify-center text-xs shadow-sm active:scale-90 transition-transform">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button @click="removeFromCart(id)" class="text-red-300 hover:text-red-500 p-2"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Step 2: Pembayaran & Pengiriman -->
                    <template x-if="checkoutStep === 2">
                        <div class="space-y-6">
                            <!-- Opsi Pengiriman -->
                            <div class="space-y-3">
                                <p class="text-xs font-bold text-green-900 mb-3 uppercase tracking-wider">Metode Pengambilan</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <button @click="deliveryType = 'pickup'" 
                                            class="p-4 rounded-2xl border-2 flex flex-col items-center gap-2 transition-all"
                                            :class="deliveryType === 'pickup' ? 'border-green-400 bg-green-50 shadow-md' : 'border-gray-100 bg-white'">
                                        <i class="fas fa-store text-xl" :class="deliveryType === 'pickup' ? 'text-green-600' : 'text-gray-300'"></i>
                                        <span class="text-[10px] font-bold" :class="deliveryType === 'pickup' ? 'text-green-900' : 'text-gray-400'">Ambil Sendiri</span>
                                    </button>
                                    <button @click="deliveryType = 'delivery'" 
                                            class="p-4 rounded-2xl border-2 flex flex-col items-center gap-2 transition-all"
                                            :class="deliveryType === 'delivery' ? 'border-green-400 bg-green-50 shadow-md' : 'border-gray-100 bg-white'">
                                        <i class="fas fa-motorcycle text-xl" :class="deliveryType === 'delivery' ? 'text-green-600' : 'text-gray-300'"></i>
                                        <span class="text-[10px] font-bold" :class="deliveryType === 'delivery' ? 'text-green-900' : 'text-gray-400'">Antar ke Lokasi</span>
                                    </button>
                                </div>

                                <!-- Input Alamat jika Antar -->
                                <div x-show="deliveryType === 'delivery'" 
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 -translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="mt-4">
                                    <label class="text-[10px] font-bold text-green-700 uppercase mb-2 block">Alamat / Lokasi Pengantaran</label>
                                    <textarea x-model="address" 
                                              placeholder="Tulis alamat lengkap atau patokan lokasi..."
                                              class="w-full p-4 rounded-2xl border-2 border-green-100 focus:border-green-400 focus:ring-0 text-sm transition-all bg-white"
                                              rows="3"></textarea>
                                </div>

                                <div x-show="deliveryType === 'pickup'"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 -translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="mt-4 p-4 rounded-2xl bg-green-50/60 border-2 border-green-100">
                                    <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest mb-2">Lokasi Ambil Sendiri</p>
                                    <p class="text-sm font-semibold text-green-900 leading-6">{{ $pickupLocation }}</p>
                                </div>
                            </div>

                            <div class="pt-6 border-t-2 border-dashed border-green-50">
                                <p class="text-xs font-bold text-green-900 mb-3 uppercase tracking-wider">Metode Pembayaran</p>
                                <div class="space-y-3">
                                <label class="cursor-pointer group block">
                                    <input type="radio" x-model="paymentMethod" value="cash" class="hidden">
                                    <div class="p-4 rounded-2xl border-2 flex items-center gap-4 transition-all"
                                         :class="paymentMethod === 'cash' ? 'border-green-400 bg-green-50 shadow-md' : 'border-gray-100'">
                                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-green-600 shadow-sm"><i class="fas fa-hand-holding-usd"></i></div>
                                        <div class="flex-1"><p class="font-bold text-green-900 text-sm">Tunai / Cash</p></div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'cash' ? 'border-green-400 bg-green-400 text-white' : 'border-gray-200'"><i class="fas fa-check text-[10px]"></i></div>
                                    </div>
                                </label>
                                <label class="cursor-pointer group block">
                                    <input type="radio" x-model="paymentMethod" value="transfer" class="hidden">
                                    <div class="p-4 rounded-2xl border-2 flex items-center gap-4 transition-all"
                                         :class="paymentMethod === 'transfer' ? 'border-green-400 bg-green-50 shadow-md' : 'border-gray-100'">
                                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-500 shadow-sm"><i class="fas fa-university"></i></div>
                                        <div class="flex-1"><p class="font-bold text-green-900 text-sm">Transfer Bank</p></div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'transfer' ? 'border-green-400 bg-green-400 text-white' : 'border-gray-200'"><i class="fas fa-check text-[10px]"></i></div>
                                    </div>
                                </label>
                                <label class="cursor-pointer group block">
                                    <input type="radio" x-model="paymentMethod" value="e-wallet" class="hidden">
                                    <div class="p-4 rounded-2xl border-2 flex items-center gap-4 transition-all"
                                         :class="paymentMethod === 'e-wallet' ? 'border-green-400 bg-green-50 shadow-md' : 'border-gray-100'">
                                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-orange-500 shadow-sm"><i class="fas fa-wallet"></i></div>
                                        <div class="flex-1"><p class="font-bold text-green-900 text-sm">E-Wallet</p></div>
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'e-wallet' ? 'border-green-400 bg-green-400 text-white' : 'border-gray-200'"><i class="fas fa-check text-[10px]"></i></div>
                                    </div>
                                </label>
                            </div>

                            <!-- Upload Bukti -->
                            <div x-show="paymentMethod !== 'cash'" class="pt-6 border-t-2 border-dashed border-green-50" x-transition>
                                <!-- Detail Rekening / E-Wallet -->
                                <div class="mb-6 p-4 bg-green-50/50 rounded-2xl border-2 border-green-100">
                                    <template x-if="paymentMethod === 'transfer'">
                                        <div class="space-y-3">
                                            <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest">Tujuan Transfer Bank:</p>
                                            <div class="flex items-center justify-between bg-white p-3 rounded-xl shadow-sm border border-green-50">
                                                <div>
                                                    <p class="text-xs font-bold text-green-900">{{ $bankName }}</p>
                                                    <p class="text-sm font-mono font-bold text-green-600" id="bank-acc">{{ $bankAccountNumber }}</p>
                                                    <p class="text-[9px] text-gray-400 font-medium uppercase">A.N. {{ $bankAccountName }}</p>
                                                </div>
                                                <button @click="copyToClipboard('{{ $bankAccountNumber }}')" class="text-green-500 hover:text-green-700 p-2">
                                                    <i class="far fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="paymentMethod === 'e-wallet'">
                                        <div class="space-y-3">
                                            <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest">Tujuan E-Wallet:</p>
                                            <div class="flex items-center justify-between bg-white p-3 rounded-xl shadow-sm border border-green-50">
                                                <div>
                                                    <p class="text-xs font-bold text-green-900">{{ $ewalletName }}</p>
                                                    <p class="text-sm font-mono font-bold text-green-600" id="ewallet-acc">{{ $ewalletNumber }}</p>
                                                    <p class="text-[9px] text-gray-400 font-medium uppercase">A.N. {{ $ewalletAccountName }}</p>
                                                </div>
                                                <button @click="copyToClipboard('{{ $ewalletNumber }}')" class="text-green-500 hover:text-green-700 p-2">
                                                    <i class="far fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <p class="text-xs font-bold text-green-900 mb-3">Upload Bukti Bayar</p>
                                <div class="relative group">
                                    <input type="file" id="dashboard_payment_proof" class="hidden" accept="image/*">
                                    <div id="dashboard-proof-actions" class="flex gap-2">
                                        <label for="dashboard_payment_proof" class="flex-1 py-8 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                            <i class="fas fa-cloud-upload-alt text-2xl text-green-300"></i>
                                            <span class="text-[10px] font-bold text-green-700 uppercase">Pilih Foto</span>
                                        </label>
                                        <button type="button" id="dashboard_camera_btn" class="w-20 py-8 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                            <i class="fas fa-camera text-2xl text-green-300"></i>
                                            <span class="text-[10px] font-bold text-green-700 uppercase">Kamera</span>
                                        </button>
                                    </div>
                                    <div id="dashboard-proof-preview-container" class="hidden mt-4">
                                        <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest mb-2">Preview Bukti Yang Dipilih</p>
                                        <div class="relative inline-block w-full">
                                            <img id="dashboard-proof-preview" src="#" class="block w-full max-w-[240px] rounded-2xl border-2 border-white shadow-md object-cover">
                                            <button type="button" onclick="resetProof()" class="absolute -top-3 -right-3 w-9 h-9 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg border-2 border-white" aria-label="Hapus foto bukti bayar">
                                                <i class="fas fa-times text-sm"></i>
                                            </button>
                                        </div>
                                        <p class="mt-3 text-[11px] text-gray-500">Kalau fotonya salah, tekan tanda X untuk hapus lalu pilih ulang.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Footer Sidebar (Total & Button) -->
                <div class="relative z-10 p-6 border-t-2 border-green-50 bg-green-50/30">
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-bold text-green-900">Total</span>
                        <span class="text-2xl font-bold text-green-700" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
                    </div>
                    
                    <template x-if="checkoutStep === 1">
                        <button type="button" @click.prevent="checkoutStep = 2" 
                                :disabled="cartCount === 0"
                                class="w-full py-4 bg-green-600 hover:bg-green-700 disabled:bg-gray-300 text-white font-bold rounded-2xl shadow-lg transition-all flex items-center justify-center gap-3">
                            Lanjut Pembayaran <i class="fas fa-arrow-right"></i>
                        </button>
                    </template>
                    
                    <template x-if="checkoutStep === 2">
                        <div class="flex gap-3">
                            <button type="button" @click.prevent="checkoutStep = 1" :disabled="isProcessing" class="w-14 h-14 rounded-2xl bg-white border-2 border-green-100 text-green-600 flex items-center justify-center shadow-sm"><i class="fas fa-arrow-left"></i></button>
                            <button id="dashboard_checkout_btn" type="button" onclick="processDashboardCheckout(event)" @click.prevent.stop="processDashboardCheckout($event)" 
                                    :disabled="isProcessing"
                                    class="relative z-10 pointer-events-auto flex-1 py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl shadow-lg transition-all flex items-center justify-center gap-3">
                                <span x-show="!isProcessing">Pesan Sekarang <i class="fas fa-check-circle"></i></span>
                                <span x-show="isProcessing"><i class="fas fa-spinner fa-spin mr-2"></i> Memproses...</span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed bottom-10 right-10 z-[100] flex flex-col gap-3"></div>
@endsection

@push('scripts')
    @if(in_array(Auth::user()->role, ['superadmin', 'pemilik']))
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
    <script>
        // Reveal animation on scroll
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            @if(in_array(Auth::user()->role, ['superadmin', 'pemilik']))
                const dailyDashboardChart = document.getElementById('dailyDashboardChart');
                if (dailyDashboardChart && typeof Chart !== 'undefined') {
                    new Chart(dailyDashboardChart, {
                        type: 'bar',
                        data: {
                            labels: @json($todayHourlyLabels),
                            datasets: [
                                {
                                    type: 'bar',
                                    label: 'Transaksi',
                                    data: @json($todayHourlyTransactionSeries),
                                    backgroundColor: 'rgba(76, 175, 80, 0.22)',
                                    borderColor: '#4caf50',
                                    borderWidth: 1.5,
                                    borderRadius: 10,
                                    yAxisID: 'y',
                                },
                                {
                                    type: 'line',
                                    label: 'Pemasukan',
                                    data: @json($todayHourlyRevenueSeries),
                                    borderColor: '#1b5e20',
                                    backgroundColor: 'rgba(27, 94, 32, 0.12)',
                                    tension: 0.35,
                                    fill: true,
                                    pointRadius: 3,
                                    pointHoverRadius: 5,
                                    yAxisID: 'y1',
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        color: '#285430',
                                        font: {
                                            weight: '700'
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label(context) {
                                            if (context.dataset.label === 'Pemasukan') {
                                                return `Pemasukan: Rp ${new Intl.NumberFormat('id-ID').format(context.parsed.y || 0)}`;
                                            }

                                            return `Transaksi: ${context.parsed.y || 0}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#56705d',
                                        maxRotation: 0,
                                        autoSkip: true,
                                        maxTicksLimit: 8
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    position: 'left',
                                    ticks: {
                                        stepSize: 1,
                                        color: '#4caf50'
                                    },
                                    grid: {
                                        color: 'rgba(123, 174, 127, 0.14)'
                                    }
                                },
                                y1: {
                                    beginAtZero: true,
                                    position: 'right',
                                    grid: {
                                        drawOnChartArea: false
                                    },
                                    ticks: {
                                        color: '#1b5e20',
                                        callback(value) {
                                            return `Rp ${new Intl.NumberFormat('id-ID', {
                                                notation: 'compact',
                                                compactDisplay: 'short'
                                            }).format(value)}`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            @endif

            initializeDashboardProofUploader();

            const dashboardCheckoutObserver = new MutationObserver(() => {
                initializeDashboardProofUploader();
                initializeDashboardCheckoutButton();
            });

            dashboardCheckoutObserver.observe(document.body, {
                childList: true,
                subtree: true
            });

            initializeDashboardCheckoutButton();
        });

        // Toast Function
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 px-6 py-4 rounded-2xl shadow-lg border-2 transform transition-all duration-500 translate-y-10 opacity-0 ${
                type === 'success' ? 'bg-white border-green-100 text-green-700' : 'bg-white border-red-100 text-red-700'
            }`;
            toast.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span class="font-bold text-sm">${message}</span>
            `;
            
            document.getElementById('toast-container').appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        async function addToCart(productId) {
            try {
                const response = await fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    showToast(data.success);
                    // Update Alpine.js state directly from response
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { cart: data.cart } }));
                } else {
                    showToast(data.error || 'Gagal menambahkan ke keranjang', 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('Terjadi kesalahan sistem', 'error');
            }
        }

        async function updateCartQty(id, quantity) {
            if (quantity < 1) return removeFromCart(id);
            try {
                const response = await fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ id, quantity })
                });
                const data = await response.json();
                if (response.ok) {
                    // Update Alpine.js state directly from response
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { cart: data.cart } }));
                    showToast(data.success);
                } else {
                    showToast(data.error || 'Gagal update', 'error');
                }
            } catch (error) { showToast('Gagal update', 'error'); }
        }

        async function removeFromCart(id) {
            if (!confirm('Hapus produk dari keranjang?')) return;
            try {
                const response = await fetch('/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                const data = await response.json();
                if (response.ok) {
                    // Update Alpine.js state directly from response
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { cart: data.cart } }));
                    showToast(data.success);
                }
            } catch (error) { showToast('Gagal hapus', 'error'); }
        }

        function initializeDashboardProofUploader() {
            const dashboardProofInput = document.getElementById('dashboard_payment_proof');
            if (!dashboardProofInput || dashboardProofInput.dataset.previewReady === 'true') return;

            dashboardProofInput.dataset.previewReady = 'true';

            dashboardProofInput.addEventListener('change', (event) => {
                const selectedFile = event.target.files[0];
                if (selectedFile) {
                    showDashboardProofPreview(selectedFile);
                }
            });

            if (typeof PhotoManager !== 'undefined') {
                PhotoManager.init('#dashboard_payment_proof', '#dashboard-proof-preview', {
                    ratio: 3/4,
                    cameraBtnSelector: '#dashboard_camera_btn',
                    onComplete: (blob) => {
                        if (blob) {
                            showDashboardProofPreview(blob);
                        }
                    }
                });
            }
        }

        function initializeDashboardCheckoutButton() {
            const checkoutButton = document.getElementById('dashboard_checkout_btn');
            if (!checkoutButton || checkoutButton.dataset.clickReady === 'true') return;

            checkoutButton.dataset.clickReady = 'true';
            checkoutButton.addEventListener('click', processDashboardCheckout);
        }

        function showDashboardProofPreview(file) {
            const preview = document.getElementById('dashboard-proof-preview');
            const container = document.getElementById('dashboard-proof-preview-container');

            if (!preview || !container || !file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                preview.src = event.target.result;
                container.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function resetProof() {
            document.getElementById('dashboard_payment_proof').value = "";
            document.getElementById('dashboard-proof-preview').src = "#";
            document.getElementById('dashboard-proof-preview-container').classList.add('hidden');
            document.getElementById('dashboard-proof-actions').classList.remove('hidden');
        }

        function getDashboardState() {
            const root = document.getElementById('dashboard-root');
            if (!root) return null;

            if (window.Alpine && typeof Alpine.$data === 'function') {
                try {
                    return Alpine.$data(root);
                } catch (error) {}
            }

            if (root._x_dataStack && root._x_dataStack[0]) {
                return root._x_dataStack[0];
            }

            if (root.__x && root.__x.$data) {
                return root.__x.$data;
            }

            return null;
        }

        async function processDashboardCheckout(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            const alpine = getDashboardState();
            if (!alpine) {
                showToast('State dashboard tidak ditemukan.', 'error');
                return;
            }
            const method = alpine.paymentMethod;
            const deliveryType = alpine.deliveryType;
            const address = alpine.address;
            const proofFile = document.getElementById('dashboard_payment_proof').files[0];

            // Validasi: Bukti bayar HANYA wajib jika transfer atau e-wallet
            if ((method === 'transfer' || method === 'e-wallet') && !proofFile) {
                return showToast('Wajib upload bukti bayar!', 'error');
            }

            // Validasi Alamat jika Antar
            if (deliveryType === 'delivery' && (!address || address.trim().length < 5)) {
                return showToast('Harap masukkan alamat pengantaran yang jelas!', 'error');
            }

            alpine.isProcessing = true;
            const formData = new FormData();
            formData.append('payment_method', method);
            formData.append('delivery_type', deliveryType);
            formData.append('address', address);
            if (proofFile) formData.append('payment_proof', proofFile);
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const response = await fetch('/checkout', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    redirect: 'follow'
                });
                const contentType = response.headers.get('content-type') || '';

                if (!contentType.includes('application/json')) {
                    throw new Error('Server tidak mengembalikan respons JSON.');
                }

                const data = await response.json();

                if (response.ok) {
                    showToast(data.success || 'Pesanan berhasil dibuat!');
                    
                    // Reset State Alpine secara instan
                    alpine.cart = {};
                    alpine.cartOpen = false;
                    alpine.checkoutStep = 1;
                    alpine.isProcessing = false;
                    alpine.paymentMethod = 'cash';
                    alpine.deliveryType = 'pickup';
                    alpine.address = '';
                    alpine.recentOrder = data.order || null;
                    resetProof();
                } else {
                    if (response.status === 401 || response.status === 419) {
                        showToast(data.message || 'Sesi login habis. Refresh dashboard lalu login lagi.', 'error');
                        alpine.isProcessing = false;
                        return;
                    }

                    // Tampilkan error spesifik jika ada
                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0][0];
                        showToast(firstError, 'error');
                    } else {
                        showToast(data.error || data.message || 'Gagal checkout', 'error');
                    }
                    alpine.isProcessing = false;
                }
            } catch (error) {
                showToast(error.message || 'Kesalahan sistem', 'error');
                alpine.isProcessing = false;
            }
        }

        async function buyNow(productId) {
            // Langsung tambah ke keranjang dan buka sidebar di step 2
            await addToCart(productId);
            const alpine = getDashboardState();
            if (!alpine) return;
            alpine.cartOpen = true;
            alpine.checkoutStep = 2;
        }
    </script>
@endpush
