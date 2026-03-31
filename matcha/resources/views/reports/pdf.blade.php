<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportLabel }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        .header { width: 100%; margin-bottom: 18px; }
        .header td { vertical-align: middle; }
        .logo-box { width: 72px; height: 72px; border: 1px solid #d1d5db; border-radius: 12px; text-align: center; }
        .logo-box img { width: 64px; height: 64px; object-fit: contain; margin-top: 4px; }
        .title { font-size: 22px; font-weight: bold; margin-bottom: 4px; }
        .meta { color: #6b7280; font-size: 11px; }
        .stats { width: 100%; border-spacing: 8px; margin: 8px 0 18px; }
        .stats td { background: #f0fdf4; border: 1px solid #d1fae5; border-radius: 10px; padding: 12px; }
        .stats small { display: block; font-size: 10px; color: #6b7280; margin-bottom: 6px; text-transform: uppercase; }
        .stats strong { font-size: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f9fafb; font-size: 10px; text-transform: uppercase; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width: 90px;">
                <div class="logo-box">
                    @if($logoPath)
                        <img src="{{ $logoPath }}" alt="Logo">
                    @endif
                </div>
            </td>
            <td>
                <div class="title">{{ $reportLabel }}</div>
                <div class="meta">{{ $appName }} | Dicetak {{ now()->format('d/m/Y H:i') }}</div>
                <div class="meta">Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="stats">
        <tr>
            <td><small>Total Pendapatan</small><strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></td>
            <td><small>Total Transaksi</small><strong>{{ $summary['total_transactions'] }}</strong></td>
            <td><small>Rata-rata</small><strong>Rp {{ number_format($summary['average_transaction'], 0, ',', '.') }}</strong></td>
            <td><small>Selesai / Pending</small><strong>{{ $summary['completed_transactions'] }} / {{ $summary['pending_transactions'] }}</strong></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>#{{ $transaction->invoice_number }}</td>
                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->user->name ?? $transaction->user->username ?? 'System' }}</td>
                    <td>{{ ucfirst($transaction->payment_method ?? '-') }}</td>
                    <td>{{ ucfirst($transaction->status) }}</td>
                    <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#9ca3af;">Belum ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
