@extends('layouts.app')

@section('title', 'Kelola Stok')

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

    .stock-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
        transition: all 0.3s ease;
    }

    .stock-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border);
    }

    .stock-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .availability-toggle {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }

    .availability-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: var(--accent);
    }

    input:checked + .slider:before {
        transform: translateX(24px);
    }

    .badge-out {
        background: #FFEBEE;
        color: #C62828;
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
    }
</style>
@endpush

@section('content')
    <div class="cute-container">
        <div class="page-header reveal">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Manajemen Inventaris</p>
            <h2 class="font-display text-3xl font-bold text-green-900">Kelola Stok Menu</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="stockList">
            @foreach($products as $product)
                <div class="item-card-cute !flex-col !items-stretch reveal" style="animation-delay: {{ $loop->iteration * 0.05 }}s" id="product-{{ $product->id }}">
                    <div class="flex items-center justify-between mb-6 border-b border-green-50 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 shadow-sm border border-green-100">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-900 text-sm truncate max-w-[150px]">{{ $product->name }}</h3>
                                <p class="text-[10px] text-green-600 font-bold uppercase">{{ $product->category->name }}</p>
                            </div>
                        </div>
                        <div class="badge-container">
                            @if($product->is_available == 0 || $product->stock <= 0)
                                <span class="bg-red-50 text-red-500 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Habis</span>
                            @else
                                <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Tersedia: {{ $product->stock }}</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('stock.update', $product->id) }}" method="POST" class="space-y-6 stock-update-form">
                        @csrf
                        <div class="flex items-center justify-between p-3 bg-green-50/30 rounded-2xl border border-green-50">
                            <label class="text-[10px] font-bold text-green-700 uppercase tracking-widest">Status Jual</label>
                            <label class="availability-toggle">
                                <input type="hidden" name="is_available" value="0">
                                <input type="checkbox" name="is_available" value="1" {{ $product->is_available ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="form-group-cute">
                            <label class="label-cute">Sisa Unit</label>
                            <div class="relative">
                                <input type="number" name="stock" class="input-cute !bg-white pr-16" value="{{ $product->stock }}" min="0">
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-green-300">UNIT</div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-cute !py-3 !text-sm">
                            <i class="fas fa-sync-alt mr-2 btn-icon"></i> 
                            <span class="btn-text">Update Stok</span>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Animation Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Toast Function
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 px-6 py-4 rounded-2xl shadow-lg border-2 transform transition-all duration-500 translate-y-10 opacity-0 ${
                type === 'success' ? 'bg-white border-green-100 text-green-700' : 'bg-white border-red-100 text-red-700'
            }`;
            toast.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span class="font-bold text-sm">${message}</span>
            `;
            
            document.getElementById('toast-container').appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        // AJAX Stock Update
        document.querySelectorAll('.stock-update-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const card = form.closest('.item-card-cute');
                const btn = form.querySelector('button[type="submit"]');
                const btnText = btn.querySelector('.btn-text');
                const btnIcon = btn.querySelector('.btn-icon');
                const badgeContainer = card.querySelector('.badge-container');
                
                // Loading State
                btn.disabled = true;
                btnText.innerText = 'Memproses...';
                btnIcon.classList.add('fa-spin');

                const formData = new FormData(form);
                
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        showToast(data.success);
                        
                        // Konversi data ke tipe yang benar untuk perbandingan
                        const stockVal = parseInt(data.stock);
                        const isAvailable = data.is_available == 1 || data.is_available === true || data.is_available === "1";
                        
                        // Update Badge secara dinamis
                        if (!isAvailable || stockVal <= 0) {
                            badgeContainer.innerHTML = '<span class="bg-red-50 text-red-500 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Habis</span>';
                        } else {
                            badgeContainer.innerHTML = `<span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Tersedia: ${stockVal}</span>`;
                        }
                        
                        // Efek flash pada card
                        card.classList.add('ring-2', 'ring-green-400');
                        setTimeout(() => card.classList.remove('ring-2', 'ring-green-400'), 1000);
                    } else {
                        showToast('Gagal memperbarui stok', 'error');
                    }
                } catch (error) {
                    console.error(error);
                    showToast('Terjadi kesalahan sistem', 'error');
                } finally {
                    // Reset Button
                    btn.disabled = false;
                    btnText.innerText = 'Update Stok';
                    btnIcon.classList.remove('fa-spin');
                }
            });
        });
    });
</script>
@endpush
