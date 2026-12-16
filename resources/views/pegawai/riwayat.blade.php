@extends('layouts.pegawai')

@section('title', 'Riwayat Presensi - APPOINT')

@section('content')
    <style>

/* HEADER JUDUL + TOMBOL KEMBALI */
.page-title-row {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.page-title-row h1 {
    font-size: 27px;
    font-weight: 700;
    color: #14251e;
    margin: 0;
    line-height: 1.3;
}

.back-icon {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    color: #009b4d;
    text-decoration: none;
    font-size: 17px;
}

.back-icon:hover {
    color: #007d3e;
}

.page-header {
    margin-bottom: 24px;
}

.page-header p {
    color: #708078;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 600px) {
    .page-title-row h1 {
        font-size: 24px;
    }

    .back-icon {
        font-size: 16px;
    }
}

        /* RIWAYAT CARD */
        .history-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #edf1ee;
            max-width: 850px;
            border-radius: 16px;
            padding: 22px 25px;
            margin-bottom: 16px;
            box-shadow: 0 8px 28px rgba(31, 65, 46, 0.07);
            transition: all 0.25s ease;
        }

        .history-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(31, 65, 46, 0.10);
        }

        .history-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .history-title h2 {
            font-size: 16px;
            font-weight: 700;
            color: #172b22;
            margin-bottom: 6px;
        }

        .history-date {
            color: #7a8780;
            font-size: 11px;
        }

        /* STATUS */
        .status {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 999px;
            background: #edf9f1;
            color: #009b4d;
            font-size: 11px;
            font-weight: 600;
        }

        .status i {
            font-size: 9px;
        }

        /* INFO */
        .history-info {
            display: flex;
            flex-direction: column;
            gap: 11px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #eef2ef;
        }

        .status.hadir {
    background: #edf9f1;
    color: #009b4d;
}

.status.sakit {
    background: #fff7d6;
    color: #a16207;
}

.status.izin {
    background: #eaf2ff;
    color: #2563eb;
}

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #53635b;
            font-size: 11px;
            line-height: 1.5;
        }

        .info-item i {
            width: 18px;
            text-align: center;
            color: #009b4d;
            font-size: 13px;
            margin-top: 2px;
        }

        /* EMPTY */
        .empty-state {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #edf1ee;
            border-radius: 18px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 8px 28px rgba(31, 65, 46, 0.05);
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 17px;
            border-radius: 16px;
            background: #edf9f1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #009b4d;
            font-size: 23px;
        }

        .empty-state h3 {
            font-size: 15px;
            color: #37483f;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 12px;
            color: #8a958f;
        }

        @media (max-width: 600px) {
    .history-card {
        padding: 18px 16px;
        border-radius: 16px;
        margin-bottom: 14px;
    }

    .history-top {
        gap: 8px;
    }

    .history-title h2 {
        font-size: 15px;
    }

    .history-date {
        font-size: 11px;
    }

    .status {
        font-size: 10px;
        padding: 7px 9px;
        gap: 5px;
    }

    .status i {
        font-size: 9px;
    }

    .history-info {
        gap: 10px;
        margin-top: 14px;
        padding-top: 12px;
    }

    .info-item {
        font-size: 12px;
        gap: 10px;
    }

    .info-item i {
        width: 18px;
        font-size: 14px;
    }

    .empty-state {
        padding: 40px 20px;
    }
}
    </style>

<div class="page-header">
    <div class="page-title-row">
        <a href="{{ route('pegawai.dashboard') }}" class="back-icon">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1>Riwayat Presensi</h1>
    </div>

    <p>Daftar kehadiran Anda pada kegiatan apel.</p>
</div>


    @forelse ($presensis as $presensi)

        <div class="history-card">

            <div class="history-top">

                <div class="history-title">
                    <h2>
                        {{ $presensi->jadwalApel->nama_kegiatan }}
                    </h2>

                    <div class="history-date">
                        {{ $presensi->tanggal_presensi->locale('id')->translatedFormat('l, d F Y') }}
                    </div>
                </div>

<div class="status {{ str_replace('_', '-', strtolower($presensi->status)) }}">
    @if ($presensi->status === 'hadir')
        <i class="fa-solid fa-circle-check"></i>
    @elseif ($presensi->status === 'sakit')
        <i class="fa-solid fa-notes-medical"></i>
    @elseif ($presensi->status === 'izin')
        <i class="fa-solid fa-envelope"></i>
    @elseif ($presensi->status === 'dinas_luar')
        <i class="fa-solid fa-briefcase"></i>
    @else
        <i class="fa-solid fa-circle-question"></i>
    @endif

    {{ ucwords(str_replace('_', ' ', $presensi->status)) }}
</div>

            </div>


            <div class="history-info">

                <div class="info-item">
                    <i class="fa-regular fa-clock"></i>

                    <span>
                        {{ \Carbon\Carbon::parse($presensi->jam_presensi)->format('H:i') }}
                        WIB
                    </span>
                </div>


                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        {{ $presensi->lokasi ?? 'Lokasi tidak tersedia' }}
                    </span>
                </div>

                @if (in_array($presensi->status, ['sakit', 'izin', 'dinas_luar']))
    <div class="info-item">
        <i class="fa-solid fa-file-lines"></i>
        <span>
            <strong>Keterangan:</strong>
            {{ $presensi->keterangan ?? '-' }}
        </span>
    </div>
@endif

            </div>

        </div>

    @empty

        <div class="empty-state">

            <div class="empty-icon">
                <i class="fa-regular fa-calendar-check"></i>
            </div>

            <h3>Belum Ada Riwayat Presensi</h3>

            <p>
                Riwayat kehadiran Anda akan muncul setelah melakukan presensi apel.
            </p>

        </div>

    @endforelse

</div>

@endsection