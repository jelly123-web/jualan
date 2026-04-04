@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@push('styles')
<style>
    :root {
        --bg-primary: #fefefe;
        --bg-secondary: #f5fbf6;
        --bg-card: #ffffff;
        --bg-accent: #e8f5e9;
        --fg-primary: #1a3a2a;
        --fg-secondary: #4a6b5a;
        --fg-muted: #8baa98;
        --accent: #4CAF50;
        --accent-light: #81C784;
        --accent-pale: #C8E6C9;
        --accent-soft: #E8F5E9;
        --accent-dark: #388E3C;
        --border: #d8ebe0;
        --border-light: #eef5f0;
        --shadow-sm: 0 2px 12px rgba(76, 175, 80, 0.08);
        --shadow-md: 0 6px 24px rgba(76, 175, 80, 0.12);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .order-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border);
    }

    .order-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-pending { background: #FFF3E0; color: #E65100; }
    .status-diproses { background: #E3F2FD; color: #1565C0; }
    .status-dimasak { background: #F3E5F5; color: #7B1FA2; }
    .status-completed { background: #E8F5E9; color: #2E7D32; }
    .status-cancelled { background: #FFEBEE; color: #C62828; }

    .item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
    }

    .item-img {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-cover;
        background: var(--bg-secondary);
    }
</style>
@endpush

@section('content')
    <div class="cute-container">
        <div class="page-header reveal">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Manajemen Transaksi</p>
            <h2 class="font-display text-3xl font-bold text-green-900">Kelola Pesanan</h2>
        </div>

        <div class="grid grid-cols-1 gap-8">
            @forelse($orders as $order)
                <div class="item-card-cute !flex-col !items-stretch reveal">
                    <div class="flex items-center justify-between mb-6 border-b border-green-50 pb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 shadow-sm border border-green-100">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-900 text-lg leading-tight">#{{ $order->invoice_number }}</h3>
                                <p class="text-[10px] text-green-600 font-bold uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="status-badge status-{{ $order->status }} px-4 py-2 rounded-full text-[10px] font-black uppercase">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Customer Info -->
                        <div class="md:col-span-4 space-y-4">
                            <div class="p-4 bg-green-50/30 rounded-2xl border border-green-50">
                                <p class="text-[10px] font-black text-green-300 uppercase mb-3">Pelanggan</p>
                                <h4 class="font-bold text-green-900">{{ $order->user->name ?? 'Pelanggan' }}</h4>
                                <p class="text-xs text-green-600">@<span>{{ $order->user->username ?? 'user' }}</span></p>
                            </div>
                            <div class="p-4 bg-orange-50/30 rounded-2xl border border-orange-50">
                                <p class="text-[10px] font-black text-orange-300 uppercase mb-3">Total Pembayaran</p>
                                <h4 class="font-black text-orange-600 text-xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h4>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="md:col-span-5">
                            <p class="text-[10px] font-black text-green-300 uppercase mb-4">Item Pesanan</p>
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-50 shadow-sm">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-green-50 flex-shrink-0">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-green-200">
                                                    <i class="fas fa-mug-hot text-xs"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-green-900 leading-tight">{{ $item->product->name }}</p>
                                            <p class="text-[10px] text-green-500 font-bold uppercase">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="md:col-span-3 flex flex-col justify-center gap-3">
                            <p class="text-[10px] font-black text-green-300 uppercase mb-1 text-center">Update Status</p>
                            <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="grid grid-cols-2 gap-2">
                                @csrf
                                <button type="submit" name="status" value="diproses" class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'diproses' ? 'bg-blue-500 text-white shadow-md' : 'bg-white text-blue-500 border border-blue-50 hover:bg-blue-50' }}">PROSES</button>
                                <button type="submit" name="status" value="dimasak" class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'dimasak' ? 'bg-purple-500 text-white shadow-md' : 'bg-white text-purple-500 border border-purple-50 hover:bg-purple-50' }}">MASAK</button>
                                <button type="submit" name="status" value="completed" class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'completed' ? 'bg-green-600 text-white shadow-md' : 'bg-white text-green-600 border border-green-50 hover:bg-green-50' }}">SELESAI</button>
                                <button type="submit" name="status" value="pending" class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'pending' ? 'bg-yellow-500 text-white shadow-md' : 'bg-white text-yellow-500 border border-yellow-50 hover:bg-yellow-50' }}">PENDING</button>
                                <button type="submit" name="status" value="cancelled" class="p-2.5 rounded-xl text-[20px] col-span-2 font-black uppercase transition-all {{ $order->status === 'cancelled' ? 'bg-red-500 text-white shadow-md' : 'bg-white text-red-500 border border-red-50 hover:bg-red-50' }}">BATAL</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="list-section-cute p-20 text-center">
                    <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center text-green-200 mx-auto mb-6 text-4xl shadow-inner">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="font-bold text-green-900 text-xl">Belum ada pesanan</h3>
                    <p class="text-green-500 font-medium">Pesanan dari pelanggan akan muncul di sini</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
</script>
@endpush
