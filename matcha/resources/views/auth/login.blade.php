<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login - {{ $appName }} 🍵</title> 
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
            --matcha-powder: #e3f2e9; 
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
            padding: 40px 0; /* Memberi jarak agar tidak terlalu naik */
        } 
 
        .matcha-container { 
            width: 420px; 
            background: var(--white); 
            border-radius: 35px; 
            box-shadow: 0 15px 50px rgba(0,0,0,0.05); 
            overflow: hidden; 
        } 
 
        /* Header Section */ 
        .matcha-header { 
            background-color: var(--matcha-header); 
            padding: 60px 30px 40px; 
            text-align: center; 
            border-radius: 0 0 0 0; /* Reset radius if any */
        } 
 
        .matcha-logo { 
            width: 85px; 
            height: 85px; 
            margin: 0 auto 20px; 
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
            font-size: 2.2rem; 
            font-weight: 700; 
            margin-bottom: 5px; 
        } 
 
        .matcha-subtitle { 
            color: rgba(255,255,255,0.9); 
            font-size: 0.95rem; 
            font-weight: 500; 
        } 
 
        /* Form Section */ 
        .matcha-form-section { 
            padding: 45px 40px; 
        } 
 
        .matcha-form { 
            display: flex; 
            flex-direction: column; 
            gap: 18px; 
        } 
 
        .input-group { 
            position: relative; 
        } 
 
        .matcha-input { 
            width: 100%; 
            padding: 16px 20px; 
            padding-left: 55px; 
            border: 1px solid var(--gray-border); 
            border-radius: 12px; 
            font-size: 1rem; 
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
            left: 22px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #9cd19c; 
            font-size: 1.1rem; 
        } 
 
        /* Options */ 
        .form-options { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin: 5px 0; 
        } 
 
        .checkbox-wrapper { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        } 
 
        .matcha-checkbox { 
            width: 18px; 
            height: 18px; 
            accent-color: var(--matcha-btn); 
            cursor: pointer; 
        } 
 
        .checkbox-label { 
            color: #aaa; 
            font-size: 0.9rem; 
            font-weight: 600; 
        } 
 
        .forgot-link { 
            color: #9cd19c; 
            text-decoration: none; 
            font-size: 0.9rem; 
            font-weight: 700; 
        } 
 
        /* Button */ 
        .matcha-button { 
            width: 100%; 
            padding: 18px; 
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
 
        .signup-section { 
            text-align: center; 
            margin-top: 30px; 
            color: #aaa;
            font-size: 0.9rem;
            font-weight: 600;
        } 
 
        .signup-link { 
            color: #9cd19c; 
            text-decoration: none; 
            font-weight: 700; 
            margin-left: 5px;
        } 

        .alert-error { 
            background-color: #FEE2E2; 
            color: #991B1B; 
            padding: 15px; 
            border-radius: 15px; 
            margin-bottom: 25px; 
            font-size: 0.9rem; 
            font-weight: 700; 
            text-align: center;
        } 
 
        @media (max-width: 480px) { 
            .matcha-container { width: 90%; } 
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
            <p class="matcha-subtitle">Silakan masuk ke akun Anda 🌿</p> 
        </div> 
 
        <div class="matcha-form-section"> 
            @if(session('error'))
                <div class="alert-error">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="matcha-form"> 
                @csrf
                <div class="input-group"> 
                    <input type="text" name="username" class="matcha-input" placeholder="Email atau Username" required> 
                    <i class="fas fa-user input-icon"></i> 
                </div> 
 
                <div class="input-group"> 
                    <input type="password" name="password" class="matcha-input" placeholder="Password" required> 
                    <i class="fas fa-lock input-icon"></i> 
                </div> 

                <div class="form-options"> 
                    <div class="checkbox-wrapper"> 
                        <input type="checkbox" name="remember" id="remember" class="matcha-checkbox"> 
                        <label for="remember" class="checkbox-label">Ingat saya</label> 
                    </div> 
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a> 
                </div> 
 
                <button type="submit" class="matcha-button"> 
                    Masuk
                </button> 
            </form> 
 
            <div class="signup-section"> 
                Belum punya akun? <a href="{{ route('register') }}" class="signup-link">Daftar Sekarang</a> 
            </div> 
        </div> 
    </div> 
    <script>
        (function () {
            fetch('/dashboard', {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html,application/xhtml+xml'
                }
            })
            .then((response) => {
                if (response.ok && !response.redirected) {
                    window.location.replace('/dashboard');
                }
            })
            .catch(() => {});
        })();
    </script>
</body> 
</html>
