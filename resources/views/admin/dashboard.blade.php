<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --green: #198754;
    --green-dark: #146c43;
    --green-deep: #0f5132;
    --green-light: #e9f7ef;
    --green-soft: #f3faf6;

    --yellow: #e0db08;

    --bg: #eef4f1;
    --white: #ffffff;

    --text: #17211b;
    --text-soft: #536158;
    --muted: #7b8981;

    --border: #dce6e0;

    --red: #dc3545;
    --blue: #3b82f6;
    --orange: #f59e0b;

    --radius: 18px;
}


/* =====================================================
   BODY
===================================================== */

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;

    background:
        radial-gradient(
            circle at 5% 0%,
            rgba(25, 135, 84, .12),
            transparent 28%
        ),
        radial-gradient(
            circle at 95% 15%,
            rgba(224, 219, 8, .07),
            transparent 24%
        ),
        #eef4f1;

    color: var(--text);

    -webkit-font-smoothing: antialiased;
}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {
    height: 72px;

    background: rgba(255, 255, 255, .97);

    border-bottom: 1px solid rgba(220, 230, 224, .9);

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 32px;

    position: sticky;
    top: 0;

    z-index: 80;

    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);

    box-shadow:
        0 2px 15px rgba(20, 50, 30, .04);
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
}

.brand-logo {
    width: 42px;
    height: 42px;
    object-fit: contain;
}

.brand-text h2 {
    color: var(--green-deep);

    font-size: 19px;
    font-weight: 800;

    letter-spacing: -.6px;
}

.brand-text span {
    display: block;

    margin-top: 3px;

    color: #8a968e;

    font-size: 9px;
    font-weight: 500;
}


/* =====================================================
   PROFILE
===================================================== */

.profile {
    position: relative;

    display: flex;
    align-items: center;
    gap: 10px;

    padding: 6px 9px 6px 6px;

    border-radius: 13px;

    cursor: pointer;

    transition: background .2s ease;
}

.profile:hover {
    background: #f1f5f2;
}

.profile-icon {
    width: 40px;
    height: 40px;

    border-radius: 12px;

    background: var(--green-light);
    color: var(--green);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 14px;
}

.profile-name {
    font-size: 13px;
    font-weight: 650;
}

.profile-arrow {
    color: #89948d;
    font-size: 9px;
}

.profile-dropdown {
    position: absolute;

    top: 52px;
    right: 0;

    width: 210px;

    background: white;

    border: 1px solid var(--border);
    border-radius: 15px;

    padding: 9px;

    box-shadow:
        0 18px 40px rgba(25, 40, 30, .14);

    display: none;

    z-index: 200;

    animation: dropdown .18s ease;
}

.profile-dropdown.show {
    display: block;
}

