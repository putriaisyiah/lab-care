
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LAB CARE - User Portal')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: #090b10;
            color: #f5f5f5;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        .user-navbar {
            min-height: 76px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: rgba(17, 20, 27, 0.96);
            border-bottom: 1px solid #292d37;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand {
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: #ff4249;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #aeb7c5;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ff4249;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            color: #d7dce5;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-btn {
            padding: 10px 15px;
            background: #35191e;
            color: #ff7479;
            border: 1px solid #63272e;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #542128;
        }

        .user-main {
            width: 100%;
            max-width: 1440px;
            margin: auto;
            padding: 42px 7% 60px;
        }

        .user-footer {
            border-top: 1px solid #252a34;
            padding: 25px 7%;
            color: #778293;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .user-navbar {
                padding: 18px 5%;
                flex-wrap: wrap;
            }

            .nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                gap: 22px;
                padding: 8px 0;
            }

            .nav-right {
                margin-left: auto;
            }

            .user-main {
                padding: 28px 5% 45px;
            }
        }

        @media (max-width: 480px) {
            .brand {
                font-size: 21px;
            }

            .user-name {
                display: none;
            }

            .nav-links {
                gap: 18px;
            }

            .nav-links a {
                white-space: nowrap;
                font-size: 13px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="user-navbar">
        <a href="{{ route('pengguna.dashboard') }}" class="brand">
            LAB CARE.
        </a>

        <div class="nav-links">
            <a href="{{ route('pengguna.dashboard') }}"
               class="{{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="#riwayat">
                Riwayat Laporan
            </a>

            <a href="{{ route('pengguna.solusi-panduan') }}"
            class="{{ request()->routeIs('pengguna.solusi-panduan') ? 'active' : '' }}">
                Solusi & Panduan
            </a>
        </div>

        <div class="nav-right">
            <span class="user-name">
                {{ session('pengguna.nama_pengguna') }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <main class="user-main">
        @yield('content')
    </main>

    <footer class="user-footer">
        © {{ date('Y') }} LAB CARE — Sistem Informasi Pemeliharaan Laboratorium
    </footer>

    @stack('scripts')

</body>
</html>
