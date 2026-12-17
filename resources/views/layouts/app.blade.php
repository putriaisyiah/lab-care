
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LAB CARE')</title>

    @php
        $peranAktif = strtolower(trim((string) session('pengguna.peran', '')));
    @endphp

    <style>
        :root {
            --bg-main: #090b10;
            --bg-sidebar: #11151e;
            --bg-card: #171c26;
            --bg-hover: #222936;
            --border: rgba(255,255,255,.08);
            --text-main: #f1f5f9;
            --text-muted: #929cac;
            --primary: #ef3340;
            --primary-soft: rgba(239,51,64,.13);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            line-height: 1.5;
        }

        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            width: 250px;
            height: 100vh;
            padding: 27px 17px 20px;
            overflow-y: auto;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
        }

        .logo {
            padding: 0 10px;
            margin-bottom: 38px;
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .logo span {
            color: #fff;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
        }

        .menu-title {
            padding: 0 10px;
            margin: 17px 0 7px;
            color: #727e91;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: #b9c2d0;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: background .2s, color .2s, border-color .2s;
        }

        .menu a:hover {
            background: var(--bg-hover);
            color: #fff;
        }

        .menu a.active {
            color: #ff737b;
            background: var(--primary-soft);
            border-color: rgba(239,51,64,.17);
            font-weight: 700;
        }

        .menu a .menu-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 19px;
            flex-shrink: 0;
            font-size: 15px;
        }

        /* =================================
           LOGOUT
        ================================= */

        .logout-form {
            width: 100%;
            margin-top: 10px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            width: 100%;
            min-height: 41px;
            padding: 10px 12px;
            color: #fff;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .logout-button:hover {
            background: #d92533;
        }

        /* =================================
           MAIN CONTENT
        ================================= */

        .main {
            min-height: 100vh;
            margin-left: 250px;
            padding: 30px 32px;
            overflow-x: hidden;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin-bottom: 7px;
            color: #fff;
            font-size: 27px;
            font-weight: 750;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 13px;
        }

        .admin {
            padding: 12px 17px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        /* =================================
           CARD
        ================================= */

        .content-card,
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .content-card {
            padding: 23px;
            margin-bottom: 22px;
        }

        .welcome {
            padding: 28px;
            margin-bottom: 25px;
            background: linear-gradient(110deg, #401c25, #171c26);
            border: 1px solid rgba(239,51,64,.22);
            border-radius: 14px;
        }

        /* =================================
           BUTTON
        ================================= */

        button,
        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 10px 16px;
            color: #fff;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }

        button:hover,
        .btn:hover {
            background: #d92533;
        }

        /* =================================
           TABLE
        ================================= */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            color: #aab4c3;
            font-size: 12px;
            font-weight: 600;
        }

        td {
            color: #d7deea;
            font-size: 13px;
        }

        /* =================================
           FORM
        ================================= */

        input,
        select,
        textarea {
            max-width: 100%;
            padding: 11px 12px;
            margin-top: 7px;
            margin-bottom: 16px;
            color: #fff;
            background: #0e131c;
            border: 1px solid #343d4d;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(239,51,64,.1);
        }

        /* =================================
           PAGINATION SVG FIX
           Mencegah ikon panah membesar
        ================================= */

        nav[role="navigation"] svg {
            display: inline-block !important;
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            flex-shrink: 0;
            vertical-align: middle;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            vertical-align: middle;
        }

        /* =================================
           RESPONSIVE TABLE
        ================================= */

        .main table {
            max-width: 100%;
        }

        /* =================================
           TABLET
        ================================= */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
                padding-left: 13px;
                padding-right: 13px;
            }

            .main {
                margin-left: 220px;
                padding: 25px 22px;
            }
        }

        /* =================================
           MOBILE
        ================================= */

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
                padding: 17px 15px;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .logo {
                margin-bottom: 12px;
                padding: 0 5px;
                font-size: 22px;
            }

            .menu {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 6px;
            }

            .menu-title {
                width: 100%;
                margin: 12px 5px 4px;
            }

            .menu a {
                min-height: 36px;
                padding: 8px 10px;
                font-size: 11px;
            }

            .menu a .menu-icon {
                width: auto;
            }

            .logout-form {
                width: auto;
                min-width: 110px;
                margin-top: 0;
            }

            .logout-button {
                min-height: 36px;
                padding: 8px 10px;
                font-size: 11px;
            }

            .main {
                width: 100%;
                margin-left: 0;
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .header h1 {
                font-size: 23px;
            }

            .content-card {
                padding: 15px;
            }
        }

        @media (max-width: 380px) {
            .menu a {
                font-size: 10px;
                padding: 7px 8px;
            }

            .main {
                padding: 16px 10px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">LAB <span>CARE.</span></div>

    <div class="menu">

        {{-- MENU ADMIN --}}
        @if($peranAktif === 'admin')

            <div class="menu-title">Menu Utama</div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('laporan.index') }}"
               class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <span class="menu-icon">⚠</span>
                Laporan Kerusakan
            </a>

            <a href="{{ route('teknisi.index') }}"
               class="{{ request()->routeIs('teknisi.index') ? 'active' : '' }}">
                <span class="menu-icon">🔧</span>
                Data Teknisi
            </a>

            <div class="menu-title">Pengelolaan</div>

            <a href="{{ route('jadwal.index') }}"
               class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Jadwal Pemeliharaan
            </a>

            <a href="{{ route('admin.laporan') }}"
               class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Rekapitulasi Laporan
            </a>

        {{-- MENU TEKNISI --}}
        @elseif($peranAktif === 'teknisi')

            <div class="menu-title">Menu Teknisi</div>

            <a href="{{ route('teknisi.dashboard') }}"
               class="{{ request()->routeIs('teknisi.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard Teknisi
            </a>

            <a href="{{ route('teknisi.daftar-tugas') }}"
               class="{{ request()->routeIs('teknisi.daftar-tugas', 'teknisi.tugas.*') ? 'active' : '' }}">
                <span class="menu-icon">🛠</span>
                Daftar Tugas Perbaikan
            </a>

            <a href="{{ route('teknisi.riwayat-perbaikan') }}"
               class="{{ request()->routeIs('teknisi.riwayat-perbaikan') ? 'active' : '' }}">
                <span class="menu-icon">📋</span>
                Riwayat Perbaikan
            </a>

            <a href="{{ route('teknisi.jadwal.index') }}"
               class="{{ request()->routeIs('teknisi.jadwal.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Jadwal Pemeliharaan Saya
            </a>

        {{-- MENU PENGGUNA --}}
        @elseif($peranAktif === 'pengguna')

            <div class="menu-title">Menu Pengguna</div>

            <a href="{{ route('pengguna.dashboard') }}"
               class="{{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard Pengguna
            </a>

            <a href="{{ route('pengguna.laporan.create') }}"
               class="{{ request()->routeIs('pengguna.laporan.*') ? 'active' : '' }}">
                <span class="menu-icon">⚠</span>
                Buat Laporan Kerusakan
            </a>

            <a href="{{ route('pengguna.solusi-panduan') }}"
               class="{{ request()->routeIs('pengguna.solusi-panduan') ? 'active' : '' }}">
                <span class="menu-icon">📖</span>
                Solusi dan Panduan
            </a>

        {{-- MENU KEPALA LAB --}}
        @elseif(in_array($peranAktif, ['kepala lab', 'kepala laboratorium'], true))

            <div class="menu-title">Menu Kepala Lab</div>

            <a href="{{ route('kepala.dashboard') }}"
               class="{{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard Kepala Lab
            </a>

            <a href="{{ route('kepala.jadwal') }}"
               class="{{ request()->routeIs('kepala.jadwal') || request()->routeIs('kepala.jadwal.show') ? 'active' : '' }}">
                📅 Jadwal Pemeliharaan
            </a>

            <a href="{{ route('kepala.hasil-pemeliharaan') }}"
               class="{{ request()->routeIs('kepala.hasil-pemeliharaan') ? 'active' : '' }}">
                <span class="menu-icon">📊</span>
                Hasil Pemeliharaan
            </a>

        @else

            <div class="menu-title">Menu</div>

        @endif

        {{-- MENU UMUM --}}
        <div class="menu-title">Lainnya</div>

        <a href="{{ route('landing') }}">
            <span class="menu-icon">↩</span>
            Kembali ke Beranda
        </a>

        @if(session()->has('pengguna'))
            <form action="{{ route('logout') }}"
                  method="POST"
                  class="logout-form">
                @csrf

                <button type="submit" class="logout-button">
                    <span class="menu-icon">↪</span>
                    Keluar
                </button>
            </form>
        @endif

    </div>
</aside>

<main class="main">
    @yield('content')
</main>

</body>
</html>
