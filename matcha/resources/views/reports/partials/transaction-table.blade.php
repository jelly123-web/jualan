<table class="report-table">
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
                <td class="font-semibold text-green-950">#{{ $transaction->invoice_number }}</td>
                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $transaction->user->name ?? $transaction->user->username ?? 'System' }}</td>
                <td>{{ ucfirst($transaction->payment_method ?? '-') }}</td>
                <td>{{ ucfirst($transaction->status) }}</td>
                <td class="font-semibold text-green-700">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-slate-400 italic py-10">Belum ada transaksi pada periode ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
