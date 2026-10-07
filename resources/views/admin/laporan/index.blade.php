<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Presensi - APPOINT</title>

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
            border-collapse: collapse;
        }

        th {
            background: #f0fdf4;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 18px;
            white-space: nowrap;
        }

        td {
            padding: 16px 18px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            color: #374151;
            white-space: nowrap;
        }

        .number {
            color: #9ca3af;
        }

        .name {
            font-weight: 600;
            color: #111827;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 11px;
            font-weight: 700;
        }

        .status.hadir {
    background: #dcfce7;
    color: #166534;
}

.status.sakit {
    background: #fef3c7;
    color: #92400e;
}

.status.izin {
    background: #dbeafe;
    color: #1e40af;
}

.keterangan {
    min-width: 180px;
    max-width: 300px;
    white-space: normal;
    line-height: 1.5;
}

        .empty {
            text-align: center;
            padding: 45px;
            color: #9ca3af;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 20px;
            }

            .container {
                padding: 30px 18px;
            }
        }

        .filter-card,
.summary-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 12px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.filter-group label {
    font-size: 12px;
    font-weight: 600;
    color: #374151;
}

.filter-group select {
    min-width: 130px;
    padding: 11px 13px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    background: white;
    font: inherit;
}

.btn {
    border: none;
    border-radius: 9px;
    padding: 12px 17px;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}

.btn-primary {
    background: #15803d;
    color: white;
}

.btn-print {
    background: #e5e7eb;
    color: #111827;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.summary-item {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 18px;
}

.summary-item span {
    display: block;
    color: #6b7280;
    font-size: 12px;
    margin-bottom: 8px;
}

.summary-item strong {
    font-size: 25px;
    color: #111827;
}

.section-title {
    font-size: 17px;
    margin: 25px 0 14px;
}

@media (max-width: 700px) {
    .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-group select,
    .filter-form .btn {
        width: 100%;
    }
}

@media print {
    body {
        background: white;
    }

    .navbar,
    .back,
    .filter-card,
    .no-print {
        display: none !important;
    }

    .container {
        max-width: none;
        padding: 0;
    }

    .table-card,
    .summary-item {
        border: 1px solid #ccc;
        break-inside: avoid;
    }

    .table-wrapper {
        overflow: visible;
    }

    table {
        font-size: 10px;
    }

    th, td {
        padding: 8px;
        white-space: normal;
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

        <h1>Laporan Presensi</h1>

        <p>Rekapitulasi presensi pegawai pada kegiatan apel.</p>

    </section>

    
<div class="filter-card">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="filter-form">

        <div class="filter-group">
            <label for="bulan">Bulan</label>
            <select name="bulan" id="bulan">
                @foreach (range(1, 12) as $angka)
                    <option value="{{ $angka }}" {{ $bulan == $angka ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($angka)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-group">
            <label for="tahun">Tahun</label>
            <select name="tahun" id="tahun">
                @foreach (range(now()->year - 3, now()->year + 1) as $angka)
                    <option value="{{ $angka }}" {{ $tahun == $angka ? 'selected' : '' }}>
                        {{ $angka }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i> Terapkan
        </button>

        <button type="button" onclick="window.print()" class="btn btn-print">
            <i class="fa-solid fa-print"></i> Cetak / PDF
        </button>
    </form>
</div>

<h2 class="section-title">
    Ringkasan Presensi
    {{ \Carbon\Carbon::create($tahun, $bulan)->translatedFormat('F Y') }}
</h2>

<div class="summary-grid">
    <div class="summary-item">
        <span>Total Hadir</span>
        <strong>{{ $totalHadir }}</strong>
    </div>

    <div class="summary-item">
        <span>Total Izin</span>
        <strong>{{ $totalIzin }}</strong>
    </div>

    <div class="summary-item">
        <span>Total Sakit</span>
        <strong>{{ $totalSakit }}</strong>
    </div>

    <div class="summary-item">
        <span>Total Tidak Hadir</span>
        <strong>{{ $totalTidakHadir }}</strong>
    </div>
</div>

<h2 class="section-title">Rekap Per Pegawai</h2>

<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>NIP</th>
                    <th>Bidang</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Tidak Hadir</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekap as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="name">{{ $data['nama'] }}</td>
                        <td>{{ $data['nip'] }}</td>
                        <td>{{ $data['bidang'] }}</td>
                        <td>{{ $data['hadir'] }}</td>
                        <td>{{ $data['izin'] }}</td>
                        <td>{{ $data['sakit'] }}</td>
                        <td>{{ $data['tidak_hadir'] }}</td>
                        <td><strong>{{ $data['total'] }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada data pada bulan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<h2 class="section-title">Riwayat Presensi</h2>

    <div class="table-card">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Bidang</th>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

@forelse ($presensis as $index => $presensi)
    <tr>
        <td class="number">{{ $index + 1 }}</td>

        <td class="name">
            {{ $presensi->user->name ?? '-' }}
        </td>

        <td>
            {{ $presensi->user->nip ?? '-' }}
        </td>

        <td>
            {{ $presensi->user->bidang ?? '-' }}
        </td>

        <td>
            {{ $presensi->jadwalApel->nama_kegiatan ?? '-' }}
        </td>

        <td>
            {{ $presensi->tanggal_presensi->format('d/m/Y') }}
        </td>

        <td>
            {{ $presensi->jam_presensi }}
        </td>

        <td>
            <span class="status {{ strtolower($presensi->status) }}">
                {{ ucfirst($presensi->status) }}
            </span>
        </td>

        <td class="keterangan">
            {{ $presensi->keterangan ?? '-' }}
        </td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="empty">
            Belum ada data presensi.
        </td>
    </tr>
@endforelse

                </tbody>

            </table>

        </div>

    </div>

</main>

</body>
</html>