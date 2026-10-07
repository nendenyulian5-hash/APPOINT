@extends('layouts.pegawai')

@section('title', 'Jadwal Apel - APPOINT')

@section('content')

<style>

        /* HEADER */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #14251e;
        }

        .page-header p {
            color: #708078;
            font-size: 13px;
            line-height: 1.6;
        }

        /* CARD */
        .schedule-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #edf1ee;
            border-radius: 18px;
            padding: 26px 28px;
            margin-bottom: 18px;
            box-shadow: 0 8px 28px rgba(31, 65, 46, 0.07);
            transition: all 0.25s ease;
        }

        .schedule-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(31, 65, 46, 0.10);
        }

        .schedule-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .schedule-title {
            min-width: 0;
        }

        .schedule-title h2 {
            font-size: 18px;
            font-weight: 700;
            color: #172b22;
            margin-bottom: 7px;
        }

        .schedule-description {
            font-size: 13px;
            color: #7a8780;
            line-height: 1.6;
        }

        /* STATUS */
        .status {
            flex-shrink: 0;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status.upcoming {
            background: #edf9f1;
            color: #009b4d;
        }

        .status.active {
            background: #fff8df;
            color: #b98200;
        }

        .status.finished {
            background: #f1f3f2;
            color: #78827d;
        }

        /* INFO */
        .schedule-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eef2ef;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            color: #53635b;
            line-height: 1.5;
        }

        .info-item i {
            width: 18px;
            color: #009b4d;
            font-size: 13px;
            text-align: center;
            margin-top: 2px;
        }

        /* EMPTY */
        .empty-state {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #edf1ee;
            border-radius: 18px;
            padding: 55px 30px;
            text-align: center;
            color: #7a8780;
            box-shadow: 0 8px 28px rgba(31, 65, 46, 0.05);
        }

        .empty-state i {
            font-size: 30px;
            margin-bottom: 14px;
            color: #a8b4ad;
        }

        .empty-state p {
            font-size: 13px;
        }

        /* RESPONSIVE MOBILE */
@media (max-width: 600px) {
    .container {
        padding: 0 16px;
    }

    .back-link {
        font-size: 13px;
        margin-bottom: 20px;
    }

    .page-header {
        margin-bottom: 22px;
    }

    .page-header h1 {
        font-size: 24px;
        margin-bottom: 8px;
    }

    .page-header p {
        font-size: 13px;
        line-height: 1.5;
    }

    .schedule-card {
        padding: 20px 18px;
        border-radius: 22px;
        margin-bottom: 20px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.10);
    }

    .schedule-card:hover {
        transform: none;
    }

    .schedule-top {
        align-items: flex-start;
        gap: 10px;
    }

    .schedule-title h2 {
        font-size: 19px;
        line-height: 1.3;
        margin-bottom: 3px;
    }

    .schedule-description {
        font-size: 13px;
        line-height: 1.4;
    }

    .status {
        font-size: 11px;
        padding: 8px 12px;
    }

    .status.upcoming {
        background: #f47721;
        color: #111;
    }

    .status.active {
        background: #80d653;
        color: #111;
    }

    .status.finished {
        background: #dedede;
        color: #222;
    }

    .schedule-info {
        gap: 20px;
        margin-top: 14px;
        padding-top: 20px;
    }

    .info-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13px;
    color: #53635b;
    line-height: 1.5;
    }

   .info-item i {
    width: 18px;
    font-size: 15px;
    color: #009b4d;
    text-align: center;
    margin-top: 2px;
    }

    .empty-state {
        padding: 40px 20px;
    }
}

@media (max-width: 380px) {
    .schedule-card {
        padding: 18px 14px;
    }

    .schedule-top {
        gap: 6px;
    }

    .schedule-title h2 {
        font-size: 17px;
    }

    .status {
        font-size: 10px;
        padding: 7px 9px;
    }

    .info-item {
        font-size: 13px;
    }
}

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

@media (max-width: 600px) {
    .page-title-row h1 {
        font-size: 24px;
    }

    .back-icon {
        font-size: 16px;
    }
}
</style>


<div class="container">

<div class="page-title-row">
    <a href="{{ route('pegawai.dashboard') }}" class="back-icon">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <h1>Jadwal Apel</h1>
</div>

<div class="page-header">
    <p>Lihat informasi jadwal dan kegiatan apel yang tersedia.</p>
</div>


    @forelse ($jadwals as $jadwal)

        @php
            $mulai = \Carbon\Carbon::parse(
                $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_mulai
            );

            $selesai = \Carbon\Carbon::parse(
                $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
            );

            $sekarang = now();

            if ($sekarang->lt($mulai)) {
                $status = 'Akan Datang';
                $statusClass = 'upcoming';
            } elseif ($sekarang->lte($selesai)) {
                $status = 'Aktif';
                $statusClass = 'active';
            } else {
                $status = 'Selesai';
                $statusClass = 'finished';
            }
        @endphp


        <div class="schedule-card">

            <div class="schedule-top">

                <div class="schedule-title">
                    <h2>{{ $jadwal->nama_kegiatan }}</h2>

                    <p class="schedule-description">
                        {{ $jadwal->deskripsi }}
                    </p>
                </div>

                <span class="status {{ $statusClass }}">
                    {{ $status }}
                </span>

            </div>


            <div class="schedule-info">

                <div class="info-item">
                    <i class="fa-regular fa-calendar"></i>

                    <span>
                        {{ $jadwal->tanggal->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>


                <div class="info-item">
                    <i class="fa-regular fa-clock"></i>

                    <span>
                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                    </span>
                </div>


                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        {{ $jadwal->lokasi }}
                    </span>
                </div>

            </div>

        </div>

    @empty
        <div class="empty-state">
            <i class="fa-regular fa-calendar-xmark"></i>
            <p>Belum ada jadwal apel.</p>
        </div>
    @endforelse

</div>
@endsection