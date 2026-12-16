
@extends('layouts.pegawai')

@section('title', 'Dashboard Pegawai - APPOINT')

@section('content')
<style>
    .welcome {
        margin-bottom: 25px;
    }

    .welcome h1 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .welcome h1 span {
        color: #15933b;
    }

    .welcome-date {
        color: #8a948d;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .welcome-description {
        color: #7a857e;
        font-size: 14px;
    }

.dashboard-status-card {
    background: linear-gradient(110deg, #2d963d, #78b82d 55%, #d9df08);
    border-radius: 20px;
    padding: 22px 26px;
    min-height: auto;
    color: white;
    box-shadow: 0 10px 25px rgba(41,140,55,.15);
    margin-bottom: 20px;
}

.dashboard-status-date {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 35px;
}

.dashboard-status-date i {
    font-size: 20px;
}

.dashboard-status-label {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.dashboard-status-value {
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 8px;
}

.dashboard-status-description {
    font-size: 13px;
    line-height: 1.5;
}

@media (max-width: 700px) {
    .dashboard-status-card {
        padding: 20px;
        border-radius: 18px;
    }

    .dashboard-status-date {
        font-size: 14px;
        margin-bottom: 30px;
    }

    .dashboard-status-label {
        font-size: 12px;
    }

    .dashboard-status-value {
        font-size: 27px;
    }

    .dashboard-status-description {
        font-size: 12px;
    }
}

    .schedule-card {
        background: #fff;
        border: 1px solid #e8eee8;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
    }

    .schedule-card.clickable {
        cursor: pointer;
        transition: .2s;
    }

    .schedule-card.clickable:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0,0,0,.08);
    }

    .schedule-label {
        font-size: 12px;
        color: #758078;
        margin-bottom: 10px;
    }

    .schedule-title {
        font-size: 19px;
        font-weight: 700;
        color: #26332a;
        margin-bottom: 12px;
    }

    .schedule-detail {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        color: #69746c;
        margin-top: 8px;
    }

    .schedule-action {
        margin-top: 18px;
        color: #16883a;
        font-size: 13px;
        font-weight: 600;
    }

    .schedule-status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 10px;
}

.schedule-status.akan-datang {
    background: #fff4d6;
    color: #a66b00;
}

.schedule-status.aktif {
    background: #e5f6e9;
    color: #218c3a;
}

.schedule-status.selesai {
    background: #eeeeee;
    color: #666;
}

    .empty-schedule {
        color: #69746c;
        font-size: 14px;
        line-height: 1.6;
    }

    .attendance-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #218c3a;
        color: white;
        border-radius: 10px;
        padding: 13px 18px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-top: 12px;
    }

    .attendance-button:hover {
        background: #176f2c;
        color: white;
    }

/* MODAL KONFIRMASI KEHADIRAN */
.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(0, 0, 0, 0.55);
    overflow-y: auto;
}

.modal-overlay.show {
    display: flex;
}

.confirmation-modal {
    background: #fff;
    width: 100%;
    max-width: 500px;
    max-height: 85vh;
    overflow-y: auto;
    border-radius: 16px;
    padding: 24px;
    margin: auto;
    box-sizing: border-box;
    -webkit-overflow-scrolling: touch;
}

/* HEADER MODAL */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: -24px;
    z-index: 10;
    background: white;
    padding: 10px 0;
}

.modal-header h2 {
    font-size: 20px;
    margin: 0;
}

.modal-close {
    border: none;
    background: transparent;
    font-size: 28px;
    cursor: pointer;
}

/* INFORMASI JADWAL */
.modal-info {
    background: #f5f7f5;
    padding: 14px;
    border-radius: 10px;
    margin: 15px 0;
    line-height: 1.8;
}

/* FORM */
.confirmation-modal .form-group {
    margin-bottom: 18px;
}

.confirmation-modal .form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.confirmation-modal select,
.confirmation-modal textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-sizing: border-box;
    font-family: inherit;
}

.modal-confirm {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 9px;
    background: #198754;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

    .form-group {
    margin-top: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #26332a;
    margin-bottom: 8px;
}

.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce5dd;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13px;
    color: #26332a;
    background: #fff;
    outline: none;
}

