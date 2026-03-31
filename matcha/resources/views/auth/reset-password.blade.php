<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - {{ $appName }}</title>
    <link rel="icon" href="{{ $appLogo ? asset('storage/' . $appLogo) : asset('logo.png') }}" type="image/png">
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
            max-width: 460px;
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
        .body { padding: 32px; }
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
            margin-top: 8px;
        }
        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .info {
            background: #edf8f1;
            color: #1f5130;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: 700;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="head">
            <h1>Password Baru</h1>
            <p>Masukkan token email dan password baru</p>
        </div>
        <div class="body">
            @if(session('status'))
                <div class="info">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="info">
                Token reset telah dikirim ke email: <strong>{{ $maskedEmail }}</strong>
            </div>

            <form method="POST" action="{{ route('password.update.manual') }}">
                @csrf
                <div class="field">
                    <label class="label">Token Reset 6 Digit</label>
                    <input type="text" name="token" class="input" value="{{ old('token') }}" maxlength="6" required>
                </div>
                <div class="field">
                    <label class="label">Password Baru</label>
                    <input type="password" name="password" class="input" required>
                </div>
                <div class="field">
                    <label class="label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="input" required>
                </div>
                <button type="submit" class="btn">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</body>
</html>
