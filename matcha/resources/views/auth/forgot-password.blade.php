<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - {{ $appName }}</title>
    <link rel="icon" href="{{ $appLogo ? asset('storage/' . $appLogo) : asset('logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: #f8faf8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .shell {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.06);
        }
        .head {
            background: #76a376;
            color: #fff;
            padding: 42px 28px 28px;
            text-align: center;
        }
        .body {
            padding: 32px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .alert.success { background: #dcfce7; color: #166534; }
        .mode-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }
        .mode-card {
            border: 1px solid #dceee2;
            border-radius: 18px;
            padding: 14px;
            cursor: pointer;
            font-weight: 700;
            color: #5d875d;
            text-align: center;
        }
        .mode-card.active {
            background: #edf8f1;
            border-color: #76a376;
        }
        .field { margin-bottom: 14px; }
        .label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #45654a;
        }
        .input {
            width: 100%;
            border: 1px solid #dceee2;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .btn {
            width: 100%;
            border: none;
            border-radius: 16px;
            padding: 15px;
            background: #5d875d;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
        }
        .hint {
            color: #6b7280;
            font-size: 0.86rem;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .back {
            display: inline-block;
            margin-top: 18px;
            color: #5d875d;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="head">
            <h1>Lupa Password</h1>
            <p>Verifikasi akun dengan email atau WhatsApp</p>
        </div>
        <div class="body">
            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @if(session('status'))
                <div class="alert success">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <p class="hint">Isi nama atau username dulu, lalu cocokkan dengan email atau nomor WhatsApp akun. Setelah cocok, sistem akan mengirim token 6 digit ke email akun.</p>

            <form method="POST" action="{{ route('password.email') }}" x-data="{ method: '{{ old('reset_method', 'email') }}' }">
                @csrf
                <div class="mode-grid">
                    <label class="mode-card" :class="{ 'active': method === 'email' }">
                        <input type="radio" name="reset_method" value="email" x-model="method" hidden>
                        <i class="fas fa-envelope"></i>
                        <div>Via Email</div>
                    </label>
                    <label class="mode-card" :class="{ 'active': method === 'whatsapp' }">
                        <input type="radio" name="reset_method" value="whatsapp" x-model="method" hidden>
                        <i class="fab fa-whatsapp"></i>
                        <div>Via WhatsApp</div>
                    </label>
                </div>

                <div class="field">
                    <label class="label">Nama atau Username</label>
                    <input type="text" name="account_identity" class="input" value="{{ old('account_identity') }}" placeholder="Contoh: budi atau budistore" required>
                </div>

                <div class="field" x-show="method === 'email'">
                    <label class="label">Email Akun</label>
                    <input type="email" name="email" class="input" value="{{ old('email') }}" placeholder="nama@email.com">
                </div>

                <div class="field" x-show="method === 'whatsapp'">
                    <label class="label">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_number" class="input" value="{{ old('whatsapp_number') }}" placeholder="08xxxx atau 62xxxx">
                </div>

                <button type="submit" class="btn">Kirim Token Reset</button>
            </form>

            <a href="{{ route('login') }}" class="back">Kembali ke Login</a>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