@keyframes dropdown {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-name {
    padding: 11px;

    display: flex;
    align-items: center;

    gap: 9px;

    font-size: 13px;
    font-weight: 650;
}

.dropdown-divider {
    height: 1px;

    background: var(--border);

    margin: 3px 0 5px;
}

.logout-button {
    width: 100%;

    border: none;
    background: transparent;

    padding: 11px;

    border-radius: 9px;

    text-align: left;

    color: var(--red);

    font-family: inherit;
    font-size: 13px;

    cursor: pointer;

    transition: background .18s ease;
}

.logout-button:hover {
    background: #fff3f3;
}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.container {
    width: 100%;

    max-width: 1600px;

    margin: 0 auto;

    padding: 36px 40px 45px;

    animation: pageIn .35s ease both;
}

@keyframes pageIn {
    from {
        opacity: 0;
        transform: translateY(7px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* =====================================================
   WELCOME
===================================================== */

.welcome {
    margin-bottom: 26px;
}

.welcome .badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 7px 12px;

    margin-bottom: 12px;

    border-radius: 8px;

    background: var(--green-light);

    border: 1px solid #d2eadb;

    color: var(--green-deep);

    font-size: 9px;
    font-weight: 800;

    letter-spacing: .7px;
}

.welcome h1 {
    font-size: 32px;
    font-weight: 800;

    line-height: 1.2;

    letter-spacing: -1.2px;

    margin-bottom: 8px;
}

.welcome p {
    color: var(--muted);

    font-size: 12px;
    line-height: 1.6;
}
.welcome-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.today-date {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 7px 11px;

    background: rgba(255,255,255,.75);
    border: 1px solid var(--border);
    border-radius: 9px;

    color: var(--text-soft);
    font-size: 10px;
    font-weight: 600;

    box-shadow: 0 2px 8px rgba(25,50,35,.03);
}

.today-date i {
    color: var(--green);
    font-size: 11px;
}


/* =====================================================
   TOP STAT AREA
===================================================== */

.stats {
    display: grid;

    grid-template-columns: .85fr 1.5fr .85fr;

    gap: 16px;

    margin-bottom: 30px;
}

.stat-card {
    min-height: 135px;

    position: relative;

    display: flex;
    align-items: center;

    gap: 18px;

    padding: 24px;

    background: rgba(255, 255, 255, .95);

    border: 1px solid var(--border);

    border-radius: 18px;

    text-decoration: none;
    color: inherit;

    box-shadow:
        0 4px 15px rgba(25, 50, 35, .035);

    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease;
}

.stat-card:hover {
    transform: translateY(-4px);

    border-color: #c9ded1;

    box-shadow:
        0 15px 32px rgba(25, 70, 40, .09);
}


/* =====================================================
   STAT ICON
===================================================== */

.stat-icon {
    width: 54px;
    height: 54px;

    flex-shrink: 0;

    border-radius: 15px;

    background: var(--green-light);

    color: var(--green-deep);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 19px;

    box-shadow:
        inset 0 0 0 1px rgba(25, 135, 84, .04);
}


/* =====================================================
   STAT TEXT
===================================================== */

.stat-card h3 {
    font-size: 27px;
    font-weight: 800;

    line-height: 1;

    letter-spacing: -.6px;

    margin-bottom: 7px;
}

.stat-card p {
    color: var(--muted);

    font-size: 11px;
}


/* =====================================================
   PRESENSI CARD
===================================================== */

.presensi-card {
    overflow: hidden;

    background:
        linear-gradient(
            135deg,
            #198754 0%,
            #146c43 100%
        );

    border: none;

    color: white;

    box-shadow:
        0 12px 30px rgba(20, 108, 67, .20);
}

.presensi-card:hover {
    border-color: transparent;

    box-shadow:
        0 18px 38px rgba(20, 108, 67, .28);
}

.presensi-card::before {
    content: "";

    position: absolute;

    width: 170px;
    height: 170px;

    right: -75px;
    top: -90px;

    border-radius: 50%;

    background: rgba(255, 255, 255, .09);

    pointer-events: none;
}

.presensi-card::after {
    content: "";

    position: absolute;

    width: 95px;
    height: 95px;

    right: 45px;
    bottom: -55px;

    border-radius: 50%;

    background: rgba(255, 255, 255, .05);

    pointer-events: none;
}

.presensi-card .stat-icon {
    background: rgba(255, 255, 255, .15);

    color: white;

    position: relative;
    z-index: 2;
}

.presensi-info {
    flex: 1;

    min-width: 0;

    position: relative;
    z-index: 2;
}

.presensi-info h3 {
    color: white;

    font-size: 29px;
    font-weight: 800;

    line-height: 1;

    margin: 0 0 5px;
}

.presensi-info p {
    color: rgba(255, 255, 255, .74);

    font-size: 11px;

    margin: 0 0 10px;
}

.presensi-summary {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    align-items: stretch;
}

.presensi-summary span {
    padding: 5px 8px;

    border-radius: 6px;

    background: rgba(255, 255, 255, .12);

    font-size: 9px;
    font-weight: 650;

    white-space: nowrap;
}

.presensi-summary .hadir {
    color: #bbf7d0;
}

.presensi-summary .izin {
    color: #bfdbfe;
}

.presensi-summary .sakit {
    color: #fde68a;
}

.presensi-summary .dinas-luar {
    color: #e9d5ff;
}

.presensi-summary .tanpa-keterangan {
    color: #fecaca;
}

.presensi-arrow {
    width: 36px;
    height: 36px;

    flex-shrink: 0;

    border-radius: 10px;

    background: rgba(255, 255, 255, .13);

    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 12px;

    position: relative;
    z-index: 3;

    transition:
        transform .2s ease,
        background .2s ease;
}

.presensi-card:hover .presensi-arrow {
    transform: translateX(4px);

    background: rgba(255, 255, 255, .22);
}


/* =====================================================
   SECTION TITLE
===================================================== */

.section-title {
    display: flex;
    align-items: center;

    gap: 10px;

    font-size: 17px;
    font-weight: 800;

    letter-spacing: -.4px;

    margin-bottom: 15px;
}

.section-title::before {
    content: "";

    width: 5px;
    height: 21px;

    border-radius: 99px;

    background: var(--green);
}


/* =====================================================
   SYSTEM MENU
===================================================== */

.menu-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 16px;

    margin-bottom: 30px;
}

.menu-card {
    position: relative;

    min-height: 155px;

    padding: 23px;

    background: rgba(255, 255, 255, .96);

    border: 1px solid var(--border);

    border-radius: 18px;

    text-decoration: none;
    color: inherit;

    overflow: hidden;

    transition:
        transform .22s ease,
        border-color .22s ease,
        box-shadow .22s ease;
}

.menu-card::after {
    content: "→";

    position: absolute;

    right: 20px;
    top: 20px;

    width: 31px;
    height: 31px;

    border-radius: 9px;

    background: #f1f6f2;

    color: var(--green);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 15px;

    opacity: 0;

    transform: translateX(-5px);

    transition:
        opacity .2s ease,
        transform .2s ease;
}

.menu-card:hover {
    transform: translateY(-4px);

    border-color: #c9ded1;

    box-shadow:
        0 14px 30px rgba(24, 55, 35, .075);
}

.menu-card:hover::after {
    opacity: 1;

    transform: translateX(0);
}

.menu-icon {
    width: 48px;
    height: 48px;

    margin-bottom: 15px;

    border-radius: 13px;

    background: var(--green-light);

    color: var(--green-deep);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 18px;

    transition:
        transform .2s ease,
        background .2s ease;
}

.menu-card:hover .menu-icon {
    transform: scale(1.06);

    background: #dff2e5;
}

.menu-card h3 {
    font-size: 16px;
    font-weight: 750;

    margin-bottom: 7px;

    letter-spacing: -.2px;
}

.menu-card p {
    color: var(--muted);

    font-size: 11px;

    line-height: 1.65;

    max-width: 90%;
}


/* =====================================================
   CHARTS
===================================================== */

.charts-grid {
    display: grid;

    grid-template-columns:
        minmax(0, 1.25fr)
        minmax(0, .75fr);

    gap: 16px;

    align-items: stretch;
}

.chart-section {
    min-width: 0;

    background: rgba(255, 255, 255, .96);

    border: 1px solid var(--border);

    border-radius: 18px;

    padding: 22px;

    box-shadow:
        0 4px 15px rgba(25, 50, 35, .03);

    transition:
        border-color .2s ease,
        box-shadow .2s ease;
}

.chart-section:hover {
    border-color: #c9ded1;

    box-shadow:
        0 10px 25px rgba(25, 40, 30, .06);
}

.chart-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 10px;

    margin-bottom: 18px;
}

.chart-header h2 {
    font-size: 16px;
    font-weight: 750;

    margin-bottom: 4px;
}

.chart-header p,
.chart-period {
    color: var(--muted);

    font-size: 10px;
}

.chart-period {
    padding: 6px 10px;

    border-radius: 7px;

    background: #f3f6f4;

    white-space: nowrap;
}

.chart-container {
    position: relative;

    height: 290px;
}

.donut-container {
    position: relative;

    width: 100%;
    max-width: 330px;

    height: 290px;

    margin: auto;
}


/* =====================================================
   HAMBURGER
===================================================== */

.menu-toggle {
    width: 42px;
    height: 42px;

    border: none;

    border-radius: 11px;

    background: var(--green-light);

    color: var(--green);

    font-size: 18px;

    cursor: pointer;

    transition:
        transform .18s ease,
        background .18s ease;
}

.menu-toggle:hover {
    background: #dff2e5;
}

.menu-toggle:active {
    transform: scale(.93);
}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {
    position: fixed;

    top: 72px;
    left: 0;

    width: 270px;
    height: calc(100vh - 72px);

    padding: 18px 14px;

    background:
        linear-gradient(
            180deg,
            #198754 0%,
            #146c43 100%
        );

    border-right: none;

    box-shadow:
        12px 0 35px rgba(15, 60, 35, .14);

    z-index: 100;

    transform: translateX(-100%);

    transition:
        transform .25s ease;

    overflow-y: auto;
}

.sidebar.open {
    transform: translateX(0);
}

.sidebar-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    padding: 5px 9px 14px;

    color: rgba(255, 255, 255, .65);

    font-size: 12px;
    font-weight: 700;

    letter-spacing: .5px;
}

