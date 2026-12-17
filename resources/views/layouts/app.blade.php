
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #080a0e;
            color: #f5f5f5;
        }

        .sidebar {
            width: 262px;
            min-height: 100vh;
            background: #11141b;
            border-right: 1px solid #292d37;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
            overflow-y: auto;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #ff383f;
            margin-bottom: 45px;
        }

        .menu-title {
            color: #718096;
            font-size: 12px;
            margin: 25px 10px 12px;
        }

        .menu a {
            display: block;
            padding: 15px;
            margin-bottom: 8px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #401c20;
            color: #ff4249;
        }

        .main {
            margin-left: 262px;
            padding: 32px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 29px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #94a3b8;
        }

        .admin {
            background: #171b24;
            border: 1px solid #292d37;
            padding: 14px 20px;
            border-radius: 10px;
        }

        .content-card {
            background: #151920;
            border: 1px solid #292d37;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .welcome {
            background: linear-gradient(110deg, #501c22, #151920);
            border: 1px solid #70252d;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        button,
        .btn {
            background: #ed303b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            text-decoration: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #292d37;
        }

        th {
            color: #94a3b8;
            font-weight: normal;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #343946;
            border-radius: 8px;
            background: #0d1118;
            color: white;
        }

        .logout-form {
            margin-top: 15px;
        }

        .logout-button {
            width: 100%;
            text-align: left;
            background: #ed303b;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }
        }

        @media(max-width: 560px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-title {
                width: 100%;
                margin: 12px 5px 4px;
            }

            .menu a {
                padding: 10px;
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 16px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .content-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">LAB CARE.</div>

    <div class="menu">

        {{-- MENU ADMIN --}}
        @if($peranAktif === 'admin')

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                ▦ Dashboard
            </a>

            <a href="{{ route('laporan.index') }}"
               class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                ⚠ Laporan Kerusakan
            </a>

            <a href="{{ route('teknisi.index') }}"
               class="{{ request()->routeIs('teknisi.index') ? 'active' : '' }}">
                🔧 Data Teknisi
            </a>

            <div class="menu-title">PENGELOLAAN</div>

            <a href="{{ route('jadwal.index') }}"
               class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                ◷ Jadwal Pemeliharaan
            </a>

            <a href="{{ route('admin.laporan') }}"
               class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                ▤ Laporan
            </a>

        {{-- MENU TEKNISI --}}
        @elseif($peranAktif === 'teknisi')

            <div class="menu-title">MENU TEKNISI</div>

            <a href="{{ route('teknisi.dashboard') }}"
               class="{{ request()->routeIs('teknisi.dashboard') ? 'active' : '' }}">
                ▦ Dashboard Teknisi
            </a>

            <a href="{{ route('teknisi.riwayat-perbaikan') }}"
               class="{{ request()->routeIs('teknisi.riwayat-perbaikan') ? 'active' : '' }}">
                📋 Riwayat Perbaikan
            </a>

            <a href="{{ route('teknisi.jadwal.index') }}"
               class="{{ request()->routeIs('teknisi.jadwal.*') ? 'active' : '' }}">
                ◷ Jadwal Pemeliharaan Saya
            </a>

        {{-- MENU PENGGUNA --}}
        @elseif($peranAktif === 'pengguna')

            <div class="menu-title">MENU PENGGUNA</div>

            <a href="{{ route('pengguna.dashboard') }}"
               class="{{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
                ▦ Dashboard Pengguna
            </a>

            <a href="{{ route('pengguna.solusi-panduan') }}"
               class="{{ request()->routeIs('pengguna.solusi-panduan') ? 'active' : '' }}">
                📖 Solusi dan Panduan
            </a>

        {{-- MENU KEPALA LAB --}}
        @elseif(in_array($peranAktif, ['kepala lab', 'kepala laboratorium'], true))

            <div class="menu-title">MENU KEPALA LAB</div>

            <a href="{{ route('kepala.dashboard') }}"
               class="{{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
                ▦ Dashboard Kepala Lab
            </a>

            <a href="{{ route('kepala.jadwal') }}"
               class="{{ request()->routeIs('kepala.jadwal') || request()->routeIs('kepala.jadwal.show') ? 'active' : '' }}">
                📅 Jadwal Pemeliharaan
            </a>

            <a href="{{ route('kepala.hasil-pemeliharaan') }}"
               class="{{ request()->routeIs('kepala.hasil-pemeliharaan') ? 'active' : '' }}">
                📊 Hasil Pemeliharaan
            </a>

        @else

            <div class="menu-title">MENU</div>

            <a href="{{ route('landing') }}">
                ↩ Kembali ke Beranda
            </a>

        @endif

        {{-- MENU UMUM --}}
        <div class="menu-title">LAINNYA</div>

        <a href="{{ route('landing') }}">
            ↩ Kembali ke Beranda
        </a>

        @if(session()->has('pengguna'))
            <form action="{{ route('logout') }}"
                  method="POST"
                  class="logout-form">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ Keluar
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
