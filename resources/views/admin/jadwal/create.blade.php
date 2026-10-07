<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Jadwal Apel - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, #dcfce7 0, transparent 35%),
                radial-gradient(circle at bottom right, #fef3c7 0, transparent 35%),
                #f8fafc;
            color: #111827;
        }

        .navbar {
            height: 60px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        .brand-text strong {
            display: block;
            color: #087f3e;
            font-size: 17px;
        }

        .brand-text span {
            display: block;
            font-size: 10px;
            color: #64748b;
        }

        .back-link {
            text-decoration: none;
            color: #166534;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .page-title {
            margin-bottom: 24px;
        }

        .page-title h1 {
            margin: 0 0 7px;
            font-size: 28px;
        }

        .page-title p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .required {
            color: #dc2626;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .hint {
            margin-top: 6px;
            font-size: 11px;
            color: #94a3b8;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-save {
            background: #15803d;
            color: white;
        }

        .btn-save:hover {
            background: #166534;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <div class="brand-text">
            <strong>APPOINT</strong>
            <span>Kejaksaan Tinggi Jawa Barat</span>
        </div>
    </div>

    <a href="{{ route('admin.jadwal.index') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</header>

<main class="container">

    <div class="page-title">
        <h1>Tambah Jadwal Apel</h1>
        <p>Tambahkan jadwal apel yang akan dilaksanakan.</p>
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group full">
                    <label>
                        Nama Kegiatan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_kegiatan"
                        value="{{ old('nama_kegiatan') }}"
                        placeholder="Contoh: Apel Pagi"
                        required
                    >
                </div>

                <div class="form-group full">
                    <label>Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        placeholder="Tambahkan deskripsi kegiatan jika diperlukan..."
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>
                        Tanggal <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>
                        Lokasi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        value="{{ old('lokasi') }}"
                        placeholder="Contoh: Lapangan Kejati Jawa Barat"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>
                        Jam Mulai <span class="required">*</span>
                    </label>

                   <input
    type="text"
    name="jam_mulai"
    value="{{ old('jam_mulai') }}"
    placeholder="00:00"
    maxlength="5"
    pattern="([01][0-9]|2[0-3]):[0-5][0-9]"
    inputmode="numeric"
    required
>
</div>

                <div class="form-group">
                    <label>
                        Jam Selesai <span class="required">*</span>
                    </label>

                    <input
    type="text"
    name="jam_selesai"
    value="{{ old('jam_selesai') }}"
    placeholder="00:00"
    maxlength="5"
    pattern="([01][0-9]|2[0-3]):[0-5][0-9]"
    inputmode="numeric"
    required
>
</div>

            <div class="actions">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Jadwal
                </button>
            </div>

        </form>

    </div>

</main>

</body>
</html>