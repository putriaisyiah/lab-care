
@extends('layouts.app')

@section('title', 'Dashboard Kepala Lab | LAB CARE')

@section('content')

<style>
    .kl-dashboard {
        color: #f1f5f9;
    }

    .kl-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .kl-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .kl-header p {
        color: #94a3b8;
        font-size: 14px;
        margin: 0;
    }

    .kl-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 15px;
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 14px;
    }

    .kl-avatar {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: linear-gradient(135deg, #ef4444, #991b1b);
        font-size: 21px;
    }

    .kl-profile strong {
        display: block;
        font-size: 13px;
    }

    .kl-profile small {
        color: #94a3b8;
        font-size: 12px;
    }

    /* HERO */
    .kl-hero {
        position: relative;
        overflow: hidden;
        min-height: 230px;
        padding: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        border-radius: 22px;
        border: 1px solid #79343e;
        background:
            radial-gradient(circle at 85% 25%, rgba(255,70,80,.24), transparent 32%),
            linear-gradient(115deg, #451e2a, #20202b 75%);
        margin-bottom: 27px;
    }

    .kl-hero-content {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .kl-hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #fda4af;
        font-size: 12px;
        font-weight: 650;
        background: rgba(255,255,255,.09);
        padding: 8px 13px;
        border-radius: 30px;
        margin-bottom: 17px;
    }

    .kl-hero h2 {
        font-size: clamp(23px, 3vw, 32px);
        line-height: 1.25;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .kl-hero p {
        color: #d0d5df;
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    .kl-hero-art {
        position: relative;
        flex-shrink: 0;
        width: 155px;
        height: 155px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.13);
        font-size: 76px;
        box-shadow: 0 0 60px rgba(239,68,68,.12);
    }

    .kl-hero-art::before,
    .kl-hero-art::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
    }

    .kl-hero-art::before {
        inset: -17px;
    }

    .kl-hero-art::after {
        inset: -34px;
    }

    /* SECTION */
    .kl-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 28px 0 16px;
    }

    .kl-section-heading h3 {
        font-size: 18px;
        font-weight: 750;
        margin: 0;
    }

    .kl-section-heading span {
        font-size: 12px;
        color: #94a3b8;
    }

    /* CARDS */
    .kl-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .kl-card {
        position: relative;
        overflow: hidden;
        padding: 22px;
        min-height: 205px;
        border: 1px solid #303644;
        border-radius: 18px;
        background: #171b24;
        transition: .25s ease;
    }

    .kl-card:hover {
        transform: translateY(-5px);
        border-color: #a83b46;
        box-shadow: 0 13px 28px rgba(0,0,0,.22);
    }

    .kl-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .kl-card-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        font-size: 23px;
    }

    .kl-red {
        color: #fb7185;
        background: rgba(239,68,68,.14);
    }

    .kl-blue {
        color: #60a5fa;
        background: rgba(59,130,246,.14);
    }

    .kl-green {
        color: #4ade80;
        background: rgba(34,197,94,.14);
    }

    .kl-card-number {
        color: #8290a5;
        font-size: 11px;
        letter-spacing: 1px;
    }

    .kl-card h4 {
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .kl-card p {
        font-size: 12px;
        color: #94a3b8;
        line-height: 1.7;
        margin: 0 0 18px;
    }

    .kl-card-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        color: #fb7185;
    }

    .kl-card-link:hover {
        color: white;
    }

    /* BOTTOM */
    .kl-bottom-grid {
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        gap: 18px;
        margin-top: 22px;
    }

    .kl-panel {
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 18px;
        padding: 23px;
    }

    .kl-panel h3 {
        font-size: 17px;
        margin: 0 0 20px;
        font-weight: 750;
    }

    .kl-step {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px solid #303644;
    }

    .kl-step:last-child {
        border-bottom: 0;
    }

    .kl-step-icon {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #30232b;
        font-size: 18px;
    }

    .kl-step strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .kl-step p {
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    .kl-highlight {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background:
            radial-gradient(circle at 100% 0%, rgba(239,68,68,.18), transparent 45%),
            #211d27;
        border: 1px solid #56303a;
    }

    .kl-highlight-icon {
        font-size: 35px;
        margin-bottom: 15px;
    }

    .kl-highlight h3 {
        font-size: 19px;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .kl-highlight p {
        color: #aeb9ca;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .kl-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        text-decoration: none;
        background: #e93443;
        color: white;
        padding: 12px 17px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        width: fit-content;
    }

    .kl-button:hover {
        background: #c92332;
        color: white;
        transform: translateY(-2px);
    }

    .kl-footer {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #303644;
        margin-top: 25px;
        padding: 18px 0 5px;
        color: #8491a5;
        font-size: 12px;
    }

    @media(max-width: 1050px) {
        .kl-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 750px) {
        .kl-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kl-hero-art {
            width: 105px;
            height: 105px;
            font-size: 52px;
        }

        .kl-bottom-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .kl-grid {
            grid-template-columns: 1fr;
        }

        .kl-hero {
            padding: 23px;
        }

        .kl-hero-art {
            display: none;
        }

        .kl-panel {
            padding: 18px;
        }
    }
</style>

<div class="kl-dashboard">

    {{-- HEADER --}}
    <div class="kl-header">
        <div>
            <h1>Dashboard Kepala Lab</h1>
            <p>Pengawasan dan evaluasi pemeliharaan laboratorium komputer.</p>
        </div>

        <div class="kl-profile">
            <div class="kl-avatar">👨‍💼</div>
            <div>
                <strong>{{ session('pengguna.nama_pengguna', 'Kepala Lab') }}</strong>
                <small>Kepala Laboratorium</small>
            </div>
        </div>
    </div>

    {{-- HERO --}}
    <div class="kl-hero">
        <div class="kl-hero-content">
            <div class="kl-hero-tag">
                ● PANEL MONITORING LABORATORIUM
            </div>

            <h2>Kelola dan Awasi Kondisi Laboratorium dengan Lebih Mudah.</h2>

            <p>
                Pantau kegiatan pemeliharaan perangkat, evaluasi hasil
                pemeriksaan, dan pastikan seluruh kegiatan laboratorium
                berjalan secara teratur melalui LAB CARE.
            </p>
        </div>

        <div class="kl-hero-art">🖥️</div>
    </div>

    {{-- MENU --}}
    <div class="kl-section-heading">
        <h3>Pusat Monitoring</h3>
        <span>Menu utama Kepala Lab</span>
    </div>

    <div class="kl-grid">

        <div class="kl-card">
            <div class="kl-card-top">
                <div class="kl-card-icon kl-red">📊</div>
                <span class="kl-card-number">01 / MONITORING</span>
            </div>

            <h4>Hasil Pemeliharaan</h4>

            <p>
                Pantau jadwal, hasil kegiatan, status pemeliharaan,
                dan catatan pemeriksaan perangkat komputer.
            </p>

            <a href="{{ route('kepala.hasil-pemeliharaan') }}"
               class="kl-card-link">
                Buka halaman <span>→</span>
            </a>
        </div>

        <div class="kl-card">
            <div class="kl-card-top">
                <div class="kl-card-icon kl-blue">🖥️</div>
                <span class="kl-card-number">02 / INVENTARIS</span>
            </div>

            <h4>Informasi Perangkat</h4>

            <p>
                Kenali data perangkat laboratorium sebagai bahan
                pemantauan kondisi inventaris.
            </p>

            <span class="kl-card-number">
                Data perangkat dikelola melalui sistem Admin.
            </span>
        </div>

        <div class="kl-card">
            <div class="kl-card-top">
                <div class="kl-card-icon kl-green">📋</div>
                <span class="kl-card-number">03 / EVALUASI</span>
            </div>

            <h4>Evaluasi Pemeliharaan</h4>

            <p>
                Gunakan hasil pemeriksaan sebagai bahan evaluasi
                terhadap pelaksanaan pemeliharaan laboratorium.
            </p>

            <a href="{{ route('kepala.hasil-pemeliharaan') }}"
               class="kl-card-link">
                Lihat hasil evaluasi <span>→</span>
            </a>
        </div>

    </div>

    {{-- BOTTOM --}}
    <div class="kl-bottom-grid">

        <div class="kl-panel">
            <h3>Alur Monitoring</h3>

            <div class="kl-step">
                <div class="kl-step-icon">📅</div>
                <div>
                    <strong>Periksa Jadwal Pemeliharaan</strong>
                    <p>
                        Tinjau jadwal kegiatan pemeliharaan perangkat
                        yang telah dibuat.
                    </p>
                </div>
            </div>

            <div class="kl-step">
                <div class="kl-step-icon">🔍</div>
                <div>
                    <strong>Tinjau Hasil Pemeriksaan</strong>
                    <p>
                        Periksa catatan pemeriksaan dan hasil tindakan
                        pemeliharaan perangkat.
                    </p>
                </div>
            </div>

            <div class="kl-step">
                <div class="kl-step-icon">📈</div>
                <div>
                    <strong>Lakukan Evaluasi</strong>
                    <p>
                        Gunakan informasi hasil pemeliharaan untuk
                        memantau kondisi laboratorium.
                    </p>
                </div>
            </div>
        </div>

        <div class="kl-panel kl-highlight">
            <div>
                <div class="kl-highlight-icon">✨</div>
                <h3>Semua Informasi Pemeliharaan dalam Satu Halaman</h3>
                <p>
                    Akses hasil pemeliharaan untuk melihat kegiatan,
                    penanggung jawab, dan detail pemeriksaan perangkat
                    laboratorium.
                </p>
            </div>

            <a href="{{ route('kepala.hasil-pemeliharaan') }}"
               class="kl-button">
                📊 Lihat Hasil Pemeliharaan →
            </a>
        </div>

    </div>

    <div class="kl-footer">
        <span>LAB CARE · Sistem Pemeliharaan Laboratorium Komputer</span>
        <span>Panel Kepala Laboratorium</span>
    </div>

</div>

@endsection
