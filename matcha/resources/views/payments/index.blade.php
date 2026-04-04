@extends('layouts.app')

@section('title', 'Kelola Pembayaran')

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

    .payment-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
        transition: all 0.3s ease;
    }

    .payment-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border);
    }

    .payment-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-pending { background: #FFF3E0; color: #E65100; }
    .status-confirmed { background: #E8F5E9; color: #2E7D32; }
    .status-rejected { background: #FFEBEE; color: #C62828; }

    .proof-img {
        width: 100%;
        max-height: 300px;
        object-fit: contain;
        border-radius: 16px;
        background: var(--bg-secondary);
        border: 2px dashed var(--border);
    }
</style>
@endpush

@section('content')
    <div class="page-header reveal">
        <h2 class="page-title">Kelola <span>Pembayaran</span></h2>
        <p class="page-subtitle">Verifikasi bukti pembayaran transfer bank dan e-wallet dari pelanggan</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-2 border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 reveal">
            <i class="fas fa-check-circle"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div id="payments-live-region" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($payments as $payment)
            <div class="payment-card reveal">
                <div class="payment-header">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-green-600 shadow-sm text-xl">
                            <i class="fas fa-money-check-alt"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-green-900">#{{ $payment->invoice_number }}</h3>
                            <p class="text-[10px] text-green-600 font-bold uppercase tracking-wider">
                                {{ $payment->created_at->format('d M Y, H:i') }} • Oleh: {{ $payment->user->name ?? 'Pelanggan' }}
                            </p>
                        </div>
                    </div>
                    <span class="status-badge status-{{ $payment->payment_status }}">
                        {{ $payment->payment_status === 'confirmed' ? 'Dikonfirmasi' : ($payment->payment_status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Bukti Pembayaran</p>
                        @if($payment->payment_proof)
                            <img src="{{ asset('storage/' . $payment->payment_proof) }}" class="proof-img" alt="Bukti Pembayaran">
                        @else
                            <div class="proof-img flex flex-col items-center justify-center text-gray-400 gap-3">
                                <i class="fas fa-image text-4xl opacity-20"></i>
                                <p class="text-xs italic">Bukti pembayaran belum diunggah</p>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Tagihan</p>
                            <p class="text-xl font-display font-bold text-green-700">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Metode</p>
                            <p class="text-sm font-bold text-green-900 uppercase">{{ $payment->payment_method }}</p>
                        </div>
                    </div>

                    @if($payment->payment_status === 'pending' && $payment->payment_proof)
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-green-50">
                            <form action="{{ route('payments.confirm', $payment->id) }}" method="POST" class="payment-action-form">
                                @csrf
                                <button type="submit" name="payment_status" value="confirmed" 
                                    class="w-full py-3 bg-green-600 text-white rounded-xl font-bold text-xs hover:bg-green-700 transition-all shadow-md">
                                    KONFIRMASI
                                </button>
                            </form>
                            <form action="{{ route('payments.confirm', $payment->id) }}" method="POST" class="payment-action-form">
                                @csrf
                                <button type="submit" name="payment_status" value="rejected" 
                                    class="w-full py-3 bg-red-500 text-white rounded-xl font-bold text-xs hover:bg-red-600 transition-all shadow-md">
                                    TOLAK
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-white rounded-[30px] border-2 border-dashed border-green-100 reveal">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                    <i class="fas fa-wallet"></i>
                </div>
                <p class="text-green-600 font-medium italic">Belum ada pembayaran transfer atau e-wallet masuk</p>
            </div>
        @endforelse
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

        const liveRegion = document.getElementById('payments-live-region');

        if (!liveRegion) {
            return;
        }

        let isRefreshing = false;

        async function refreshPaymentsRegion() {
            if (isRefreshing) {
                return;
            }

            isRefreshing = true;

            try {
                const response = await fetch(window.location.href, {
                    headers: {
                        'Accept': 'text/html',
                    }
                });

                if (!response.ok) {
                    return;
                }

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextRegion = doc.getElementById('payments-live-region');

                if (!nextRegion) {
                    return;
                }

                liveRegion.innerHTML = nextRegion.innerHTML;
                bindPaymentForms();
            } catch (error) {
                console.error('Gagal refresh daftar pembayaran.', error);
            } finally {
                isRefreshing = false;
            }
        }

        function bindPaymentForms() {
            document.querySelectorAll('.payment-action-form').forEach((form) => {
                if (form.dataset.ajaxBound === 'true') {
                    return;
                }

                form.dataset.ajaxBound = 'true';

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    const submitter = event.submitter;

                    if (!submitter) {
                        return;
                    }

                    const formData = new FormData(form);
                    formData.set('payment_status', submitter.value);

                    const buttons = form.querySelectorAll('button[type="submit"]');
                    buttons.forEach((button) => button.disabled = true);

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: formData,
                        });

                        if (!response.ok) {
                            throw new Error('Gagal memperbarui pembayaran.');
                        }

                        if (typeof showToast === 'function') {
                            showToast('Status pembayaran berhasil diperbarui.', 'success');
                        }

                        await refreshPaymentsRegion();
                    } catch (error) {
                        buttons.forEach((button) => button.disabled = false);

                        if (typeof showToast === 'function') {
                            showToast('Gagal memperbarui pembayaran.', 'error');
                        }
                    }
                });
            });
        }

        bindPaymentForms();
        setInterval(refreshPaymentsRegion, 5000);
    });
</script>
@endpush
