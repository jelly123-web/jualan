@extends('layouts.app')

@section('title', 'Laporan Keseluruhan')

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
        --danger: #EF5350;
        --warning: #FFA726;
        --info: #42A5F5;
        --shadow-sm: 0 2px 12px rgba(76, 175, 80, 0.08);
        --shadow-md: 0 6px 24px rgba(76, 175, 80, 0.12);
        --shadow-lg: 0 12px 40px rgba(76, 175, 80, 0.15);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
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

    .stat-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 22px;
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 18px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        animation: fadeInUp 0.5s ease forwards;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--border);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, var(--accent-soft) 0%, var(--accent-pale) 100%);
        color: var(--accent);
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
        color: var(--warning);
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
        color: var(--info);
    }

    .stat-icon.red {
        background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
        color: var(--danger);
    }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--fg-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }

    .stat-value {
        font-family: 'Quicksand', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--fg-primary);
    }

    .video-card, .category-card, .chart-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease forwards;
    }

    .video-header, .card-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .video-title-icon, .card-icon {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.25);
    }

    .live-badge {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: linear-gradient(135deg, var(--danger) 0%, #E53935 100%);
        color: white;
        font-size: 0.7rem;
        font-weight: 700;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .live-dot {
        width: 8px;
        height: 8px;
        background: white;
        border-radius: 50%;
        animation: pulse 1.5s ease-in-out infinite;
    }

    .category-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        background: var(--bg-secondary);
        border-radius: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .category-item:hover {
        background: var(--accent-soft);
        transform: translateX(4px);
    }

    .category-progress {
        height: 8px;
        background: rgba(76, 175, 80, 0.15);
        border-radius: 10px;
        overflow: hidden;
    }

    .category-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--accent) 0%, var(--accent-light) 100%);
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h2 class="page-title"><span>Laporan Keseluruhan</span></h2>
        <p class="page-subtitle">Ringkasan performa MatchaKu hari ini</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Cards -->
        <div class="stat-card" style="animation-delay: 0.1s;">
            <div class="stat-icon green">
                <i class="fas fa-wallet fa-lg"></i>
            </div>
            <div class="stat-content">
                <p class="stat-label">Total Pendapatan</p>
                <h3 class="stat-value"><span class="currency">Rp</span>{{ number_format($reportData['total_sales'], 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card" style="animation-delay: 0.15s;">
            <div class="stat-icon orange">
                <i class="fas fa-receipt fa-lg"></i>
            </div>
            <div class="stat-content">
                <p class="stat-label">Total Pesanan</p>
                <h3 class="stat-value">{{ number_format($reportData['total_orders'], 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card" style="animation-delay: 0.2s;">
            <div class="stat-icon blue">
                <i class="fas fa-star fa-lg"></i>
            </div>
            <div class="stat-content">
                <p class="stat-label">Produk Terlaris</p>
                <h3 class="stat-value" style="font-size: 1.1rem;">{{ $reportData['popular_products'][0]->name ?? 'N/A' }}</h3>
            </div>
        </div>

        <div class="stat-card" style="animation-delay: 0.25s;">
            <div class="stat-icon red">
                <i class="fas fa-users fa-lg"></i>
            </div>
            <div class="stat-content">
                <p class="stat-label">Pelanggan Baru</p>
                <h3 class="stat-value">0</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart Section -->
        <div class="lg:col-span-2 space-y-8">
            <div class="video-card">
                <div class="video-header">
                    <div class="video-title">
                        <div class="video-title-icon">
                            <i class="fas fa-chart-bar text-white"></i>
                        </div>
                        <h2 class="font-bold">Statistik Penjualan Bulanan ({{ date('Y') }})</h2>
                    </div>
                </div>
                <div class="p-6">
                    <canvas id="monthlyChart" style="max-height: 350px;"></canvas>
                </div>
            </div>

            <div class="video-card">
                <div class="video-header">
                    <div class="video-title">
                        <div class="video-title-icon">
                            <i class="fas fa-chart-pie text-white"></i>
                        </div>
                        <h2 class="font-bold">Proporsi Penjualan per Kategori</h2>
                    </div>
                </div>
                <div class="p-6 flex justify-center">
                    <div style="max-width: 300px; width: 100%;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Laporan -->
        <div class="space-y-6">
            <div class="category-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-crown text-white"></i>
                    </div>
                    <h2 class="card-title">Top 5 Produk</h2>
                </div>
                <div class="p-6 space-y-4">
                    @forelse($reportData['popular_products'] as $product)
                        <div class="category-item">
                            <div class="category-image">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover rounded-xl">
                                @else
                                    <i class="fas fa-leaf text-green-500"></i>
                                @endif
                            </div>
                            <div class="category-info">
                                <p class="category-name">{{ $product->name }}</p>
                                <div class="category-progress">
                                    <div class="category-progress-bar" style="width: {{ $product->transaction_items_count > 0 ? '70%' : '0%' }}"></div>
                                </div>
                            </div>
                            <div class="category-percent">{{ $product->transaction_items_count }}</div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 italic text-sm">Belum ada data produk</p>
                    @endforelse
                </div>
            </div>

            <div class="chart-card p-8 text-center">
                <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center text-blue-400 text-2xl mx-auto mb-4">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h3 class="font-bold text-green-900 mb-2">Tips Performa</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Tingkatkan penjualan dengan menambahkan promo khusus untuk Matcha Latte di hari Jumat!</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data dari PHP
        const monthlyLabels = {!! json_encode($reportData['monthly_labels']) !!};
        const monthlyValues = {!! json_encode($reportData['monthly_values']) !!};
        const categoryLabels = {!! json_encode($reportData['category_labels']) !!};
        const categoryValues = {!! json_encode($reportData['category_values']) !!};

        // Diagram Batang (Bulanan)
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: monthlyValues,
                    backgroundColor: 'rgba(76, 175, 80, 0.6)',
                    borderColor: 'rgba(76, 175, 80, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });

        // Diagram Lingkaran (Kategori)
        const ctxCategory = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: [
                        '#A8E6CF', '#DCEDC1', '#FFD3B6', '#FFAAA5', '#FF8B94',
                        '#4CAF50', '#81C784', '#C8E6C9', '#E8F5E9'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 11, weight: 'bold' }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    });
</script>
@endpush