.sidebar-close {
    display: none;

    width: 30px;
    height: 30px;

    border: none;
    border-radius: 8px;

    background: rgba(255, 255, 255, .1);

    color: white;

    font-size: 15px;

    cursor: pointer;
}

.sidebar-nav {
    display: flex;

    flex-direction: column;

    gap: 5px;
}

.sidebar-link {
    display: flex;

    align-items: center;

    gap: 11px;

    min-height: 46px;

    padding: 11px 13px;

    border-radius: 10px;

    color: rgba(255, 255, 255, .85);

    border: 1px solid transparent;

    text-decoration: none;

    font-size: 13px;
    font-weight: 500;

    transition:
        background .18s ease,
        color .18s ease,
        transform .18s ease;
}

.sidebar-link i {
    width: 20px;

    text-align: center;

    font-size: 15px;
}

.sidebar-link:hover {
    background: rgba(255, 255, 255, .11);

    color: white;

    transform: translateX(2px);
}

.sidebar-link.active {
    background: rgba(255, 255, 255, .17);

    border-color: rgba(255, 255, 255, .08);

    color: white;

    font-weight: 700;

    box-shadow:
        inset 4px 0 0 #e0db08;
}


/* =====================================================
   SIDEBAR OVERLAY
===================================================== */

.sidebar-overlay {
    position: fixed;

    inset: 72px 0 0;

    background: rgba(15, 23, 18, .25);

    z-index: 90;

    opacity: 0;
    visibility: hidden;

    transition:
        opacity .25s ease,
        visibility .25s ease;

    backdrop-filter: blur(2px);
}

