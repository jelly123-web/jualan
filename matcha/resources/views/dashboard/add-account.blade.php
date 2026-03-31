@extends('layouts.app')

@section('title', 'Kelola Akun')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Cute Matcha Theme for CIYA's System */
        :root {
            --matcha-cute: #b8e6b8;
            --matcha-medium-cute: #95d295;
            --matcha-dark-cute: #6fa66f;
            --peach: #ffdab9;
            --peach-medium: #ffb89e;
            --cream: #ffffff; /* Ubah ke putih sesuai request */
            --white: #ffffff;
            --text-dark: #555555;
            --text-light: #888888;
            --light-gray: #f5f5f5;
        }

        .manage-user-container {
            font-family: 'Quicksand', sans-serif;
            background-color: var(--cream);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* Form Section */
        .form-section {
            background-color: var(--white);
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            border: 2px solid var(--matcha-cute);
            position: relative;
            overflow: hidden;
            height: fit-content;
        }

        .form-section::before {
            content: "🍵";
            position: absolute;
            top: -15px;
            right: -15px;
            font-size: 5rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        .form-title {
            color: var(--matcha-dark-cute);
            margin-bottom: 2rem;
            font-size: 1.7rem;
            font-weight: 700;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.8rem 1.2rem;
            border: 2px solid var(--light-gray);
            border-radius: 15px;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
            transition: all 0.3s ease;
            background-color: #fcfdfc;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--matcha-medium-cute);
            outline: none;
            box-shadow: 0 0 0 4px rgba(185, 230, 184, 0.4);
            transform: translateY(-2px);
        }

        .form-hint {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 0.5rem;
            display: block;
            text-align: right;
        }

        /* Buttons */
        .btn-cute {
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-family: 'Quicksand', sans-serif;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary-cute {
            background-color: var(--matcha-medium-cute);
            color: var(--white);
            width: 100%;
            box-shadow: 0 5px 15px rgba(149, 210, 149, 0.4);
        }

        .btn-primary-cute:hover {
            background-color: var(--matcha-dark-cute);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(149, 210, 149, 0.5);
        }

        .btn-icon-cute {
            background: none;
            border: none;
            color: var(--peach-medium);
            cursor: pointer;
            padding: 0.5rem;
            margin: 0 0.25rem;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-size: 1.2rem;
        }

        .btn-icon-cute:hover {
            background-color: var(--peach);
            transform: scale(1.2) rotate(5deg);
        }

        /* User List Section */
        .user-list-section {
            background-color: var(--white);
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            border: 2px solid var(--matcha-cute);
        }

        .user-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            color: var(--matcha-dark-cute);
            font-size: 1.7rem;
            font-weight: 700;
            border-bottom: 3px dashed var(--matcha-cute);
            padding-bottom: 1rem;
        }

        .user-count-badge {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 500;
            background-color: #f8fdf9;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
        }

        .user-card-cute {
            background-color: var(--white);
            border: 2px solid var(--light-gray);
            border-radius: 20px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .user-card-cute:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-5px) scale(1.01);
            border-color: var(--matcha-cute);
        }

        .user-avatar-circle {
            width: 50px;
            height: 50px;
            background-color: var(--matcha-cute);
            color: var(--matcha-dark-cute);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            margin-right: 1rem;
        }

        .user-name-text {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.1rem;
            font-size: 1.1rem;
        }

        .user-email-text {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .user-role-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .role-superadmin-cute {
            background-color: var(--matcha-cute);
            color: var(--matcha-dark-cute);
        }

        .role-pemilik-cute {
            background-color: var(--peach);
            color: var(--text-dark);
        }

        .role-admin-cute {
            background-color: #ede9fe;
            color: #6d28d9;
        }

        .role-manager-cute {
            background-color: #e0f2fe;
            color: #0369a1;
        }
        
        .role-user-cute {
            background-color: #e3f2fd;
            color: #1976d2;
        }
    </style>
@endpush

@section('content')
    <div class="cute-container p-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Form Section -->
            <div class="lg:col-span-5 reveal">
                <section class="form-section-cute">
                    <h2 class="form-title-cute">Yuk, Buat Akun Baru! 🌱</h2>
                    
                    @if(session('success'))
                        <div class="bg-green-50 border-2 border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3">
                            <i class="fas fa-check-circle"></i>
                            <span class="font-semibold">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-50 border-2 border-red-100 text-red-700 px-6 py-4 rounded-2xl mb-6">
                            <ul class="text-sm list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('add-account.store') }}" method="POST" id="addAccountForm">
                        @csrf
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Nama Pemilik / Toko</label>
                            <input type="text" name="name" class="input-cute" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Username Akun</label>
                            <input type="text" name="username" class="input-cute" placeholder="Masukkan username" value="{{ old('username') }}" required>
                        </div>
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Alamat Email</label>
                            <input type="email" name="email" class="input-cute" placeholder="email@example.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp_number" class="input-cute" placeholder="08xxxx atau 62xxxx" value="{{ old('whatsapp_number') }}">
                        </div>
                        <div class="form-group-cute mb-5">
                            <label class="label-cute">Password Rahasia</label>
                            <input type="password" name="password" class="input-cute" placeholder="Minimal 8 karakter" required>
                            <p class="text-[10px] text-gray-400 mt-1 ml-2 italic">Min. 8 karakter ya!</p>
                        </div>
                        <div class="form-group-cute mb-6">
                            <label class="label-cute">Pilih Role</label>
                            <select name="role" class="select-cute" required>
                                <option value="pemilik" {{ old('role') == 'pemilik' ? 'selected' : '' }}>Pemilik (Penjual)</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Pembeli)</option>
                                <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary-cute" id="btnSubmit">
                            <span id="btnText">Daftarkan Akun</span>
                        </button>
                    </form>
                </section>
            </div>

            <!-- User List Section -->
            <div class="lg:col-span-7 reveal">
                <section class="list-section-cute">
                    <div class="list-header-cute">
                        <span>Daftar Pengguna</span>
                        <span class="badge-cute">Total <span id="userCount">{{ count($users) }}</span> akun</span>
                    </div>
                    
                    <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2 custom-scrollbar" id="userList">
                        @foreach($users as $user)
                            <div class="item-card-cute reveal visible">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center text-green-600 font-bold text-lg border-2 border-green-100">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-green-900 text-base leading-tight">{{ $user->name }}</h4>
                                        <p class="text-[10px] text-green-600 font-bold uppercase">@<span>{{ $user->username }}</span> • {{ $user->email }}</p>
                                        <span class="inline-block mt-1 text-[9px] font-black uppercase px-2 py-0.5 rounded-full {{ $user->role === 'superadmin' ? 'bg-purple-50 text-purple-600' : ($user->role === 'pemilik' ? 'bg-orange-50 text-orange-600' : ($user->role === 'admin' ? 'bg-violet-50 text-violet-600' : ($user->role === 'manager' ? 'bg-sky-50 text-sky-600' : 'bg-blue-50 text-blue-600'))) }}">
                                            {{ $user->role }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button 
                                        type="button"
                                        onclick="openEditModal({
                                            id: {{ $user->id }},
                                            name: '{{ addslashes($user->name) }}',
                                            username: '{{ addslashes($user->username) }}',
                                            email: '{{ addslashes($user->email) }}',
                                            whatsapp_number: '{{ addslashes($user->whatsapp_number ?? '') }}',
                                            role: '{{ $user->role }}'
                                        })"
                                        class="btn-icon-cute" title="Edit">
                                        <i class="fas fa-pen text-sm"></i>
                                    </button>
                                    
                                    @if($user->id !== Auth::id())
                                    <form action="{{ route('add-account.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon-cute hover:!bg-red-50 hover:!text-red-500 hover:!border-red-100" title="Hapus">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="fixed inset-0 bg-black/80 z-[1500] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[30px] overflow-hidden shadow-2xl animate-in fade-in zoom-in duration-300">
            <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-green-900 text-lg">Edit Akun User</h3>
                <button type="button" onclick="closeEditModal()" class="text-green-700 hover:text-green-900 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="form-group">
                        <label class="form-label">Nama Pemilik / Toko</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username Akun</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" id="edit_whatsapp_number" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pilih Role</label>
                        <select name="role" id="edit_role" class="form-select" required>
                            <option value="pemilik">Pemilik (Penjual)</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="user">User (Pembeli)</option>
                            <option value="superadmin">Super Admin</option>
                        </select>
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

            // AJAX Submission for Add Account
            const form = document.getElementById('addAccountForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const userList = document.getElementById('userList');
            const userCount = document.getElementById('userCount');

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                btnSubmit.disabled = true;
                btnText.innerText = 'Menyimpan...';

                const formData = new FormData(form);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        const user = data.user;
                        const roleClass = user.role === 'superadmin'
                            ? 'role-superadmin-cute'
                            : (user.role === 'pemilik'
                                ? 'role-pemilik-cute'
                                : (user.role === 'admin'
                                    ? 'role-admin-cute'
                                    : (user.role === 'manager' ? 'role-manager-cute' : 'role-user-cute')));
                        
                        const newUserHtml = `
                            <div class="user-card-cute reveal visible" style="opacity: 1; transform: translateY(0);">
                                <div class="flex items-center">
                                    <div class="user-avatar-circle">
                                        ${user.name.substring(0, 1).toUpperCase()}
                                    </div>
                                    <div class="user-info">
                                        <div class="user-name-text">${user.name}</div>
                                        <div class="user-email-text">@<span>${user.username}</span> • ${user.email}</div>
                                        <span class="user-role-badge ${roleClass}">
                                            ${user.role}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button 
                                        type="button"
                                        onclick="openEditModal({
                                            id: ${user.id},
                                            name: '${user.name.replace(/'/g, "\\'")}',
                                            username: '${user.username.replace(/'/g, "\\'")}',
                                            email: '${user.email.replace(/'/g, "\\'")}',
                                            whatsapp_number: '${(user.whatsapp_number ?? '').replace(/'/g, "\\'")}',
                                            role: '${user.role}'
                                        })"
                                        class="btn-icon-cute" title="Edit">✏️</button>
                                    
                                    <form action="/add-account/${user.id}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?')">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn-icon-cute" title="Hapus">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        `;
                        
                        userList.insertAdjacentHTML('afterbegin', newUserHtml);
                        userCount.innerText = parseInt(userCount.innerText) + 1;
                        form.reset();
                        showToast('Akun berhasil didaftarkan!');
                    } else {
                        let errorMsg = 'Gagal menyimpan data.';
                        if (data.errors) {
                            errorMsg = Object.values(data.errors).flat().join('\n');
                        }
                        showToast(errorMsg, 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan sistem.', 'error');
                } finally {
                    btnSubmit.disabled = false;
                    btnText.innerText = 'Daftarkan Akun';
                }
            });
        });

        function openEditModal(user) {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');
            
            // Set form values
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_username').value = user.username;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_whatsapp_number').value = user.whatsapp_number ?? '';
            document.getElementById('edit_role').value = user.role;
            document.getElementById('edit_password').value = ""; // Clear password field
            
            // Set form action
            form.action = `/add-account/${user.id}/update`;
            
            // Show modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editUserModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endpush
