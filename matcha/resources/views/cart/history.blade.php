@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    @php
        $activeOrders = $orders->filter(fn ($order) => in_array($order->status, ['pending', 'diproses'], true));
    @endphp

    <div class="page-header reveal">
        <h2 class="page-title">Riwayat <span>Pesanan</span></h2>
        <p class="page-subtitle">Pantau status matcha favoritmu di sini!</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-2 border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 reveal">
            <i class="fas fa-check-circle"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if($activeOrders->count() > 0)
        <div class="mb-8 reveal">
            <h3 class="font-display text-2xl font-bold text-green-900 mb-6 flex items-center gap-3">
                <i class="fas fa-truck-loading text-green-600"></i>
                Pesanan Berlangsung
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($activeOrders as $order)
                    <div class="card-cute p-5 border-green-100">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 shadow-sm">
                                <i class="fas fa-receipt text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-bold text-green-900 text-lg">#{{ $order->invoice_number }}</p>
                                        <p class="text-[11px] text-gray-400 font-bold uppercase">{{ $order->items->count() }} Produk • Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <span class="w-3 h-3 rounded-full {{ $order->status === 'pending' ? 'bg-orange-400' : 'bg-blue-400' }}"></span>
                                        <span class="text-xs font-black uppercase {{ $order->status === 'pending' ? 'text-orange-500' : 'text-blue-500' }}">
                                            {{ $order->status === 'pending' ? 'Menunggu' : 'Diproses' }}
                                        </span>
                                    </div>
                                </div>
                                <p class="mt-3 text-sm text-green-700 font-medium">
                                    {{ $order->status === 'pending' ? 'Pesananmu sudah masuk dan menunggu konfirmasi pemilik.' : 'Minumanmu sedang diproses oleh pemilik/tim toko.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="space-y-6">
        @forelse($orders as $order)
            <div class="card-cute p-6 reveal" style="animation-delay: {{ $loop->iteration * 0.1 }}s">
                @php
                    $statusColors = [
                        'pending' => 'bg-orange-50 text-orange-500 border-orange-100',
                        'diproses' => 'bg-blue-50 text-blue-500 border-blue-100',
                        'completed' => 'bg-green-50 text-green-600 border-green-100',
                        'cancelled' => 'bg-red-50 text-red-500 border-red-100',
                    ];
                    $statusLabels = [
                        'pending' => 'Menunggu Konfirmasi',
                        'diproses' => 'Sedang Dibuat',
                        'completed' => 'Pesanan Selesai',
                        'cancelled' => 'Pesanan Dibatalkan',
                    ];
                    $paymentLabels = [
                        'cash' => 'Tunai / Cash',
                        'transfer' => 'Transfer Bank',
                        'e-wallet' => 'E-Wallet',
                    ];
                    $deliveryLabels = [
                        'pickup' => 'Ambil Sendiri',
                        'delivery' => 'Diantar',
                    ];
                    $statusNotes = [
                        'pending' => 'Pesananmu sudah masuk. Tim kami akan segera konfirmasi dan mulai menyiapkan minuman.',
                        'diproses' => 'Minumanmu sedang diracik. Tunggu sebentar ya, pesanan lagi diproses.',
                        'completed' => 'Pesanan sudah selesai. Minuman siap diambil atau sudah dikirim.',
                        'cancelled' => 'Pesanan dibatalkan. Jika ini tidak sesuai, hubungi admin toko.',
                    ];
                    $progressSteps = ['pending', 'diproses', 'completed'];
                    $currentStepIndex = array_search($order->status, $progressSteps, true);
                @endphp

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-6 border-b-2 border-dashed border-green-100">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 text-2xl shadow-sm">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-green-900 text-lg">#{{ $order->invoice_number }}</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <!-- Status Badge -->
                        <span class="px-4 py-2 rounded-full border-2 {{ $statusColors[$order->status] }} text-xs font-bold uppercase tracking-wider">
                            <i class="fas fa-circle text-[8px] mr-2"></i>
                            {{ $statusLabels[$order->status] }}
                        </span>
                        
                        <!-- Payment Status -->
                        @if($order->payment_method === 'transfer' || $order->payment_method === 'e-wallet')
                            <span class="px-4 py-2 rounded-full border-2 {{ $order->payment_status === 'confirmed' ? 'bg-green-50 text-green-600 border-green-100' : 'bg-yellow-50 text-yellow-600 border-yellow-100' }} text-xs font-bold uppercase tracking-wider">
                                <i class="fas {{ $order->payment_status === 'confirmed' ? 'fa-check-circle' : 'fa-clock' }} mr-2"></i>
                                {{ $order->payment_status === 'confirmed' ? 'Pembayaran Diterima' : 'Menunggu Verifikasi' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mb-6 bg-green-50/30 rounded-3xl p-5 border-2 border-white shadow-inner">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Proses Minuman</h4>
                        <span class="text-[11px] font-bold text-green-700">{{ $statusLabels[$order->status] }}</span>
                    </div>

                    @if($order->status === 'cancelled')
                        <div class="rounded-2xl bg-red-50 border border-red-100 px-4 py-3 text-sm font-medium text-red-600">
                            {{ $statusNotes[$order->status] }}
                        </div>
                    @else
                        <div class="grid grid-cols-3 gap-3">
                            @foreach($progressSteps as $index => $step)
                                @php
                                    $isDone = $currentStepIndex !== false && $index <= $currentStepIndex;
                                    $isCurrent = $order->status === $step;
                                    $stepLabel = $statusLabels[$step];
                                @endphp
                                <div class="rounded-2xl border-2 px-4 py-4 text-center {{ $isDone ? 'border-green-200 bg-green-50' : 'border-gray-100 bg-white' }}">
                                    <div class="w-9 h-9 mx-auto mb-3 rounded-full flex items-center justify-center {{ $isDone ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                                        <i class="fas {{ $step === 'pending' ? 'fa-receipt' : ($step === 'diproses' ? 'fa-mug-hot' : 'fa-check') }}"></i>
                                    </div>
                                    <p class="text-[11px] font-black uppercase {{ $isCurrent ? 'text-green-700' : 'text-gray-500' }}">{{ $stepLabel }}</p>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-4 text-sm text-green-700 font-medium">{{ $statusNotes[$order->status] }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Produk yang dibeli -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Daftar Minuman</h4>
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-green-50 rounded-xl overflow-hidden flex-shrink-0 border-2 border-white shadow-sm">
                                    @if($item->product?->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-green-200 text-xl">
                                            <i class="fas fa-mug-hot"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold text-green-900 text-sm">{{ $item->product?->name ?? 'Menu tidak tersedia' }}</p>
                                    <p class="text-xs text-green-600 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Detail Harga -->
                    <div class="bg-green-50/30 rounded-3xl p-6 border-2 border-white shadow-inner">
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm text-gray-500 font-medium">
                                <span>Metode Bayar</span>
                                <span class="font-bold text-green-900 uppercase">{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500 font-medium">
                                <span>Pengambilan</span>
                                <span class="font-bold text-green-900 uppercase">{{ $deliveryLabels[$order->delivery_type] ?? 'Ambil Sendiri' }}</span>
                            </div>
                            @if($order->delivery_type === 'delivery' && $order->address)
                                <div class="rounded-2xl bg-white border border-green-100 px-4 py-3 text-sm text-green-700">
                                    <p class="text-[10px] font-black text-green-400 uppercase tracking-widest mb-1">Alamat Pengantaran</p>
                                    <p>{{ $order->address }}</p>
                                </div>
                            @endif
                            <div class="flex justify-between text-sm text-gray-500 font-medium">
                                <span>Subtotal</span>
                                <span class="font-bold text-green-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500 font-medium border-t border-green-100 pt-3">
                                <span class="font-bold text-green-900">Total Akhir</span>
                                <span class="text-xl font-bold text-green-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card-cute p-12 text-center reveal">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                    <i class="fas fa-receipt"></i>
                </div>
                <p class="text-green-600 font-bold mb-4">Kamu belum pernah pesan matcha nih...</p>
                <a href="{{ route('dashboard') }}" class="btn-matcha">
                    Ayo Pesan Sekarang!
                </a>
            </div>
        @endforelse
    </div>
@endsection