.sidebar-overlay.show {
    opacity: 1;
    visibility: visible;
}


/* =====================================================
   DESKTOP SIDEBAR
===================================================== */

@media (min-width: 1001px) {

    body.sidebar-open .sidebar {
        transform: translateX(0);
    }

    body.sidebar-open .container {
        margin-left: 270px;
        margin-right: 25px;

        max-width: none;

        transition:
            margin-left .25s ease,
            margin-right .25s ease;
    }
}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 1450px) {

    .container {
        max-width: 100%;
        padding: 32px 30px 40px;
    }

    .welcome h1 {
        font-size: 30px;
    }

    /* 3 CARD TETAP SEJAJAR */
    .stats {
        grid-template-columns: .85fr 1.5fr .85fr;
        gap: 16px;
    }

    .presensi-card {
        grid-column: auto;
    }

    .charts-grid {
    grid-template-columns: minmax(0, 1.25fr) minmax(0, .75fr);
    gap: 16px;
}

    .stat-card {
        min-height: 125px;
    }

    .menu-card {
        min-height: 145px;
    }

    .chart-container,
    .donut-container {
        height: 270px;
    }
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 700px) {

    .navbar {
        height: 64px;

        padding: 0 16px;
    }

    .brand-logo {
        width: 37px;
        height: 37px;
    }

    .brand-text h2 {
        font-size: 16px;
    }

    .brand-text span {
        font-size: 8px;
    }

    .profile-name,
    .profile-arrow {
        display: none;
    }

    .profile-icon {
        width: 37px;
        height: 37px;
    }

    .container {
        padding: 26px 16px 38px;
    }

    .welcome {
        margin-bottom: 20px;
    }

    .welcome h1 {
        font-size: 25px;
    }

    .welcome p {
        font-size: 11px;
    }

    .stats {
        grid-template-columns: 1fr;

        gap: 10px;

        margin-bottom: 26px;
    }

    .presensi-card {
        grid-column: auto;
    }

    .stat-card {
        min-height: 105px;

        padding: 18px;
    }

    .stat-icon {
        width: 47px;
        height: 47px;

        border-radius: 13px;

        font-size: 17px;
    }

    .stat-card h3 {
        font-size: 24px;
    }

    .stat-card p {
        font-size: 10px;
    }

    .presensi-info h3 {
        font-size: 25px;
    }

    .presensi-summary span {
        font-size: 8px;
        padding: 4px 6px;
    }

    .section-title {
        font-size: 16px;
    }

    .menu-grid {
        grid-template-columns: 1fr;

        gap: 10px;

        margin-bottom: 26px;
    }

    .menu-card {
        min-height: 135px;

        padding: 19px;
    }

    .menu-card h3 {
        font-size: 15px;
    }

    .menu-card p {
        font-size: 10px;
    }

    .menu-card:hover {
        transform: none;
    }

    .menu-card::after {
        opacity: 1;

        transform: none;
    }

    .charts-grid {
        grid-template-columns: 1fr;

        gap: 12px;
    }

    .chart-section {
        padding: 18px;
    }

    .chart-header h2 {
        font-size: 14px;
    }

    .chart-container,
    .donut-container {
        height: 250px;
    }

    .sidebar {
        top: 64px;

        width: 270px;

        height: calc(100vh - 64px);
    }

    .sidebar-overlay {
        inset: 64px 0 0;
    }

    .sidebar-close {
        display: flex;

        align-items: center;
        justify-content: center;
    }

    body.sidebar-open .container {
        margin-left: 0;
        margin-right: 0;
    }
}

    .mini-text {
    text-align: center;
    margin-top: 30px;
    padding-bottom: 10px;
    font-size: 11px;
    color: #9aa39d;
    letter-spacing: .1px;
}

