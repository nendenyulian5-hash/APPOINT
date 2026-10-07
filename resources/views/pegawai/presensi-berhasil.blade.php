<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Presensi Berhasil - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f7faf8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #172b22;
        }

        .success-card {
            width: 90%;
            max-width: 430px;
            background: white;
            border-radius: 22px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 8px 28px rgba(31,65,46,.08);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #e8f8ef;
            color: #009b4d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        p {
            font-size: 13px;
            color: #708078;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            border-radius: 10px;
            background: #009b4d;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>Presensi Berhasil</h1>

    <p>
        Presensi Anda telah berhasil dicatat.
    </p>

    <a href="{{ route('pegawai.dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>