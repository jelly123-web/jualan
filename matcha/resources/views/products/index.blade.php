@extends('layouts.app')

@section('title', 'Kelola Menu')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <style>
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.82);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-container {
            background: white;
            width: 100%;
            max-width: 560px;
            border-radius: 30px;
            overflow: hidden;
            animation: fadeInUp 0.3s ease;
        }
    </style>
@endpush

@section('content')
    <div class="cute-container">
        <div class="page-header reveal">
            <p class="text-green-600 font-bold uppercase tracking-wider text-xs mb-1">Manajemen Produk</p>
            <h2 class="font-display text-3xl font-bold text-green-900">Kelola Menu Makanan</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Form Section -->
            <div class="lg:col-span-5 reveal">
                <section class="form-section-cute">
                    <h2 class="form-title-cute">Tambah Menu 🌱</h2>
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="addProductForm">
                        @csrf
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Nama Menu</label>
                            <input type="text" name="name" class="input-cute" placeholder="Contoh: Matcha Cheese Cake" required>
                        </div>

                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Rasa</label>
                            <input type="text" name="category_name" class="input-cute" placeholder="Contoh: Original, Coklat, Vanila" required>
                            <p class="text-[10px] text-green-500 mt-2 ml-2 italic">*Ketik rasa baru atau yang sudah ada</p>
                        </div>

                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Harga (Rp)</label>
                            <input type="number" name="price" class="input-cute" placeholder="Contoh: 25000" required>
                        </div>

                        <div class="form-group-cute mb-6">
                            <label class="label-cute">Foto Menu</label>
                            <div class="relative group">
                                <input type="file" id="productImageInput" name="image" class="hidden" accept="image/*">
                                <div class="flex gap-2">
                                    <label for="productImageInput" class="flex-1 py-8 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                        <i class="fas fa-image text-2xl text-green-300"></i>
                                        <span class="text-[10px] font-bold text-green-700 uppercase">Pilih Foto</span>
                                    </label>
                                    <button type="button" id="product_camera_btn" class="w-20 py-8 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                        <i class="fas fa-camera text-2xl text-green-300"></i>
                                        <span class="text-[10px] font-bold text-green-700 uppercase">Kamera</span>
                                    </button>
                                </div>
                                <div id="product-preview-container" class="hidden mt-4 relative">
                                    <img id="productImagePreview" src="#" class="w-full rounded-2xl border-2 border-white shadow-md">
                                    <button type="button" onclick="resetProductImage()" class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-cute" id="btnSubmitProduct">
                            <i class="fas fa-plus-circle mr-2"></i>
                            <span id="btnTextProduct">Tambah Menu</span>
                        </button>
                    </form>
                </section>
            </div>

            <!-- List Section -->
            <div class="lg:col-span-7 reveal">
                <section class="list-section-cute">
                    <div class="list-header-cute">
                        <span>Daftar Menu Aktif</span>
                        <span class="badge-cute">Total <span id="productCount">{{ count($products) }}</span> menu</span>
                    </div>

                    <div class="space-y-4 max-h-[700px] overflow-y-auto pr-2 custom-scrollbar" id="productList">
                        @foreach($products as $product)
                            <div class="item-card-cute reveal visible">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-green-50 flex-shrink-0">
                                        <img src="{{ asset('storage/' . ($product->image ?? 'products/default.jpg')) }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-green-900 text-lg leading-tight">{{ $product->name }}</h4>
                                        <p class="text-sm text-green-600 font-bold mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] bg-green-50 text-green-700 px-2 py-0.5 rounded-full font-bold uppercase">{{ $product->category->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button 
                                        type="button"
                                        onclick="openEditModal({
                                            id: {{ $product->id }},
                                            name: '{{ addslashes($product->name) }}',
                                            price: {{ $product->price }},
                                            category: '{{ addslashes($product->category->name) }}'
                                        })"
                                        class="btn-icon-cute" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon-cute hover:!bg-red-50 hover:!border-red-100 hover:!text-red-500" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                @if(count($products) == 0)
                    <div class="text-center py-32 opacity-20">
                        <i class="fas fa-utensils text-7xl mb-4"></i>
                        <p class="font-bold text-xl">Dapur masih kosong!</p>
                        <p class="text-sm">Silakan tambahkan menu pertama Anda.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editProductModal" class="fixed inset-0 bg-black/80 z-[1500] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[30px] overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-300">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-green-900 text-lg">Edit Menu</h3>
                <button type="button" onclick="closeEditModal()" class="text-green-700 hover:text-green-900 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="form-group-cute">
                        <label class="label-cute">Nama Menu</label>
                        <input type="text" name="name" id="edit_name" class="input-cute" required>
                    </div>

                    <div class="form-group-cute">
                        <label class="label-cute">Rasa</label>
                        <input type="text" name="category_name" id="edit_category" class="input-cute" required>
                    </div>

                    <div class="form-group-cute">
                        <label class="label-cute">Harga (Rp)</label>
                        <input type="number" name="price" id="edit_price" class="input-cute" required>
                    </div>

                    <div class="form-group-cute">
                        <label class="label-cute">Foto Menu (Biarkan kosong jika tidak diganti)</label>
                        <div class="relative group">
                            <input type="file" id="editProductImageInput" name="image" class="hidden" accept="image/*">
                            <div class="flex gap-2">
                                <label for="editProductImageInput" class="flex-1 py-6 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                    <i class="fas fa-image text-xl text-green-300"></i>
                                    <span class="text-[10px] font-bold text-green-700 uppercase">Pilih Foto</span>
                                </label>
                                <button type="button" id="edit_product_camera_btn" class="w-20 py-6 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/30 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all">
                                    <i class="fas fa-camera text-xl text-green-300"></i>
                                    <span class="text-[10px] font-bold text-green-700 uppercase">Kamera</span>
                                </button>
                            </div>
                            <div id="edit-product-preview-container" class="mt-4 relative hidden">
                                <img id="editProductImagePreview" src="#" class="w-full h-32 object-cover rounded-2xl border-2 border-white shadow-md">
                                <button type="button" onclick="resetEditProductImage()" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg"><i class="fas fa-times text-xs"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-gray-50 flex gap-3">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3.5 bg-white text-gray-500 font-bold rounded-2xl border-2 border-gray-100 hover:bg-gray-100 transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-green-600 text-white font-bold rounded-2xl shadow-lg shadow-green-100 hover:bg-green-700 transition-all">Simpan Perubahan</button>
                </div>
            </form>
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

            // Initialize Photo Manager for Product Image
            if (typeof PhotoManager !== 'undefined') {
                PhotoManager.init('#productImageInput', '#productImagePreview', {
                    ratio: 1, // Menu biasanya kotak
                    cameraBtnSelector: '#product_camera_btn',
                    onComplete: (blob) => {
                        document.getElementById('product-preview-container').classList.remove('hidden');
                        document.querySelector('label[for="productImageInput"]').closest('.flex').classList.add('hidden');
                    }
                });

                // Initialize Photo Manager for Edit Modal
                PhotoManager.init('#editProductImageInput', '#editProductImagePreview', {
                    ratio: 1,
                    cameraBtnSelector: '#edit_product_camera_btn',
                    onComplete: (blob) => {
                        document.getElementById('edit-product-preview-container').classList.remove('hidden');
                        document.querySelector('label[for="editProductImageInput"]').closest('.flex').classList.add('hidden');
                    }
                });
            }

            const form = document.getElementById('addProductForm');
            const btnSubmit = document.getElementById('btnSubmitProduct');
            const btnText = document.getElementById('btnTextProduct');
            const productList = document.getElementById('productList');
            const productCount = document.getElementById('productCount');
            const productImageInput = document.getElementById('productImageInput');

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                btnSubmit.disabled = true;
                btnText.innerText = 'Menyimpan...';

                const formData = new FormData(form);
                
                try {
                    const response = await fetch("{{ route('products.store') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        const product = data.product;
                        const formatter = new Intl.NumberFormat('id-ID');
                        const imgPath = product.image ? `/storage/${product.image}` : '';

                        const productHtml = `
                            <div class="group bg-white border-2 border-green-50 rounded-[30px] p-4 flex gap-4 hover:border-green-200 hover:shadow-xl transition-all duration-500 reveal visible" style="opacity: 1; transform: translateY(0);">
                                <div class="w-24 h-24 rounded-2xl overflow-hidden flex-shrink-0 bg-green-50">
                                    ${product.image ? `<img src="${imgPath}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">` : `
                                        <div class="w-full h-full flex items-center justify-center text-green-200 text-3xl">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    `}
                                </div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="px-3 py-1 rounded-full bg-green-50 text-[10px] font-bold text-green-600 uppercase tracking-wider">
                                                ${product.category.name}
                                            </span>
                                            <button class="text-gray-300 hover:text-red-500 transition-colors">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </div>
                                        <h4 class="font-bold text-green-900 text-sm mb-1 line-clamp-1">${product.name}</h4>
                                        <p class="text-green-600 font-black text-sm">Rp ${formatter.format(product.price)}</p>
                                    </div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <button class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-[10px] hover:bg-green-600 hover:text-white transition-all">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <p class="text-[9px] text-green-400 italic truncate max-w-[100px]">${product.description || 'Tidak ada deskripsi'}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        productList.insertAdjacentHTML('afterbegin', productHtml);
                        productCount.innerText = parseInt(productCount.innerText) + 1;
                        form.reset();
                        resetProductImage();
                        if (typeof showToast !== 'undefined') {
                            showToast('Menu berhasil ditambahkan!');
                        } else {
                            alert('Menu berhasil ditambahkan!');
                        }
                    } else {
                        if (typeof showToast !== 'undefined') {
                            showToast(data.message || 'Gagal menyimpan menu.', 'error');
                        } else {
                            alert(data.message || 'Gagal menyimpan menu.');
                        }
                    }
                } catch (error) {
                    console.error('Error:', error);
                    if (typeof showToast !== 'undefined') {
                        showToast('Terjadi kesalahan sistem.', 'error');
                    } else {
                        alert('Terjadi kesalahan sistem.');
                    }
                } finally {
                    btnSubmit.disabled = false;
                    btnText.innerText = 'Simpan Menu Baru';
                }
            });
        });

        function resetProductImage() {
            document.getElementById('productImageInput').value = "";
            document.getElementById('product-preview-container').classList.add('hidden');
            document.querySelector('label[for="productImageInput"]').closest('.flex').classList.remove('hidden');
        }

        function openEditModal(product) {
            const modal = document.getElementById('editProductModal');
            const form = document.getElementById('editProductForm');
            
            // Set form values
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_category').value = product.category;
            document.getElementById('edit_price').value = product.price;
            
            // Set form action
            form.action = `/products/${product.id}/update`;
            
            // Reset preview
            resetEditProductImage();
            
            // Show modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editProductModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function resetEditProductImage() {
            document.getElementById('editProductImageInput').value = "";
            document.getElementById('edit-product-preview-container').classList.add('hidden');
            document.querySelector('label[for="editProductImageInput"]').closest('.flex').classList.remove('hidden');
        }
    </script>
@endpush
