@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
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

    <div class="space-y-6">
        @forelse($orders as $order)
            <div class="card-cute p-6 reveal" style="animation-delay: {{ $loop->iteration * 0.1 }}s">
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
                        @endphp
                        <span class="px-4 py-2 rounded-full border-2 {{ $statusColors[$order->status] }} text-xs font-bold uppercase tracking-wider">
                            <i class="fas fa-circle text-[8px] mr-2"></i>
                            {{ $statusLabels[$order->status] }}
                        </span>
                        
                        <!-- Payment Status -->
                        @if($order->payment_method === 'transfer' || $order->payment_method === 'e-wallet')
                            <span class="px-4 py-2 rounded-full border-2 {{ $order->payment_status === 'confirmed' ? 'bg-green-50 text-green-600 border-green-100' : 'bg-yellow-50 text-yellow-600 border-yellow-100' }} text-xs font-bold uppercase tracking-wider">
                                <i class="fas {{ $order->payment_status === 'confirmed' ? 'fa-check-circle' : 'fa-clock' }} mr-2"></i>
                                {{ $order->payment_status === 'confirmed' ? 'Lunas' : 'Menunggu Bayar' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Produk yang dibeli -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Daftar Minuman</h4>
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4 group">
                                <div class="w-12 h-12 bg-green-50 rounded-xl overflow-hidden flex-shrink-0 border-2 border-white shadow-sm">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-green-200 text-xl">
                                            <i class="fas fa-mug-hot"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold text-green-900 text-sm">{{ $item->product->name }}</p>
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
                                <span class="font-bold text-green-900 uppercase">{{ $order->payment_method }}</span>
                            </div>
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
