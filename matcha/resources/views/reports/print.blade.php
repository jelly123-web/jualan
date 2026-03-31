<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportLabel }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 28px; }
        .header { display: flex; align-items: center; gap: 18px; margin-bottom: 24px; }
        .logo { width: 72px; height: 72px; border: 1px solid #d1d5db; border-radius: 14px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .logo img { width: 100%; height: 100%; object-fit: contain; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 20px 0 24px; }
        .card { border: 1px solid #d1fae5; border-radius: 14px; padding: 14px; background: #f0fdf4; }
        .card small { display: block; font-size: 11px; text-transform: uppercase; color: #6b7280; margin-bottom: 8px; }
        .card strong { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; font-size: 12px; text-align: left; }
        th { background: #f9fafb; text-transform: uppercase; font-size: 10px; letter-spacing: 0.08em; }
        .meta { color: #6b7280; font-size: 12px; }
        @media print { .actions { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="actions" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding:10px 14px;border:none;border-radius:10px;background:#166534;color:#fff;font-weight:bold;">Print Sekarang</button>
    </div>

    <div class="header">
        <div class="logo">
            @if($appLogo)
                <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo">
            @endif
        </div>
        <div>
            <h1 style="margin:0 0 6px;font-size:26px;">{{ $reportLabel }}</h1>
            <div class="meta">{{ $appName }} | Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</div>
        </div>
    </div>

    <div class="grid">
        <div class="card"><small>Total Pendapatan</small><strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div>
        <div class="card"><small>Total Transaksi</small><strong>{{ $summary['total_transactions'] }}</strong></div>
        <div class="card"><small>Rata-rata</small><strong>Rp {{ number_format($summary['average_transaction'], 0, ',', '.') }}</strong></div>
        <div class="card"><small>Selesai / Pending</small><strong>{{ $summary['completed_transactions'] }} / {{ $summary['pending_transactions'] }}</strong></div>
    </div>

    @include('reports.partials.transaction-table', ['transactions' => $transactions])

    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>
</html>
