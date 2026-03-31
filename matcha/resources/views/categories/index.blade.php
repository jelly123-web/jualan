@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f0fdf4;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #86efac;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #4ade80;
        }
    </style>
    <div class="page-header reveal">
        <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Kontrol Sistem</p>
        <h2 class="font-display text-3xl font-bold text-green-900">Kelola Kategori Menu</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Add Category Form -->
        <div class="lg:col-span-4 reveal" style="transition-delay: 0.1s;">
            <div class="card-cute p-8 bg-white">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 text-xl shadow-sm">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-green-900">Tambah Kategori</h3>
                        <p class="text-xs text-green-600">Buat jenis menu baru</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-50 border-2 border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3">
                        <i class="fas fa-check-circle"></i>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('categories.store') }}" method="POST" class="space-y-5" id="addCategoryForm" x-data="{ selectedIcon: 'fas fa-leaf' }">
                    @csrf
                    <div class="form-group-cute">
                        <label class="label-cute">Nama Kategori</label>
                        <input type="text" name="name" class="input-cute" placeholder="Contoh: Matcha Latte" required>
                    </div>

                    <div class="form-group-cute">
                        <label class="label-cute mb-3 block text-sm font-bold text-green-800">Pilih Icon Kategori</label>
                        <input type="hidden" name="icon" :value="selectedIcon">
                        
                        <div class="grid grid-cols-5 gap-2 p-3 bg-green-50/30 rounded-2xl border-2 border-dashed border-green-100 max-h-[200px] overflow-y-auto custom-scrollbar">
                            @php
                                $icons = [
                                    'fas fa-leaf', 'fas fa-mug-hot', 'fas fa-glass-water', 'fas fa-ice-cream', 
                                    'fas fa-cookie', 'fas fa-cake-candles', 'fas fa-blender', 'fas fa-bowl-food', 
                                    'fas fa-bottle-water', 'fas fa-box', 'fas fa-coffee', 'fas fa-utensils',
                                    'fas fa-store', 'fas fa-tag', 'fas fa-star', 'fas fa-heart',
                                    'fas fa-fire', 'fas fa-snowflake', 'fas fa-sun', 'fas fa-moon'
                                ];
                            @endphp
                            @foreach($icons as $icon)
                                <button 
                                    type="button"
                                    @click="selectedIcon = '{{ $icon }}'"
                                    :class="selectedIcon === '{{ $icon }}' ? 'bg-green-600 text-white shadow-lg scale-110' : 'bg-white text-green-600 hover:bg-green-100 hover:scale-105'"
                                    class="w-10 h-10 rounded-xl flex items-center justify-center text-lg transition-all duration-200 border border-green-50"
                                    title="{{ $icon }}"
                                >
                                    <i class="{{ $icon }}"></i>
                                </button>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-green-500 mt-3 ml-1 italic font-medium flex items-center gap-1">
                            <i class="fas fa-info-circle"></i>
                            Icon yang dipilih: <span class="font-bold uppercase" x-text="selectedIcon.replace('fas fa-', '')"></span>
                        </p>
                    </div>

                    <button type="submit" class="btn-matcha w-full justify-center py-4 mt-4 shadow-lg shadow-green-100" id="btnSubmitCategory">
                        <i class="fas fa-save"></i>
                        <span id="btnTextCategory">Simpan Kategori</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Category List -->
        <div class="lg:col-span-8 reveal" style="transition-delay: 0.2s;">
            <div class="card-cute p-8 bg-white h-full">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-500 text-xl shadow-sm">
                        <i class="fas fa-list"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-green-900">Daftar Kategori</h3>
                        <p class="text-xs text-green-600 font-medium">Total <span id="categoryCount">{{ count($categories) }}</span> kategori aktif</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="categoryList">
                    @foreach($categories as $category)
                        <div class="group bg-green-50/50 border-2 border-transparent rounded-2xl p-5 flex items-center justify-between hover:border-green-200 hover:bg-white hover:shadow-md transition-all duration-300 reveal visible">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-green-600 text-xl shadow-sm group-hover:scale-110 transition-transform">
                                    <i class="{{ $category->icon }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-green-900">{{ $category->name }}</h4>
                                    <p class="text-[10px] text-green-500 font-medium">/{{ $category->slug }}</p>
                                </div>
                            </div>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 rounded-xl bg-white text-gray-300 hover:text-red-500 hover:shadow-sm transition-all flex items-center justify-center">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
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

            // AJAX Submission for Categories
            const form = document.getElementById('addCategoryForm');
            const btnSubmit = document.getElementById('btnSubmitCategory');
            const btnText = document.getElementById('btnTextCategory');
            const categoryList = document.getElementById('categoryList');
            const categoryCount = document.getElementById('categoryCount');

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                btnSubmit.disabled = true;
                btnText.innerText = 'Menyimpan...';

                const formData = new FormData(form);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        const cat = data.category;
                        const newCatHtml = `
                            <div class="group bg-green-50/50 border-2 border-transparent rounded-2xl p-5 flex items-center justify-between hover:border-green-200 hover:bg-white hover:shadow-md transition-all duration-300 reveal visible" style="opacity: 1; transform: translateY(0);">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-green-600 text-xl shadow-sm group-hover:scale-110 transition-transform">
                                        <i class="${cat.icon}"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-green-900">${cat.name}</h4>
                                        <p class="text-[10px] text-green-500 font-medium">/${cat.slug}</p>
                                    </div>
                                </div>
                                <button class="w-10 h-10 rounded-xl bg-white text-gray-300 hover:text-red-500 hover:shadow-sm transition-all flex items-center justify-center">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        `;
                        categoryList.insertAdjacentHTML('afterbegin', newCatHtml);
                        categoryCount.innerText = parseInt(categoryCount.innerText) + 1;
                        form.reset();
                        // Reset Alpine state if possible, or just let it be
                        if (window.Alpine) {
                            const alpineData = Alpine.$data(form);
                            if (alpineData) alpineData.selectedIcon = 'fas fa-leaf';
                        }
                        alert(data.success);
                    } else {
                        alert('Gagal menyimpan kategori.');
                    }
                } catch (error) {
                    alert('Terjadi kesalahan sistem.');
                } finally {
                    btnSubmit.disabled = false;
                    btnText.innerText = 'Simpan Kategori';
                }
            });
        });
    </script>
@endpush