.form-group select:focus,
.form-group textarea:focus {
    border-color: #218c3a;
    box-shadow: 0 0 0 3px rgba(33, 140, 58, .1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-error {
    margin-top: 15px;
    padding: 12px;
    background: #fff1f1;
    border-radius: 8px;
    color: #c62828;
    font-size: 12px;
}

.form-error p + p {
    margin-top: 5px;
}
.status.dinas-luar {
    background: #f3e8ff;
    color: #7e22ce;
}

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .modal-header h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .modal-close {
        border: 0;
        background: #f1f4f1;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-size: 18px;
    }

    .modal-info {
        color: #68736b;
        font-size: 14px;
        line-height: 1.7;
    }

    .modal-confirm {
        width: 100%;
        margin-top: 20px;
        padding: 12px;
        border: 0;
        border-radius: 10px;
        background: #218c3a;
        color: white;
        font-weight: 600;
    }

    @media (max-width: 700px) {
        .welcome h1 {
            font-size: 21px;
        }

        .schedule-card {
            padding: 19px;
        }

        .attendance-button {
            width: 100%;
        }
    }

.photo-upload {
    width: 100%;
    box-sizing: border-box;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center;
    gap: 8px;
    padding: 18px 14px;
    border: 1.5px dashed #22963c;
    border-radius: 10px;
    background: #f8fcf9;
    cursor: pointer;
    transition: .2s ease;
}

.photo-upload-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 50%;
    background: #e9f6ec;
    color: #22963c;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin: 0 auto;
    font-size: 20px;
}

.photo-upload-text {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center;
    gap: 3px;
    width: 100%;
}

.photo-upload-text strong {
    font-size: 13px;
    color: #22963c;
}

.photo-upload-text span {
    font-size: 11px;
    color: #8a938d;
}

.photo-preview {
    display: none;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    padding: 8px;
    background: #f5f8f6;
    border-radius: 8px;
}

.photo-preview img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 7px;
}

.photo-preview span {
    font-size: 11px;
    color: #68716b;
    word-break: break-all;
}
</style>

<section class="welcome">
    <h1>
        Selamat Datang, <span>{{ Auth::user()->name }}</span> 👋
    </h1>

    <p class="welcome-description">
        {{ auth()->user()->nip ?? '-' }} - {{ auth()->user()->bidang ?? '-' }}
    </p>
</section>

<section class="dashboard-status-card">
    <div class="dashboard-status-date">
        <i class="fa-regular fa-calendar-days"></i>
        {{ now()->locale('en')->translatedFormat('l, j F Y') }}
    </div>

    <div class="dashboard-status-label">
        STATUS PRESENSI HARI INI
    </div>

    <div class="dashboard-status-value">
        @if ($jadwalHariIni->isEmpty())
            Tidak Ada Jadwal
        @elseif ($presensiHariIni)
            {{ ucwords(str_replace('_', ' ', $presensiHariIni->status)) }}
        @else
            Belum Presensi
        @endif
    </div>

    <p class="dashboard-status-description">
        @if ($jadwalHariIni->isEmpty())
            Tidak ada jadwal apel untuk hari ini.
        @elseif ($presensiHariIni)
            Status presensi kamu sudah tercatat hari ini.
        @else
            Kamu memiliki jadwal apel hari ini.
        @endif
    </p>


@if ($jadwalAktif && !$presensiHariIni)
    <a href="{{ route('pegawai.presensi') }}" class="attendance-button">
        <i class="fa-solid fa-qrcode"></i>
        Presensi Sekarang
    </a>
@endif
</section>

@if ($jadwalHariIni->isNotEmpty())
    @foreach ($jadwalHariIni as $jadwal)
        <article class="schedule-card clickable"
            onclick="openConfirmation({{ $jadwal->id }})">
            <div class="schedule-label">Jadwal Apel Hari Ini</div>

            <div class="schedule-title">{{ $jadwal->nama_kegiatan }}</div>

            <div class="schedule-status {{ strtolower(str_replace(' ', '-', $jadwal->status_otomatis)) }}">
                {{ $jadwal->status_otomatis }}
            </div>

            <div class="schedule-detail">
                <i class="fa-regular fa-clock"></i>
                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
            </div>

            <div class="schedule-detail">
                <i class="fa-solid fa-location-dot"></i>
                {{ $jadwal->lokasi }}
            </div>

            <div class="schedule-action">
                <i class="fa-regular fa-calendar-check"></i>
                Konfirmasi kehadiran
            </div>
        </article>

