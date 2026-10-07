<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'APPOINT')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Inter", sans-serif;
            color: #202b25;
            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 5% 20%,
                    rgba(41, 140, 55, 0.10),
                    transparent 27%
                ),
                radial-gradient(
                    circle at 95% 75%,
                    rgba(224, 219, 8, 0.13),
                    transparent 30%
                ),
                #f6f9f6;
        }

        body.drawer-open {
            overflow: hidden;
        }


        /* =====================================================
           NAVBAR
        ===================================================== */

        .header {
            position: sticky;
            top: 0;
            left: 0;

            width: 100%;
            height: 72px;

            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);

            border-bottom: 1px solid #edf1ed;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);

            display: flex;
            align-items: center;

            padding: 0 28px;

            z-index: 900;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .menu-toggle {
            width: 40px;
            height: 40px;

            border: none;
            border-radius: 10px;

            background: #eef8f0;
            color: #15933b;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
            cursor: pointer;

            transition: 0.2s ease;
        }

        .menu-toggle:hover {
            background: #e2f3e5;
            transform: translateY(-1px);
        }

        .desktop-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .desktop-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .desktop-brand-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .desktop-brand-text strong {
            color: #15933b;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.1;
        }

        .desktop-brand-text span {
            color: #87918a;
            font-size: 9px;
            font-weight: 500;
            line-height: 1.2;
        }


        /* =====================================================
           SIDEBAR DRAWER
        ===================================================== */

        .sidebar {
            position: fixed;

            top: 0;
            left: -280px;

            width: 280px;
            height: 100vh;
            height: 100dvh;

            background: rgba(255, 255, 255, 0.98);

            border-right: 1px solid #edf1ed;
            box-shadow: 8px 0 30px rgba(0, 0, 0, 0.08);

            display: flex;
            flex-direction: column;

            z-index: 1200;

            transition: left 0.3s ease;

            overflow: hidden;
        }

        .sidebar.open {
            left: 0;
        }


        /* SIDEBAR HEADER */

        .sidebar-header {
            height: 72px;

            display: flex;
            align-items: center;

            padding: 0 18px;
            gap: 12px;

            border-bottom: 1px solid #edf1ed;

            flex-shrink: 0;
        }

        .sidebar-close {
            width: 36px;
            height: 36px;

            border: none;
            border-radius: 9px;

            background: #eef8f0;
            color: #15933b;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;

            transition: 0.2s;
        }

        .sidebar-close:hover {
            background: #e2f3e5;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 9px;

            overflow: hidden;
        }

        .sidebar-brand img {
            width: 32px;
            height: 32px;

            object-fit: contain;
            flex-shrink: 0;
        }

        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sidebar-brand-text h2 {
            color: #15933b;

            font-size: 16px;
            font-weight: 700;

            line-height: 1;
        }

        .sidebar-brand-text span {
            color: #87918a;

            font-size: 8px;

            line-height: 1.2;
        }


        /* SIDEBAR MENU */

        .sidebar-menu {
            padding: 20px 12px;

            flex: 1;
            overflow-y: auto;
        }

        .sidebar-link {
            width: 100%;
            height: 46px;

            display: flex;
            align-items: center;

            gap: 13px;

            padding: 0 13px;

            border: none;
            border-radius: 10px;

            background: transparent;

            color: #69756e;

            font-family: inherit;
            font-size: 12px;

            text-decoration: none;

            cursor: pointer;

            margin-bottom: 5px;

            transition: 0.2s;
        }

        .sidebar-link i {
            width: 18px;

            text-align: center;

            font-size: 15px;

            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: #f1f8f2;
            color: #15933b;
        }

        .sidebar-link.active {
            background: #eaf6ed;
            color: #15933b;

            font-weight: 600;
        }


        /* =====================================================
           PROFILE
        ===================================================== */

        .sidebar-bottom {
            padding: 15px 12px 20px;

            border-top: 1px solid #edf1ed;

            flex-shrink: 0;
        }

        .profile-sidebar-wrapper {
            position: relative;
            width: 100%;
        }

        .sidebar-profile-button {
            width: 100%;
            min-height: 48px;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 6px 12px;

            border: none;
            border-radius: 10px;

            background: transparent;
            color: #69756e;

            font-family: inherit;
            font-size: 12px;
            font-weight: 500;

            cursor: pointer;

            transition: 0.2s;
        }

        .sidebar-profile-button:hover {
            background: #f1f8f2;
            color: #15933b;
        }

        .sidebar-profile-photo {
            width: 36px;
            height: 36px;

            border-radius: 50%;
            overflow: hidden;

            background: #eef8f0;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #15933b;

            flex-shrink: 0;
        }

        .sidebar-profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-menu-arrow {
            margin-left: auto;

            font-size: 9px;

            transition: transform 0.2s;
        }

        .sidebar-profile-button.open .profile-menu-arrow {
            transform: rotate(180deg);
        }


        /* PROFILE DROPDOWN */

        .sidebar-profile-menu {
            display: none;

            width: 100%;

            margin-top: 6px;

            padding: 6px;

            background: white;

            border: 1px solid #edf1ed;
            border-radius: 11px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
        }

        .sidebar-profile-menu.show {
            display: block;
        }

        .sidebar-profile-menu a,
        .sidebar-profile-menu form,
        .sidebar-profile-menu button {
            width: 100%;
        }

        .sidebar-profile-menu a,
        .sidebar-profile-menu button {
            min-height: 40px;

            display: flex;
            align-items: center;

            gap: 10px;

            padding: 0 10px;

            border: none;
            border-radius: 8px;

            background: transparent;

            color: #59635d;

            font-family: inherit;
            font-size: 11px;

            text-decoration: none;

            cursor: pointer;
        }

        .sidebar-profile-menu a:hover {
            background: #f1f8f2;
            color: #15933b;
        }

        .sidebar-profile-menu form button {
            color: #b42318;
        }

        .sidebar-profile-menu form button:hover {
            background: #fff3f1;
        }

        .sidebar-profile-menu i {
            width: 16px;
            text-align: center;
        }

        .profile-menu-divider {
            height: 1px;

            background: #edf1ed;

            margin: 5px 4px;
        }


        /* =====================================================
           OVERLAY
        ===================================================== */

        .sidebar-overlay {
            position: fixed;
            inset: 0;

            background: rgba(20, 30, 24, 0.35);
            backdrop-filter: blur(2px);

            opacity: 0;
            visibility: hidden;

            z-index: 1100;

            transition: 0.25s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .container {
            width: 100%;
            max-width: 1250px;

            margin: 0 auto;

            padding: 42px 45px 60px;
        }


        /* =====================================================
           DASHBOARD
        ===================================================== */

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 28px;
            font-weight: 700;

            letter-spacing: -0.6px;

            margin-bottom: 7px;
        }

        .welcome h1 span {
            color: #15933b;
        }

        .welcome-date {
            color: #8a948d;
            font-size: 15px;

            margin-bottom: 5px;
        }

        .welcome-description {
            color: #7a857e;
            font-size: 14px;
        }


        /* ATTENDANCE */

        .attendance-card {
            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    115deg,
                    #2d963d 0%,
                    #78b82d 50%,
                    #d9df08 100%
                );

            border-radius: 20px;

            padding: 32px 34px;

            color: white;

            box-shadow: 0 14px 30px rgba(41, 140, 55, 0.18);

            margin-bottom: 22px;
        }

        .attendance-card::after {
            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            border: 1px solid rgba(255, 255, 255, 0.18);

            border-radius: 50%;

            right: -75px;
            top: -105px;
        }

        .attendance-card::before {
            content: "";

            position: absolute;

            width: 120px;
            height: 120px;

            border: 1px solid rgba(255, 255, 255, 0.10);

            border-radius: 50%;

            right: 35px;
            bottom: -80px;
        }

        .attendance-title {
            font-size: 11px;
            font-weight: 600;

            letter-spacing: 1.2px;
            text-transform: uppercase;

            opacity: 0.88;

            margin-bottom: 9px;
        }

        .attendance-status {
            font-size: 27px;
            font-weight: 700;

            margin-bottom: 7px;
        }

        .attendance-info {
            font-size: 12px;

            opacity: 0.92;

            margin-bottom: 20px;
        }

        .attendance-button {
            display: inline-flex;
            align-items: center;

            gap: 7px;

            background: white;
            color: #16883a;

            border-radius: 9px;

            padding: 11px 17px;

            font-size: 12px;
            font-weight: 600;

            text-decoration: none;

            transition: 0.2s;
        }

        .attendance-button:hover {
            transform: translateY(-2px);

            box-shadow: 0 7px 18px rgba(0, 0, 0, 0.12);
        }


        /* =====================================================
           LOGOUT MODAL
        ===================================================== */

        .logout-modal {
            display: none;

            position: fixed;
            inset: 0;

            background: rgba(20, 30, 24, 0.35);

            backdrop-filter: blur(3px);

            align-items: center;
            justify-content: center;

            z-index: 9999;
        }

        .logout-card {
            width: min(360px, calc(100% - 32px));

            background: white;

            border-radius: 18px;

            padding: 28px;

            text-align: center;

            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .logout-icon {
            width: 48px;
            height: 48px;

            margin: 0 auto 15px;

            border-radius: 50%;

            background: #eef8f0;
            color: #15933b;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
        }

        .logout-card h3 {
            font-size: 17px;

            margin-bottom: 8px;
        }

        .logout-card p {
            font-size: 12px;

            color: #87918a;

            margin-bottom: 22px;
        }

        .logout-actions {
            display: flex;

            gap: 10px;

            justify-content: center;
        }

        .cancel-logout,
        .confirm-logout {
            border: none;

            padding: 10px 20px;

            border-radius: 9px;

            font-size: 12px;

            cursor: pointer;
        }

        .cancel-logout {
            background: #f1f3f1;
            color: #59635d;
        }

        .confirm-logout {
            background: #15933b;
            color: white;
        }


        /* =====================================================
           RESPONSIVE TABLET
        ===================================================== */

        @media (max-width: 768px) {

            .header {
                height: 65px;
                padding: 0 18px;
            }

            .desktop-brand img {
                width: 34px;
                height: 34px;
            }

            .desktop-brand-text strong {
                font-size: 17px;
            }

            .desktop-brand-text span {
                font-size: 8px;
            }

            .container {
                padding: 28px 20px 45px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome-date {
                font-size: 13px;
            }

            .welcome-description {
                font-size: 13px;
            }

            .attendance-card {
                padding: 26px 24px;
                border-radius: 18px;
            }
        }


        /* =====================================================
           RESPONSIVE MOBILE
        ===================================================== */

        @media (max-width: 480px) {

            .header {
                height: 62px;

                padding: 0 14px;
            }

            .header-left {
                gap: 10px;
            }

            .menu-toggle {
                width: 38px;
                height: 38px;

                border-radius: 9px;

                font-size: 17px;
            }

            .desktop-brand {
                gap: 7px;
            }

            .desktop-brand img {
                width: 31px;
                height: 31px;
            }

            .desktop-brand-text strong {
                font-size: 16px;
            }

            .desktop-brand-text span {
                font-size: 7px;
            }


            /* SIDEBAR */

            .sidebar {
                width: min(290px, 84vw);
            }

            .sidebar-header {
                height: 62px;
                padding: 0 14px;
            }

            .sidebar-close {
                width: 34px;
                height: 34px;
            }

            .sidebar-menu {
                padding: 16px 10px;
            }

            .sidebar-link {
                height: 48px;

                font-size: 12px;

                padding: 0 13px;
            }

            .sidebar-bottom {
                padding: 12px 10px 18px;
            }

            .sidebar-profile-button {
                min-height: 50px;
            }


            /* CONTENT */

            .container {
                width: 100%;

                padding: 24px 15px 40px;
            }

            .welcome {
                margin-bottom: 20px;
            }

            .welcome h1 {
                font-size: 21px;
                line-height: 1.4;

                letter-spacing: -0.3px;
            }

            .welcome-date {
                font-size: 12px;
            }

            .welcome-description {
                font-size: 12px;
                line-height: 1.5;
            }


            /* ATTENDANCE */

            .attendance-card {
                padding: 24px 20px;

                border-radius: 17px;

                margin-bottom: 18px;
            }

            .attendance-title {
                font-size: 10px;
            }

            .attendance-status {
                font-size: 27px;
                line-height: 1.2;
            }

            .attendance-info {
                font-size: 11px;
                line-height: 1.5;
            }

            .attendance-button {
                width: 100%;

                justify-content: center;

                padding: 12px 15px;

                font-size: 12px;
            }


            /* MODAL */

            .logout-card {
                padding: 24px 20px;
            }
        }


        /* =====================================================
           SMALL PHONE
        ===================================================== */

        @media (max-width: 360px) {

            .header {
                padding: 0 11px;
            }

            .desktop-brand-text span {
                display: none;
            }

            .container {
                padding-left: 12px;
                padding-right: 12px;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .attendance-card {
                padding: 22px 17px;
            }
        }
    </style>

    @yield('head')
</head>

<body>

    <!-- =====================================================
         SIDEBAR
    ===================================================== -->

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">

            <button
                type="button"
                class="sidebar-close"
                onclick="closeSidebar()"
                aria-label="Tutup menu">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="sidebar-brand">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo APPOINT">

                <div class="sidebar-brand-text">
                    <h2>APPOINT</h2>
                    <span>Kejaksaan Tinggi Jawa Barat</span>
                </div>

            </div>

        </div>


        <!-- MENU -->

        <nav class="sidebar-menu">

            <a
                href="{{ route('pegawai.dashboard') }}"
                class="sidebar-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">

                <i class="fa-solid fa-house"></i>

                <span>Beranda</span>

            </a>


            <a
                href="{{ route('pegawai.jadwal') }}"
                class="sidebar-link {{ request()->routeIs('pegawai.jadwal') ? 'active' : '' }}">

                <i class="fa-regular fa-calendar"></i>

                <span>Jadwal Apel</span>

            </a>


            <a
                href="{{ route('pegawai.riwayat') }}"
                class="sidebar-link {{ request()->routeIs('pegawai.riwayat') ? 'active' : '' }}">

                <i class="fa-solid fa-clock-rotate-left"></i>

                <span>Riwayat Presensi</span>

            </a>

        </nav>


        <!-- PROFILE TETAP DI SIDEBAR -->

        <div class="sidebar-bottom">

            <div class="profile-sidebar-wrapper">

                <button
                    type="button"
                    class="sidebar-profile-button"
                    onclick="toggleProfileMenu()">

                    <div class="sidebar-profile-photo">

                        @if (Auth::user()->profile_photo)

                            <img
                                src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                                alt="Foto Profil">

                        @else

                            <i class="fa-regular fa-user"></i>

                        @endif

                    </div>

                    <span>Profil</span>

                    <i class="fa-solid fa-chevron-down profile-menu-arrow"></i>

                </button>


                <div
                    class="sidebar-profile-menu"
                    id="sidebarProfileMenu">

                    <a href="{{ route('pegawai.profil') }}">

                        <i class="fa-regular fa-user"></i>

                        <span>Profil</span>

                    </a>


                    <!-- <a href="#">

                        <i class="fa-solid fa-gear"></i>

                        <span>Setting</span>

                    </a> -->


                    <div class="profile-menu-divider"></div>


                    <form
                        action="{{ route('logout') }}"
                        method="POST">

                        @csrf

                        <button type="submit">

                            <i class="fa-solid fa-right-from-bracket"></i>

                            <span>Logout</span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </aside>


    <!-- OVERLAY -->

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        onclick="closeSidebar()">
    </div>


    <!-- =====================================================
         NAVBAR
    ===================================================== -->

    <header class="header">

        <div class="header-left">

            <button
                type="button"
                class="menu-toggle"
                onclick="toggleSidebar()"
                aria-label="Buka menu">

                <i class="fa-solid fa-bars"></i>

            </button>


            <div class="desktop-brand">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo APPOINT">

                <div class="desktop-brand-text">

                    <strong>APPOINT</strong>

                    <span>Kejaksaan Tinggi Jawa Barat</span>

                </div>

            </div>

        </div>


        @yield('header')

    </header>


    <!-- =====================================================
         CONTENT
    ===================================================== -->

    <main class="container">

        @yield('content')

    </main>


    <!-- =====================================================
         JAVASCRIPT
    ===================================================== -->

    <script>

        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            const isOpen = sidebar.classList.contains('open');

            if (isOpen) {
                closeSidebar();
            } else {
                sidebar.classList.add('open');
                overlay.classList.add('show');

                document.body.classList.add('drawer-open');
            }
        }


        function closeSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.remove('open');
            overlay.classList.remove('show');

            document.body.classList.remove('drawer-open');
        }


        /* ESC UNTUK MENUTUP SIDEBAR */

        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {

                closeSidebar();

            }

        });


        /* TUTUP SIDEBAR SETELAH KLIK MENU DI MOBILE */

        document.querySelectorAll('.sidebar-link').forEach(function(link) {

            link.addEventListener('click', function() {

                if (window.innerWidth <= 768) {

                    closeSidebar();

                }

            });

        });


        /* PROFILE DROPDOWN */

        function toggleProfileMenu() {

            const menu =
                document.getElementById('sidebarProfileMenu');

            const button =
                document.querySelector('.sidebar-profile-button');

            menu.classList.toggle('show');

            button.classList.toggle('open');

        }


        /* KLIK DI LUAR PROFILE DROPDOWN */

        document.addEventListener('click', function(event) {

            const wrapper =
                document.querySelector('.profile-sidebar-wrapper');

            const menu =
                document.getElementById('sidebarProfileMenu');

            const button =
                document.querySelector('.sidebar-profile-button');


            if (
                wrapper &&
                menu &&
                button &&
                !wrapper.contains(event.target)
            ) {

                menu.classList.remove('show');

                button.classList.remove('open');

            }

        });

    </script>


    @yield('scripts')

</body>
</html>