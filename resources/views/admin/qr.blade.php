<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QR Presensi - {{ $jadwal->nama_kegiatan }}</title>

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
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, #dcfce7, transparent 35%),
                radial-gradient(circle at bottom right, #fef3c7, transparent 35%),
                #f8fafc;

            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .qr-container {
            width: 100%;
            max-width: 700px;
            background: white;
            border-radius: 24px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }

        .brand {
            font-size: 14px;
            font-weight: 700;
            color: #15803d;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 30px;
            color: #111827;
            margin-bottom: 8px;
        }

        .description {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .qr-box {
            width: 330px;
            height: 330px;
            margin: 0 auto 25px;
            border: 2px solid #e5e7eb;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }

        .qr-placeholder {
            color: #9ca3af;
            font-size: 14px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #dcfce7;
            color: #166534;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .info {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="qr-container">

    <div class="brand">
        APPOINT — KEJAKSAAN TINGGI JAWA BARAT
    </div>

    <h1>{{ $jadwal->nama_kegiatan }}</h1>

    <p class="description">
        Scan QR Code untuk melakukan presensi
    </p>

 <div class="qr-box">
<img
    id="qr-image"
    src="data:image/png;base64,{{ $qrImage }}"
    alt="QR Code Presensi"
    width="300"
    height="300"
>
</div>

    <div class="status">
        ● QR Presensi Aktif
    </div>

    <div class="info">
        QR ini akan otomatis berganti setelah berhasil digunakan oleh pegawai.
    </div>

</div>

<script>
    let qrId = Number(@json($qr->id));
    let checking = false;

    async function checkQrStatus() {
        if (checking) return;

        checking = true;

        try {
            const url = @json(
                parse_url(route('admin.qr.status', $jadwal->id), PHP_URL_PATH)
            ) + '?t=' + Date.now();

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();

            if (data.success && data.qr_id && data.qr_image) {
                if (Number(data.qr_id) !== qrId) {
                    document.getElementById('qr-image').src =
                        'data:image/png;base64,' + data.qr_image;

                    qrId = Number(data.qr_id);
                    console.log('QR berhasil diperbarui:', qrId);
                }
            }
        } catch (error) {
            console.error('Gagal mengecek QR:', error);
        } finally {
            checking = false;
        }
    }

    checkQrStatus();
    setInterval(checkQrStatus, 1000);
</script>
</body>
</html>