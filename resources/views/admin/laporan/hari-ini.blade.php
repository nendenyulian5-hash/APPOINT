<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Presensi Hari Ini - APPOINT</title>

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

        .date-info {
            margin-top: 10px;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }

        /* =========================
           SUMMARY
        ========================= */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 28px;
        }

        .summary-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
        }

        .summary-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .summary-item strong {
            font-size: 27px;
            color: #111827;
        }

        .summary-item.hadir {
            border-left: 4px solid #16a34a;
        }

        .summary-item.izin {
            border-left: 4px solid #2563eb;
        }

        .summary-item.sakit {
            border-left: 4px solid #d97706;
        }

        .summary-item.dinas-luar {
            border-left: 4px solid #9333ea;
        }

        .summary-item.tanpa {
            border-left: 4px solid #dc2626;
        }

        /* =========================
           TABLE
        ========================= */

        .section-title {
            font-size: 17px;
            margin: 5px 0 14px;
        }

        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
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
            padding: 14px 18px;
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

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .status.hadir {
            background: #dcfce7;
            color: #166534;
        }

        .status.izin {
            background: #dbeafe;
            color: #1e40af;
        }

        .status.sakit {
            background: #fef3c7;
            color: #92400e;
        }

        .status.dinas-luar {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .status.tanpa-keterangan {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #9ca3af;
        }

        /* =========================
           BUTTON
        ========================= */

        .action-bar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 9px;
            padding: 11px 16px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #15803d;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .kop-surat {
    display: none;
}

@media print {
    .kop-surat {
        display: flex !important;
        align-items: center;
        justify-content: center;
        gap: 18px;
        padding-bottom: 12px;
        margin-bottom: 18px;
        border-bottom: 3px double #000;
        color: #000;
        text-align: center;
    }

    .kop-surat img {
        width: 85px;
        height: 85px;
        object-fit: contain;
    }

    .kop-surat .kop-teks {
        flex: 1;
        padding-right: 85px;
    }

    .kop-surat h2,
    .kop-surat h3,
    .kop-surat p {
        margin: 3px 0;
    }

    .kop-surat h2 {
        font-size: 15px;
        font-weight: normal;
    }

    .kop-surat h3 {
        font-size: 19px;
        font-weight: bold;
    }

    .kop-surat p {
        font-size: 10px;
    }
}
        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            .navbar {
                padding: 0 20px;
            }

            .container {
                padding: 30px 18px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .action-bar {
                justify-content: stretch;
            }

            .action-bar .btn {
                flex: 1;
                justify-content: center;
            }
        }

        /* =========================
           PRINT
        ========================= */

        @media print {

            body {
                background: white;
            }

            .navbar,
            .back,
            .no-print {
                display: none !important;
            }

            .container {
                max-width: none;
                padding: 0;
            }

            .page-header {
                margin-bottom: 20px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .page-header p,
            .date-info {
                font-size: 11px;
            }

            .summary-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
            }

            .summary-item {
                padding: 12px;
                border: 1px solid #ccc;
            }

            .summary-item strong {
                font-size: 20px;
            }

            .table-card {
                border: 1px solid #ccc;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                font-size: 10px;
            }

            th,
            td {
                padding: 7px 8px;
                white-space: normal;
            }

            tr {
                break-inside: avoid;
            }
        }
        .bidang-page {
    display: none;
}

.bidang-page.active {
    display: block;
}

.bidang-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin: 15px 0 25px;
}

#bidangInfo {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

