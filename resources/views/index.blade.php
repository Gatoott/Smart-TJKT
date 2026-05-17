<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="left">
        <img src="{{ asset('image/logo-nobg.png') }}" alt="logo">
        <p>SMART TJKT</p>
    </div>

    <div class="right">
        <h2>Login</h2>

        @if(session('error'))
            <div style="color: #ff4d4d; background: rgba(255, 77, 77, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif
        
        <form action="/login" method="post">
            @csrf
            <div class="input-box">
                <input type="text" required name="username">
                <label>Username</label>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box password-box">
                <input type="password" id="password" required name="password">
                <label>Password</label>
                <i class='bx bx-show' id="togglePassword"></i>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</div>

<script>
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

toggle.onclick = function () {
    if (password.type === "password") {
        password.type = "text";
        this.classList.replace("bx-show", "bx-hide");
    } else {
        password.type = "password";
        this.classList.replace("bx-hide", "bx-show");
    }
}
</script>

</body>
</html>