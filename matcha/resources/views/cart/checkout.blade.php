@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="page-header reveal">
        <h2 class="page-title">Selesaikan <span>Pembayaran</span></h2>
        <p class="page-subtitle">Pilih metode pembayaran favoritmu!</p>
    </div>

    <form action="{{ route('cart.process-checkout') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Pilihan Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <div class="card-cute p-8 reveal">
                    <h3 class="font-display text-xl font-bold text-green-900 mb-6">Pilih Metode Pembayaran</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-data="{ method: 'cash' }">
                        <label class="cursor-pointer group">
                            <input type="radio" name="payment_method" value="cash" x-model="method" class="hidden" checked>
                            <div class="p-6 rounded-2xl border-2 transition-all flex flex-col items-center gap-3" 
                                 :class="method === 'cash' ? 'border-green-400 bg-green-50 shadow-md scale-105' : 'border-gray-100 hover:border-green-200'">
                                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-green-600 shadow-sm text-xl">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                                <span class="font-bold text-green-900">Tunai / Cash</span>
                                <p class="text-[10px] text-gray-400 text-center font-bold uppercase tracking-wider">Bayar Langsung</p>
                            </div>
                        </label>

                        <label class="cursor-pointer group">
                            <input type="radio" name="payment_method" value="transfer" x-model="method" class="hidden">
                            <div class="p-6 rounded-2xl border-2 transition-all flex flex-col items-center gap-3" 
                                 :class="method === 'transfer' ? 'border-green-400 bg-green-50 shadow-md scale-105' : 'border-gray-100 hover:border-green-200'">
                                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-blue-500 shadow-sm text-xl">
                                    <i class="fas fa-university"></i>
                                </div>
                                <span class="font-bold text-green-900">Transfer Bank</span>
                                <p class="text-[10px] text-gray-400 text-center font-bold uppercase tracking-wider">Verifikasi Manual</p>
                            </div>
                        </label>

                        <label class="cursor-pointer group">
                            <input type="radio" name="payment_method" value="e-wallet" x-model="method" class="hidden">
                            <div class="p-6 rounded-2xl border-2 transition-all flex flex-col items-center gap-3" 
                                 :class="method === 'e-wallet' ? 'border-green-400 bg-green-50 shadow-md scale-105' : 'border-gray-100 hover:border-green-200'">
                                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-orange-500 shadow-sm text-xl">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <span class="font-bold text-green-900">E-Wallet</span>
                                <p class="text-[10px] text-gray-400 text-center font-bold uppercase tracking-wider">QRIS / OVO / Dana</p>
                            </div>
                        </label>
                    </div>

                    <!-- Input Upload Bukti (Hanya Muncul Jika Transfer/E-Wallet) -->
                    <div class="mt-8 pt-8 border-t-2 border-dashed border-green-100" x-data="{ method: 'cash' }" x-show="method !== 'cash'" x-transition>
                        <h4 class="font-bold text-green-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-cloud-upload-alt text-green-600"></i>
                            Upload Bukti Pembayaran
                        </h4>
                        <div class="form-group-cute">
                            <div class="relative group cursor-pointer">
                                <input type="file" name="payment_proof" id="payment_proof" class="hidden" accept="image/*">
                                <div class="flex gap-3">
                                    <label for="payment_proof" class="flex-1 py-12 border-2 border-dashed border-green-200 rounded-3xl bg-green-50/30 flex flex-col items-center justify-center gap-3 hover:bg-green-50 hover:border-green-400 transition-all cursor-pointer">
                                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-green-300 text-3xl shadow-sm group-hover:scale-110 transition-transform">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </div>
                                        <p class="text-green-700 font-bold text-sm">Pilih Foto Bukti Bayar</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Format: JPG, PNG (Max 2MB)</p>
                                    </label>
                                    <button type="button" id="checkout_camera_btn" class="w-32 py-12 border-2 border-dashed border-green-200 rounded-3xl bg-green-50/30 flex flex-col items-center justify-center gap-3 hover:bg-green-50 hover:border-green-400 transition-all cursor-pointer">
                                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-green-300 text-3xl shadow-sm group-hover:scale-110 transition-transform">
                                            <i class="fas fa-camera"></i>
                                        </div>
                                        <p class="text-green-700 font-bold text-sm">Kamera</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Ambil Langsung</p>
                                    </button>
                                </div>
                                <div id="preview-container" class="hidden mt-4">
                                    <img id="image-preview" src="#" alt="Preview" class="w-full max-w-xs mx-auto rounded-2xl border-4 border-white shadow-lg">
                                    <button type="button" onclick="resetImage()" class="mt-4 text-red-500 text-xs font-bold hover:underline block mx-auto">
                                        Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-cute p-8 reveal">
                    <h3 class="font-display text-xl font-bold text-green-900 mb-6">Ringkasan Pesanan</h3>
                    <div class="space-y-4">
                        @php $total = 0 @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <div class="flex items-center justify-between py-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600">
                                        <i class="fas fa-mug-hot"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-green-900 text-sm">{{ $details['name'] }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase">Jumlah: {{ $details['quantity'] }}</p>
                                    </div>
                                </div>
                                <p class="font-bold text-green-700">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                        <div class="border-t-2 border-dashed border-green-100 pt-4 flex justify-between items-center">
                            <span class="font-bold text-green-900">Total Akhir</span>
                            <span class="text-2xl font-bold text-green-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Samping: Konfirmasi -->
            <div class="lg:col-span-1">
                <div class="card-cute p-8 sticky top-24 reveal">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-400 text-4xl mx-auto mb-6 shadow-inner">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <h3 class="font-display text-xl font-bold text-green-900 text-center mb-2">Siap Pesan?</h3>
                    <p class="text-gray-500 text-sm text-center mb-8">Pastikan pesanan dan bukti bayarmu sudah benar ya!</p>
                    
                    <button type="submit" class="btn-matcha w-full justify-center py-4 text-lg">
                        <i class="fas fa-check-circle mr-2"></i>
                        Bayar Sekarang
                    </button>
                    
                    <a href="{{ route('cart.index') }}" class="block text-center mt-6 text-sm font-bold text-green-600 hover:underline">
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Photo Manager for Payment Proof
        if (typeof PhotoManager !== 'undefined') {
            PhotoManager.init('#payment_proof', '#image-preview', {
                ratio: 3/4, // Bukti bayar biasanya vertikal
                cameraBtnSelector: '#checkout_camera_btn',
                onComplete: (blob) => {
                    document.getElementById('preview-container').classList.remove('hidden');
                    document.querySelector('label[for="payment_proof"]').closest('.flex').classList.add('hidden');
                }
            });
        }
    });

    function resetImage() {
        document.getElementById('payment_proof').value = "";
        document.getElementById('preview-container').classList.add('hidden');
        document.querySelector('label[for="payment_proof"]').closest('.flex').classList.remove('hidden');
    }
</script>
@endpush
