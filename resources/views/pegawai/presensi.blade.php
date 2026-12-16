<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Presensi Sekarang - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, #eaf7ee 0%, transparent 35%),
                radial-gradient(circle at bottom right, #fffbe8 0%, transparent 35%),
                #f7faf8;
            min-height: 100vh;
            color: #172b22;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
            padding: 32px 30px 60px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #009b4d;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-header p {
            font-size: 13px;
            color: #708078;
        }

        .attendance-card {
            background: rgba(255,255,255,.96);
            border: 1px solid #edf1ee;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 28px rgba(31,65,46,.07);
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            border-radius: 14px;
            background: #edf9f1;
            margin-bottom: 25px;
        }

        .status-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #009b4d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-box h3 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .status-box p {
            font-size: 12px;
            color: #6f7d75;
        }

        .schedule-title {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .schedule-description {
            color: #77837d;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            padding: 20px 0;
            border-top: 1px solid #eef2ef;
            border-bottom: 1px solid #eef2ef;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            color: #53635b;
        }

        .info-item i {
            width: 18px;
            text-align: center;
            color: #009b4d;
        }

        .next-text {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #8a958f;
        }

        .empty-box {
            text-align: center;
            padding: 35px 20px;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border-radius: 16px;
            background: #f1f3f2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8a958f;
            font-size: 24px;
        }

        .empty-box h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .empty-box p {
            font-size: 12px;
            color: #89948e;
            line-height: 1.6;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('pegawai.dashboard') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Dashboard
    </a>

    <div class="page-header">
        <h1>Presensi Sekarang</h1>
        <p>Lakukan presensi sesuai jadwal apel yang sedang berlangsung.</p>
    </div>


    <div class="attendance-card">

    <div id="loading-box" style="text-align: center; padding: 20px 0;">
            <div id="status-scan" style="margin-top: 12px; font-size: 14px; font-weight: 600; color: #15803d;">
                Arahkan kamera ke QR Code presensi.
            </div>
        </div>

        <div id="result-box" style="display: none; text-align: center; padding: 20px 0;">
            <div style="width: 76px; height: 76px; margin: 0 auto 16px; border-radius: 50%; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 38px;">
                ✓
            </div>
            <h2 style="font-size: 22px; color: #111827; margin-bottom: 8px;" id="result-title">Presensi Berhasil</h2>
            <p style="font-size: 13px; color: #6b7280;" id="result-message">Data presensi Anda berhasil disimpan.</p>
        </div>

        @if ($jadwalAktif)

            <div class="status-box">
                <div class="status-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>
                    <h3>Presensi Tersedia</h3>
                    <p>Jadwal apel sedang berlangsung.</p>
                </div>
            </div>


            <h2 class="schedule-title">
                {{ $jadwalAktif->nama_kegiatan }}
            </h2>

            <p class="schedule-description">
                {{ $jadwalAktif->deskripsi }}
            </p>


            <div class="info-list">

                <div class="info-item">
                    <i class="fa-regular fa-calendar"></i>
                    <span>
                        {{ $jadwalAktif->tanggal->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                <div class="info-item">
                    <i class="fa-regular fa-clock"></i>
                    <span>
                        {{ \Carbon\Carbon::parse($jadwalAktif->jam_mulai)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($jadwalAktif->jam_selesai)->format('H:i') }}
                        WIB
                    </span>
                </div>

                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>
                        {{ $jadwalAktif->lokasi }}
                    </span>
                </div>

            </div>

           <div id="validasi-lokasi" style="margin-top: 20px; text-align: center;">

    <p id="status-lokasi" class="next-text">
        Memeriksa lokasi Anda...
    </p>

    <button
        id="btn-scan"
        style="
            display: none;
            margin-top: 15px;
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            background: #009b4d;
            color: white;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        "
    >
        <i class="fa-solid fa-qrcode"></i>
        Scan QR
    </button>
<div id="qr-reader" style="display: none; margin-top: 20px;"></div>

<p id="status-scan"
   style="display: none; text-align: center; margin-top: 12px; font-size: 12px; color: #708078;">
</p>
</div>
<script>
let latitude = null;
let longitude = null;

function cekLokasi() {
    const status = document.getElementById('status-lokasi');
    const btnScan = document.getElementById('btn-scan');

    status.innerText = 'Memeriksa izin lokasi...';
    btnScan.style.display = 'none';

    if (!navigator.geolocation) {
        status.innerText = 'Browser tidak mendukung lokasi.';
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {

            latitude = position.coords.latitude;
            longitude = position.coords.longitude;

            const targetLat = {{ $lokasi->latitude }};
            const targetLng = {{ $lokasi->longitude }};
            const radius = {{ $lokasi->radius }};

            const earthRadius = 6371000;

            const dLat =
                (latitude - targetLat) * Math.PI / 180;

            const dLng =
                (longitude - targetLng) * Math.PI / 180;

            const a =
                Math.sin(dLat / 2) ** 2 +
                Math.cos(targetLat * Math.PI / 180) *
                Math.cos(latitude * Math.PI / 180) *
                Math.sin(dLng / 2) ** 2;

            const distance =
                2 * earthRadius *
                Math.asin(Math.sqrt(a));

            console.log('Latitude:', latitude);
            console.log('Longitude:', longitude);
            console.log('Jarak:', distance);
            console.log('Radius:', radius);

            if (distance <= radius) {

                status.innerText =
                    '✓ Lokasi valid. Silakan scan QR.';

                btnScan.style.display = 'inline-block';

            } else {

                status.innerText =
                    '✕ Anda berada di luar lokasi presensi.';

            }
        },

        function(error) {

            console.error(
                'GEOLOCATION ERROR:',
                error.code,
                error.message
            );

            if (error.code === 1) {

                status.innerText =
                    'Izin lokasi ditolak. Silakan izinkan lokasi pada browser.';

            } else if (error.code === 2) {

                status.innerText =
                    'Lokasi tidak tersedia. Pastikan GPS aktif.';

            } else if (error.code === 3) {

                status.innerText =
                    'Gagal mendapatkan lokasi. Silakan coba lagi.';

            } else {

                status.innerText =
                    'Gagal memeriksa lokasi.';

            }
        },

        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        }
    );
}

// langsung cek ketika halaman presensi dibuka
cekLokasi();
</script>
<script>
    let qrScanner = null;

    document.getElementById('btn-scan').addEventListener('click', function () {

        document.getElementById('qr-reader').style.display = 'block';
        document.getElementById('status-scan').style.display = 'block';
        document.getElementById('status-scan').innerText =
            'Arahkan kamera ke QR Code presensi.';

        qrScanner = new Html5Qrcode("qr-reader");

        qrScanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: 250
            },
            function (decodedText) {

                console.log('QR terbaca:', decodedText);

                qrScanner.stop().then(() => {

                    document.getElementById('status-scan').innerText =
                        'QR berhasil dipindai. Memproses presensi...';

                    // Ambil token dari URL QR
                    const url = new URL(decodedText);
                    const token = url.pathname.split('/').pop();

const processUrl = `/scan/${token}/process`;

fetch(processUrl, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
    },
    credentials: 'same-origin',
    body: JSON.stringify({
        latitude: latitude,
        longitude: longitude
    })
})
.then(async response => {
    const text = await response.text();

    console.log('STATUS:', response.status);
    console.log('RESPONSE:', text);

    let data;

    try {
        data = JSON.parse(text);
    } catch (e) {
        throw new Error('Response server bukan JSON');
    }

    if (!response.ok) {
        throw new Error(data.message || `HTTP ${response.status}`);
    }

    return data;
})
.then(data => {
    if (data.success) {
        // 1. Ubah teks status menjadi sukses
        document.getElementById('status-scan').innerText = 'Presensi berhasil disimpan! Mengalihkan...';
        document.getElementById('status-scan').style.color = '#15803d';

        // 2. Berikan jeda 2 detik (2000ms) agar pesan terbaca, 
        // lalu arahkan secara aman ke rute presensi berhasil yang dijamin tidak 404
        setTimeout(() => {
            window.location.href = "{{ route('pegawai.presensi.berhasil') }}";
        }, 2000);

    } else {
        document.getElementById('status-scan').innerText = data.message || 'Presensi gagal.';
        document.getElementById('status-scan').style.color = '#b91c1c';
    }
})
.catch(error => {

    console.error('PROCESS ERROR:', error);

    document.getElementById('status-scan').innerText =
        error.message || 'Terjadi kesalahan saat memproses presensi.';

});
                }).catch(error => {
                    console.error(error);
                });
            },
            function (errorMessage) {
                // Abaikan error saat kamera mencari QR
            }
        ).catch(function (error) {

            document.getElementById('status-scan').innerText =
                'Kamera tidak dapat digunakan. Pastikan izin kamera diberikan.';
        });
    });
</script>

        @else

            <div class="empty-box">

                <div class="empty-icon">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>

                <h3>Belum Ada Jadwal Apel Aktif</h3>

                <p>
                    Presensi belum tersedia karena saat ini tidak ada
                    kegiatan apel yang sedang berlangsung.
                </p>

            </div>

        @endif

    </div>

</div>
</body>
</html>