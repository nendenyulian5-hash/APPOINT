
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin | APPOINT</title>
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
        .container { max-width: 1100px; margin: 35px auto; padding: 0 20px; }
        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .heading h1 { font-size: 24px; }
        .heading p { color: #778178; font-size: 13px; margin-top: 7px; }
        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 8px;
            background: #298c37;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }
        .btn:hover { background: #20752d; }
table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
}

th, td {
    padding: 15px 18px;
    text-align: left;
    border-top: 1px solid #f1f5f9;
    font-size: 13px;
    color: #374151;
    overflow-wrap: anywhere;
}

th:nth-child(1),
td:nth-child(1) {
    width: 6%;
}

th:nth-child(2),
td:nth-child(2) {
    width: 23%;
}

th:nth-child(3),
td:nth-child(3) {
    width: 22%;
}

th:nth-child(4),
td:nth-child(4) {
    width: 17%;
}

th:nth-child(5),
td:nth-child(5) {
    width: 32%;
}
        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #e4f3e6;
            color: #236c30;
            font-size: 13px;
        }
        .empty { text-align: center; color: #7b857d; padding: 30px; }
        @media(max-width: 600px) {
            .navbar { padding: 16px 20px; }
            .container { margin: 25px auto; }
            .heading h1 { font-size: 21px; }
            .table-card { padding: 12px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2>APPOINT</h2>
        <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
    </nav>

    <main class="container">
        <div class="heading">
            <div>
                <h1>Manajemen Admin</h1>
                <p>Kelola akun administrator APPOINT.</p>
            </div>
            <a href="{{ route('admin.admins.create') }}" class="btn">+ Tambah Admin</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Admin</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td><span class="badge">Admin</span></td>
                            <td>{{ $admin->created_at?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>