/* =====================================================
   DASHBOARD INFO
===================================================== */

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 30px;
}

.info-card {
    background: rgba(255, 255, 255, .96);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(25, 50, 35, .03);
}

.info-card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.info-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: var(--green-light);
    color: var(--green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.info-card-header h3 {
    font-size: 15px;
    font-weight: 750;
}

.info-card-header p {
    margin-top: 3px;
    color: var(--muted);
    font-size: 10px;
}

/* Apel Berikutnya */

.next-apel {
    display: flex;
    align-items: center;
    gap: 17px;
}

.next-apel-date {
    min-width: 62px;
    height: 66px;
    border-radius: 13px;
    background: var(--green-light);
    color: var(--green-deep);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.next-apel-date strong {
    font-size: 22px;
    line-height: 1;
}

.next-apel-date span {
    margin-top: 4px;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
}

.next-apel-info {
    min-width: 0;
}

.next-apel-info h4 {
    font-size: 14px;
    margin-bottom: 7px;
}

.next-apel-info p {
    color: var(--text-soft);
    font-size: 10px;
    margin-bottom: 4px;
}

.next-apel-info i {
    width: 14px;
    color: var(--green);
}

.no-data {
    color: var(--muted);
    font-size: 11px;
}

/* Peringatan */

.warning-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    padding: 15px 17px;

    border-radius: 13px;

    background: #fff9e6;
    border: 1px solid #f5e5a8;
}

.warning-content {
    display: flex;
    align-items: center;
    gap: 13px;
}

.warning-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;

    border-radius: 11px;

    background: #fff1bd;
    color: #b77900;

    display: flex;
    align-items: center;
    justify-content: center;
}

.warning-content strong {
    display: block;
    font-size: 13px;
    margin-bottom: 4px;
}

.warning-content span {
    color: #806d38;
    font-size: 10px;
    line-height: 1.5;
}

.warning-link {
    flex-shrink: 0;

    color: var(--green);
    text-decoration: none;

    font-size: 10px;
    font-weight: 700;
}

.warning-link:hover {
    text-decoration: underline;
}

/* Aktivitas */

.activity-card {
    margin-bottom: 30px;
}

.activity-list {
    display: flex;
    flex-direction: column;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 12px 0;

    border-bottom: 1px solid #edf1ee;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    border-radius: 10px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 12px;
}

.activity-icon.hadir {
    background: #e9f7ef;
    color: var(--green);
}

.activity-icon.izin {
    background: #fff3df;
    color: #d97706;
}

.activity-icon.sakit {
    background: #fff9d9;
    color: #a88b00;
}

.activity-info {
    flex: 1;
    min-width: 0;
}

.activity-info strong {
    font-size: 11px;
    font-weight: 700;
}

.activity-info span {
    display: block;
    margin-top: 3px;
    color: var(--muted);
    font-size: 9px;
}

