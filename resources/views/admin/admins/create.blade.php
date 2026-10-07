
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin | APPOINT</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7f5;
            color: #253329;
        }
        .navbar {
            background: #298c37;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 { font-size: 20px; }
        .navbar a { color: white; text-decoration: none; font-size: 14px; }
        .container { max-width: 650px; margin: 40px auto; padding: 0 20px; }
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 15px #0000000a;
        }
        h1 { font-size: 23px; margin-bottom: 8px; }
        .subtitle { color: #778178; font-size: 13px; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce3dc;
            border-radius: 8px;
            font: inherit;
            font-size: 13px;
            outline: none;
        }
        input:focus {
            border-color: #298c37;
            box-shadow: 0 0 0 3px #298c371a;
        }
        .error { color: #d52b2b; font-size: 12px; margin-top: 7px; }
        .alert {
            background: #fff0ef;
            color: #b42318;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }
        .btn {
            padding: 12px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-cancel { background: #edf0ed; color: #435047; }
        .btn-submit { background: #298c37; color: white; }
        .btn-submit:hover { background: #20752d; }
        @media(max-width: 600px) {
            .navbar { padding: 16px 20px; }
            .container { margin: 25px auto; }
            .card { padding: 22px 18px; }
            .actions { flex-direction: column-reverse; }
            .actions .btn { text-align: center; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2>APPOINT</h2>
        <a href="{{ route('admin.admins.index') }}">Kembali</a>
    </nav>

    <main class="container">
        <div class="card">
            <h1>Tambah Admin</h1>
            <p class="subtitle">Isi informasi untuk membuat akun admin baru.</p>

            @if($errors->any())
                <div class="alert">
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul style="padding-left: 18px; margin-top: 8px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.admins.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}" placeholder="admin@email.com" required>
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter" required>
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Ulangi password" required>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-cancel">Batal</a>
                    <button type="submit" class="btn btn-submit">Simpan Admin</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>