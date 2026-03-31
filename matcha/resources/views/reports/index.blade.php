@extends('layouts.app')

@section('title', 'Laporan Penjualan')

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

    .report-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        padding: 30px;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
    }

    .stat-box {
        padding: 20px;
        border-radius: 20px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-light);
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fg-muted);
        margin-bottom: 5px;
    }

    .stat-value {
        font-family: 'Quicksand', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent);
    }
</style>
@endpush

@section('content')
    <div class="page-header reveal">
        <h2 class="page-title">Laporan <span>Penjualan</span></h2>
        <p class="page-subtitle">Ringkasan pemasukan MatchaKu</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="report-card reveal" style="animation-delay: 0.1s">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shadow-sm">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h3 class="font-bold text-green-900">Penjualan Harian</h3>
            </div>
            <div class="stat-box">
                <p class="stat-label">Omzet Hari Ini</p>
                <p class="stat-value">Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="report-card reveal" style="animation-delay: 0.2s">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 shadow-sm">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="font-bold text-green-900">Penjualan Bulanan</h3>
            </div>
            <div class="stat-box">
                <p class="stat-label">Total Pemasukan Bulan Ini</p>
                <p class="stat-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="report-card reveal" style="animation-delay: 0.3s">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 shadow-sm">
                    <i class="fas fa-history"></i>
                </div>
                <h3 class="font-bold text-green-900">Transaksi Terakhir</h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-green-50">
                        <th class="py-4 px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Invoice</th>
                        <th class="py-4 px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Waktu</th>
                        <th class="py-4 px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total</th>
                        <th class="py-4 px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kasir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-green-50">
                    @forelse($recentTransactions as $trx)
                        <tr>
                            <td class="py-4 px-2 font-bold text-green-900 text-sm">#{{ $trx->invoice_number }}</td>
                            <td class="py-4 px-2 text-xs text-gray-500">{{ $trx->created_at->format('d/m/y H:i') }}</td>
                            <td class="py-4 px-2 font-bold text-green-700 text-sm">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="py-4 px-2 text-xs font-semibold text-gray-600">{{ $trx->user->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-400 italic text-sm">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