.activity-time {
    color: var(--muted);
    font-size: 9px;
    white-space: nowrap;
}

.aktivitas-list {
    max-height: 350px;
    overflow-y: auto;
    padding-right: 6px;
}

/* scrollbar */
.activity-list {
    display: flex;
    flex-direction: column;
    max-height: 350px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 6px;
}

/* Scrollbar */
.activity-list {
    display: flex;
    flex-direction: column;
    max-height: 350px;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 6px;
}

/* Scrollbar */
.activity-list::-webkit-scrollbar {
    width: 5px;
}

.activity-list::-webkit-scrollbar-track {
    background: transparent;
}

.activity-list::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 10px;
}

.activity-list::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
@media (max-width: 700px) {
    .info-grid {
        grid-template-columns: 1fr;
        gap: 10px;
        margin-bottom: 26px;
    }

    .info-card {
        padding: 18px;
    }

    .warning-box {
        align-items: flex-start;
        flex-direction: column;
    }

    .warning-link {
        margin-left: 53px;
    }
}
</style>

</head>

<body>

<header class="navbar">

<div class="brand">
    <button class="menu-toggle" id="menuToggle"
            type="button" aria-label="Buka atau tutup sidebar"
            aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
    </button>

    <img src="{{ asset('images/logo.png') }}" class="brand-logo">

    <div class="brand-text">
        <h2>APPOINT</h2>
        <span>Kejaksaan Tinggi Jawa Barat</span>
    </div>
</div>

    <div class="profile" onclick="toggleProfile()">

        <div class="profile-icon">
            <i class="fa-regular fa-user"></i>
        </div>

        <div class="profile-name">
            {{ Auth::user()->name }}
        </div>

        <i class="fa-solid fa-chevron-down profile-arrow"></i>

        <div class="profile-dropdown" id="profileDropdown">

            <div class="dropdown-name">
                <i class="fa-regular fa-user"></i>
                {{ Auth::user()->name }}
            </div>

            <div class="dropdown-divider"></div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    &nbsp; Logout
                </button>
            </form>

        </div>

    </div>

</header>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <span>MENU UTAMA</span>
        <button class="sidebar-close" id="sidebarClose"
                type="button" aria-label="Tutup sidebar">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.admins.index') }}" class="sidebar-link">
            <i class="fa-solid fa-user-shield"></i>
            <span>Manajemen Admin</span>
        </a>

        <a href="{{ route('admin.jadwal.index') }}" class="sidebar-link">
            <i class="fa-regular fa-calendar-days"></i>
            <span>Jadwal Apel</span>
        </a>

        <a href="{{ route('admin.pegawai.index') }}" class="sidebar-link">
            <i class="fa-solid fa-users"></i>
            <span>Data Pegawai</span>
        </a>

        <a href="{{ route('admin.laporan.index') }}" class="sidebar-link">
            <i class="fa-solid fa-chart-column"></i>
            <span>Laporan Presensi</span>
        </a>
    </nav>
</aside>

<main class="container">

<section class="welcome">
    <div class="welcome-top">
        <div class="badge">
            <i class="fa-solid fa-shield-halved"></i>
            ADMIN PANEL
        </div>

        <div class="today-date">
            <i class="fa-regular fa-calendar"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <h1>Selamat datang, Admin 👋</h1>

    <p>
        Kelola jadwal apel dan proses presensi pegawai melalui sistem APPOINT.
    </p>
</section>


    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-regular fa-calendar"></i>
            </div>

            <div>
                <h3>{{ $totalJadwal }}</h3>
                <p>Total Jadwal Apel</p>
            </div>
        </div>


<a href="{{ route('admin.laporan.hari-ini') }}" class="stat-card presensi-card">
    <div class="stat-icon">
        <i class="fa-solid fa-user-check"></i>
    </div>

    <div class="presensi-info">
        <h3>{{ $totalPegawai }}</h3>
        <p>Presensi Hari Ini</p>

        <div class="presensi-summary">
            <span class="hadir">
                <i class="fa-solid fa-circle-check"></i>
                {{ $hadirHariIni }} Hadir
            </span>

            <span class="izin">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $izinHariIni }} Izin
            </span>

            <span class="sakit">
                <i class="fa-solid fa-kit-medical"></i>
                {{ $sakitHariIni }} Sakit
            </span>

            <span class="dinas-luar">
                <i class="fa-solid fa-briefcase"></i>
                {{ $dinasLuarHariIni }} Dinas Luar
            </span>

            <span class="tanpa-keterangan">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ $tanpaKeteranganHariIni }} Tanpa Keterangan
            </span>
        </div>
    </div>

    <div class="presensi-arrow">
        <i class="fa-solid fa-chevron-right"></i>
    </div>
