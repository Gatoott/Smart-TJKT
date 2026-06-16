<!DOCTYPE html>
<html lang="id">
<head>
    <title>Smart TJKT - Login & Register</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        html, body {
            height: 100vh;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }
        .form-box {
            display: none; 
            width: 100%;
        }
        .form-box.active {
            display: block;
        }
        
        .slide-in-right {
            animation: slideRight 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }
        .slide-in-left {
            animation: slideLeft 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }
        @keyframes slideRight {
            0% { opacity: 0; transform: translateX(50px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideLeft {
            0% { opacity: 0; transform: translateX(-50px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        .remember-container {
            display: flex; 
            align-items: center; 
            gap: 8px; 
            margin-top: -10px;
            margin-bottom: 25px; 
        }
        .remember-container input {
            cursor: pointer; 
            accent-color: #6366f1;
            width: 15px;
            height: 15px;
        }
        .remember-container label {
            font-size: 13px; 
            color: #ccc; 
            cursor: pointer;
            user-select: none;
        }

        .right {
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-top: 20px;
            padding-bottom: 20px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .right::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body>

@php
    $bukaRegister = $errors->has('name') || $errors->has('email') || old('name');
@endphp

@if(session('error'))
    <div id="toast-error" style="position: fixed; top: 24px; right: 24px; background: #ef4444; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); z-index: 99999; display: flex; align-items: center; gap: 12px; font-weight: 500; font-size: 14px;">
        <i class='bx bx-error-circle' style="font-size: 24px;"></i>
        <span>{{ session('error') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const toastErr = document.getElementById('toast-error');
            if(toastErr) { toastErr.style.transition = 'opacity 0.5s, transform 0.5s'; toastErr.style.opacity = '0'; toastErr.style.transform = 'translateY(-20px)'; setTimeout(() => toastErr.remove(), 500); }
        }, 4000);
    </script>
@endif

@if(session('success'))
    <div id="toast-success" style="position: fixed; top: 24px; right: 24px; background: #10b981; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); z-index: 99999; display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 14px;">
        <i class='bx bx-check-circle' style="font-size: 24px;"></i>
        <span>{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const toastSucc = document.getElementById('toast-success');
            if(toastSucc) { toastSucc.style.transition = 'opacity 0.5s, transform 0.5s'; toastSucc.style.opacity = '0'; toastSucc.style.transform = 'translateY(-20px)'; setTimeout(() => toastSucc.remove(), 500); }
        }, 4000);
    </script>
@endif

@if($errors->any() && $bukaRegister)
    <div id="toast-val" style="position: fixed; top: 24px; right: 24px; background: #ef4444; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); z-index: 99999; display: flex; align-items: flex-start; gap: 12px; font-weight: 500; font-size: 14px; max-width: 350px;">
        <i class='bx bx-error-circle' style="font-size: 24px; margin-top: 2px;"></i>
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 4px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <script>
        setTimeout(() => {
            const toastVal = document.getElementById('toast-val');
            if(toastVal) { toastVal.style.transition = 'opacity 0.5s, transform 0.5s'; toastVal.style.opacity = '0'; toastVal.style.transform = 'translateY(-20px)'; setTimeout(() => toastVal.remove(), 500); }
        }, 5000);
    </script>
@endif

<div class="container">
    <div class="left">
        <img src="{{ asset('image/logo-nobg.png') }}" alt="logo">
        <p>SMART TJKT</p>
    </div>

    <div class="right">
        
        <div id="form-login" class="form-box {{ !$bukaRegister ? 'active slide-in-left' : '' }}">
            <h2>Login</h2>
            
            <form action="/login" method="post">
                @csrf
                <div class="input-box">
                    <input type="text" required name="username" value="{{ old('username') }}">
                    <label>Username</label>
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box password-box" style="margin-bottom: 25px;">
                    <input type="password" id="password_login" required name="password">
                    <label>Password</label>
                    <i class='bx bx-show' id="toggle_login" onclick="togglePass('password_login', 'toggle_login')"></i>
                </div>

                <div class="remember-container">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember Me</label>
                </div>

                <button type="submit" class="btn">Login</button>

                <div style="margin-top: 20px; text-align: center; font-size: 13px; color: #ccc;">
                    Belum punya akun? <a href="javascript:void(0)" onclick="pindahForm('register')" style="color: #10b981; text-decoration: none; font-weight: bold;">Daftar di sini</a>
                </div>
            </form>
        </div>


        <div id="form-register" class="form-box {{ $bukaRegister ? 'active slide-in-right' : '' }}">
            <h2>Daftar Akun</h2>
            
            <form action="/register/proses" method="post">
                @csrf
                <div class="input-box">
                    <input type="text" required name="name" value="{{ old('name') }}">
                    <label>Nama Lengkap</label>
                    <i class='bx bxs-id-card'></i>
                </div>

                <div class="input-box">
                    <input type="text" required name="username" value="{{ old('username') }}">
                    <label>Username</label>
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box">
                    <input type="email" required name="email" value="{{ old('email') }}">
                    <label>Email Valid</label>
                    <i class='bx bxs-envelope'></i>
                </div>

                <div class="input-box password-box" style="margin-bottom: 25px;">
                    <input type="password" id="password_register" required name="password">
                    <label>Password</label>
                    <i class='bx bx-show' id="toggle_register" onclick="togglePass('password_register', 'toggle_register')"></i>
                </div>

                <button type="submit" class="btn">Daftar Sekarang</button>

                <div style="margin-top: 20px; text-align: center; font-size: 13px; color: #ccc;">
                    Sudah mendaftar? <a href="javascript:void(0)" onclick="pindahForm('login')" style="color: #10b981; text-decoration: none; font-weight: bold;">Login di sini</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
function pindahForm(target) {
    const loginBox = document.getElementById('form-login');
    const registerBox = document.getElementById('form-register');

    if (target === 'register') {
        loginBox.classList.remove('active', 'slide-in-left', 'slide-in-right');
        registerBox.classList.add('active', 'slide-in-right');
    } else {
        registerBox.classList.remove('active', 'slide-in-left', 'slide-in-right');
        loginBox.classList.add('active', 'slide-in-left');
    }
}

function togglePass(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.replace("bx-show", "bx-hide");
    } else {
        passwordInput.type = "password";
        icon.classList.replace("bx-hide", "bx-show");
    }
}
</script>

</body>
</html>