<div class="modal-overlay" id="confirmation-{{ $jadwal->id }}"
    onclick="closeConfirmationOutside(event, {{ $jadwal->id }})">

    <div class="confirmation-modal" onclick="event.stopPropagation()">

        <div class="modal-header">
            <h2>Konfirmasi Kehadiran</h2>
            <button class="modal-close" type="button"
                onclick="closeConfirmation({{ $jadwal->id }})">
                &times;
            </button>
        </div>

        <div class="modal-info">
            <strong>{{ $jadwal->nama_kegiatan }}</strong><br>
            Tanggal:
            {{ $jadwal->tanggal->locale('id')->translatedFormat('d F Y') }}<br>
            Waktu:
            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
            - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}<br>
            Lokasi: {{ $jadwal->lokasi }}
        </div>

        <form action="{{ route('pegawai.konfirmasi') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="jadwal_apel_id" value="{{ $jadwal->id }}">

            <div class="form-group">
                <label for="status-{{ $jadwal->id }}">Status Kehadiran</label>

                <select name="status" id="status-{{ $jadwal->id }}" required>
                    <option value="">Pilih status</option>
                    <option value="sakit" {{ old('status') === 'sakit' ? 'selected' : '' }}>
                        Sakit
                    </option>
                    <option value="izin" {{ old('status') === 'izin' ? 'selected' : '' }}>
                        Izin
                    </option>
                    <option value="dinas_luar" {{ old('status') === 'dinas_luar' ? 'selected' : '' }}>
                        Dinas Luar
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan-{{ $jadwal->id }}">Keterangan</label>

                <textarea
                    name="keterangan"
                    id="keterangan-{{ $jadwal->id }}"
                    rows="4"
                    placeholder="Tuliskan alasan atau keterangan..."
                    required>{{ old('keterangan') }}</textarea>
            </div>

<div class="form-group">
    <label for="bukti-foto-{{ $jadwal->id }}">Bukti Foto</label>

    <label class="photo-upload" for="bukti-foto-{{ $jadwal->id }}">
        <div class="photo-upload-icon">
            <i class="fa-solid fa-camera"></i>
        </div>

        <div class="photo-upload-text">
            <strong>Unggah Bukti Foto</strong>
            <span>JPG, JPEG, PNG, atau WEBP • Maks. 2 MB</span>
        </div>
    </label>

    <input
        type="file"
        name="bukti_foto"
        id="bukti-foto-{{ $jadwal->id }}"
        accept="image/jpeg,image/png,image/webp"
        required
        hidden
        onchange="previewFoto(this, {{ $jadwal->id }})"
    >

    <div class="photo-preview" id="photo-preview-{{ $jadwal->id }}">
        <img id="preview-img-{{ $jadwal->id }}" src="" alt="Preview bukti foto">
        <span id="preview-name-{{ $jadwal->id }}"></span>
    </div>

    
<div class="form-group">
    <label for="lampiran-{{ $jadwal->id }}">Lampiran Dokumen (PDF)</label>

    <label class="photo-upload" for="lampiran-{{ $jadwal->id }}">
        <div class="photo-upload-icon">
            <i class="fa-solid fa-file-pdf"></i>
        </div>

        <div class="photo-upload-text">
            <strong>Unggah Lampiran PDF</strong>
            <span>PDF • Maks. 2 MB • Opsional</span>
        </div>
    </label>

    <input
        type="file"
        name="lampiran"
        id="lampiran-{{ $jadwal->id }}"
        accept=".pdf,application/pdf"
        hidden
        onchange="previewLampiran(this, {{ $jadwal->id }})"
    >

    <div class="photo-preview" id="lampiran-preview-{{ $jadwal->id }}">
        <i class="fa-solid fa-file-pdf"></i>
        <span id="lampiran-name-{{ $jadwal->id }}"></span>
    </div>
</div>

</div>

            @if ($errors->any() && old('jadwal_apel_id') == $jadwal->id)
                <div class="form-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button class="modal-confirm" type="submit">
                Konfirmasi
            </button>
        </form>

    </div>
</div>
    @endforeach
@else
    <section class="schedule-card">
        <div class="schedule-label">Jadwal Apel Hari Ini</div>
        <div class="schedule-title">Belum Ada Jadwal</div>
        <p class="empty-schedule">
            Belum ada kegiatan apel yang dijadwalkan untuk hari ini.
            Silakan cek kembali nanti.
        </p>
    </section>
@endif

<script>
    function openConfirmation(id) {
        document.getElementById('confirmation-' + id).classList.add('show');
    }

    function closeConfirmation(id) {
        document.getElementById('confirmation-' + id).classList.remove('show');
    }

    function closeConfirmationOutside(event, id) {
        if (event.target.id === 'confirmation-' + id) {
            closeConfirmation(id);
        }
    }

    @if ($errors->any() && old('jadwal_apel_id'))
        document.addEventListener('DOMContentLoaded', function () {
            openConfirmation({{ (int) old('jadwal_apel_id') }});
        });
    @endif
</script>
<script>
function previewFoto(input, id) {
    const preview = document.getElementById('photo-preview-' + id);
    const image = document.getElementById('preview-img-' + id);
    const name = document.getElementById('preview-name-' + id);

    if (input.files && input.files[0]) {
        const file = input.files[0];

        image.src = URL.createObjectURL(file);
        name.textContent = file.name;
        preview.style.display = 'flex';
    }
}
function previewLampiran(input, id) {
    const preview = document.getElementById('lampiran-preview-' + id);
    const name = document.getElementById('lampiran-name-' + id);

    if (input.files && input.files[0]) {
        name.textContent = input.files[0].name;
        preview.style.display = 'flex';
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection