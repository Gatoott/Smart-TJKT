<html>
<head>
    <title>Smart TJKT - Login & Register</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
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
    </style>
</head>
<body>

@php
    $bukaRegister = $errors->has('name') || $errors->has('email') || old('name');
@endphp

<div class="container">
    <div class="left">
        <img src="{{ asset('image/logo-nobg.png') }}" alt="logo">
        <p>SMART TJKT</p>
    </div>

    <div class="right" style="overflow-x: hidden;">
        
        <div id="form-login" class="form-box {{ !$bukaRegister ? 'active slide-in-left' : '' }}">
            <h2>Login</h2>

            @if(session('error'))
                <div style="color: #ff4d4d; background: rgba(255, 77, 77, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-size: 13px; font-weight: bold;">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div style="color: #10b981; background: rgba(16, 185, 129, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-size: 13px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="/login" method="post">
                @csrf
                <div class="input-box">
                    <input type="text" required name="username" value="{{ old('username') }}">
                    <label>Username</label>
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box password-box">
                    <input type="password" id="password_login" required name="password">
                    <label>Password</label>
                    <i class='bx bx-show' id="toggle_login" onclick="togglePass('password_login', 'toggle_login')"></i>
                </div>

                <button type="submit" class="btn">Login</button>

                <div style="margin-top: 20px; text-align: center; font-size: 13px; color: #ccc;">
                    Belum punya akun? <a href="javascript:void(0)" onclick="pindahForm('register')" style="color: #10b981; text-decoration: none; font-weight: bold;">Daftar di sini</a>
                </div>
            </form>
        </div>


        <div id="form-register" class="form-box {{ $bukaRegister ? 'active slide-in-right' : '' }}">
            <h2>Daftar Akun</h2>

            @if($errors->any() && $bukaRegister)
                <div style="color: #ff4d4d; background: rgba(255, 77, 77, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: left; font-size: 12px; font-weight: bold;">
                    <ul style="margin: 0; padding-left: 15px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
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

                <div class="input-box password-box">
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
// 🔥 FUNGSI BUAT TRANSISI FORM 🔥
function pindahForm(target) {
    const loginBox = document.getElementById('form-login');
    const registerBox = document.getElementById('form-register');

    if (target === 'register') {
        // Sembunyiin login, tampilin register pake animasi geser dari kanan
        loginBox.classList.remove('active', 'slide-in-left', 'slide-in-right');
        registerBox.classList.add('active', 'slide-in-right');
    } else {
        // Sembunyiin register, tampilin login pake animasi geser dari kiri
        registerBox.classList.remove('active', 'slide-in-left', 'slide-in-right');
        loginBox.classList.add('active', 'slide-in-left');
    }
}

// 🔥 FUNGSI BUAT MATA PASSWORD (BISA BUAT 2 FORM) 🔥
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