</a>


        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <h3>{{ $totalPegawai }}</h3>
                <p>Total Pegawai</p>
            </div>
        </div>

    </section>

    <section class="info-grid">

    {{-- APEL BERIKUTNYA --}}
    <div class="info-card">

        <div class="info-card-header">
            <div class="info-card-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

            <div>
                <h3>Apel Berikutnya</h3>
                <p>Jadwal apel yang akan datang</p>
            </div>
        </div>

        @if($apelBerikutnya)

            <div class="next-apel">

                <div class="next-apel-date">
                    <strong>{{ $apelBerikutnya->tanggal->format('d') }}</strong>
                    <span>{{ $apelBerikutnya->tanggal->translatedFormat('M') }}</span>
                </div>

                <div class="next-apel-info">

                    <h4>Apel Kejati Jawa Barat</h4>

                    <p>
                        <i class="fa-regular fa-clock"></i>
                        {{ \Carbon\Carbon::parse($apelBerikutnya->jam_mulai)->format('H:i') }}
                        WIB
                    </p>

                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        Lapangan Kejati Jawa Barat
                    </p>

                </div>

            </div>

        @else

            <div class="no-data">
                <i class="fa-regular fa-calendar-xmark"></i>
                Belum ada jadwal apel berikutnya.
            </div>

        @endif

    </div>


    {{-- PERINGATAN --}}
    <div class="info-card">

        <div class="info-card-header">
            <div class="info-card-icon">
                <i class="fa-solid fa-bell"></i>
            </div>

            <div>
                <h3>Perhatian</h3>
                <p>Status presensi hari ini</p>
            </div>
        </div>

        <div class="warning-box">

            <div class="warning-content">

                <div class="warning-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <strong>
                        {{ $tanpaKeteranganHariIni }} pegawai
                        belum melakukan presensi
                    </strong>

                    <span>
                        Dari {{ $totalPegawai }} pegawai,
                        {{ $pegawaiSudahPresensi ?? ($hadirHariIni + $izinHariIni + $sakitHariIni) }}
                        sudah memiliki status presensi hari ini.
                    </span>
                </div>

            </div>

            <a href="{{ route('admin.laporan.hari-ini') }}" class="warning-link">
                Lihat Detail →
            </a>

        </div>

    </div>

</section>

    <h2 class="section-title">Kelola Sistem</h2>

    <section class="menu-grid">

        <a href="{{ route('admin.jadwal.index') }}" class="menu-card">

            <div class="menu-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

            <h3>Kelola Jadwal Apel</h3>

            <p>
                Tambah, edit, hapus, dan lihat jadwal apel yang akan dilaksanakan.
            </p>

        </a>

<!-- 
        <a href="{{ route('admin.jadwal.index') }}" class="menu-card">

            <div class="menu-icon">
                <i class="fa-solid fa-qrcode"></i>
            </div>

            <h3>Presensi Apel</h3>

            <p>
                Tampilkan QR Code dinamis untuk digunakan pegawai saat presensi.
            </p>

        </a> -->


        <a href="{{ route('admin.pegawai.index') }}" class="menu-card">

            <div class="menu-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <h3>Data Pegawai</h3>

            <p>
                Lihat dan kelola data pegawai yang terdaftar dalam sistem.
            </p>

        </a>


