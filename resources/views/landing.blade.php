
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB CARE | Computer Laboratory Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #090b0e;
            color: #fff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: 88%;
            max-width: 1200px;
            margin: auto;
        }

        nav {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #292b30;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
        }

        .logo span {
            color: #f0444f;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            color: #c5c5c5;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            background: #ed303d;
            color: white;
            padding: 13px 23px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 0 22px #ed303d55;
            transition: .3s;
        }

        .btn:hover {
            background: #ff4b57;
            transform: translateY(-2px);
        }

        .hero {
            min-height: 490px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 45px;
            padding: 65px 0;
        }

        .hero h1 {
            font-size: clamp(35px, 4.5vw, 56px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #f0444f;
        }

        .hero p {
            color: #a6a8ae;
            line-height: 1.8;
            margin-bottom: 28px;
            max-width: 510px;
        }

        .hero-visual {
            min-height: 300px;
            padding: 25px;
            border: 1px solid #393238;
            border-radius: 20px;
            background:
                radial-gradient(circle at 80% 20%, #9f182c55, transparent 45%),
                linear-gradient(135deg, #21151a, #111419);
            box-shadow: 0 0 55px #e52c3c22;
        }

        .visual-top {
            display: flex;
            justify-content: space-between;
            color: #aaa;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .visual-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .visual-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 13px;
        }

        .visual-card {
            background: #202329;
            border: 1px solid #383b42;
            padding: 18px;
            border-radius: 12px;
        }

        .visual-card small {
            color: #a6a8ae;
        }

        .visual-card h3 {
            color: #ff4654;
            font-size: 27px;
            margin-top: 9px;
        }

        .section {
            padding: 55px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading h2 {
            font-size: 29px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #999da5;
            font-size: 14px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: #15181d;
            border: 1px solid #35383f;
            border-radius: 15px;
            padding: 28px;
            transition: .3s;
        }

        .feature-card:hover {
            border-color: #ed303d;
            transform: translateY(-5px);
            box-shadow: 0 0 25px #ed303d20;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #e83140;
            box-shadow: 0 0 23px #ed303d66;
            font-size: 25px;
            margin-bottom: 23px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #a2a5ac;
            font-size: 13px;
            line-height: 1.7;
        }

        .modules {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .module-card {
            background: #15181d;
            border: 1px solid #35383f;
            padding: 25px 15px;
            border-radius: 13px;
            text-align: center;
        }

        .module-card .symbol {
            color: #f0444f;
            font-size: 35px;
            margin-bottom: 15px;
        }

        .module-card h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .module-card p {
            font-size: 12px;
            color: #a2a5ac;
            line-height: 1.6;
        }

        .cta {
            text-align: center;
            padding: 55px 20px;
            margin: 45px 0;
            border-radius: 20px;
            background:
                radial-gradient(circle at center, #a51c2b55, transparent 65%),
                #15171c;
            border: 1px solid #38343a;
        }

        .cta h2 {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #a2a5ac;
            margin-bottom: 25px;
        }

        footer {
            background: #050607;
            border-top: 1px solid #292b30;
            padding: 35px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .footer-content p {
            color: #777b83;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .nav-links {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .modules {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 450px) {
            .modules {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <nav>
            <a href="/" class="logo">LAB<span>CARE.</span></a>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#fitur">Fitur</a>
                <a href="#modul">Modul</a>
                <a href="#tentang">Tentang</a>
            </div>

            <a href="{{ route('login') }}" class="btn">Login Admin</a>
        </nav>

        <section class="hero" id="home">
            <div>
                <h1>
                    Kelola Laboratorium Komputer
                    <span>Lebih Cerdas.</span>
                </h1>

                <p>
                    Pantau kondisi komputer, kelola laporan kerusakan,
                    dan jadwalkan pemeliharaan laboratorium dalam
                    satu sistem informasi yang terintegrasi.
                </p>

                <a href="{{ route('login') }}" class="btn">
                    Masuk ke Sistem →
                </a>
            </div>

            <div class="hero-visual">
                <div class="visual-top">
                    <span>LAB CARE / OVERVIEW</span>
                    <span>● SYSTEM ONLINE</span>
                </div>

                <div class="visual-title">Laboratory Dashboard</div>

                <div class="visual-stats">
                    <div class="visual-card">
                        <small>Total Komputer</small>
                        <h3>30</h3>
                    </div>

                    <div class="visual-card">
                        <small>Laporan Kerusakan</small>
                        <h3>40</h3>
                    </div>

                    <div class="visual-card">
                        <small>Ruang Laboratorium</small>
                        <h3>03</h3>
                    </div>

                    <div class="visual-card">
                        <small>Jadwal Pemeliharaan</small>
                        <h3>15</h3>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="fitur">
            <div class="section-heading">
                <h2>Fitur Unggulan</h2>
                <p>Solusi pengelolaan laboratorium komputer yang praktis.</p>
            </div>

            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">▦</div>
                    <h3>Manajemen Komputer</h3>
                    <p>
                        Kelola data perangkat, kode inventaris,
                        kondisi, dan lokasi komputer.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚙</div>
                    <h3>Laporan Kerusakan</h3>
                    <p>
                        Catat kerusakan perangkat dan pantau
                        proses penanganan oleh teknisi.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">◷</div>
                    <h3>Pemeliharaan</h3>
                    <p>
                        Atur jadwal pemeliharaan dan dokumentasikan
                        tindakan perawatan komputer.
                    </p>
                </div>
            </div>
        </section>

        <section class="section" id="modul">
            <div class="section-heading">
                <h2>Modul Sistem</h2>
                <p>Semua kebutuhan laboratorium dalam satu platform.</p>
            </div>

            <div class="modules">
                <div class="module-card">
                    <div class="symbol">▤</div>
                    <h3>Data Komputer</h3>
                    <p>Informasi dan inventaris perangkat.</p>
                </div>

                <div class="module-card">
                    <div class="symbol">⚠</div>
                    <h3>Kerusakan</h3>
                    <p>Pencatatan dan status laporan.</p>
                </div>

                <div class="module-card">
                    <div class="symbol">⚒</div>
                    <h3>Teknisi</h3>
                    <p>Informasi petugas dan perbaikan.</p>
                </div>

                <div class="module-card">
                    <div class="symbol">▦</div>
                    <h3>Pemeliharaan</h3>
                    <p>Jadwal dan riwayat perawatan.</p>
                </div>
            </div>
        </section>

        <section class="cta" id="tentang">
            <h2>Laboratorium Terawat, Aktivitas Lancar.</h2>
            <p>
                Mulai kelola perangkat laboratorium secara
                lebih terstruktur bersama LAB CARE.
            </p>
            <a href="{{ route('login') }}" class="btn">
                Mulai Sekarang →
            </a>
        </section>

    </div>

    <footer>
        <div class="container footer-content">
            <a href="/" class="logo">LAB<span>CARE.</span></a>
            <p>© {{ date('Y') }} LAB CARE. Sistem Informasi Pemeliharaan Laboratorium.</p>
        </div>
    </footer>

</body>
</html>