@media print {
    .bidang-pagination {
        display: none !important;
    }

    .bidang-page,
    .bidang-page.active {
        display: block !important;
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

    <!-- HEADER -->
    <section class="page-header">

        <a href="{{ route('admin.dashboard') }}" class="back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <!-- <h1>Laporan Presensi Hari Ini</h1>

        <p>
            Rekapitulasi kehadiran pegawai pada kegiatan apel.
        </p>

        <div class="date-info">
            <i class="fa-regular fa-calendar"></i>
            {{ $tanggal->translatedFormat('l, d F Y') }}
        </div>

    </section> -->

    <!-- ACTION -->
    <div class="action-bar no-print">

        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-chart-column"></i>
            Laporan Bulanan
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary">
            <i class="fa-solid fa-print"></i>
            Cetak / PDF
        </button>

    </div>

    <div class="kop-surat">
    <img
        src="{{ asset('images/logo-kejati.png') }}"
        alt="Logo Kejaksaan"
    >

    <div class="kop-teks">
        <h2>KEJAKSAAN REPUBLIK INDONESIA</h2>
        <h3>KEJAKSAAN TINGGI JAWA BARAT</h3>
        <p>
            Jl. L. L. R.E. Martadinata No. 54,
            Bandung, Jawa Barat 40115
        </p>
    </div>
</div>

    <!-- SUMMARY -->
    <div class="summary-grid">

        <div class="summary-item hadir">
            <div class="summary-label">
                <i class="fa-solid fa-circle-check"></i>
                Hadir
            </div>

            <strong>{{ $totalHadir }}</strong>
        </div>

        <div class="summary-item izin">
            <div class="summary-label">
                <i class="fa-solid fa-file-circle-check"></i>
                Izin
            </div>

            <strong>{{ $totalIzin }}</strong>
        </div>

        <div class="summary-item sakit">
            <div class="summary-label">
                <i class="fa-solid fa-kit-medical"></i>
                Sakit
            </div>

            <strong>{{ $totalSakit }}</strong>
        </div>

        <div class="summary-item dinas-luar">
            <div class="summary-label">
                <i class="fa-solid fa-briefcase"></i>
                Dinas Luar
            </div>

            <strong>{{ $totalDinasLuar }}</strong>
        </div>

        <div class="summary-item tanpa">
            <div class="summary-label">
                <i class="fa-solid fa-circle-xmark"></i>
                Tanpa Keterangan
            </div>

            <strong>{{ $totalTanpaKeterangan }}</strong>
        </div>

    </div>

    <!-- TABLE -->
    
    <!-- TABLE -->
    <h2 class="section-title">
        Daftar Presensi Pegawai
    </h2>

    @php
        $laporanPerBidang = $laporan->groupBy(function ($data) {
            return $data['pegawai']->bidang ?: 'Belum Ditentukan';
        })->sortKeys();
    @endphp

    @forelse ($laporanPerBidang as $bidang => $dataBidang)

    <div class="bidang-page">

        <h3 class="section-title" style="margin-top: 25px;">
            {{ $bidang }}
        </h3>

        <div class="table-card" style="margin-bottom: 22px;">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Bidang</th>
                            <th>Status</th>
                            <th>Jam</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dataBidang as $index => $data)
                            <tr>
                                <td class="number">
                                    {{ $index + 1 }}
                                </td>

                                <td class="name">
                                    {{ $data['pegawai']->name }}
                                </td>

                                <td>
                                    {{ $data['pegawai']->nip ?? '-' }}
                                </td>

                                <td>
                                    {{ $data['pegawai']->bidang ?? '-' }}
                                </td>

                                <td>
                                    <span class="status {{ str_replace(' ', '-', strtolower($data['status'])) }}">
                                        {{ ucwords(str_replace('_', ' ', $data['status'])) }}
                                    </span>
                                </td>

                                <td>{{ $data['jam'] }}</td>

                                <td>{{ $data['keterangan'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
        <div class="table-card">
            <div class="empty">
                Belum ada data pegawai.
            </div>
        </div>
    @endforelse

    <div class="bidang-pagination no-print">
    <button type="button" id="prevBidang" class="btn btn-secondary">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <span id="bidangInfo"></span>

    <button type="button" id="nextBidang" class="btn btn-primary">
         <i class="fa-solid fa-chevron-right"></i>
    </button>
</div>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pages = document.querySelectorAll('.bidang-page');
    const prevButton = document.getElementById('prevBidang');
    const nextButton = document.getElementById('nextBidang');
    const info = document.getElementById('bidangInfo');

    let currentPage = 0;

    function showPage(index) {
        pages.forEach((page, i) => {
            page.classList.toggle('active', i === index);
        });

        info.textContent = `Bidang ${index + 1} dari ${pages.length}`;

        prevButton.disabled = index === 0;
        nextButton.disabled = index === pages.length - 1;
    }

    prevButton.addEventListener('click', function () {
        if (currentPage > 0) {
            currentPage--;
            showPage(currentPage);
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < pages.length - 1) {
            currentPage++;
            showPage(currentPage);
        }
    });

    if (pages.length > 0) {
        showPage(currentPage);
    } else {
        document.querySelector('.bidang-pagination').style.display = 'none';
    }
});
</script>
</body>
</html>