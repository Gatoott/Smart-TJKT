<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>

<div class="main">

    <!-- KIRI -->
    <div class="left">
        <h1>SMART TJKT</h1>
        <img src="{{ asset('image/logo-nobg.png') }}" alt="logo">
    </div>

    <!-- KANAN -->
    <div class="wrapper">
        <form action="">
            <h1>Login</h1>

            <div class="input-box">
                <input type="text" required>
                <label>Username</label>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="password" required>
                <label>Password</label>
                <i class='bx bxs-lock-alt'></i>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>

</div>

</body>
</html>