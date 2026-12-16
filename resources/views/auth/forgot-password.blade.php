<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - APPOINT</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e5f7df, #f9fbe7, #d6efb5);
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.94);
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
        }

        h2 { text-align: center; margin-bottom: 10px; color: #246b31; }
        .desc { text-align: center; color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 25px; }

        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: bold; }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #246b31;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #195324; }
        .message { padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .success { background: #e3f7e7; color: #216b32; }
        .error { background: #fde8e8; color: #a52222; }
        .back { text-align: center; margin-top: 20px; font-size: 13px; }
        .back a { color: #246b31; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Lupa Password?</h2>
        <p class="desc">
            Masukkan email yang terdaftar di APPOINT.
            Kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>

        @if (session('status'))
            <div class="message success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="message error">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">Email Terdaftar</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email kamu"
                required
                autofocus
            >

            <button type="submit">Kirim Link Reset Password</button>
        </form>

        <div class="back">
            <a href="{{ route('login') }}">← Kembali ke halaman login</a>
        </div>
    </div>
</body>
</html>
