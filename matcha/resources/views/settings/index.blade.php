@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    /* Cute Matcha Theme for Settings */
    :root {
        --matcha-cute: #b8e6b8;
        --matcha-medium-cute: #95d295;
        --matcha-dark-cute: #6fa66f;
        --peach: #ffdab9;
        --cream: #ffffff;
        --white: #ffffff;
        --text-dark: #555555;
        --text-light: #888888;
        --light-gray: #f5f5f5;
    }

    .settings-container {
        font-family: 'Quicksand', sans-serif;
        background-color: var(--cream);
        color: var(--text-dark);
        padding-bottom: 3rem;
    }

    .settings-nav-card {
        background-color: var(--white);
        border-radius: 25px;
        padding: 1.5rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        border: 2px solid var(--matcha-cute);
        height: fit-content;
    }

    .settings-nav-item {
        display: flex;
        items-center;
        padding: 1rem 1.5rem;
        border-radius: 18px;
        margin-bottom: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 700;
        color: var(--matcha-dark-cute);
        border: 2px solid transparent;
    }

    .settings-nav-item:hover {
        background-color: #f0fdf4;
        transform: translateX(5px);
    }

    .settings-nav-active {
        background-color: var(--matcha-cute);
        color: var(--matcha-dark-cute) !important;
        border-color: var(--matcha-medium-cute);
        box-shadow: 0 4px 12px rgba(184, 230, 184, 0.3);
    }

    .form-section-cute {
        background-color: var(--white);
        border-radius: 30px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 2px solid var(--matcha-cute);
        position: relative;
        overflow: hidden;
    }

    .form-section-cute::before {
        content: "🍵";
        position: absolute;
        top: -10px;
        right: -10px;
        font-size: 4rem;
        opacity: 0.08;
        transform: rotate(-15deg);
    }

    .section-title-cute {
        color: var(--matcha-dark-cute);
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .form-group-cute {
        margin-bottom: 1.8rem;
    }

    .label-cute {
        display: block;
        margin-bottom: 0.6rem;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 0.95rem;
        padding-left: 0.5rem;
    }

    .input-cute {
        width: 100%;
        padding: 0.9rem 1.3rem;
        border: 2px solid var(--light-gray);
        border-radius: 18px;
        font-size: 1rem;
        font-family: 'Quicksand', sans-serif;
        transition: all 0.3s ease;
        background-color: #fcfdfc;
    }

    .input-cute:focus {
        border-color: var(--matcha-medium-cute);
        outline: none;
        box-shadow: 0 0 0 4px rgba(185, 230, 184, 0.3);
        transform: translateY(-2px);
    }

    .btn-save-cute {
        background-color: var(--matcha-medium-cute);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1.1rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 6px 15px rgba(149, 210, 149, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-save-cute:hover {
        background-color: var(--matcha-dark-cute);
        transform: scale(1.03) translateY(-3px);
        box-shadow: 0 10px 20px rgba(111, 166, 111, 0.4);
    }

    .btn-save-cute:active {
        transform: scale(0.98);
    }

    /* Toggle Switch */
    .toggle-container {
        background-color: #f9fff9;
        padding: 1.2rem;
        border-radius: 20px;
        border: 2px dashed var(--matcha-cute);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .toggle-container:hover {
        border-style: solid;
        background-color: #f0fdf4;
    }

    /* Logo Preview */
    .logo-preview-wrapper {
        position: relative;
        width: 140px;
        height: 140px;
    }

    .logo-preview-box {
        width: 100%;
        height: 100%;
        border-radius: 28px;
        border: 3px solid var(--matcha-cute);
        overflow: hidden;
        background-color: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .camera-btn-cute {
        position: absolute;
        bottom: -5px;
        right: -5px;
        width: 42px;
        height: 42px;
        background-color: var(--matcha-medium-cute);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid white;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .camera-btn-cute:hover {
        transform: scale(1.1) rotate(10deg);
        background-color: var(--matcha-dark-cute);
    }

    .btn-upload-cute {
        background-color: white;
        color: var(--matcha-dark-cute);
        border: 2px solid var(--matcha-cute);
        padding: 0.8rem 1.5rem;
        border-radius: 15px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-upload-cute:hover {
        background-color: var(--matcha-cute);
        color: var(--matcha-dark-cute);
    }

    .carousel-item-cute {
        width: 110px;
        height: 80px;
        border-radius: 15px;
        border: 2px solid var(--matcha-cute);
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
</style>
@endpush

@section('content')
    <div class="settings-container" x-data="{ 
        activeTab: localStorage.getItem('activeSettingsTab') || 'umum',
        changeTab(tab) {
            this.activeTab = tab;
            localStorage.setItem('activeSettingsTab', tab);
        }
    }">
        <div class="page-header reveal px-4">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1" style="color: var(--matcha-dark-cute)">Konfigurasi Sistem</p>
            <h2 class="font-display text-3xl font-bold" style="color: var(--matcha-dark-cute); font-family: 'Quicksand', sans-serif;">Pengaturan Aplikasi</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 reveal px-4 mt-6">
            <!-- Sidebar -->
            <div class="lg:col-span-3">
                <div class="settings-nav-card">
                    <div class="settings-nav-item" :class="activeTab === 'umum' ? 'settings-nav-active' : ''" @click="changeTab('umum')">
                        <i class="fas fa-cog mr-3 text-lg"></i>
                        <span>Umum</span>
                    </div>
                    <div class="settings-nav-item" :class="activeTab === 'tampilan' ? 'settings-nav-active' : ''" @click="changeTab('tampilan')">
                        <i class="fas fa-paint-brush mr-3 text-lg"></i>
                        <span>Tampilan</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-9">
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @php
                        $appLogoSetting = $settings->firstWhere('key', 'app_logo');
                        $appLogoValue = $appLogoSetting->value ?? null;
                    @endphp
                    
                    <!-- Tab Umum -->
                    <div x-show="activeTab === 'umum'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                        <section class="form-section-cute">
                            <h3 class="section-title-cute">
                                <i class="fas fa-sliders-h mr-3"></i> Konfigurasi Dasar
                            </h3>
                            
                            <div class="space-y-6">
                                @foreach($settings as $setting)
                                    @if($setting->group === 'general' && $setting->type !== 'image' && !in_array($setting->key, [
                                        'carousel_images',
                                        'captcha_mode',
                                        'captcha_site_key',
                                        'captcha_secret_key',
                                        'pickup_location',
                                        'bank_name',
                                        'bank_account_number',
                                        'bank_account_name',
                                        'ewallet_name',
                                        'ewallet_number',
                                        'ewallet_account_name',
                                    ]))
                                        <div class="form-group-cute">
                                            <label class="label-cute">{{ $setting->label }}</label>
                                            @if($setting->type === 'string' || $setting->type === 'text')
                                                <input type="text" name="settings[{{ $setting->key }}]" class="input-cute" value="{{ $setting->value }}" placeholder="Masukkan {{ strtolower($setting->label) }}...">
                                            @elseif($setting->type === 'textarea')
                                                <textarea name="settings[{{ $setting->key }}]" class="input-cute h-32 resize-none" placeholder="Masukkan {{ strtolower($setting->label) }}...">{{ $setting->value }}</textarea>
                                            @endif
                                            <p class="text-[11px] text-gray-400 mt-2 ml-2 italic">* {{ $setting->description }}</p>
                                        </div>
                                    @endif
                                @endforeach

                                <div class="form-group-cute">
                                    <label class="label-cute">Mode Captcha</label>
                                    <select name="settings[captcha_mode]" class="input-cute">
                                        <option value="offline" {{ ($captchaSettingMap['captcha_mode'] ?? 'offline') === 'offline' ? 'selected' : '' }}>Offline - Penjumlahan</option>
                                        <option value="google" {{ ($captchaSettingMap['captcha_mode'] ?? '') === 'google' ? 'selected' : '' }}>Online - Google reCAPTCHA</option>
                                    </select>
                                    <p class="text-[11px] text-gray-400 mt-2 ml-2 italic">Mode offline memakai soal penjumlahan. Mode online memakai Google reCAPTCHA.</p>
                                </div>

                                <div class="mt-10 pt-8 border-t-2 border-dashed border-green-100">
                                    <h4 class="text-lg font-bold text-green-900 mb-6">Informasi Toko Untuk Checkout</h4>

                                    <div class="space-y-6">
                                        <div class="form-group-cute">
                                            <label class="label-cute">Lokasi Pickup / Ambil Sendiri</label>
                                            <textarea name="settings[pickup_location]" class="input-cute h-28 resize-none" placeholder="Masukkan alamat toko atau lokasi tempat pembeli mengambil pesanan...">{{ old('settings.pickup_location', $settings->firstWhere('key', 'pickup_location')->value ?? '') }}</textarea>
                                            <p class="text-[11px] text-gray-400 mt-2 ml-2 italic">Lokasi ini akan muncul saat pembeli memilih Ambil Sendiri.</p>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div class="form-group-cute">
                                                <label class="label-cute">Nama Bank</label>
                                                <input type="text" name="settings[bank_name]" class="input-cute" value="{{ old('settings.bank_name', $settings->firstWhere('key', 'bank_name')->value ?? '') }}" placeholder="Contoh: BCA">
                                            </div>
                                            <div class="form-group-cute">
                                                <label class="label-cute">Nomor Rekening</label>
                                                <input type="text" name="settings[bank_account_number]" class="input-cute" value="{{ old('settings.bank_account_number', $settings->firstWhere('key', 'bank_account_number')->value ?? '') }}" placeholder="Masukkan nomor rekening">
                                            </div>
                                            <div class="form-group-cute">
                                                <label class="label-cute">Atas Nama Rekening</label>
                                                <input type="text" name="settings[bank_account_name]" class="input-cute" value="{{ old('settings.bank_account_name', $settings->firstWhere('key', 'bank_account_name')->value ?? '') }}" placeholder="Masukkan nama pemilik rekening">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div class="form-group-cute">
                                                <label class="label-cute">Nama E-Wallet</label>
                                                <input type="text" name="settings[ewallet_name]" class="input-cute" value="{{ old('settings.ewallet_name', $settings->firstWhere('key', 'ewallet_name')->value ?? '') }}" placeholder="Contoh: GoPay / DANA / OVO">
                                            </div>
                                            <div class="form-group-cute">
                                                <label class="label-cute">Nomor E-Wallet</label>
                                                <input type="text" name="settings[ewallet_number]" class="input-cute" value="{{ old('settings.ewallet_number', $settings->firstWhere('key', 'ewallet_number')->value ?? '') }}" placeholder="Masukkan nomor e-wallet">
                                            </div>
                                            <div class="form-group-cute">
                                                <label class="label-cute">Atas Nama E-Wallet</label>
                                                <input type="text" name="settings[ewallet_account_name]" class="input-cute" value="{{ old('settings.ewallet_account_name', $settings->firstWhere('key', 'ewallet_account_name')->value ?? '') }}" placeholder="Masukkan nama akun e-wallet">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                                    @foreach($settings as $setting)
                                        @if($setting->group === 'feature' && $setting->type === 'boolean')
                                            <div class="toggle-container">
                                                <div>
                                                    <p class="font-bold text-green-800" style="color: var(--matcha-dark-cute)">{{ $setting->label }}</p>
                                                    <p class="text-[10px] text-green-600/70">{{ $setting->description }}</p>
                                                </div>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="hidden" name="settings[{{ $setting->key }}]" value="false">
                                                    <input type="checkbox" name="settings[{{ $setting->key }}]" value="true" class="sr-only peer" {{ $setting->value === 'true' ? 'checked' : '' }}>
                                                    <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                                </label>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Tab Tampilan -->
                    <div x-show="activeTab === 'tampilan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                        <section class="form-section-cute">
                            <h3 class="section-title-cute">
                                <i class="fas fa-image mr-3"></i> Visual & Media
                            </h3>
                            
                            <!-- Logo Settings -->
                            <div class="form-group-cute mb-10">
                                <label class="label-cute">Logo Aplikasi</label>
                                <div class="flex flex-col md:flex-row items-center gap-8 bg-green-50/30 p-6 rounded-[25px] border-2 border-dashed border-green-100">
                                    <div class="logo-preview-wrapper">
                                        <div id="logoPreview" class="logo-preview-box {{ !empty($appLogoValue) ? '' : 'hidden' }}">
                                            <img src="{{ $appLogoValue ? asset('storage/' . $appLogoValue) : '' }}" class="w-full h-full object-contain p-2">
                                        </div>
                                        <div id="logoEmptyPreview" class="logo-preview-box {{ empty($appLogoValue) ? '' : 'hidden' }}">
                                            <i class="fas fa-image text-4xl text-green-200"></i>
                                        </div>
                                        <button type="button" id="logo_camera_btn" class="camera-btn-cute">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                    </div>
                                    <div class="flex-1 text-center md:text-left">
                                        <input type="file" name="logo" id="logoInput" class="hidden" accept="image/*">
                                        <button type="button" onclick="document.getElementById('logoInput').click()" class="btn-upload-cute mb-3">
                                            <i class="fas fa-cloud-upload-alt mr-2"></i> Pilih Logo Baru
                                        </button>
                                        <p class="text-xs text-gray-400 font-medium">Format PNG/JPG (Square 1:1) - Maks. 2MB</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Carousel Settings -->
                            <div class="form-group-cute">
                                <label class="label-cute">Carousel Dashboard</label>
                                <div class="bg-green-50/30 p-6 rounded-[25px] border-2 border-dashed border-green-100 space-y-6">
                                    <input type="hidden" name="carousel_section_submitted" value="1">
                                    <div class="flex flex-wrap gap-4" id="carousel_previews">
                                        @foreach($carouselImages as $image)
                                            <div class="carousel-item-cute relative group" data-path="{{ $image }}">
                                                <input type="hidden" name="existing_carousel[]" value="{{ $image }}">
                                                <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity" onclick="editCarouselImage(this)">
                                                <button type="button" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center shadow-md hover:bg-red-600 transition-colors z-10" onclick="removeCarouselItem(this)">
                                                    <i class="fas fa-times text-[10px]"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <div id="carousel_previews_container" class="hidden pt-4 border-t border-green-100">
                                        <p class="text-xs font-bold text-green-700 mb-3 flex items-center">
                                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                            Pratinjau Foto Baru:
                                        </p>
                                        <div id="carousel_new_previews" class="flex flex-wrap gap-4"></div>
                                    </div>

                                    <div class="flex flex-col md:flex-row items-center gap-4">
                                        <input type="file" name="carousel[]" id="carouselInput" class="hidden" multiple accept="image/*">
                                        <button type="button" onclick="document.getElementById('carouselInput').click()" class="btn-upload-cute">
                                            <i class="fas fa-plus-circle mr-2"></i> Tambah Foto Carousel
                                        </button>
                                        <p class="text-[11px] text-gray-400 font-medium italic">Klik foto untuk edit/crop, klik (X) untuk menghapus.</p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="mt-12 flex justify-center lg:justify-end">
                        <button type="submit" class="btn-save-cute" id="saveAllBtn">
                            <i class="fas fa-heart mr-3"></i> Simpan Semua Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Global functions for carousel items
        function removeCarouselItem(btn) {
            const item = btn.closest('.carousel-item-cute');
            item.remove();
        }

        function editCarouselImage(img) {
            if (typeof PhotoManager !== 'undefined') {
                const currentSrc = img.dataset.originalSrc || img.src;
                const itemDiv = img.closest('.carousel-item-cute');
                
                // Set up context for PhotoManager
                PhotoManager.currentInput = null; 
                PhotoManager.currentPreview = img;
                PhotoManager.currentRatio = 16 / 7; // Rasio ideal untuk tinggi 450px (Gaya KFC)
                PhotoManager.currentFileName = 'carousel_edit_' + Date.now() + '.jpg';
                PhotoManager.currentFileType = 'image/jpeg';
                PhotoManager.setOriginalSource(currentSrc, img);
                
                // Define the onComplete behavior for this specific edit
                PhotoManager.onComplete = (blob) => {
                    // Update visual preview
                    const url = URL.createObjectURL(blob);
                    img.src = url;
                    
                    // Create File from blob
                    const file = new File([blob], PhotoManager.currentFileName, { type: 'image/jpeg' });
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    
                    // If it was an existing image, remove its path from submission
                    const existingInput = itemDiv.querySelector('input[name="existing_carousel[]"]');
                    if (existingInput) {
                        existingInput.remove();
                    }
                    
                    // Add/Update hidden file input for this specific item
                    let fileInput = itemDiv.querySelector('input[type="file"][name="carousel[]"]');
                    if (!fileInput) {
                        fileInput = document.createElement('input');
                        fileInput.type = 'file';
                        fileInput.name = 'carousel[]';
                        fileInput.className = 'hidden';
                        itemDiv.appendChild(fileInput);
                    }
                    fileInput.files = dt.files;
                };

                // Open crop UI
                PhotoManager.openCrop(currentSrc);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const settingsForm = document.querySelector('form[action*="settings/update"]');
            if (settingsForm) {
                settingsForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('saveAllBtn');
                    const originalContent = btn.innerHTML;
                    
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i> Menyimpan...';
                    
                    showToast('Sedang menyimpan...', 'success');
                    
                    const formData = new FormData(this);
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast('Semua pengaturan berhasil disimpan!', 'success');
                            if (data.app_logo) {
                                const logoImgs = document.querySelectorAll('img[src*="settings/"]');
                                logoImgs.forEach(img => {
                                    img.src = `/storage/${data.app_logo}?v=${Date.now()}`;
                                });
                            }
                        } else {
                            showToast('Gagal menyimpan!', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Terjadi kesalahan koneksi!', 'error');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalContent;
                    });
                });
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            // Initialize Photo Manager for Logo
            if (typeof PhotoManager !== 'undefined') {
                PhotoManager.init('#logoInput', '#logoPreview img', {
                    ratio: 1,
                    cameraBtnSelector: '#logo_camera_btn',
                    onComplete: (blob) => {
                        document.getElementById('logoPreview').classList.remove('hidden');
                        document.getElementById('logoEmptyPreview').classList.add('hidden');
                        showToast('Logo berhasil disesuaikan.', 'success');
                    }
                });

                const carouselInput = document.getElementById('carouselInput');
                if (carouselInput) {
                    carouselInput.addEventListener('change', function(e) {
                        const container = document.getElementById('carousel_previews_container');
                        const previewGrid = document.getElementById('carousel_new_previews');
                        
                        const files = e.target.files;
                        if (files.length > 0) {
                            container.classList.remove('hidden');
                            for (let i = 0; i < files.length; i++) {
                                if (files[i].type.startsWith('image/')) {
                                    const file = files[i];
                                    const div = document.createElement('div');
                                    div.className = 'carousel-item-cute relative border-2 border-green-300 shadow-md';
                                    
                                    const img = document.createElement('img');
                                    img.src = URL.createObjectURL(file);
                                    img.className = 'w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity';
                                    img.dataset.originalSrc = img.src;
                                    img.onclick = function() { editCarouselImage(this); };
                                    
                                    // Individual file input for this new item to handle crops
                                    const individualInput = document.createElement('input');
                                    individualInput.type = 'file';
                                    individualInput.name = 'carousel[]';
                                    individualInput.className = 'hidden';
                                    const dt = new DataTransfer();
                                    dt.items.add(file);
                                    individualInput.files = dt.files;
                                    
                                    const closeBtn = document.createElement('button');
                                    closeBtn.type = 'button';
                                    closeBtn.className = 'absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center shadow-md hover:bg-red-600 transition-colors z-10';
                                    closeBtn.innerHTML = '<i class="fas fa-times text-[10px]"></i>';
                                    closeBtn.onclick = function() { div.remove(); };
                                    
                                    div.appendChild(img);
                                    div.appendChild(individualInput);
                                    div.appendChild(closeBtn);
                                    previewGrid.appendChild(div);
                                }
                            }
                            // Clear main input so it can be reused
                            carouselInput.value = '';
                        }
                    });
                }
            }
        });
    </script>
@endpush
