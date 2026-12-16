<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - APPOINT</title>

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
        .desc { text-align: center; color: #666; font-size: 14px; margin-bottom: 25px; }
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
        .error { color: #a52222; font-size: 13px; margin: -12px 0 15px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Reset Password</h2>
        <p class="desc">Buat password baru untuk akun APPOINT kamu.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $request->route('token') }}"
            >

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', request()->email) }}"
                required
            >

            <label for="password">Password Baru</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >

            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                required
            >

            <button type="submit">Simpan Password Baru</button>
        </form>
    </div>
</body>
</html>
