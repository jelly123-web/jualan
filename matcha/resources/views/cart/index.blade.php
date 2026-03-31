@extends('layouts.app')

@section('title', 'Keranjang Saya')

@section('content')
    <div class="page-header reveal">
        <h2 class="page-title">Keranjang <span>Matcha</span></h2>
        <p class="page-subtitle">Cek lagi pesananmu sebelum checkout ya!</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- List Produk -->
        <div class="lg:col-span-2 space-y-4">
            @php $total = 0 @endphp
            @forelse($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity'] @endphp
                <div class="card-cute p-4 flex items-center gap-6 reveal" id="cart-item-{{ $id }}">
                    <div class="w-20 h-20 bg-green-50 rounded-2xl overflow-hidden flex-shrink-0">
                        @if($details['image'])
                            <img src="{{ asset('storage/' . $details['image']) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-green-200 text-2xl">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-green-900">{{ $details['name'] }}</h3>
                        <p class="text-green-600 font-bold">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="updateCart({{ $id }}, {{ $details['quantity'] - 1 }})" class="w-8 h-8 rounded-full bg-green-50 text-green-700 hover:bg-green-100 transition-colors flex items-center justify-center">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span class="font-bold text-green-900 w-8 text-center">{{ $details['quantity'] }}</span>
                        <button onclick="updateCart({{ $id }}, {{ $details['quantity'] + 1 }})" class="w-8 h-8 rounded-full bg-green-50 text-green-700 hover:bg-green-100 transition-colors flex items-center justify-center">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                    </div>
                    <button onclick="removeFromCart({{ $id }})" class="text-red-300 hover:text-red-500 transition-colors p-2">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            @empty
                <div class="card-cute p-12 text-center reveal">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <p class="text-green-600 font-bold mb-4">Yah, keranjangmu masih kosong...</p>
                    <a href="{{ route('dashboard') }}" class="btn-matcha">
                        Lihat Menu Sekarang
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Ringkasan -->
        @if(count($cart) > 0)
        <div class="lg:col-span-1">
            <div class="card-cute p-6 sticky top-24 reveal">
                <h3 class="font-display text-xl font-bold text-green-900 mb-6">Ringkasan Pesanan</h3>
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-gray-500 font-medium">
                        <span>Total Harga</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-500 font-medium">
                        <span>Biaya Admin</span>
                        <span class="text-green-600">FREE</span>
                    </div>
                    <div class="border-t-2 border-dashed border-green-100 pt-4 flex justify-between">
                        <span class="font-bold text-green-900">Total Bayar</span>
                        <span class="font-bold text-green-700 text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <a href="{{ route('cart.checkout') }}" class="btn-matcha w-full justify-center py-4">
                    Lanjut ke Pembayaran
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-10 right-10 z-[100] flex flex-col gap-3"></div>
@endsection

@push('scripts')
<script>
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
        setTimeout(() => toast.classList.remove('translate-y-10', 'opacity-0'), 100);
        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    async function updateCart(id, quantity) {
        if (quantity < 1) return removeFromCart(id);
        
        try {
            const response = await fetch('{{ route('cart.update') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ id, quantity })
            });
            if (response.ok) {
                location.reload();
            } else {
                const data = await response.json();
                showToast(data.error || 'Gagal memperbarui keranjang', 'error');
            }
        } catch (error) {
            showToast('Kesalahan sistem', 'error');
        }
    }

    async function removeFromCart(id) {
        if (!confirm('Hapus produk ini dari keranjang?')) return;
        
        try {
            const response = await fetch('{{ route('cart.remove') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ id })
            });
            if (response.ok) {
                location.reload();
            }
        } catch (error) {
            showToast('Kesalahan sistem', 'error');
        }
    }
</script>
@endpush
