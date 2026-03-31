<table>
    <thead>
        <tr>
            <th colspan="6">{{ $appName }}</th>
        </tr>
        <tr>
            <th colspan="6">{{ $reportLabel }}</th>
        </tr>
        <tr>
            <th colspan="6">Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</th>
        </tr>
        <tr></tr>
        <tr>
            <th>Total Pendapatan</th>
            <th>Total Transaksi</th>
            <th>Rata-rata</th>
            <th>Transaksi Selesai</th>
            <th>Transaksi Pending</th>
            <th></th>
        </tr>
        <tr>
            <td>{{ $summary['total_revenue'] }}</td>
            <td>{{ $summary['total_transactions'] }}</td>
            <td>{{ $summary['average_transaction'] }}</td>
            <td>{{ $summary['completed_transactions'] }}</td>
            <td>{{ $summary['pending_transactions'] }}</td>
            <td></td>
        </tr>
        <tr></tr>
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
        @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->invoice_number }}</td>
                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $transaction->user->name ?? $transaction->user->username ?? 'System' }}</td>
                <td>{{ ucfirst($transaction->payment_method ?? '-') }}</td>
                <td>{{ ucfirst($transaction->status) }}</td>
                <td>{{ $transaction->total_amount }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
