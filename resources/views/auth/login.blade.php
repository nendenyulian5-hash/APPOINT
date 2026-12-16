<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - APPOINT</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;

            /* Background lama tetap dipertahankan */
            background:
                radial-gradient(circle at top left, #e0db08 0%, transparent 35%),
                radial-gradient(circle at bottom right, #298c37 0%, transparent 40%),
                linear-gradient(135deg, #f8f8e8, #e9f3e7);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: url('/images/gedungkejati.jpeg') center/cover no-repeat;
            filter: blur(3px);
            opacity: .30;
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            padding: 40px;
            background: rgba(255, 255, 255, .92);
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .12);
        }

        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 18px;
        }

        .logo img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        h2 {
            text-align: center;
            color: #245c2b;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 44px;
            border: 1px solid #ddd;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
            transition: .2s;
            background: #fff;
        }

        .input-wrapper input:focus {
            border-color: #298c37;
            box-shadow: 0 0 0 3px rgba(41, 140, 55, .12);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777;
            cursor: pointer;
            padding: 5px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #555;
            margin: 4px 0 22px;
        }

        .remember input {
            accent-color: #298c37;
            width: 15px;
            height: 15px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #298c37;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-login:hover {
            background: #216d2c;
            transform: translateY(-1px);
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #666;
        }

        .register-link a {
            color: #298c37;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f5c2c2;
        }

        .alert-success {
            background: #eaf7ec;
            color: #216d2c;
            border: 1px solid #b7dfbe;
        }

        @media (max-width: 520px) {
            body {
                padding: 16px;
            }

            .login-container {
                padding: 28px 22px;
                border-radius: 18px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        <h2>Welcome Back!</h2>
        <p class="subtitle">Silakan masuk ke akun APPOINT Anda</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="identity">Email atau NIP</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input
                        type="text"
                        id="identity"
                        name="identity"
                        placeholder="Masukkan email atau NIP"
                        value="{{ old('identity') }}"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password">
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Remember Me
            </label>

            <div style="text-align: right; margin: -12px 0 20px;">
                <a href="{{ route('password.request') }}"
                style="color: #298c37; font-size: 13px; text-decoration: none;">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

        <p class="register-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>