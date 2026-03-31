<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Daftar Akun - {{ $appName }} 🍵</title> 
    <link rel="icon" href="{{ $appLogo ? asset('storage/' . $appLogo) : asset('logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    @if(($captchaMode ?? 'offline') === 'google' && !empty($captchaSiteKey))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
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
            --white: #ffffff; 
            --gray-text: #888888; 
            --gray-border: #f0f0f0; 
        } 
 
        body { 
            font-family: 'Quicksand', sans-serif; 
            background-color: #f8faf8; 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 40px 0;
        } 
 
        .matcha-container { 
            width: 450px; 
            background: var(--white); 
            border-radius: 35px; 
            box-shadow: 0 15px 50px rgba(0,0,0,0.05); 
            overflow: hidden; 
            margin: 20px;
        } 
 
        .matcha-header { 
            background-color: var(--matcha-header); 
            padding: 50px 30px 30px; 
            text-align: center; 
        } 
 
        .matcha-logo { 
            width: 80px; 
            height: 80px; 
            margin: 0 auto 15px; 
            background: var(--white); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
            position: relative; 
            z-index: 1; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            animation: logoPulse 2s ease-in-out infinite; 
        } 
 
        .matcha-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
 
        .matcha-title { 
            color: var(--white); 
            font-size: 1.8rem; 
            font-weight: 700; 
            margin-bottom: 5px; 
        } 
 
        .matcha-subtitle { 
            color: rgba(255,255,255,0.9); 
            font-size: 0.9rem; 
            font-weight: 500; 
        } 
 
        .matcha-form-section { 
            padding: 35px 40px; 
        } 
 
        .matcha-form { 
            display: flex; 
            flex-direction: column; 
            gap: 15px; 
        } 
 
        .input-group { 
            position: relative; 
        } 
 
        .matcha-input { 
            width: 100%; 
            padding: 14px 20px; 
            padding-left: 50px; 
            border: 1px solid var(--gray-border); 
            border-radius: 12px; 
            font-size: 0.95rem; 
            font-family: 'Quicksand', sans-serif; 
            font-weight: 600; 
            color: #555;
            background: #fafafa;
            transition: all 0.3s ease; 
        } 
 
        .matcha-input:focus { 
            outline: none; 
            border-color: var(--matcha-header); 
            background: var(--white);
        } 
 
        .input-icon { 
            position: absolute; 
            left: 18px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #9cd19c; 
            font-size: 1.1rem; 
        } 
 
        .matcha-button { 
            width: 100%; 
            padding: 16px; 
            background-color: var(--matcha-btn); 
            color: var(--white); 
            border: none; 
            border-radius: 15px; 
            font-size: 1.1rem; 
            font-weight: 700; 
            font-family: 'Quicksand', sans-serif; 
            cursor: pointer; 
            margin-top: 10px;
            transition: opacity 0.3s ease;
        } 
 
        .matcha-button:hover { 
            opacity: 0.9;
        } 
 
        .login-section { 
            text-align: center; 
            margin-top: 25px; 
            color: #aaa;
            font-size: 0.9rem;
            font-weight: 600;
        } 
 
        .login-link { 
            color: #9cd19c; 
            text-decoration: none; 
            font-weight: 700; 
            margin-left: 5px;
        } 

        .alert-error { 
            background-color: #FEE2E2; 
            color: #991B1B; 
            padding: 12px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            font-size: 0.85rem; 
            font-weight: 700; 
            text-align: center;
        } 

        .captcha-box {
            background: #f6fbf7;
            border: 1px solid #d7eadb;
            border-radius: 15px;
            padding: 14px 16px;
        }

        .captcha-label {
            display: block;
            color: #5d875d;
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .captcha-question {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #406040;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
 
        @media (max-width: 480px) { 
            .matcha-container { width: 95%; margin: 10px; } 
        } 
    </style> 
</head> 
<body> 
    <div class="matcha-container"> 
        <div class="matcha-header"> 
            <div class="matcha-logo">
                @if($appLogo)
                    <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo">
                @else
                    🍵
                @endif
            </div> 
            <h1 class="matcha-title">{{ $appName }}</h1> 
            <p class="matcha-subtitle">Bergabunglah dengan komunitas {{ $appName }} 🌿</p> 
        </div> 
 
        <div class="matcha-form-section"> 
            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="matcha-form"> 
                @csrf
                <div class="input-group"> 
                    <input type="text" name="name" class="matcha-input" placeholder="Nama Lengkap" value="{{ old('name') }}" required> 
                    <i class="fas fa-id-card input-icon"></i> 
                </div> 

                <div class="input-group"> 
                    <input type="text" name="username" class="matcha-input" placeholder="Username" value="{{ old('username') }}" required> 
                    <i class="fas fa-user input-icon"></i> 
                </div> 

                <div class="input-group"> 
                    <input type="email" name="email" class="matcha-input" placeholder="Email" value="{{ old('email') }}" required> 
                    <i class="fas fa-envelope input-icon"></i> 
                </div> 

                <div class="input-group"> 
                    <input type="text" name="whatsapp_number" class="matcha-input" placeholder="Nomor WhatsApp" value="{{ old('whatsapp_number') }}"> 
                    <i class="fab fa-whatsapp input-icon"></i> 
                </div> 
 
                <div class="input-group"> 
                    <input type="password" name="password" class="matcha-input" placeholder="Password" required> 
                    <i class="fas fa-lock input-icon"></i> 
                </div> 

                <div class="input-group"> 
                    <input type="password" name="password_confirmation" class="matcha-input" placeholder="Konfirmasi Password" required> 
                    <i class="fas fa-check-double input-icon"></i> 
                </div> 

                @if(($captchaMode ?? 'offline') === 'google')
                    <div class="captcha-box">
                        <span class="captcha-label">Google reCAPTCHA</span>
                        @if(!empty($captchaSiteKey))
                            <div class="g-recaptcha" data-sitekey="{{ $captchaSiteKey }}"></div>
                        @else
                            <p class="text-sm text-red-600 font-semibold">Google reCAPTCHA belum dikonfigurasi.</p>
                        @endif
                    </div>
                @else
                    <div class="captcha-box">
                        <label class="captcha-label" for="captcha_answer">Captcha Offline</label>
                        <div class="captcha-question">
                            <i class="fas fa-shield-alt"></i>
                            <span>{{ $captchaQuestion ?? session('captcha_question') }} = ?</span>
                        </div>
                        <input type="text" name="captcha_answer" id="captcha_answer" class="matcha-input" placeholder="Masukkan hasil penjumlahan" required>
                    </div>
                @endif
 
                <button type="submit" class="matcha-button"> 
                    Daftar Sekarang
                </button> 
            </form> 
 
            <div class="login-section"> 
                Sudah punya akun? <a href="{{ route('login') }}" class="login-link">Masuk Sekarang</a> 
            </div> 
        </div> 
    </div> 
</body> 
</html>
