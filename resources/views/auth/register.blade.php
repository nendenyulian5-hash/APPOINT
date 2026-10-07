<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - APPOINT</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

body {
    font-family: "inter", sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    overflow-x: hidden;
    position: relative;

    background:
        radial-gradient(circle at 10% 20%, rgba(41, 140, 55, 0.75), transparent 35%),
        radial-gradient(circle at 90% 80%, rgba(224, 219, 8, 0.65), transparent 35%),
        linear-gradient(135deg, #298C37 0%, #E0DB08 55%, #ffffff 100%);
}

/* foto gedung full background */
body::before {
    content: "";
    position: fixed;
    inset: 0;

    background-image: url('/images/gedungkejati.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    opacity: 0.30;
    filter: blur(3px);

    z-index: -1;
    transform: scale(1.03);
}

/* dekorasi lingkaran */
body::after {
    content: "";
    position: fixed;
    width: 260px;
    height: 260px;
    border: 2px solid rgba(41,140,55,0.25);
    border-radius: 50%;
    bottom: -130px;
    right: -80px;
}

        .register-box {
            position: relative;
            width: 460px;
            background: rgba(255,255,255,0.95);
            padding: 42px;
            border-radius: 24px;
            box-shadow:
                0 25px 60px rgba(0,0,0,0.15),
                0 5px 15px rgba(41,140,55,0.12);
            backdrop-filter: blur(10px);
            z-index: 2;
        }

        /* logo */
        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

.logo img {
    width: 85px;
    height: 85px;
    object-fit: contain;
    display: block;
    margin: 0 auto 5px;
}

        .tagline {
            text-align: center;
            color: #6f7d75;
            font-size: 10px;
            margin-top: 0px;
            margin-bottom: 18px;
        }

        h1 {
            text-align: center;
            color: #202b25;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #7c8780;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #26352c;
        }

        label i {
            color: #298C37;
            margin-right: -1px;
            width: 18px;
        }
        input {
            width: 100%;
            padding: 14px 15px;
            border: 1.5px solid #d6e2d9;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            background: #fcfdfc;
            transition: 0.2s;
        }
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 45px;
}

.password-wrapper input::-webkit-textfield-decoration-container {
    visibility: hidden;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
    cursor: pointer;
}

.toggle-password:hover {
    color: #298C37;
}

.field-error {
    display: block;
    color: #b42318;
    font-size: 12px;
    margin-top: 6px;
}

select {
    width: 100%;
    padding: 14px 15px;
    border: 1.5px solid #d6e2d9;
    border-radius: 10px;
    font-size: 14px;
    outline: none;
    background: #fcfdfc;
    color: #26352c;
    transition: 0.2s;
    cursor: pointer;
}

select:focus {
    border-color: #298C37;
    box-shadow: 0 0 0 3px rgba(41,140,55,0.10);
    background: white;
}
        input:focus {
            border-color: #298C37;
            box-shadow: 0 0 0 3px rgba(41,140,55,0.10);
            background: white;
        }

        input::placeholder {
            color: #a8b3ac;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background : #000000;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 8px 18px rgba(41,140,55,0.22);
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 22px rgba(41,140,55,0.28);
        }

        .login {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #7b857f;
        }

        .login a {
            color: #298C37;
            font-weight: bold;
            text-decoration: none;
        }

        .login a:hover {
            text-decoration: underline;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-bottom: 18px;
            background: #fff1f0;
            border: 1px solid #ffd5d2;
            padding: 11px 13px;
            border-radius: 9px;
        }

        /* dekorasi kecil */
        .sparkle {
            position: fixed;
            font-size: 28px;
            z-index: 1;
        }

        .sparkle.one {
            top: 15%;
            right: 12%;
            color: #298C37;
        }

        .sparkle.two {
            bottom: 15%;
            left: 10%;
            color: #E0DB08;
        }

        .mini-text {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #9aa39d;
        }

        @media (max-width: 520px) {
            .register-box {
                width: 100%;
                padding: 30px 25px;
            }

            .logo-name {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="sparkle one">✦</div>
    <div class="sparkle two">✦</div>
    <div class="sparkle three">✦</div>
    <div class="register-box">
    <div class="logo">
    <img src="{{ asset('images/logo.png') }}" alt="Logo HadirApel">
    <div class="tagline">
    </div>
</div>

        <h1>Create an Account</h1>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">
                <i class="fa-regular fa-user"></i>
                    Nama
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                >
            </div>

<div class="form-group">
    <label for="nip">NIP <small>(Opsional)</small></label>
<input
    type="text"
    id="nip"
    name="nip"
    placeholder="Masukkan 18 digit NIP"
    value="{{ old('nip') }}"
    inputmode="numeric"
    maxlength="18"
    pattern="[0-9]{18}"
    title="NIP harus terdiri dari 18 angka"
>
    @error('nip')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="nrp">NRP</label>
    <input
        type="text"
        id="nrp"
        name="nrp"
        placeholder="Masukkan NRP jika ada"
        value="{{ old('nrp') }}"
    >
    @error('nrp')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>


<div class="form-group">
    <label for="bidang">
        <i class="fa-solid fa-building"></i>
        Bidang
    </label>

    <select id="bidang" name="bidang" required>
        <option value="">Pilih Bidang</option>

        @foreach (config('bidang') as $bidang)
            <option value="{{ $bidang }}"
                {{ old('bidang') === $bidang ? 'selected' : '' }}>
                {{ $bidang }}
            </option>
        @endforeach
    </select>

    @error('bidang')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>

            <div class="form-group">
                <label for="email">
                <i class="fa-regular fa-envelope"></i>
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email aktif"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">
                <i class="fa-solid fa-lock"></i>
                    Password
                </label>

                <div class="password-wrapper">
        <input
        type="password"
        id="password"
        name="password"
        placeholder="Minimal 8 karakter"
        required
        >
    <i class="fa-regular fa-eye toggle-password"
       onclick="togglePassword('password', this)"></i>
</div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                <i class="fa-solid fa-lock"></i>
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit">
                Register &nbsp;
            </button>
        </form>

        <div class="login">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>

        <div class="mini-text">
            Sistem Absensi Digital Adhiwicaksana • Kejati Jawa Barat
        </div>

    </div>
<script>
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
</body>
</html>