<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>{{ $appName }} - @yield('title', 'Dashboard')</title> 
    
    <!-- Favicon -->
    <link rel="icon" href="{{ $appLogo ? asset('storage/' . $appLogo) : asset('logo.png') }}" type="image/png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"> 
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Quicksand:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"> 
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    
    <!-- Cropper.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <!-- Alpine.js (untuk slider & interaksi) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style> 
        :root { 
            --bg: #FEFEFE; 
            --bg-soft: #F8FDF8; 
            --fg: #2D3B2D; 
            --fg-muted: #6B7B6B; 
            --accent: #7BAE7F; 
            --accent-light: #A8D4AB; 
            --accent-pastel: #E5F4E6; 
            --card: #FFFFFF; 
            --border: #E8F0E8; 
            --matcha-dark: #5A8F5D; 
            --matcha-light: #C5E5C7; 
            --cream: #FDF8F0; 
            --shadow-soft: rgba(123, 174, 127, 0.12); 
        } 
 
        * { 
            font-family: 'Quicksand', sans-serif; 
        } 
 
        body { 
            background: var(--bg); 
            color: var(--fg); 
            min-height: 100vh; 
        } 
 
        .font-display { 
            font-family: 'Playfair Display', serif; 
        } 
 
        .pattern-bg { 
            background-image:  
                radial-gradient(circle at 20% 80%, var(--accent-pastel) 0%, transparent 50%), 
                radial-gradient(circle at 80% 20%, var(--cream) 0%, transparent 40%), 
                radial-gradient(circle at 50% 50%, rgba(168, 212, 171, 0.1) 0%, transparent 60%); 
        } 
 
        .sidebar { 
            background: linear-gradient(180deg, var(--accent-light) 0%, var(--accent-pastel) 100%); 
            border-right: 2px solid var(--border); 
            transition: all 0.3s ease;
        } 
 
        .nav-item { 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            border-radius: 16px; 
        } 
 
        .nav-item:hover { 
            background: rgba(255, 255, 255, 0.6); 
            transform: translateX(4px); 
        } 
 
        .nav-item.active { 
            background: white; 
            box-shadow: 0 4px 12px var(--shadow-soft); 
        } 

        .card-cute { 
            background: var(--card); 
            border-radius: 24px; 
            border: 2px solid var(--border); 
            box-shadow: 0 8px 32px var(--shadow-soft); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        } 

        .card-cute:hover { 
            transform: translateY(-8px) scale(1.01); 
            box-shadow: 0 16px 48px rgba(123, 174, 127, 0.2); 
        } 

        .page-header {
            margin-bottom: 32px;
            animation: slideIn 0.5s ease-out;
        }

        .page-header p {
            color: var(--matcha-dark);
            font-weight: 500;
        }

        .page-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--fg);
        }

        .btn-matcha { 
            background: linear-gradient(135deg, var(--accent) 0%, var(--matcha-dark) 100%); 
            color: white; 
            border-radius: 50px; 
            padding: 12px 28px; 
            font-weight: 600; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 16px rgba(123, 174, 127, 0.3); 
            display: inline-flex;
            align-items: center;
            gap: 8px;
        } 
    
        .btn-matcha:hover { 
            transform: scale(1.05); 
            box-shadow: 0 8px 24px rgba(123, 174, 127, 0.4); 
        } 

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reveal { 
            opacity: 0; 
            transform: translateY(20px); 
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); 
        } 
    
        .reveal.visible { 
            opacity: 1; 
            transform: translateY(0); 
        }

        /* --- CUTE MATCHA THEME COMPONENTS (Global) --- */
        :root {
            --m-cute: #b8e6b8;
            --m-medium: #95d295;
            --m-dark: #6fa66f;
            --m-peach: #ffdab9;
            --m-peach-dark: #ffb89e;
            --m-text: #555555;
            --m-text-light: #888888;
        }

        .cute-container {
            font-family: 'Quicksand', sans-serif !important;
        }

        .form-section-cute {
            background-color: white;
            border-radius: 30px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
            border: 2px solid var(--m-cute);
            position: relative;
            overflow: hidden;
        }

        .form-section-cute::before {
            content: "🍵";
            position: absolute;
            top: -15px;
            right: -15px;
            font-size: 5rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        .form-title-cute {
            color: var(--m-dark);
            margin-bottom: 2rem;
            font-size: 1.75rem;
            font-weight: 700;
            text-align: center;
            font-family: 'Quicksand', sans-serif;
        }

        .label-cute {
            display: block;
            margin-bottom: 0.6rem;
            color: var(--m-text);
            font-weight: 700;
            font-size: 0.9rem;
            font-family: 'Quicksand', sans-serif;
        }

        .input-cute, .select-cute {
            width: 100%;
            padding: 0.9rem 1.25rem;
            border: 2px solid #f0f0f0;
            border-radius: 18px;
            font-size: 0.95rem;
            font-family: 'Quicksand', sans-serif;
            transition: all 0.3s ease;
            background-color: #fcfdfc;
            outline: none;
        }

        .input-cute:focus, .select-cute:focus {
            border-color: var(--m-medium);
            box-shadow: 0 0 0 4px rgba(184, 230, 184, 0.3);
            transform: translateY(-2px);
            background-color: white;
        }

        .btn-primary-cute {
            background: linear-gradient(135deg, var(--m-medium) 0%, var(--m-dark) 100%);
            color: white;
            width: 100%;
            padding: 1rem;
            border-radius: 18px;
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Quicksand', sans-serif;
            box-shadow: 0 6px 20px rgba(111, 166, 111, 0.3);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary-cute:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(111, 166, 111, 0.4);
        }

        .list-section-cute {
            background-color: white;
            border-radius: 30px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
            border: 2px solid var(--m-cute);
        }

        .list-header-cute {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            color: var(--m-dark);
            font-size: 1.75rem;
            font-weight: 700;
            border-bottom: 3px dashed var(--m-cute);
            padding-bottom: 1rem;
            font-family: 'Quicksand', sans-serif;
        }

        .badge-cute {
            background-color: #f8fdf9;
            color: var(--m-text-light);
            padding: 0.4rem 1rem;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .item-card-cute {
            background-color: white;
            border: 2px solid #f5f5f5;
            border-radius: 22px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .item-card-cute:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
            transform: translateY(-5px);
            border-color: var(--m-cute);
        }

        .btn-icon-cute {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fcfdfc;
            border: 2px solid #f0f0f0;
            border-radius: 12px;
            color: var(--m-text-light);
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .btn-icon-cute:hover {
            background-color: var(--m-peach);
            border-color: var(--m-peach-dark);
            color: #d35400;
            transform: scale(1.1) rotate(5deg);
        }
        /* --- END CUTE MATCHA COMPONENTS --- */

        /* Form styling global */
        .form-group-cute {
            margin-bottom: 20px;
        }

        .label-cute {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--fg-muted);
            margin-bottom: 8px;
            margin-left: 4px;
        }

        .input-cute {
            width: 100%;
            padding: 14px 20px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-cute:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-pastel);
            background: var(--bg-soft);
        }

        .sidebar.closed {
            transform: translateX(-100%);
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(168, 212, 171, 0.2);
            border-radius: 10px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(123, 174, 127, 0.5);
            border-radius: 10px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--accent);
        }

        [x-cloak] { display: none !important; }
    </style> 
    @stack('styles')
