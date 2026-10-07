<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pegawai - HadirApel</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f8f5;
            color: #26352c;
        }

        /* ================= HEADER ================= */

        .header {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 45px;

            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand-text h2 {
            font-size: 20px;
            color: #298C37;
        }

        .brand-text span {
            font-size: 11px;
            color: #8a948d;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eaf5ec;
            color: #298C37;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-name {
            font-size: 14px;
            font-weight: bold;
        }

        /* ================= CONTENT ================= */

        .container {
            max-width: 1150px;
            margin: 0 auto;
            padding: 40px 25px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #202b25;
        }

        .welcome p {
            color: #7c8780;
            font-size: 14px;
        }

        /* ================= PRESENSI ================= */

        .attendance-card {
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    rgba(41,140,55,0.97),
                    rgba(224,219,8,0.90)
                );

            border-radius: 22px;
            padding: 35px;

            color: white;

            box-shadow: 0 15px 35px rgba(41,140,55,0.20);

            margin-bottom: 25px;
        }

        .attendance-card::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 50%;
            right: -80px;
            top: -80px;
        }

        .attendance-title {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 12px;
        }

        .attendance-status {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .attendance-info {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 25px;
        }

        .attendance-button {
            display: inline-block;
            background: white;
            color: #298C37;

            border: none;
            border-radius: 10px;

            padding: 13px 22px;

            font-size: 14px;
            font-weight: bold;

            cursor: pointer;
            text-decoration: none;

            transition: 0.2s;
        }

        .attendance-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        /* ================= MENU ================= */

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .menu-card {
            background: white;
            border-radius: 18px;
            padding: 25px;

            text-decoration: none;
            color: inherit;

            box-shadow: 0 5px 20px rgba(0,0,0,0.05);

            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .menu-icon {
            width: 48px;
            height: 48px;

            border-radius: 12px;

            background: #eaf5ec;
            color: #298C37;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;

            margin-bottom: 18px;
        }

        .menu-card h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .menu-card p {
            color: #89938d;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ================= LOGOUT ================= */

        .logout {
            margin-top: 30px;
            text-align: right;
        }

        .logout button {
            border: none;
            background: transparent;
            color: #b42318;

            font-size: 13px;
            cursor: pointer;
        }

        .logout button:hover {
            text-decoration: underline;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 700px) {

            .header {
                padding: 0 20px;
            }

            .brand-text span {
                display: none;
            }

            .profile-name {
                display: none;
            }

            .container {
                padding: 30px 18px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .attendance-card {
                padding: 25px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->

    <header class="header">

        <div class="brand">

            <img src="{{ asset('images/logo.png') }}" alt="Logo HadirApel">

            <div class="brand-text">
                <h2>HadirApel</h2>
                <span>Kejaksaan Tinggi Jawa Barat</span>
            </div>

        </div>


        <div class="profile">

            <div class="profile-icon">
                <i class="fa-regular fa-user"></i>
            </div>

            <div class="profile-name">
                {{ Auth::user()->name }}
            </div>

        </div>

    </header>


    <!-- CONTENT -->

    <main class="container">

        <!-- WELCOME -->

        <section class="welcome">

            <h1>
                Selamat datang, {{ Auth::user()->name }} 👋
            </h1>

            <p>
                Kelola presensi kegiatan apel kamu melalui HadirApel.
            </p>

        </section>


        <!-- ATTENDANCE -->

        <section class="attendance-card">

            <div class="attendance-title">
                Status Presensi Hari Ini
            </div>

            <div class="attendance-status">
                Belum Presensi
            </div>

            <div class="attendance-info">
                Silakan lakukan presensi sebelum kegiatan apel dimulai.
            </div>

            <a href="#" class="attendance-button">
                <i class="fa-solid fa-qrcode"></i>
                &nbsp; Presensi Sekarang
            </a>

        </section>


        <!-- MENU -->

        <section class="menu-grid">

  <a href="/pegawai/jadwal" class="menu-card">

    <div class="menu-icon">
        <i class="fa-regular fa-calendar"></i>
    </div>

    <h3>Jadwal Apel</h3>

    <p>
        Lihat informasi jadwal dan kegiatan apel.
    </p>

</a>


            <a href="#" class="menu-card">

                <div class="menu-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <h3>Riwayat Presensi</h3>
                 
                <p>
                    Lihat riwayat kehadiran dan presensi kamu.
                </p>

            </a>

        </section>


        <!-- LOGOUT -->

        <div class="logout">

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>

            </form>

        </div>

    </main>

</body>
</html>