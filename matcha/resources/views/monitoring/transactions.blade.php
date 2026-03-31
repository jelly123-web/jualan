@extends('layouts.app')

@section('title', 'Monitoring Transaksi')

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

    .page-header { 
        margin-bottom: 28px; 
        opacity: 0; 
        transform: translateY(20px); 
        animation: fadeInUp 0.6s ease forwards; 
    } 

    .page-title { 
        font-size: 1.9rem; 
        font-weight: 700; 
        color: var(--fg-primary); 
        letter-spacing: -0.02em; 
        margin-bottom: 4px; 
    } 

    .page-title span { 
        color: var(--accent); 
    } 

    .page-subtitle { 
        font-size: 0.95rem; 
        color: var(--fg-muted); 
    } 

    .table-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
    }

    .table-header {
        padding: 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-icon {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.25);
    }

    .cute-table th {
        font-family: 'Quicksand', sans-serif;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: var(--fg-secondary);
        padding: 18px 24px;
        background: var(--bg-secondary);
    }

    .cute-table td {
        padding: 18px 24px;
        color: var(--fg-primary);
        border-bottom: 1px solid var(--border-light);
    }

    .cute-table tr:hover td {
        background: var(--bg-accent);
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .badge-completed { background: var(--accent-pale); color: var(--accent-dark); }
    .badge-pending { background: #FFF3E0; color: #E65100; }
    .badge-cancelled { background: #FFEBEE; color: #C62828; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h2 class="page-title">Monitoring <span>Transaksi</span></h2>
        <p class="page-subtitle">Daftar semua penjualan MatchaKu</p>
    </div>

    <div class="table-card">
        <div class="table-header">
            <div class="flex items-center gap-4">
                <div class="header-icon">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>
                <div>
                    <h3 class="font-bold text-green-900">Riwayat Transaksi</h3>
                    <p class="text-xs text-green-600">Total {{ count($transactions) }} transaksi ditemukan</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse cute-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td class="font-bold">#{{ $transaction->invoice_number }}</td>
                            <td class="text-sm opacity-70">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                            <td class="font-semibold">{{ $transaction->user->name ?? 'System' }}</td>
                            <td class="font-bold text-green-700">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-status badge-{{ $transaction->status }}">
                                    {{ $transaction->status === 'completed' ? 'Selesai' : $transaction->status }}
                                </span>
                            </td>
                            <td>
                                <button class="w-10 h-10 bg-white border-2 border-green-50 rounded-xl text-green-600 hover:bg-green-500 hover:text-white hover:border-green-500 transition-all shadow-sm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <p class="text-green-600 font-medium italic">Belum ada data transaksi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
