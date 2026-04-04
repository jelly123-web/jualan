@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dimasak' => 'Sedang Dimasak',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $statusClasses = [
            'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
            'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
            'dimasak' => 'bg-purple-50 text-purple-700 border-purple-200',
            'completed' => 'bg-green-50 text-green-700 border-green-200',
            'cancelled' => 'bg-red-50 text-red-700 border-red-200',
        ];

        $paymentLabels = [
            'cash' => 'Bayar Langsung',
            'transfer' => 'Transfer',
            'e-wallet' => 'E-Wallet',
        ];
    @endphp

    <div class="page-header reveal">
        <h2 class="page-title">Isi Riwayat <span>Pesanan</span></h2>
        <p class="page-subtitle">Semua transaksi pembelianmu tampil lengkap di sini.</p>
    </div>

    <div class="space-y-6">
        @forelse($orders as $order)
            @php
                $items = $order->items ?? collect();
                $totalQty = $items->sum('quantity');
                $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);
                $statusClass = $statusClasses[$order->status] ?? 'bg-gray-50 text-gray-700 border-gray-200';
            @endphp

            <div class="card-cute p-6 reveal buyer-order-card" data-order-id="{{ $order->id }}" style="animation-delay: {{ $loop->iteration * 0.08 }}s">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6 pb-5 border-b border-green-100">
                    <div>
                        <h3 class="font-display text-2xl font-bold text-green-900">Pesanan #{{ $order->invoice_number }}</h3>
                        <p class="text-sm text-green-700 mt-1">
                            {{ $items->count() }} produk • {{ $totalQty }} item
                        </p>
                    </div>

                    <span class="inline-flex items-center px-4 py-2 rounded-full border text-xs font-black uppercase tracking-wider {{ $statusClass }}" data-role="status-badge">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 space-y-5">
                        <div class="bg-white/80 rounded-3xl border border-green-100 p-5">
                            <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Detail Transaksi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">ID / Kode Pesanan</p>
                                    <p class="font-bold text-green-900">{{ $order->invoice_number }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">Tanggal & Waktu Pemesanan</p>
                                    <p class="font-bold text-green-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">Total Harga</p>
                                    <p class="font-bold text-green-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">Metode Pembayaran</p>
                                    <p class="font-bold text-green-900">{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">Status Pesanan</p>
                                    <p class="font-bold text-green-900" data-role="status-text">{{ $statusLabel }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[11px] mb-1">Status Pembayaran</p>
                                    <p class="font-bold text-green-900" data-role="payment-status-text">
                                        {{ in_array($order->status, ['diproses', 'dimasak', 'completed']) ? 'Sudah Dibayar' : ($order->payment_status === 'confirmed' ? 'Sudah Dibayar' : ($order->payment_status === 'rejected' ? 'Pembayaran Ditolak' : 'Belum / Menunggu Verifikasi')) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/80 rounded-3xl border border-green-100 p-5">
                            <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Daftar Produk Yang Dibeli</h4>

                            <div class="space-y-3">
                                @foreach($items as $item)
                                    <div class="flex items-start justify-between gap-4 rounded-2xl bg-green-50/60 border border-green-100 px-4 py-3">
                                        <div class="min-w-0">
                                            <p class="font-bold text-green-900">
                                                {{ $item->product?->name ?? 'Produk tidak tersedia' }}
                                            </p>
                                            <p class="text-sm text-green-700 mt-1">
                                                Qty: {{ $item->quantity }} • Harga: Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="text-xs font-black uppercase tracking-wider text-gray-400">Subtotal</p>
                                            <p class="font-bold text-green-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="bg-green-50/70 rounded-3xl border border-green-100 p-5">
                            <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Ringkasan Pembayaran</h4>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-500">Jumlah Produk</span>
                                    <span class="font-bold text-green-900">{{ $items->count() }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-500">Total Qty</span>
                                    <span class="font-bold text-green-900">{{ $totalQty }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-500">Metode Bayar</span>
                                    <span class="font-bold text-green-900">{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-green-200">
                                    <span class="font-bold text-green-900">Total Harga</span>
                                    <span class="text-lg font-black text-green-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/80 rounded-3xl border border-green-100 p-5">
                            <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Alamat / Catatan Pesanan</h4>

                            @if($order->delivery_type === 'delivery' && $order->address)
                                <div class="rounded-2xl bg-green-50/70 border border-green-100 p-4">
                                    <p class="text-[11px] font-black uppercase tracking-widest text-green-500 mb-2">Alamat Pengiriman</p>
                                    <p class="text-sm font-medium text-green-900 leading-6">{{ $order->address }}</p>
                                </div>
                            @else
                                <div class="rounded-2xl bg-gray-50 border border-gray-100 p-4 text-sm font-medium text-gray-500">
                                    Tidak ada alamat atau catatan khusus untuk pesanan ini.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card-cute p-12 text-center reveal">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                    <i class="fas fa-receipt"></i>
                </div>
                <p class="text-lg font-bold text-green-900 mb-2">Belum ada riwayat pesanan</p>
                <p class="text-green-700 mb-6">Pesanan yang sudah kamu buat akan tampil di halaman ini.</p>
                <a href="{{ route('dashboard') }}" class="btn-matcha">Mulai Belanja</a>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const statusClasses = {
            pending: 'bg-yellow-50 text-yellow-700 border-yellow-200',
            diproses: 'bg-blue-50 text-blue-700 border-blue-200',
            dimasak: 'bg-purple-50 text-purple-700 border-purple-200',
            completed: 'bg-green-50 text-green-700 border-green-200',
            cancelled: 'bg-red-50 text-red-700 border-red-200',
        };

        async function refreshBuyerOrderHistory() {
            try {
                const url = new URL('{{ route('buyer.orders.live') }}', window.location.origin);
                url.searchParams.set('_ts', Date.now().toString());

                const response = await fetch(url.toString(), {
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache',
                    }
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const orders = data.orders || [];

                orders.forEach((order) => {
                    const card = document.querySelector(`.buyer-order-card[data-order-id="${order.id}"]`);

                    if (!card) {
                        return;
                    }

                    const badge = card.querySelector('[data-role="status-badge"]');
                    const statusText = card.querySelector('[data-role="status-text"]');
                    const paymentStatusText = card.querySelector('[data-role="payment-status-text"]');

                    if (badge) {
                        badge.className = `inline-flex items-center px-4 py-2 rounded-full border text-xs font-black uppercase tracking-wider ${statusClasses[order.status] || 'bg-gray-50 text-gray-700 border-gray-200'}`;
                        badge.textContent = order.status_label;
                    }

                    if (statusText) {
                        statusText.textContent = order.status_label;
                    }

                    if (paymentStatusText) {
                        paymentStatusText.textContent = order.payment_status_label || 'Belum / Menunggu Verifikasi';
                    }
                });
            } catch (error) {
                // Silent fail: akan dicoba lagi pada polling berikutnya.
            }
        }

        refreshBuyerOrderHistory();
        setInterval(refreshBuyerOrderHistory, 1500);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                refreshBuyerOrderHistory();
            }
        });

        window.addEventListener('focus', () => {
            refreshBuyerOrderHistory();
        });
    });
</script>
@endpush
