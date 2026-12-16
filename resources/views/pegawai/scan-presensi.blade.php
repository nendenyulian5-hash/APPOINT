<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Presensi APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, #dcfce7, transparent 35%),
                radial-gradient(circle at bottom right, #fef3c7, transparent 35%),
                #f8fafc;
        }

        .card {
            width: 100%;
            max-width: 430px;
            padding: 36px 28px;
            background: white;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .08);
        }

        .brand {
            color: #15803d;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        .icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-size: 38px;
            font-weight: 700;
        }

        h1 {
            color: #111827;
            font-size: 24px;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .message {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.7;
        }

        .time-box {
            margin-top: 24px;
            padding: 16px;
            border-radius: 16px;
            background: #f0fdf4;
            color: #166534;
        }

        .time-label {
            font-size: 12px;
            margin-bottom: 6px;
        }

        .time {
            font-size: 25px;
            font-weight: 800;
        }

        .loading {
            width: 34px;
            height: 34px;
            margin: 0 auto 22px;
            border: 4px solid #dcfce7;
            border-top-color: #15803d;
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        .error .icon {
            background: #fee2e2;
            color: #b91c1c;
        }

        .error .time-box {
            display: none;
        }

        .hidden {
            display: none;
        }

        /* Tambahan Animasi untuk Card & Ikon Sukses */
        @keyframes scaleUp {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes checkmark {
            0% { stroke-dashoffset: 48; }
            100% { stroke-dashoffset: 0; }
        }

        .animate-success-card {
            animation: scaleUp 0.3s ease-out forwards;
        }

        .animate-circle {
            animation: scaleUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        .animate-check {
            stroke-dasharray: 48;
            animation: checkmark 0.4s ease-in-out 0.2s forwards;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 480px) {
            .card {
                padding: 30px 22px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<div class="card" id="card">
    <div class="brand">APPOINT — KEJAKSAAN TINGGI JAWA BARAT</div>

    <div id="loading">
        <div class="loading"></div>
        <h1>Memproses Presensi</h1>
        <p class="message" id="loading-message">
            Memeriksa lokasi dan menyimpan presensi Anda...
        </p>
    </div>

    <div id="result" class="hidden animate-success-card">
        <!-- Ikon Centang Membulat Beranimasi -->
        <div class="icon animate-circle" id="result-icon-container" style="background: #22c55e; color: white; width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 22px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(34, 197, 94, 0.3);">
            <svg id="result-svg-icon" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width: 40px; height: 40px;">
                <path class="animate-check" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 id="result-title">Presensi Anda Berhasil</h1>
        <p class="message" id="result-message">
            Data presensi Anda berhasil disimpan.
        </p>

        <div class="time-box" id="time-box">
            <div class="time-label">Waktu Presensi</div>
            <div class="time" id="time">--:--</div>
        </div>
    </div>
</div>

<script>
    const loading = document.getElementById('loading');
    const result = document.getElementById('result');
    const card = document.getElementById('card');

    let requestSent = false;

    function showResult(success, message, time = null) {
        loading.classList.add('hidden');
        result.classList.remove('hidden');

        if (success) {
            document.getElementById('result-title').innerText = 'Presensi Anda Berhasil';
            document.getElementById('result-message').innerText = message || 'Data presensi Anda berhasil disimpan.';

            document.getElementById('result-icon-container').style.background = '#22c55e';
            document.getElementById('result-icon-container').innerHTML = `
                <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width: 40px; height: 40px;">
                    <path class="animate-check" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            `;

            if (time) {
                document.getElementById('time').innerText = time;
            }

            return;
        }

        card.classList.add('error');

        document.getElementById('result-icon-container').style.background = '#fee2e2';
        document.getElementById('result-icon-container').innerHTML = '<span style="color: #b91c1c; font-size: 38px; font-weight: 700;">!</span>';
        
        document.getElementById('result-title').innerText = 'Presensi Belum Berhasil';
        document.getElementById('result-message').innerText = message || 'Terjadi kesalahan saat memproses presensi.';
        document.getElementById('time-box').classList.add('hidden');
    } // <-- Perbaikan: Kurung kurawal penutup fungsi showResult diposisikan dengan benar di sini

    function sendPresensi(latitude, longitude) {
        if (requestSent) return;
        requestSent = true;

        fetch(@json(route('qr.process', $qr->token)), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                latitude: latitude,
                longitude: longitude
            })
        })
        .then(async response => {
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Presensi gagal diproses.');
            }

            return data;
        })

.then(data => {
    console.log('PRESENSI BERHASIL:', data);

    showResult(
        true,
        data.message || 'Presensi Anda berhasil disimpan.',
        data.jam || null
    );

})
.catch(error => {
    requestSent = false;
    showResult(false, error.message);
});

    }

    if (!navigator.geolocation) {
        showResult(false, 'Perangkat atau browser Anda tidak mendukung lokasi.');
    } else {
        navigator.geolocation.getCurrentPosition(
            position => {
                sendPresensi(
                    position.coords.latitude,
                    position.coords.longitude
                );
            },
            error => {
                let message = 'Izin lokasi diperlukan untuk melakukan presensi.';

                if (error.code === error.TIMEOUT) {
                    message = 'Pengambilan lokasi terlalu lama. Silakan coba lagi.';
                } else if (error.code === error.POSITION_UNAVAILABLE) {
                    message = 'Lokasi tidak tersedia. Periksa GPS perangkat Anda.';
                }

                showResult(false, message);
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }
</script>

</body>
</html>