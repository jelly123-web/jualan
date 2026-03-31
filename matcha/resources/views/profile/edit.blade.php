@extends('layouts.app')

@section('title', 'Edit Profil')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .cropper-view-box,
    .cropper-face {
        border-radius: 50%;
    }
    
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.8);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-container {
        background: white;
        width: 100%;
        max-width: 500px;
        border-radius: 30px;
        overflow: hidden;
        animation: fadeInUp 0.3s ease;
    }

    #camera-stream {
        width: 100%;
        height: auto;
        transform: scaleX(-1);
        border-radius: 20px;
    }
</style>
@endpush

@section('content')
    <div class="cute-container">
        <div class="page-header reveal">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Akun Saya</p>
            <h2 class="font-display text-3xl font-bold text-green-900">Edit Profil</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Profil Singkat -->
            <div class="lg:col-span-4 reveal">
                <section class="list-section-cute text-center">
                    <div class="relative inline-block group mb-6">
                        <div class="w-32 h-32 rounded-full p-1 bg-gradient-to-tr from-green-400 to-green-100 shadow-xl mx-auto overflow-hidden">
                            <img id="avatarPreview" src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? Auth::user()->username) . '&background=A8D4AB&color=2D3B2D' }}" 
                                 class="w-full h-full rounded-full object-cover">
                        </div>
                        <button type="button" id="openCameraButton" class="absolute bottom-0 right-0 w-10 h-10 bg-white rounded-full border-4 border-green-50 flex items-center justify-center text-green-600 shadow-lg hover:scale-110 transition-transform">
                            <i class="fas fa-camera text-sm"></i>
                        </button>
                    </div>
                    <h3 class="font-bold text-green-900 text-xl">{{ Auth::user()->name ?? Auth::user()->username }}</h3>
                    <p class="text-xs text-green-600 font-bold uppercase tracking-widest mt-1">{{ Auth::user()->role }}</p>
                    <div class="mt-6 pt-6 border-t border-green-50">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-2">Member Sejak</p>
                        <p class="text-sm font-bold text-green-800">{{ Auth::user()->created_at->format('d M Y') }}</p>
                    </div>
                </section>
            </div>

            <!-- Form Edit -->
            <div class="lg:col-span-8 reveal">
                <section class="form-section-cute">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group-cute">
                                <label class="label-cute">Nama Lengkap</label>
                                <input type="text" name="name" class="input-cute" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="form-group-cute">
                                <label class="label-cute">Username</label>
                                <input type="text" name="username" class="input-cute" value="{{ Auth::user()->username }}" required>
                            </div>
                            <div class="form-group-cute md:col-span-2">
                                <label class="label-cute">Alamat Email</label>
                                <input type="email" name="email" class="input-cute" value="{{ Auth::user()->email }}" required>
                            </div>
                            <div class="form-group-cute md:col-span-2">
                                <label class="label-cute">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp_number" class="input-cute" value="{{ Auth::user()->whatsapp_number }}" placeholder="08xxxx atau 62xxxx">
                            </div>
                            <div class="form-group-cute md:col-span-2">
                                <label class="label-cute">Ubah Foto Profil</label>
                                <input type="file" name="avatar" id="avatarInput" class="hidden" accept="image/*">
                                <label for="avatarInput" class="w-full py-4 border-2 border-dashed border-green-100 rounded-2xl bg-green-50/30 flex items-center justify-center gap-3 cursor-pointer hover:bg-green-50 transition-all">
                                    <i class="fas fa-cloud-upload-alt text-green-400"></i>
                                    <span class="text-xs font-bold text-green-700 uppercase">Pilih File Baru</span>
                                </label>
                                <p class="text-[10px] text-green-500 font-medium text-center mt-2 italic">Format: JPG, PNG (Max 2MB)</p>
                            </div>
                            <div class="form-group-cute md:col-span-2 pt-4 border-t border-green-50 mt-4">
                                <label class="label-cute">Password Baru (Kosongkan jika tidak diganti)</label>
                                <input type="password" name="password" class="input-cute" placeholder="Minimal 8 karakter">
                            </div>
                        </div>

                        <div class="mt-10">
                            <button type="submit" class="btn-primary-cute">
                                <i class="fas fa-check-circle mr-2"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Photo Manager for Avatar
        if (typeof PhotoManager !== 'undefined') {
            PhotoManager.init('#avatarInput', '#avatarPreview', {
                ratio: 1,
                cameraBtnSelector: '#openCameraButton'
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
    });
</script>
@endpush
