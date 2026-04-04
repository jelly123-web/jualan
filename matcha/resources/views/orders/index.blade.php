@extends('layouts.app')

@section('title', 'Kelola Pesanan')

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

    .order-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--border);
    }

    .order-header {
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
    .status-diproses { background: #E3F2FD; color: #1565C0; }
    .status-dimasak { background: #F3E5F5; color: #7B1FA2; }
    .status-completed { background: #E8F5E9; color: #2E7D32; }
    .status-cancelled { background: #FFEBEE; color: #C62828; }

    .item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
    }

    .item-img {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-cover;
        background: var(--bg-secondary);
    }
</style>
@endpush

@section('content')
    <div class="cute-container">
        <div class="page-header reveal">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Manajemen Transaksi</p>
            <h2 class="font-display text-3xl font-bold text-green-900">Kelola Pesanan</h2>
        </div>

        <div class="mb-5 flex flex-wrap items-center gap-3">
            <label class="inline-flex items-center gap-2 rounded-xl border border-green-100 bg-white px-3 py-2 text-xs font-bold text-green-700">
                <input id="bulk-select-completed-toggle" type="checkbox" class="rounded border-green-300 text-green-600 focus:ring-green-500">
                Pilih Semua Pesanan
            </label>
            <button id="bulk-delete-completed-btn" type="button" class="rounded-xl border border-red-100 bg-white px-4 py-2 text-xs font-black uppercase text-red-600 transition-all hover:bg-red-50">
                HAPUS TERPILIH (0)
            </button>
        </div>

        <div id="orders-live-region" class="grid grid-cols-1 gap-8">
            @forelse($orders as $order)
                <div class="item-card-cute !flex-col !items-stretch reveal" data-order-id="{{ $order->id }}" data-current-status="{{ $order->status }}">
                    <div class="flex items-center justify-between mb-6 border-b border-green-50 pb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 shadow-sm border border-green-100">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-900 text-lg leading-tight">#{{ $order->invoice_number }}</h3>
                                <p class="text-[10px] text-green-600 font-bold uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center gap-2 text-[10px] font-black uppercase text-green-600">
                                <input type="checkbox" class="order-select-checkbox rounded border-green-300 text-green-600 focus:ring-green-500"
                                       value="{{ $order->id }}">
                                Pilih
                            </label>
                            <span class="status-badge status-{{ $order->status }} px-4 py-2 rounded-full text-[10px] font-black uppercase">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        <!-- Customer Info -->
                        <div class="md:col-span-4 space-y-4">
                            <div class="p-4 bg-green-50/30 rounded-2xl border border-green-50">
                                <p class="text-[10px] font-black text-green-300 uppercase mb-3">Pelanggan</p>
                                <h4 class="font-bold text-green-900">{{ $order->user->name ?? 'Pelanggan' }}</h4>
                                <p class="text-xs text-green-600">@<span>{{ $order->user->username ?? 'user' }}</span></p>
                            </div>
                            <div class="p-4 bg-orange-50/30 rounded-2xl border border-orange-50">
                                <p class="text-[10px] font-black text-orange-300 uppercase mb-3">Total Pembayaran</p>
                                <h4 class="font-black text-orange-600 text-xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h4>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="md:col-span-5">
                            <p class="text-[10px] font-black text-green-300 uppercase mb-4">Item Pesanan</p>
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-50 shadow-sm">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-green-50 flex-shrink-0">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-green-200">
                                                    <i class="fas fa-mug-hot text-xs"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-green-900 leading-tight">{{ $item->product->name }}</p>
                                            <p class="text-[10px] text-green-500 font-bold uppercase">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="md:col-span-3 flex flex-col justify-center gap-3">
                            <p class="text-[10px] font-black text-green-300 uppercase mb-1 text-center">Keputusan Pesanan</p>
                            <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="grid grid-cols-2 gap-2 order-status-form">
                                @csrf
                                <button type="submit" name="status" value="diproses"
                                        class="order-decision-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'diproses' ? 'bg-blue-500 text-white shadow-md' : 'bg-white text-blue-500 border border-blue-50 hover:bg-blue-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-blue-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-blue-500 border border-blue-50 hover:bg-blue-50">
                                    TERIMA
                                </button>
                                <button type="submit" name="status" value="cancelled"
                                        class="order-decision-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'cancelled' ? 'bg-red-500 text-white shadow-md' : 'bg-white text-red-500 border border-red-50 hover:bg-red-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-red-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-red-500 border border-red-50 hover:bg-red-50">
                                    TOLAK
                                </button>
                            </form>

                            <p class="text-[10px] font-black text-green-300 uppercase mb-1 text-center">Update Status</p>
                            <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="grid grid-cols-2 gap-2 order-status-form">
                                @csrf
                                <button type="submit" name="status" value="diproses"
                                        class="order-progress-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'diproses' ? 'bg-blue-500 text-white shadow-md' : 'bg-white text-blue-500 border border-blue-50 hover:bg-blue-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-blue-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-blue-500 border border-blue-50 hover:bg-blue-50">
                                    PROSES
                                </button>
                                <button type="submit" name="status" value="dimasak"
                                        class="order-progress-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'dimasak' ? 'bg-purple-500 text-white shadow-md' : 'bg-white text-purple-500 border border-purple-50 hover:bg-purple-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-purple-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-purple-500 border border-purple-50 hover:bg-purple-50">
                                    MASAK
                                </button>
                                <button type="submit" name="status" value="completed"
                                        class="order-progress-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'completed' ? 'bg-green-600 text-white shadow-md' : 'bg-white text-green-600 border border-green-50 hover:bg-green-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-green-600 text-white shadow-md"
                                        data-inactive-class="bg-white text-green-600 border border-green-50 hover:bg-green-50">
                                    SELESAI
                                </button>
                                <button type="submit" name="status" value="pending"
                                        class="order-progress-action p-2.5 rounded-xl text-[10px] font-black uppercase transition-all {{ $order->status === 'pending' ? 'bg-yellow-500 text-white shadow-md' : 'bg-white text-yellow-500 border border-yellow-50 hover:bg-yellow-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[10px] font-black uppercase transition-all"
                                        data-active-class="bg-yellow-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-yellow-500 border border-yellow-50 hover:bg-yellow-50">
                                    PENDING
                                </button>
                                <button type="submit" name="status" value="cancelled"
                                        class="order-progress-action p-2.5 rounded-xl text-[20px] col-span-2 font-black uppercase transition-all {{ $order->status === 'cancelled' ? 'bg-red-500 text-white shadow-md' : 'bg-white text-red-500 border border-red-50 hover:bg-red-50' }}"
                                        data-base-class="p-2.5 rounded-xl text-[20px] col-span-2 font-black uppercase transition-all"
                                        data-active-class="bg-red-500 text-white shadow-md"
                                        data-inactive-class="bg-white text-red-500 border border-red-50 hover:bg-red-50">
                                    BATAL
                                </button>
                            </form>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="order-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="order-delete-action w-full p-2.5 rounded-xl text-[10px] font-black uppercase transition-all bg-white text-red-600 border border-red-100 hover:bg-red-50">
                                    HAPUS PESANAN
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="list-section-cute p-20 text-center">
                    <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center text-green-200 mx-auto mb-6 text-4xl shadow-inner">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="font-bold text-green-900 text-xl">Belum ada pesanan</h3>
                    <p class="text-green-500 font-medium">Pesanan dari pelanggan akan muncul di sini</p>
                </div>
            @endforelse
        </div>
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

        const statusBadgeClasses = ['status-pending', 'status-diproses', 'status-dimasak', 'status-completed', 'status-cancelled'];
        const ordersLiveRegion = document.getElementById('orders-live-region');
        const bulkSelectToggle = document.getElementById('bulk-select-completed-toggle');
        const bulkDeleteButton = document.getElementById('bulk-delete-completed-btn');
        const bulkDeleteUrl = @json(route('orders.bulk-destroy'));
        const csrfToken = @json(csrf_token());
        let lastServerOrdersMarkup = ordersLiveRegion ? ordersLiveRegion.innerHTML.trim() : '';

        function syncOrdersMarkupSnapshot() {
            lastServerOrdersMarkup = ordersLiveRegion ? ordersLiveRegion.innerHTML.trim() : '';
        }

        function getCompletedSelectableCheckboxes() {
            return [...document.querySelectorAll('.order-select-checkbox')];
        }

        function getCheckedCompletedCheckboxes() {
            return getCompletedSelectableCheckboxes().filter((checkbox) => checkbox.checked);
        }

        function syncBulkActionsState() {
            const allSelectable = getCompletedSelectableCheckboxes();
            const checked = getCheckedCompletedCheckboxes();
            const checkedCount = checked.length;

            if (bulkDeleteButton) {
                bulkDeleteButton.textContent = `HAPUS TERPILIH (${checkedCount})`;
                if (checkedCount === 0) {
                    bulkDeleteButton.className = 'rounded-xl border border-gray-100 bg-gray-50 px-4 py-2 text-xs font-black uppercase text-gray-300 transition-all';
                } else {
                    bulkDeleteButton.className = 'rounded-xl border border-red-100 bg-white px-4 py-2 text-xs font-black uppercase text-red-600 transition-all hover:bg-red-50';
                }
            }

            if (bulkSelectToggle) {
                if (allSelectable.length === 0) {
                    bulkSelectToggle.checked = false;
                    bulkSelectToggle.indeterminate = false;
                    return;
                }

                bulkSelectToggle.checked = checkedCount > 0 && checkedCount === allSelectable.length;
                bulkSelectToggle.indeterminate = checkedCount > 0 && checkedCount < allSelectable.length;
            }
        }

        function updateOrderCardStatus(transactionId, status, statusLabel) {
            if (!transactionId || !status) {
                return;
            }

            const card = document.querySelector(`[data-order-id="${transactionId}"]`);
            if (!card) {
                return;
            }

            card.dataset.currentStatus = status;

            const badge = card.querySelector('.status-badge');
            if (badge) {
                badge.classList.remove(...statusBadgeClasses);
                badge.classList.add(`status-${status}`);
                badge.textContent = (statusLabel || status).toUpperCase();
            }

            const buttons = card.querySelectorAll('.order-status-form button[type="submit"]');
            buttons.forEach((button) => {
                const baseClass = button.dataset.baseClass || '';
                const activeClass = button.dataset.activeClass || '';
                const inactiveClass = button.dataset.inactiveClass || '';
                const isActive = button.value === status;
                const roleClass = button.classList.contains('order-decision-action')
                    ? 'order-decision-action'
                    : (button.classList.contains('order-progress-action') ? 'order-progress-action' : '');

                button.className = `${roleClass} ${baseClass} ${isActive ? activeClass : inactiveClass}`.trim();
            });

            syncOrderActionAvailability(card, status);

            const deleteForm = card.querySelector('.order-delete-form');
            if (deleteForm) {
                const deleteButton = deleteForm.querySelector('.order-delete-action');
                if (deleteButton) {
                    deleteButton.className = 'order-delete-action w-full p-2.5 rounded-xl text-[10px] font-black uppercase transition-all bg-white text-red-600 border border-red-100 hover:bg-red-50';
                }
            }

            syncBulkActionsState();
        }

        function syncOrderActionAvailability(card, status) {
            if (!card) {
                return;
            }

            const allowedTransitions = {
                pending: ['diproses', 'cancelled'],
                diproses: ['dimasak', 'cancelled'],
                dimasak: ['completed'],
                completed: [],
                cancelled: [],
            };

            const allowedTargets = allowedTransitions[status] || [];
            const actionButtons = card.querySelectorAll('.order-status-form button[type="submit"]');

            actionButtons.forEach((button) => {
                const isAllowed = allowedTargets.includes(button.value);
                const isCurrent = button.value === status;

                button.disabled = !isAllowed;
                button.classList.toggle('opacity-60', !isAllowed && !isCurrent);
                button.classList.toggle('cursor-not-allowed', !isAllowed);

                if (isCurrent) {
                    button.disabled = true;
                    button.classList.remove('opacity-60');
                    button.classList.add('ring-2', 'ring-offset-1');
                } else {
                    button.classList.remove('ring-2', 'ring-offset-1');
                }
            });
        }

        async function submitOrderStatus(form, submitter) {
            if (!form || !submitter) {
                return;
            }

            const targetStatus = submitter.value;
            const card = form.closest('[data-order-id]');
            const transactionId = card?.dataset.orderId;
            const badge = card?.querySelector('.status-badge');
            const previousBadgeText = badge ? badge.textContent : '';
            const previousStatusClass = badge
                ? [...badge.classList].find((className) => className.startsWith('status-'))
                : '';

            const buttons = form.querySelectorAll('button[type="submit"]');
            buttons.forEach((button) => button.disabled = true);

            // Optimistic UI: langsung ubah tampilan di klik pertama.
            updateOrderCardStatus(transactionId, targetStatus, targetStatus);

            const formData = new FormData(form);
            formData.set('status', targetStatus);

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
                    throw new Error('Gagal memperbarui status pesanan.');
                }

                const data = await response.json();
                updateOrderCardStatus(data.transaction_id, data.status, data.status_label);
                syncOrdersMarkupSnapshot();

                if (typeof showToast === 'function') {
                    if (data.status === 'cancelled') {
                        showToast('Pesanan ditolak.', 'success');
                    } else if (data.status === 'diproses' && submitter.classList.contains('order-decision-action')) {
                        showToast('Pesanan diterima. Lanjutkan ke proses berikutnya.', 'success');
                    } else {
                        showToast(data.message || 'Status pesanan berhasil diperbarui.', 'success');
                    }
                }
            } catch (error) {
                // Rollback UI jika request gagal.
                if (badge) {
                    badge.classList.remove(...statusBadgeClasses);
                    if (previousStatusClass) {
                        badge.classList.add(previousStatusClass);
                    }
                    badge.textContent = previousBadgeText;
                }

                const previousStatus = previousStatusClass ? previousStatusClass.replace('status-', '') : '';
                if (previousStatus) {
                    updateOrderCardStatus(transactionId, previousStatus, previousBadgeText);
                }

                if (typeof showToast === 'function') {
                    showToast('Gagal memperbarui status pesanan.', 'error');
                }
            } finally {
                const currentStatus = card?.dataset.currentStatus || targetStatus;
                if (card) {
                    syncOrderActionAvailability(card, currentStatus);
                } else {
                    buttons.forEach((button) => {
                        button.disabled = false;
                    });
                }
            }
        }

        function bindOrderStatusForms() {
            document.querySelectorAll('.order-status-form').forEach((form) => {
                if (form.dataset.ajaxBound === 'true') {
                    return;
                }

                form.dataset.ajaxBound = 'true';

                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.addEventListener('click', async (event) => {
                        event.preventDefault();
                        await submitOrderStatus(form, button);
                    });
                });

                // Fallback untuk submit via Enter/aksesibilitas.
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const submitter = event.submitter || form.querySelector('button[type="submit"]');
                    if (submitter) {
                        await submitOrderStatus(form, submitter);
                    }
                });
            });
        }

        function renderEmptyOrdersState() {
            if (!ordersLiveRegion || ordersLiveRegion.children.length > 0) {
                return;
            }

            ordersLiveRegion.innerHTML = `
                <div class="list-section-cute p-20 text-center">
                    <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center text-green-200 mx-auto mb-6 text-4xl shadow-inner">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="font-bold text-green-900 text-xl">Belum ada pesanan</h3>
                    <p class="text-green-500 font-medium">Pesanan dari pelanggan akan muncul di sini</p>
                </div>
            `.trim();
        }

        async function submitOrderDelete(form) {
            if (!form) {
                return;
            }

            const card = form.closest('[data-order-id]');
            const transactionId = card?.dataset.orderId;
            const deleteButton = form.querySelector('button[type="submit"]');

            if (!deleteButton || !transactionId) {
                return;
            }

            const previousText = deleteButton.textContent;
            deleteButton.disabled = true;
            deleteButton.textContent = 'MENGHAPUS...';

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    let errorMessage = 'Gagal menghapus pesanan.';
                    try {
                        const errorData = await response.json();
                        if (errorData?.message) {
                            errorMessage = errorData.message;
                        }
                    } catch (jsonError) {
                        // Ignore parse errors and keep default error message.
                    }
                    throw new Error(errorMessage);
                }

                const data = await response.json();
                const targetCard = document.querySelector(`[data-order-id="${data.transaction_id || transactionId}"]`);
                if (targetCard) {
                    targetCard.remove();
                }

                renderEmptyOrdersState();
                syncBulkActionsState();
                syncOrdersMarkupSnapshot();

                if (typeof showToast === 'function') {
                    showToast(data.message || 'Pesanan selesai berhasil dihapus.', 'success');
                }
            } catch (error) {
                if (typeof showToast === 'function') {
                    showToast(error.message || 'Gagal menghapus pesanan.', 'error');
                }
            } finally {
                deleteButton.disabled = false;
                deleteButton.textContent = previousText;
            }
        }

        async function submitBulkDeleteCompleted() {
            const checked = getCheckedCompletedCheckboxes();
            if (checked.length === 0) {
                if (typeof showToast === 'function') {
                    showToast('Pilih minimal 1 pesanan untuk dihapus.', 'error');
                }
                return;
            }

            if (bulkDeleteButton) {
                bulkDeleteButton.disabled = true;
                bulkDeleteButton.textContent = 'MENGHAPUS...';
            }

            try {
                const formData = new FormData();
                formData.append('_token', csrfToken);
                formData.append('_method', 'DELETE');
                checked.forEach((checkbox) => {
                    formData.append('transaction_ids[]', checkbox.value);
                });

                const response = await fetch(bulkDeleteUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    let errorMessage = 'Gagal menghapus pesanan terpilih.';
                    try {
                        const errorData = await response.json();
                        if (errorData?.message) {
                            errorMessage = errorData.message;
                        }
                    } catch (jsonError) {
                        // Ignore parse errors and keep default error message.
                    }
                    throw new Error(errorMessage);
                }

                const data = await response.json();
                const deletedIds = Array.isArray(data.deleted_ids) ? data.deleted_ids : [];
                deletedIds.forEach((id) => {
                    const card = document.querySelector(`[data-order-id="${id}"]`);
                    if (card) {
                        card.remove();
                    }
                });

                renderEmptyOrdersState();
                syncOrdersMarkupSnapshot();
                syncBulkActionsState();

                if (typeof showToast === 'function') {
                    showToast(data.message || 'Pesanan terpilih berhasil dihapus.', 'success');
                }
            } catch (error) {
                if (typeof showToast === 'function') {
                    showToast(error.message || 'Gagal menghapus pesanan terpilih.', 'error');
                }
            } finally {
                syncBulkActionsState();
            }
        }

        function bindOrderDeleteForms() {
            document.querySelectorAll('.order-delete-form').forEach((form) => {
                if (form.dataset.ajaxBound === 'true') {
                    return;
                }

                form.dataset.ajaxBound = 'true';

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    await submitOrderDelete(form);
                });
            });
        }

        function bindOrderSelectionControls() {
            document.querySelectorAll('.order-select-checkbox').forEach((checkbox) => {
                if (checkbox.dataset.bound === 'true') {
                    return;
                }

                checkbox.dataset.bound = 'true';
                checkbox.addEventListener('change', () => {
                    syncBulkActionsState();
                });
            });

            if (bulkSelectToggle && bulkSelectToggle.dataset.bound !== 'true') {
                bulkSelectToggle.dataset.bound = 'true';
                bulkSelectToggle.addEventListener('change', () => {
                    const shouldCheck = bulkSelectToggle.checked;
                    getCompletedSelectableCheckboxes().forEach((checkbox) => {
                        checkbox.checked = shouldCheck;
                    });
                    syncBulkActionsState();
                });
            }

            if (bulkDeleteButton && bulkDeleteButton.dataset.bound !== 'true') {
                bulkDeleteButton.dataset.bound = 'true';
                bulkDeleteButton.addEventListener('click', async () => {
                    await submitBulkDeleteCompleted();
                });
            }

            syncBulkActionsState();
        }

        function observeRevealElements() {
            document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
        }

        function syncAllOrderActionAvailability() {
            document.querySelectorAll('[data-order-id]').forEach((card) => {
                syncOrderActionAvailability(card, card.dataset.currentStatus || 'pending');
            });
        }

        bindOrderStatusForms();
        bindOrderDeleteForms();
        bindOrderSelectionControls();
        observeRevealElements();
        syncAllOrderActionAvailability();
        syncOrdersMarkupSnapshot();
    });
</script>
@endpush