<a href="{{ route('admin.laporan.index') }}" class="menu-card">

            <div class="menu-icon">
                <i class="fa-solid fa-chart-column"></i>
            </div>

            <h3>Laporan Presensi</h3>

            <p>
                Lihat rekapitulasi dan riwayat presensi pegawai berdasarkan jadwal apel.
            </p>

        </a>

    </section>

    <section class="info-card activity-card">

    <div class="info-card-header">
        <div class="info-card-icon">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>

        <div>
            <h3>Aktivitas Terbaru</h3>
            <p>Aktivitas presensi terbaru pegawai</p>
        </div>
    </div>

    <div class="activity-list">

        @forelse($aktivitasTerbaru as $aktivitas)

            <div class="activity-item">

                <div class="activity-icon {{ strtolower($aktivitas->status) }}">

                    @if($aktivitas->status === 'hadir')
                        <i class="fa-solid fa-check"></i>
                    @elseif($aktivitas->status === 'izin')
                        <i class="fa-solid fa-file-circle-exclamation"></i>
                    @elseif($aktivitas->status === 'sakit')
                        <i class="fa-solid fa-kit-medical"></i>
                    @else
                        <i class="fa-solid fa-circle-info"></i>
                    @endif

                </div>

                <div class="activity-info">

                    <strong>
                        {{ $aktivitas->user->name ?? 'Pegawai' }}
                    </strong>

                    <span>
                        {{ ucfirst($aktivitas->status) }} —
                        {{ $aktivitas->tanggal_presensi->translatedFormat('d F Y') }}
                    </span>

                </div>

                <div class="activity-time">
                    {{ \Carbon\Carbon::parse($aktivitas->jam_presensi)->format('H:i') }}
                    WIB
                </div>

            </div>

        @empty

            <div class="no-data">
                Belum ada aktivitas presensi.
            </div>

        @endforelse

    </div>

</section>

<section class="charts-grid">

    <div class="chart-section">
        <div class="chart-header">
            <div>
                <h2>Statistik Presensi Mingguan</h2>
                <p>Rekap status presensi pada minggu ini</p>
            </div>
            <span class="chart-period">
                {{ now()->startOfWeek()->translatedFormat('d M') }}
                -
                {{ now()->endOfWeek()->translatedFormat('d M Y') }}
            </span>
        </div>

        <div class="chart-container">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

    <div class="chart-section">
        <div class="chart-header">
            <div>
                <h2>Persentase Presensi Mingguan</h2>
                <p>Proporsi status presensi minggu ini</p>
            </div>
        </div>

        <div class="chart-container donut-container">
            <canvas id="attendanceDonut"></canvas>
        </div>
    </div>

</section>

    <div class="mini-text">
            Sistem Absensi Digital Adhiwicaksana • Kejaksaan Tinggi Jawa Barat
        </div>

</main>


<script>
function toggleProfile() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('show');
}

document.addEventListener('click', function(event) {

    const profile = document.querySelector('.profile');
    const dropdown = document.getElementById('profileDropdown');

    if (!profile.contains(event.target)) {
        dropdown.classList.remove('show');
    }

});

const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit','Dinas Luar'],
        datasets: [{
            label: 'Jumlah Presensi',
            data: [
                {{ $statistikMingguan['hadir'] }},
                {{ $statistikMingguan['izin'] }},
                {{ $statistikMingguan['sakit'] }},
                {{ $statistikMingguan['dinas_luar'] ?? 0 }}
            ],
            backgroundColor: [
                '#298c37',
                '#ff8c00',
                '#e0db08',
                '#8b5cf6'
            ],
            borderRadius: 8,
            maxBarThickness: 65
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

const donut = document.getElementById('attendanceDonut');

new Chart(donut, {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Dinas Luar'],
        datasets: [{
            data: [
                {{ $statistikMingguan['hadir'] }},
                {{ $statistikMingguan['izin'] }},
                {{ $statistikMingguan['sakit'] }},
                {{ $statistikMingguan['dinas_luar'] ?? 0 }}
            ],
            backgroundColor: [
                '#298c37',
                '#ff8c00',
                '#e0db08',
                '#8b5cf6'
            ],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const sidebarClose = document.getElementById('sidebarClose');

function openSidebar() {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('show');
    document.body.classList.add('sidebar-open');
    menuToggle.setAttribute('aria-expanded', 'true');
}

function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('show');
    document.body.classList.remove('sidebar-open');
    menuToggle.setAttribute('aria-expanded', 'false');
}

menuToggle.addEventListener('click', function () {
    if (sidebar.classList.contains('open')) {
        closeSidebar();
    } else {
        openSidebar();
    }
});

sidebarClose.addEventListener('click', closeSidebar);
sidebarOverlay.addEventListener('click', closeSidebar);

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeSidebar();
    }
});
</script>

</body>
</html>