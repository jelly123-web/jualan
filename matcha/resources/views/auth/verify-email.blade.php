<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - {{ $appName }}</title>
    <link rel="icon" href="{{ $appLogo ? asset('storage/' . $appLogo) : asset('logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --matcha-header: #76a376;
            --matcha-btn: #5d875d;
            --matcha-btn-light: #edf6ef;
            --white: #ffffff;
            --gray-text: #6b7280;
            --gray-border: #e5efe8;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f8faf8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
        }

        .verify-container {
            width: 100%;
            max-width: 520px;
            background: var(--white);
            border-radius: 32px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .verify-header {
            background-color: var(--matcha-header);
            padding: 48px 30px 28px;
            text-align: center;
            color: var(--white);
        }

        .verify-logo {
            width: 82px;
            height: 82px;
            margin: 0 auto 18px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .verify-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .verify-body {
            padding: 36px 34px;
        }

        .verify-body h1 {
            font-size: 1.8rem;
            color: #1f2937;
            margin-bottom: 12px;
        }

        .verify-body p {
            color: var(--gray-text);
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .verify-note {
            background: #f6fbf7;
            border: 1px solid var(--gray-border);
            border-radius: 18px;
            padding: 16px 18px;
            margin-bottom: 22px;
        }

        .verify-alert {
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 0.92rem;
        }

        .verify-alert.success {
            background: #dcfce7;
            color: #166534;
        }

        .verify-actions {
            display: grid;
            gap: 12px;
        }

        .verify-button {
            width: 100%;
            border: none;
            border-radius: 14px;
            padding: 15px 16px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Quicksand', sans-serif;
            cursor: pointer;
        }

        .verify-button.primary {
            background: var(--matcha-btn);
            color: #fff;
        }

        .verify-button.secondary {
            background: var(--matcha-btn-light);
            color: var(--matcha-btn);
            border: 1px solid var(--gray-border);
        }

        .verify-user {
            font-weight: 700;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="verify-container">
        <div class="verify-header">
            <div class="verify-logo">
                @if($appLogo)
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo">
                @else
                    <i class="fas fa-envelope-open-text" style="color:#76a376;font-size:2rem;"></i>
                @endif
            </div>
            <h2>{{ $appName }}</h2>
            <p>Konfirmasi email sebelum masuk ke aplikasi</p>
        </div>

        <div class="verify-body">
            @if(session('status'))
                <div class="verify-alert success">{{ session('status') }}</div>
            @endif

            <h1>Verifikasi Email</h1>
            <p>Akun sudah dibuat, tetapi akses aplikasi masih dikunci sampai email diverifikasi.</p>

            <div class="verify-note">
                <p>Kami telah mengirim link verifikasi ke <span class="verify-user">{{ auth()->user()->email }}</span>.</p>
                <p>Klik link di email tersebut, lalu kembali login atau refresh halaman ini.</p>
            </div>

            <div class="verify-actions">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="verify-button primary">Kirim Ulang Email Verifikasi</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="verify-button secondary">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
