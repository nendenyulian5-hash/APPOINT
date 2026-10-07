<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Jadwal Apel - APPOINT</title>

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

        /* NAVBAR */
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
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .brand-text strong {
            display: block;
            color: #087f3e;
            font-size: 17px;
        }

        .brand-text span {
            display: block;
            color: #64748b;
            font-size: 10px;
        }

        .dashboard-link {
            text-decoration: none;
            color: #166534;
            font-size: 13px;
            font-weight: 600;
        }

        /* CONTAINER */
        .container {
            max-width: 1030px;
            margin: 35px auto;
            padding: 0 24px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-title h1 {
            margin: 0 0 6px;
            font-size: 27px;
            color: #111827;
        }

        .page-title p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .add-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            background: #15803d;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .add-button:hover {
            background: #166534;
        }

        /* SUCCESS */
        .success-message {
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* SCHEDULE CARD */
        .schedule-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 17px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, 0.035);
        }

        .schedule-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .schedule-title h3 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #111827;
        }

        .schedule-title p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-aktif {
            background: #dcfce7;
            color: #15803d;
        }

        .status-akan {
            background: #fef3c7;
            color: #b45309;
        }

        .status-selesai {
            background: #f1f5f9;
            color: #64748b;
        }

        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 20px 0 16px;
        }

        /* INFO */
        .schedule-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1.5fr;
            gap: 20px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .info-icon {
            color: #15803d;
            font-size: 15px;
            margin-top: 2px;
            width: 15px;
        }

        .info-label {
            font-size: 9px;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: .3px;
        }

        .info-value {
            font-size: 11px;
            color: #111827;
            font-weight: 500;
        }

        /* BUTTONS */
        .schedule-actions {
            display: flex;
            gap: 8px;
            margin-top: 17px;
        }

        .edit-btn,
        .delete-btn,
        .qr-btn {
            border: none;
            text-decoration: none;
            border-radius: 9px;
            padding: 8px 12px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .edit-btn {
            background: #fef3c7;
            color: #92400e;
        }

        .edit-btn:hover {
            background: #fde68a;
        }

        .delete-btn {
            background: #fee2e2;
            color: #b91c1c;
        }

        .delete-btn:hover {
            background: #fecaca;
        }

        .qr-btn {
            background: #dcfce7;
            color: #15803d;
        }

        .qr-btn:hover {
            background: #bbf7d0;
        }

        /* EMPTY */
        .empty {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 17px;
            padding: 50px 20px;
            text-align: center;
            color: #64748b;
        }

        .empty i {
            font-size: 30px;
            margin-bottom: 12px;
            color: #94a3b8;
        }

        .empty p {
            margin: 0;
            font-size: 13px;
        }

        /* DELETE MODAL */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .modal-overlay.show {
            display: flex;
        }

        .delete-modal {
            width: 420px;
            max-width: calc(100% - 40px);
            background: white;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        }

        .modal-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #fef2f2;
            color: #b91c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .delete-modal h3 {
            margin: 0 0 10px;
            font-size: 18px;
            color: #1f2937;
        }

        .delete-modal p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .delete-modal strong {
            color: #1f2937;
        }

        .modal-warning {
            margin-top: 8px !important;
            font-size: 12px !important;
            color: #94a3b8 !important;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        .modal-actions button {
            border: none;
            border-radius: 9px;
            padding: 10px 18px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .cancel-modal {
            background: #f1f5f9;
            color: #475569;
        }

        .cancel-modal:hover {
            background: #e2e8f0;
        }

        .confirm-delete {
            background: #b91c1c;
            color: white;
        }

        .confirm-delete:hover {
            background: #991b1b;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 18px;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .schedule-info {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .schedule-top {
                flex-direction: column;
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

    <a href="{{ route('admin.dashboard') }}" class="dashboard-link">
        <i class="fa-solid fa-arrow-left"></i>
        &nbsp;Dashboard
    </a>

</header>

<main class="container">

    <div class="page-header">

        <div class="page-title">
            <h1>Kelola Jadwal Apel</h1>
            <p>Tambah dan kelola jadwal apel yang akan dilaksanakan.</p>
        </div>

        <a href="{{ route('admin.jadwal.create') }}" class="add-button">
            <i class="fa-solid fa-plus"></i>
            Tambah Jadwal
        </a>

    </div>


    @if (session('success'))
        <div class="success-message">
            <i class="fa-solid fa-circle-check"></i>
            &nbsp;{{ session('success') }}
        </div>
    @endif


    @forelse ($jadwals as $jadwal)

        @php
            $status = $jadwal->statusOtomatis;
        @endphp

        <div class="schedule-card">

            <div class="schedule-top">

                <div class="schedule-title">

                    <h3>{{ $jadwal->nama_kegiatan }}</h3>

                    <p>
                        {{ $jadwal->deskripsi ?: 'Tidak ada deskripsi.' }}
                    </p>

                </div>


                @if ($status === 'Aktif')

                    <span class="status status-aktif">
                        AKTIF
                    </span>

                @elseif ($status === 'Akan Datang')

                    <span class="status status-akan">
                        AKAN DATANG
                    </span>

                @else

                    <span class="status status-selesai">
                        SELESAI
                    </span>

                @endif

            </div>


            <div class="divider"></div>


            <div class="schedule-info">

                <div class="info-item">

                    <div class="info-icon">
                        <i class="fa-regular fa-calendar"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Tanggal
                        </div>

                        <div class="info-value">
                            {{ $jadwal->tanggal->locale('id')->translatedFormat('d F Y') }}
                        </div>
                    </div>

                </div>


                <div class="info-item">

                    <div class="info-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Waktu
                        </div>

                        <div class="info-value">
                            {{ substr($jadwal->jam_mulai, 0, 5) }}
                            -
                            {{ substr($jadwal->jam_selesai, 0, 5) }}
                        </div>
                    </div>

                </div>


                <div class="info-item">

                    <div class="info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div>
                        <div class="info-label">
                            Lokasi
                        </div>

                        <div class="info-value">
                            {{ $jadwal->lokasi }}
                        </div>
                    </div>

                </div>

            </div>


            <div class="schedule-actions">

                @if ($status === 'Aktif')

                    <a href="{{ route('admin.qr.generate', $jadwal) }}"
                       class="qr-btn">

                        <i class="fa-solid fa-qrcode"></i>
                        Mulai Presensi

                    </a>

                @endif


                <a href="{{ route('admin.jadwal.edit', $jadwal) }}"
                   class="edit-btn">

                    <i class="fa-solid fa-pen"></i>
                    Edit

                </a>


                {{-- TOMBOL HAPUS --}}
                <button type="button"
                        class="delete-btn"
                        onclick="openDeleteModal(
                            '{{ $jadwal->id }}',
                            @js($jadwal->nama_kegiatan)
                        )">

                    <i class="fa-solid fa-trash"></i>
                    Hapus

                </button>

            </div>

        </div>

    @empty

        <div class="empty">

            <i class="fa-regular fa-calendar-xmark"></i>

            <p>
                Belum ada jadwal apel.
            </p>

        </div>

    @endforelse

</main>


{{-- MODAL KONFIRMASI HAPUS --}}

<div class="modal-overlay" id="deleteModal">

    <div class="delete-modal">

        <div class="modal-icon">
            <i class="fa-solid fa-trash-can"></i>
        </div>

        <h3>Hapus Jadwal Apel?</h3>

        <p>
            Apakah Anda yakin ingin menghapus jadwal
            <strong id="deleteScheduleName"></strong>?
        </p>

        <p class="modal-warning">
            Data yang telah dihapus tidak dapat dikembalikan.
        </p>


        <div class="modal-actions">

            <button type="button"
                    class="cancel-modal"
                    onclick="closeDeleteModal()">

                Batal

            </button>


            <form id="deleteForm" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="confirm-delete">

                    Hapus Jadwal

                </button>

            </form>

        </div>

    </div>

</div>


<script>

    function openDeleteModal(id, name) {

        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const nameElement = document.getElementById('deleteScheduleName');

        nameElement.textContent = name;

        form.action = `/admin/jadwal/${id}`;

        modal.classList.add('show');
    }


    function closeDeleteModal() {

        const modal = document.getElementById('deleteModal');

        modal.classList.remove('show');
    }


    // Klik area luar modal untuk menutup

    document.getElementById('deleteModal').addEventListener('click', function(event) {

        if (event.target === this) {
            closeDeleteModal();
        }

    });

</script>

</body>
</html>