</head> 
<body class="pattern-bg" x-data="{ sidebarOpen: false }"> 
 
    <div class="flex min-h-screen overflow-hidden"> 
        
        <!-- Sidebar Overlay (Backdrop) -->
        <div 
            x-show="sidebarOpen" 
            @click="sidebarOpen = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/30 backdrop-blur-sm z-40"
            x-cloak
        ></div>

        <!-- Sidebar (Off-canvas) --> 
        <aside 
            class="sidebar w-72 p-6 flex flex-col fixed inset-y-0 left-0 z-50 transform transition-transform duration-300 ease-in-out shadow-2xl overflow-y-auto"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            x-cloak
        > 
            <!-- Sidebar Header (Logo & Nama APK) -->
            <div class="flex items-center justify-between mb-10">
                <div class="flex items-center gap-3"> 
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-md flex-shrink-0 overflow-hidden"> 
                        @if($appLogo)
                            <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover">
                        @else
                            <img src="https://cdn-icons-png.flaticon.com/512/9133/9133190.png" alt="Logo" class="w-8 h-8 object-contain">
                        @endif
                    </div> 
                    <div> 
                        <h1 class="font-display text-xl font-bold text-white whitespace-nowrap">{{ $appName }}</h1> 
                    </div> 
                </div> 
                <button @click="sidebarOpen = false" class="text-white hover:bg-white/50 w-8 h-8 rounded-full flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
 
            <!-- Navigation --> 
            @php
                $currentUser = auth()->user();
                $canAccess = fn (string $permission) => $currentUser && \App\Support\AccessControl::allows($currentUser, $permission);
                $hasSystemAccess = $canAccess('users.manage')
                    || $canAccess('categories.manage')
                    || $canAccess('products.manage')
                    || $canAccess('orders.manage')
                    || $canAccess('payments.manage')
                    || $canAccess('stock.manage')
                    || $canAccess('reports.view')
                    || $canAccess('settings.manage')
                    || $canAccess('monitoring.transactions')
                    || $canAccess('monitoring.reports')
                    || $canAccess('monitoring.activity');
            @endphp
            <nav class="flex-1 space-y-4"> 
                @if($canAccess('dashboard.view'))
                <a href="{{ route('dashboard') }}" 
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-home text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Dashboard</span> 
                </a> 
                @endif

                @if($canAccess('buyer.orders'))
                <div class="pt-4 pb-2 px-4" x-show="sidebarOpen" x-transition>
                    <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest opacity-50">Menu Pembeli</p>
                </div>

                <a href="{{ route('buyer.orders') }}" 
                   class="nav-item {{ request()->routeIs('buyer.orders') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"> 
                    <i class="fas fa-history text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Riwayat Pesanan</span> 
                </a> 
                @endif

                @if($hasSystemAccess)
                <div class="pt-4 pb-2 px-4" x-show="sidebarOpen" x-transition>
                    <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest opacity-50">Kontrol Sistem</p>
                </div>
                
                @if($currentUser && $currentUser->role === 'superadmin')
                <a href="{{ route('table-access.index') }}" 
                   class="nav-item {{ request()->routeIs('table-access.*') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-table text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Table Access</span> 
                </a> 
                @endif

                @if($canAccess('users.manage'))
                <a href="{{ route('add-account.index') }}" 
                   class="nav-item {{ request()->routeIs('add-account.*') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-user-plus text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Kelola User</span> 
                </a> 
                @endif

                @if($canAccess('products.manage'))
                <a href="{{ route('products.index') }}" 
                   class="nav-item {{ request()->routeIs('products.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-utensils text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Kelola Menu</span> 
                </a> 
                @endif

                @if($canAccess('orders.manage'))
                <a href="{{ route('orders.index') }}" 
                   class="nav-item {{ request()->routeIs('orders.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-receipt text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Kelola Pesanan</span> 
                </a> 
                @endif

                @if($canAccess('payments.manage'))
                <a href="{{ route('payments.index') }}" 
                   class="nav-item {{ request()->routeIs('payments.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-money-check-alt text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Kelola Pembayaran</span> 
                </a> 
                @endif

                @if($canAccess('stock.manage'))
                <a href="{{ route('stock.index') }}" 
                   class="nav-item {{ request()->routeIs('stock.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-boxes text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Kelola Stok</span> 
                </a> 
                @endif

                @if($canAccess('reports.view'))
                <a href="{{ route('reports.index') }}" 
                   class="nav-item {{ request()->routeIs('reports.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-chart-pie text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Lihat Laporan</span> 
                </a> 
                @endif

                @if($canAccess('settings.manage'))
                <a href="{{ route('settings.index') }}" 
                   class="nav-item {{ request()->routeIs('settings.index') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-cog text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Pengaturan APK</span> 
                </a> 
                @endif

                @if($canAccess('monitoring.transactions') || $canAccess('monitoring.reports') || $canAccess('monitoring.activity'))
                <div class="pt-4 pb-2 px-4" x-show="sidebarOpen" x-transition>
                    <p class="text-[10px] font-bold text-green-700 uppercase tracking-widest opacity-50">Monitoring</p>
                </div>
                @endif

                @if($canAccess('monitoring.transactions'))
                <a href="{{ route('monitoring.transactions') }}" 
                   class="nav-item {{ request()->routeIs('monitoring.transactions') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Transaksi Penjualan</span> 
                </a> 
                @endif

                @if($canAccess('monitoring.reports'))
                <a href="{{ route('monitoring.reports') }}" 
                   class="nav-item {{ request()->routeIs('monitoring.reports') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-chart-line text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Laporan Keseluruhan</span> 
                </a> 
                @endif

                @if($canAccess('monitoring.activity'))
                <a href="{{ route('monitoring.activity') }}" 
                   class="nav-item {{ request()->routeIs('monitoring.activity') ? 'active' : '' }} flex items-center gap-4 px-4 py-3"
                   :class="!sidebarOpen && 'justify-center px-0'"> 
                    <i class="fas fa-user-shield text-xl"></i>
                    <span class="font-semibold whitespace-nowrap" x-show="sidebarOpen" x-transition>Aktivitas User</span> 
                </a> 
                @endif
                @endif
            </nav> 
 
            <!-- Logout -->
                <div class="mt-auto pt-6 border-t border-green-200">
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                    <button type="submit" 
                            class="nav-item flex items-center gap-4 px-4 py-3 w-full text-left text-red-500 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                        <span class="font-semibold">Keluar</span>
                    </button>
                </form>
            </div>
        </aside> 
 
        <!-- Main Content --> 
        <main class="flex-1 flex flex-col min-w-0 bg-white/50 backdrop-blur-sm transition-all duration-300"> 
            
            <!-- Navbar Atas -->
            <header class="h-20 bg-[#7BAE7F] backdrop-blur-md border-b border-green-200 px-6 flex items-center justify-between sticky top-0 z-40 shadow-sm">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="w-10 h-10 bg-white/30 rounded-xl flex items-center justify-center text-white hover:bg-white/40 transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                    <!-- Logo & Nama APK yang tersambung -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-md flex-shrink-0 overflow-hidden"> 
                            @if($appLogo)
                                <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover">
                            @else
                                <img src="https://cdn-icons-png.flaticon.com/512/9133/9133190.png" alt="Logo" class="w-7 h-7 object-contain">
                            @endif
                        </div> 
                        <h2 class="font-display text-xl font-bold text-white hidden sm:block">{{ $appName }}</h2>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Notifications -->
                    @if(auth()->check() && $canAccess('notifications.access'))
                    <div x-data="{ 
                        notifications: [], 
                        showNotif: false,
                        get unreadCount() { return this.notifications.length },
                        async fetchNotifs() {
                            const res = await fetch('{{ route('notifications.get') }}');
                            this.notifications = await res.json();
                        },
                        async markRead(id) {
                            await fetch(`/notifications/read/${id}`, {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            });
                            this.fetchNotifs();
                        }
                    }" x-init="fetchNotifs(); setInterval(() => fetchNotifs(), 10000)" class="relative">
                        <button @click="showNotif = !showNotif" class="w-10 h-10 bg-white/30 rounded-xl flex items-center justify-center text-white hover:bg-white/40 transition-all relative">
                            <i class="fas fa-bell"></i>
                            <template x-if="unreadCount > 0">
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white" x-text="unreadCount"></span>
                            </template>
                        </button>

                        <!-- Notif Dropdown -->
                        <div x-show="showNotif" @click.away="showNotif = false" class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-green-50 z-[110] overflow-hidden" x-cloak>
                            <div class="p-4 border-b border-green-50 bg-green-50/30">
                                <h4 class="font-bold text-green-900 text-sm">Notifikasi Baru</h4>
                            </div>
                            <div class="max-h-96 overflow-y-auto">
                                <template x-if="notifications.length === 0">
                                    <div class="p-8 text-center">
                                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Tidak ada notifikasi</p>
                                    </div>
                                </template>
                                <template x-for="notif in notifications" :key="notif.id">
                                    <div class="p-4 border-b border-green-50 hover:bg-green-50/30 transition-all cursor-pointer" @click="markRead(notif.id)">
                                        <div class="flex gap-3">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-green-600 flex-shrink-0">
                                                <i :class="notif.type === 'order' ? 'fas fa-shopping-bag' : 'fas fa-receipt'" class="text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-green-900" x-text="notif.title"></p>
                                                <p class="text-[10px] text-gray-500 leading-relaxed" x-text="notif.message"></p>
                                                <p class="text-[8px] text-gray-400 mt-1 font-bold uppercase" x-text="new Date(notif.created_at).toLocaleString('id-ID')"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] text-white/80 font-bold uppercase tracking-wider">{{ Auth::user()->role }}</p>
                        <p class="text-sm font-bold text-white">{{ Auth::user()->name ?? Auth::user()->username }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="group relative">
                        <div class="w-11 h-11 rounded-full p-0.5 bg-white/20 shadow-md group-hover:scale-105 transition-transform">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile" class="w-full h-full rounded-full object-cover">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? Auth::user()->username) }}&background=FFFFFF&color=7BAE7F" alt="Profile" class="w-full h-full rounded-full object-cover">
                            @endif
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full border-2 border-[#7BAE7F] flex items-center justify-center text-[10px] text-[#7BAE7F] shadow-sm">
                            <i class="fas fa-pen"></i>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-6 md:p-8 overflow-y-auto flex-1">
                @yield('content')
            </div>
        </main> 
    </div> 

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-10 right-10 z-[100] flex flex-col gap-4"></div>

    <!-- Global Photo Modals -->
    <div id="globalCropModal" class="fixed inset-0 bg-black/80 z-[2000] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[30px] overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-300">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-green-900 text-lg">Sesuaikan Foto</h3>
                <button type="button" onclick="PhotoManager.closeCrop()" class="text-green-700 hover:text-green-900 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="bg-gray-50 rounded-2xl overflow-hidden flex items-center justify-center mb-4" style="max-height: 400px; min-height: 300px;">
                    <img id="globalCropImage" src="" class="max-w-full">
                </div>
                
                <!-- Crop Ratio Controls -->
                <div class="flex items-center justify-center gap-2 p-2 bg-green-50/50 rounded-2xl border border-green-100">
                    <button type="button" onclick="PhotoManager.setRatio(1)" class="ratio-btn px-3 py-1.5 text-[10px] font-bold uppercase rounded-lg transition-all bg-white text-green-700 shadow-sm border border-green-100 hover:bg-green-600 hover:text-white active">1:1</button>
                    <button type="button" onclick="PhotoManager.setRatio(4/3)" class="ratio-btn px-3 py-1.5 text-[10px] font-bold uppercase rounded-lg transition-all bg-white text-green-700 shadow-sm border border-green-100 hover:bg-green-600 hover:text-white">4:3</button>
                    <button type="button" onclick="PhotoManager.setRatio(16/9)" class="ratio-btn px-3 py-1.5 text-[10px] font-bold uppercase rounded-lg transition-all bg-white text-green-700 shadow-sm border border-green-100 hover:bg-green-600 hover:text-white">16:9</button>
                    <button type="button" onclick="PhotoManager.setRatio(NaN)" class="ratio-btn px-3 py-1.5 text-[10px] font-bold uppercase rounded-lg transition-all bg-white text-green-700 shadow-sm border border-green-100 hover:bg-green-600 hover:text-white">Bebas</button>
                </div>
            </div>
            <div class="p-6 bg-gray-50 flex flex-wrap gap-3">
                <button type="button" onclick="PhotoManager.closeCrop()" class="flex-1 min-w-[120px] py-3.5 bg-white text-gray-500 font-bold rounded-2xl border-2 border-gray-100 hover:bg-gray-100 transition-all">Batal</button>
                <button type="button" onclick="PhotoManager.applyCrop()" class="flex-1 min-w-[120px] py-3.5 bg-green-100 text-green-700 font-bold rounded-2xl border-2 border-green-200 hover:bg-green-200 transition-all">Terapkan Potongan</button>
                <button type="button" onclick="PhotoManager.applyCrop(true)" class="w-full py-4 bg-green-600 text-white font-bold rounded-2xl shadow-lg shadow-green-100 hover:bg-green-700 transition-all flex items-center justify-center">
                    <i class="fas fa-save mr-2"></i> Simpan Ke Sistem
                </button>
            </div>
        </div>
    </div>

    <div id="globalCameraModal" class="fixed inset-0 bg-black/80 z-[2000] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[30px] overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-300">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-green-900 text-lg">Ambil Foto</h3>
                <button type="button" onclick="PhotoManager.closeCamera()" class="text-green-700 hover:text-green-900 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="bg-black rounded-2xl overflow-hidden aspect-square relative shadow-inner">
                    <video id="globalCameraVideo" autoplay playsinline class="w-full h-full object-cover"></video>
                    <canvas id="globalCameraCanvas" class="hidden"></canvas>
                </div>
            </div>
            <div class="p-6 bg-gray-50 flex gap-3">
                <button type="button" onclick="PhotoManager.closeCamera()" class="flex-1 py-3.5 bg-white text-gray-500 font-bold rounded-2xl border-2 border-gray-100 hover:bg-gray-100 transition-all">Tutup</button>
                <button type="button" onclick="PhotoManager.takePhoto()" class="flex-1 py-3.5 bg-green-600 text-white font-bold rounded-2xl shadow-lg shadow-green-100 hover:bg-green-700 transition-all">
                    <i class="fas fa-camera mr-2"></i>Ambil Foto
                </button>
            </div>
        </div>
    </div>

    <script> 
        document.addEventListener('DOMContentLoaded', () => {
            const revealElements = document.querySelectorAll('.reveal');

            if (!revealElements.length) {
                return;
            }

            if (!('IntersectionObserver' in window)) {
                revealElements.forEach((element) => element.classList.add('visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -24px 0px',
            });

            revealElements.forEach((element) => observer.observe(element));
        });

        // Photo Manager Global Object
        window.PhotoManager = {
            cropper: null,
            stream: null,
            currentInput: null,
            currentPreview: null,
            currentRatio: 1,
            currentFileName: "photo.jpg",
            currentFileType: "image/jpeg",
            onComplete: null,

            setOriginalSource(src, preview = this.currentPreview) {
                if (preview && src) {
                    preview.dataset.originalSrc = src;
                    delete preview.dataset.cropState;
                }
            },

            setCropState(data, preview = this.currentPreview) {
                if (preview && data) {
                    preview.dataset.cropState = JSON.stringify(data);
                }
            },

            getOriginalSource(preview = this.currentPreview) {
                if (!preview) return null;
                return preview.dataset.originalSrc || preview.getAttribute('src');
            },

            getCropState(preview = this.currentPreview) {
                if (!preview?.dataset.cropState) return null;

                try {
                    return JSON.parse(preview.dataset.cropState);
                } catch (error) {
                    console.warn('Invalid crop state:', error);
                    return null;
                }
            },

            openPreviewEditor(preview = this.currentPreview) {
                const source = this.getOriginalSource(preview);
                if (!source) return;

                this.currentPreview = preview;
                this.openCrop(source);
            },

            init(inputSelector, previewSelector, options = {}) {
                const input = document.querySelector(inputSelector);
                if (!input) return;

                const preview = document.querySelector(previewSelector);
                if (preview) {
                    preview.classList.add('cursor-pointer');
                    if (preview.getAttribute('src')) {
                        this.setOriginalSource(preview.getAttribute('src'), preview);
                    }

                    preview.addEventListener('click', () => {
                        this.currentInput = input;
                        this.currentPreview = preview;
                        this.currentRatio = options.ratio || 1;
                        this.onComplete = options.onComplete || null;
                        this.currentFileName = input.files[0]?.name || this.currentFileName;
                        this.currentFileType = input.files[0]?.type || this.currentFileType || 'image/jpeg';
                        this.openPreviewEditor(preview);
                    });
                }

                input.addEventListener('change', (e) => {
                    if (e.isProgrammatic) return; // Skip if triggered by PhotoManager itself
                    
                    const file = e.target.files[0];
                    if (file) {
                        this.currentInput = input;
                        this.currentPreview = document.querySelector(previewSelector);
                        this.currentRatio = options.ratio || 1;
                        this.currentFileName = file.name;
                        this.currentFileType = file.type;
                        this.onComplete = options.onComplete || null;

                        const reader = new FileReader();
                        reader.onload = (event) => {
                            this.setOriginalSource(event.target.result, this.currentPreview);
                            this.openCrop(event.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Add Camera Support if needed
                const cameraBtn = options.cameraBtnSelector ? document.querySelector(options.cameraBtnSelector) : null;
                if (cameraBtn) {
                    cameraBtn.onclick = () => {
                        this.currentInput = input;
                        this.currentPreview = document.querySelector(previewSelector);
                        this.currentRatio = options.ratio || 1;
                        this.onComplete = options.onComplete || null;
                        this.openCamera();
                    };
                }
            },

            openCrop(imageSrc) {
                const modal = document.getElementById('globalCropModal');
                const image = document.getElementById('globalCropImage');
                const cropState = this.getCropState();
                image.src = imageSrc;
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                if (this.cropper) this.cropper.destroy();
                this.cropper = new Cropper(image, {
                    aspectRatio: this.currentRatio,
                    viewMode: 2,
                    guides: true,
                    autoCropArea: 0.8,
                    movable: true,
                    zoomable: true,
                    ready: () => {
                        if (cropState) {
                            this.cropper.setData(cropState);
                        }
                    }
                });

                this.updateRatioButtons();
            },

            setRatio(ratio) {
                this.currentRatio = ratio;
                if (this.cropper) {
                    this.cropper.setAspectRatio(ratio);
                }
                this.updateRatioButtons();
            },

            updateRatioButtons() {
                const buttons = document.querySelectorAll('.ratio-btn');
                buttons.forEach(btn => {
                    btn.classList.remove('bg-green-600', 'text-white');
                    btn.classList.add('bg-white', 'text-green-700');
                    
                    const btnRatio = eval(btn.getAttribute('onclick').match(/\(([^)]+)\)/)[1]);
                    if ((isNaN(this.currentRatio) && isNaN(btnRatio)) || (this.currentRatio === btnRatio)) {
                        btn.classList.remove('bg-white', 'text-green-700');
                        btn.classList.add('bg-green-600', 'text-white');
                    }
                });
            },

            closeCrop() {
                const modal = document.getElementById('globalCropModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (this.cropper) {
                    this.cropper.destroy();
                    this.cropper = null;
                }
            },

            applyCrop(autoSubmit = false) {
                if (!this.cropper) return;

                const cropData = this.cropper.getData(true);
                this.setCropState(cropData);
                
                this.cropper.getCroppedCanvas({
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                }).toBlob((blob) => {
                    if(!blob) return;

                    const croppedFile = new File([blob], this.currentFileName, { type: this.currentFileType });
                    
                    const dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    
                    if (this.currentInput) {
                        this.currentInput.files = dt.files;
                    }

                    // Update Preview
                    if (this.currentPreview) {
                        this.currentPreview.src = URL.createObjectURL(blob);
                        // Make sure the parent container is visible if it was hidden
                        const container = this.currentPreview.closest('.hidden');
                        if (container) container.classList.remove('hidden');
                        
                        // Handle Alpine.js or other custom previews
                        this.currentPreview.dispatchEvent(new Event('change'));
                    }

                    // Trigger change event for Alpine.js/etc
                    if (this.currentInput) {
                        const changeEvent = new Event('change');
                        changeEvent.isProgrammatic = true;
                        this.currentInput.dispatchEvent(changeEvent);
                    }

                    if (this.onComplete) this.onComplete(blob);

                    this.closeCrop();

                    // Auto submit form if requested
                    if (autoSubmit) {
                        const form = this.currentInput ? this.currentInput.closest('form') : 
                                     (this.currentPreview ? this.currentPreview.closest('form') : null);
                        const isValidUploadForm = form && form.id !== 'logout-form' && !form.action.includes('/logout');

                        if (isValidUploadForm) {
                            showToast('Sedang menyimpan...', 'success');
                            
                            // Check if we should use AJAX for settings
                            if (window.location.pathname.includes('/settings')) {
                                const formData = new FormData(form);
                                fetch(form.action, {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        showToast('Berhasil disimpan!', 'success');
                                        // Update images if needed
                                        if (data.app_logo) {
                                            const logoImgs = document.querySelectorAll('img[src*="settings/"]');
                                            logoImgs.forEach(img => {
                                                if (img.src.includes('settings/')) img.src = `/storage/${data.app_logo}?v=${Date.now()}`;
                                            });
                                        }
                                    } else {
                                        showToast('Gagal menyimpan!', 'error');
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    showToast('Terjadi kesalahan!', 'error');
                                });
                            } else {
                                form.submit();
                            }
                        } else if (this.onComplete) {
                            showToast('Foto berhasil dipakai.', 'success');
                        }
                    }
                }, this.currentFileType);
            },

            async openCamera() {
                try {
                    this.stream = await navigator.mediaDevices.getUserMedia({ 
                        video: { 
                            facingMode: 'environment',
                            aspectRatio: this.currentRatio
                        } 
                    });
                    const video = document.getElementById('globalCameraVideo');
                    video.srcObject = this.stream;
                    
                    const modal = document.getElementById('globalCameraModal');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                } catch (err) {
                    alert("Gagal mengakses kamera: " + err.message);
                }
            },

            closeCamera() {
                const modal = document.getElementById('globalCameraModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (this.stream) {
                    this.stream.getTracks().forEach(track => track.stop());
                    this.stream = null;
                }
            },

            takePhoto() {
                const video = document.getElementById('globalCameraVideo');
                const canvas = document.getElementById('globalCameraCanvas');
                const context = canvas.getContext('2d');
                
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                const imageData = canvas.toDataURL('image/jpeg');
                this.currentFileType = 'image/jpeg';
                this.currentFileName = 'captured_photo.jpg';
                this.setOriginalSource(imageData);
                
                this.closeCamera();
                this.openCrop(imageData);
            }
        };

        function showToast(message, type = 'success') { 
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div'); 
            toast.className = `flex items-center gap-3 px-6 py-4 rounded-2xl shadow-lg border-2 transform transition-all duration-500 translate-y-10 opacity-0 ${ 
                type === 'success' ? 'bg-white border-green-100 text-green-700' : 'bg-white border-red-100 text-red-700' 
            }`; 
            toast.innerHTML = ` 
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> 
                <span class="font-bold text-sm">${message}</span> 
            `; 
             
            container.appendChild(toast);
             
            setTimeout(() => { 
                toast.classList.remove('translate-y-10', 'opacity-0'); 
            }, 100); 
     
            setTimeout(() => { 
                toast.classList.add('translate-y-10', 'opacity-0'); 
                setTimeout(() => toast.remove(), 500); 
            }, 3000); 
        } 
    </script>

    @stack('scripts')
</body> 
</html>
