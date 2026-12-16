<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pegawai - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f8fafc;
            color: #111827;
        }

        .navbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 45px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .brand-text h2 {
            font-size: 18px;
            font-weight: 800;
            color: #15803d;
        }

        .brand-text span {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 42px 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #15803d;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            overflow: hidden;
        }

table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
}

th {
    background: #f0fdf4;
    color: #166534;
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    padding: 15px 18px;
}

td {
    padding: 16px 18px;
    border-top: 1px solid #f1f5f9;
    font-size: 13px;
    color: #374151;
    vertical-align: middle;
    overflow-wrap: anywhere;
}

th:nth-child(1), td:nth-child(1) {
    width: 6%;
}

th:nth-child(2), td:nth-child(2) {
    width: 23%;
}

th:nth-child(3), td:nth-child(3) {
    width: 22%;
}

th:nth-child(4), td:nth-child(4) {
    width: 17%;
}

th:nth-child(5), td:nth-child(5) {
    width: 32%;
}

@media (max-width: 700px) {
    .table-wrapper {
        overflow-x: auto;
    }

    table {
        min-width: 700px;
    }
}

        .number {
            width: 50px;
            color: #9ca3af;
        }

        .name {
            font-weight: 600;
            color: #111827;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #9ca3af;
        }

        .toolbar {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
    background: white;
}

.search-box {
    flex: 1;
    min-width: 220px;
    position: relative;
}

.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
}

.search-box input,
.filter-select {
    width: 100%;
    height: 42px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    padding: 0 13px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    background: white;
}

.search-box input {
    padding-left: 40px;
}

.search-box input:focus,
.filter-select:focus {
    border-color: #15803d;
    box-shadow: 0 0 0 3px #15803d15;
}

.filter-select {
    width: 210px;
    cursor: pointer;
}

.filter-button {
    height: 42px;
    padding: 0 18px;
    background: #15803d;
    border: none;
    border-radius: 9px;
    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 14px;
    height: 42px;
    color: #4b5563;
    text-decoration: none;
    font-size: 13px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
}

.group-section + .group-section {
    border-top: 1px solid #e5e7eb;
}

.group-title {
    padding: 17px 20px;
    background: #f8fafc;
    color: #166534;
    font-size: 14px;
    font-weight: 700;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.group-count {
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
}

.table-wrapper {
    overflow-x: auto;
}

@media (max-width: 700px) {
    .toolbar {
        flex-direction: column;
        padding: 15px;
    }

    .filter-select {
        width: 100%;
    }

    .filter-button,
    .reset-button {
        width: 100%;
    }
}

        @media (max-width: 700px) {
            .navbar {
                padding: 0 20px;
            }

            .container {
                padding: 30px 18px;
            }

            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }
        }

        .pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border-top: 1px solid #e5e7eb;
    flex-wrap: wrap;
}

.pagination-info {
    font-size: 12px;
    color: #64748b;
}

.pagination-links nav {
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination-links nav div:first-child {
    display: none;
}

.pagination-links nav div:last-child {
    display: flex;
    align-items: center;
    gap: 5px;
}

.pagination-links a,
.pagination-links span[aria-current="page"] span,
.pagination-links span[aria-disabled="true"] span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 7px;
    border: 1px solid #e5e7eb;
    font-size: 12px;
    text-decoration: none;
    color: #374151;
}

.pagination-links span[aria-current="page"] span {
    background: #15803d;
    color: white;
    border-color: #15803d;
}

.pagination-links a:hover {
    background: #f0fdf4;
    color: #15803d;
}

@media (max-width: 700px) {
    .pagination-container {
        flex-direction: column;
        align-items: flex-start;
    }
}
    </style>
</head>

<body>

<header class="navbar">

    <div class="brand">
        <img src="{{ asset('images/logo.png') }}" class="brand-logo">

        <div class="brand-text">
            <h2>APPOINT</h2>
            <span>Kejaksaan Tinggi Jawa Barat</span>
        </div>
    </div>

</header>

<main class="container">

    <section class="page-header">

        <a href="{{ route('admin.dashboard') }}" class="back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <h1>Data Pegawai</h1>

        <p>Daftar pegawai yang terdaftar dalam sistem APPOINT.</p>

    </section>

 
<div class="table-card">

    <form action="{{ route('admin.pegawai.index') }}" method="GET" class="toolbar">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                name="search"
                placeholder="Cari nama, NIP, NRP, atau email..."
                value="{{ $search }}"
            >
        </div>

        <select name="bidang" class="filter-select">
            <option value="">Semua Bidang</option>
            @foreach ($bidangList as $bidang)
                <option value="{{ $bidang }}" {{ $selectedBidang === $bidang ? 'selected' : '' }}>
                    {{ $bidang }}
                </option>
            @endforeach
        </select>

        
<select name="per_page" class="filter-select">
    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>
        5 Data
    </option>
    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>
        10 Data
    </option>
</select>


        <button type="submit" class="filter-button">
            <i class="fa-solid fa-filter"></i> Terapkan
        </button>

        @if ($search || $selectedBidang)
            <a href="{{ route('admin.pegawai.index') }}" class="reset-button">
                Reset
            </a>
        @endif
    </form>

    @forelse ($pegawai as $namaBidang => $daftarPegawai)
    @php $nomor = $pegawai->firstItem(); @endphp
        <section class="group-section">
            <div class="group-title">
                <span>{{ $namaBidang }}</span>
                <span class="group-count">
                    {{ $daftarPegawai->count() }} pegawai
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>NRP</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftarPegawai as $index => $user)
                            <tr>
                                <td class="number">{{ $nomor++ }}</td>
                                <td class="name">{{ $user->name }}</td>
                                <td>{{ $user->nip ?? '-' }}</td>
                                <td>{{ $user->nrp ?? '-' }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="empty">
            <i class="fa-solid fa-users" style="font-size: 28px; margin-bottom: 12px;"></i>
            <p>
                {{ $search || $selectedBidang
                    ? 'Pegawai tidak ditemukan.'
                    : 'Belum ada pegawai yang terdaftar.' }}
            </p>
        </div>
    @endforelse

    @if ($pegawai->hasPages())
    <div class="pagination-container">
        <div class="pagination-info">
            Menampilkan {{ $pegawai->firstItem() }}–{{ $pegawai->lastItem() }}
            dari {{ $pegawai->total() }} pegawai
        </div>

        <div class="pagination-links">
            {{ $pegawai->links() }}
        </div>
    </div>
@endif

</div>

</main>

</body>
</html>