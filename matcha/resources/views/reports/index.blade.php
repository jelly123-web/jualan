@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@push('styles')
<style>
    :root {
        --report-bg: #f7fbf8;
        --report-card: #ffffff;
        --report-border: #dceee2;
        --report-text: #1f3a2d;
        --report-muted: #6b8a79;
        --report-green: #3f8f63;
        --report-green-soft: #edf8f1;
        --report-blue: #3b82f6;
        --report-orange: #f59e0b;
        --report-red: #ef4444;
        --report-shadow: 0 18px 40px rgba(63, 143, 99, 0.08);
    }

    .report-shell {
        display: grid;
        gap: 24px;
    }

    .report-card {
        background: var(--report-card);
        border: 1px solid var(--report-border);
        border-radius: 24px;
        box-shadow: var(--report-shadow);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }

    .report-input, .report-select {
        width: 100%;
        border: 1px solid var(--report-border);
        border-radius: 16px;
        padding: 12px 14px;
        background: #fff;
    }

    .report-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 16px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .report-btn.primary { background: var(--report-green); color: #fff; }
    .report-btn.light { background: var(--report-green-soft); color: var(--report-green); border-color: var(--report-border); }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .report-summary,
    .report-data,
    .report-filters {
        display: block;
    }

    .print-header {
        display: none;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }

    .print-header-logo {
        width: 68px;
        height: 68px;
        border-radius: 16px;
        border: 1px solid var(--report-border);
        background: var(--report-green-soft);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .print-header-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .summary-card {
        padding: 22px;
        border-radius: 22px;
        border: 1px solid var(--report-border);
        background: linear-gradient(180deg, #fff, #f9fdfb);
    }

    .summary-label {
        font-size: 0.75rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--report-muted);
        margin-bottom: 8px;
        font-weight: 700;
    }

    .summary-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--report-text);
    }

    .chart-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    .mini-chart-grid {
        display: grid;
        gap: 24px;
    }

    .chart-selector {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .chart-toggle {
        border: 1px solid var(--report-border);
        background: #fff;
        color: var(--report-muted);
        border-radius: 999px;
        padding: 10px 16px;
        font-size: 0.9rem;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .chart-toggle.is-active {
        background: var(--report-green);
        border-color: var(--report-green);
        color: #fff;
        box-shadow: 0 12px 24px rgba(63, 143, 99, 0.18);
    }

    .chart-stage {
        min-height: 360px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf4ef;
        text-align: left;
        white-space: nowrap;
    }

    .report-table th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--report-muted);
    }

    .brand-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .brand-logo {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: var(--report-green-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--report-border);
    }

    .brand-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }

        .report-print-area,
        .report-print-area * {
            visibility: visible !important;
        }

        .report-print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20px;
            background: #fff;
        }

        .report-no-print,
        .report-no-print * {
            display: none !important;
        }

        .report-card {
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
        }

        .report-screen-header {
            display: none !important;
        }

        .print-header {
            display: flex !important;
        }

        .report-filters,
        .report-summary,
        .report-charts {
            display: none !important;
        }

        .report-data {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-wrap {
            overflow: visible !important;
        }

        .chart-grid,
        .summary-grid {
            gap: 12px;
        }

        canvas {
            max-height: 260px !important;
        }
    }

    @media (max-width: 1024px) {
        .chart-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="report-shell report-print-area">
        <div class="print-header">
            <div class="print-header-logo">
                @if($appLogo)
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo">
                @else
                    <i class="fas fa-chart-column text-green-700 text-xl"></i>
                @endif
            </div>
            <div>
                <h2 class="text-2xl font-bold text-green-950">{{ $reportLabel }}</h2>
                <p class="text-sm text-slate-500">{{ $appName }} | Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
            </div>
        </div>

        <div class="report-card p-6 md:p-8 report-screen-header">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="brand-wrap">
                    <div class="brand-logo">
                        @if($appLogo)
                            <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo">
                        @else
                            <i class="fas fa-chart-column text-green-700 text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-green-600 font-bold mb-1">Laporan Transaksi</p>
                        <h2 class="text-2xl md:text-3xl font-bold text-green-950">{{ $reportLabel }}</h2>
                        <p class="text-sm text-slate-500 mt-1">Diagram batang, garis, lingkaran, data transaksi, print, Excel, dan PDF.</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 report-no-print">
                    <button type="button" onclick="window.print()" class="report-btn light">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <a href="{{ route('reports.export.excel', $filters) }}" class="report-btn light">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                    <a href="{{ route('reports.export.pdf', $filters) }}" class="report-btn primary">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>

        <div class="report-card p-6 md:p-8 report-filters">
            <form method="GET" action="{{ route('reports.index') }}" class="space-y-5">
                <div class="filter-grid">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Laporan</label>
                        <select name="period_type" id="period_type" class="report-select">
                            <option value="monthly" {{ $filters['period_type'] === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                            <option value="yearly" {{ $filters['period_type'] === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                    </div>
                    <div id="month_filter">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Bulan</label>
                        <input type="month" name="month" value="{{ $filters['month'] }}" class="report-input">
                    </div>
                    <div id="year_filter">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Tahun</label>
                        <input type="number" name="year" value="{{ $filters['year'] }}" min="2000" max="2100" class="report-input">
                    </div>
                </div>
                <button type="submit" class="report-btn primary">
                    <i class="fas fa-filter"></i> Tampilkan Laporan
                </button>
            </form>
        </div>

        <div class="summary-grid report-summary">
            <div class="summary-card">
                <p class="summary-label">Total Pendapatan</p>
                <h3 class="summary-value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</h3>
            </div>
            <div class="summary-card">
                <p class="summary-label">Total Transaksi</p>
                <h3 class="summary-value">{{ number_format($summary['total_transactions'], 0, ',', '.') }}</h3>
            </div>
            <div class="summary-card">
                <p class="summary-label">Rata-rata Transaksi</p>
                <h3 class="summary-value">Rp {{ number_format($summary['average_transaction'], 0, ',', '.') }}</h3>
            </div>
            <div class="summary-card">
                <p class="summary-label">Status Selesai / Pending</p>
                <h3 class="summary-value">{{ $summary['completed_transactions'] }} / {{ $summary['pending_transactions'] }}</h3>
            </div>
        </div>

        <div class="chart-grid report-charts">
            <div class="mini-chart-grid">
                <div class="report-card p-6">
                    <div class="flex flex-col gap-4 mb-5 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h3 id="activeChartTitle" class="text-lg font-bold text-green-950">{{ $chartData['trend_title'] }}</h3>
                            <p id="activeChartDescription" class="text-sm text-slate-500">{{ $reportLabel }}</p>
                        </div>
                        <div class="chart-selector report-no-print">
                            <button type="button" class="chart-toggle is-active" data-chart-view="bar">Diagram Batang</button>
                            <button type="button" class="chart-toggle" data-chart-view="line">Diagram Garis</button>
                            <button type="button" class="chart-toggle" data-chart-view="status">Status Transaksi</button>
                            <button type="button" class="chart-toggle" data-chart-view="category">Kategori Produk</button>
                        </div>
                    </div>
                    <div class="chart-stage">
                        <canvas id="reportChart" height="140"></canvas>
                    </div>
                </div>
            </div>

            <div class="mini-chart-grid">
                <div class="report-card p-6">
                    <h3 class="text-lg font-bold text-green-950 mb-4">Produk Terlaris</h3>
                    <div class="space-y-4">
                        @forelse($topProducts as $product)
                            <div class="flex items-center justify-between rounded-2xl border border-green-100 bg-green-50/60 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-green-950">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500">Jumlah terjual</p>
                                </div>
                                <span class="text-lg font-bold text-green-700">{{ $product->total_qty }}</span>
                            </div>
                        @empty
                            <p class="text-sm italic text-slate-400">Belum ada data produk untuk periode ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="report-card p-6 md:p-8 report-data">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-5">
                <div>
                    <h3 class="text-xl font-bold text-green-950">Data Transaksi</h3>
                    <p class="text-sm text-slate-500">Periode {{ $startDate->format('d M Y') }} sampai {{ $endDate->format('d M Y') }}</p>
                </div>
                <span class="px-4 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-semibold">{{ $transactions->count() }} transaksi</span>
            </div>

            <div class="table-wrap">
                @include('reports.partials.transaction-table', ['transactions' => $transactions])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const periodType = document.getElementById('period_type');
        const monthFilter = document.getElementById('month_filter');
        const yearFilter = document.getElementById('year_filter');

        function syncFilters() {
            const monthly = periodType.value === 'monthly';
            monthFilter.style.display = monthly ? 'block' : 'none';
            yearFilter.style.display = 'block';
        }

        periodType.addEventListener('change', syncFilters);
        syncFilters();

        const labels = {!! json_encode($chartData['trend_labels']) !!};
        const values = {!! json_encode($chartData['trend_values']) !!};
        const statusLabels = {!! json_encode($chartData['status_labels']) !!};
        const statusValues = {!! json_encode($chartData['status_values']) !!};
        const categoryLabels = {!! json_encode($chartData['category_labels']) !!};
        const categoryValues = {!! json_encode($chartData['category_values']) !!};
        const chartToggles = document.querySelectorAll('[data-chart-view]');
        const activeChartTitle = document.getElementById('activeChartTitle');
        const activeChartDescription = document.getElementById('activeChartDescription');
        const reportChartCanvas = document.getElementById('reportChart');

        const currencyTick = value => 'Rp ' + Number(value).toLocaleString('id-ID');
        let reportChartInstance = null;

        const chartConfigs = {
            bar: {
                title: @json($chartData['trend_title']),
                description: @json($reportLabel),
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: values,
                        backgroundColor: 'rgba(63, 143, 99, 0.72)',
                        borderRadius: 10,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: currencyTick }
                        }
                    }
                }
            },
            line: {
                title: @json($chartData['trend_title']),
                description: 'Versi garis untuk membaca tren dengan cepat.',
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: values,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#3b82f6'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: currencyTick }
                        }
                    }
                }
            },
            status: {
                title: 'Status Transaksi',
                description: 'Distribusi status pada periode terpilih.',
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: ['#f59e0b', '#3b82f6', '#3f8f63', '#ef4444'],
                        borderColor: '#ffffff',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '62%'
                }
            },
            category: {
                title: 'Kategori Produk Terjual',
                description: 'Perbandingan jumlah produk terjual per kategori.',
                type: 'pie',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryValues,
                        backgroundColor: ['#3f8f63', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6'],
                        borderColor: '#ffffff',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            }
        };

        function renderChart(view) {
            const config = chartConfigs[view];

            if (!config || !reportChartCanvas || typeof Chart === 'undefined') {
                return;
            }

            if (reportChartInstance) {
                reportChartInstance.destroy();
            }

            activeChartTitle.textContent = config.title;
            activeChartDescription.textContent = config.description;

            reportChartInstance = new Chart(reportChartCanvas, {
                type: config.type,
                data: config.data,
                options: config.options
            });

            chartToggles.forEach(button => {
                button.classList.toggle('is-active', button.dataset.chartView === view);
            });
        }

        chartToggles.forEach(button => {
            button.addEventListener('click', function () {
                renderChart(this.dataset.chartView);
            });
        });

        renderChart('bar');
    });
</script>
@endpush
