
@extends('layouts.pengguna')

@section('title', 'Dashboard Pengguna - LAB CARE')

@push('styles')
<style>
    .hero {
        position: relative;
        overflow: hidden;
        padding: 42px;
        border-radius: 22px;
        background:
            radial-gradient(circle at 90% 15%, #8d2733 0, transparent 35%),
            linear-gradient(115deg, #40171e, #191b25 75%);
        border: 1px solid #66303a;
        margin-bottom: 30px;
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid #ffffff12;
        border-radius: 50%;
        right: -65px;
        bottom: -160px;
        box-shadow: 0 0 0 30px #ffffff08,
                    0 0 0 60px #ffffff05;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .hero-tag {
        display: inline-block;
        background: #ffffff15;
        color: #ffc2c5;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(27px, 4vw, 38px);
        line-height: 1.2;
        margin-bottom: 13px;
    }

    .hero p {
        color: #e0cbd0;
        line-height: 1.7;
        max-width: 580px;
    }

    .hero-actions {
        margin-top: 25px;
        display: flex;
        align-items: center;
        gap: 13px;
        flex-wrap: wrap;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 13px 20px;
        background: #ed303b;
        color: white;
        border-radius: 9px;
        font-weight: 700;
        font-size: 14px;
        transition: .2s;
    }

    .btn-primary:hover {
        background: #c9222c;
        transform: translateY(-2px);
    }

    .alert-success {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    margin-bottom: 22px;
    background: #173e2d;
    border: 1px solid #28734b;
    border-radius: 12px;
    color: #86e0aa;
    font-size: 14px;
    font-weight: 600;
    }

    .alert-success span {
    font-size: 20px;
    font-weight: bold;
    }


    .hero-note {
        color: #d8b8bd;
        font-size: 12px;
    }

    .section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
    }

    .section-title h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 21px;
    }

    .section-title p {
        color: #8792a3;
        font-size: 13px;
        margin-top: 5px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 36px;
    }

    .stat-card {
        background: #151922;
        border: 1px solid #292f3a;
        border-radius: 15px;
        padding: 22px;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: #653039;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #3c2027;
        color: #ff777d;
        font-size: 19px;
        margin-bottom: 17px;
    }

    .stat-card p {
        color: #9aa5b5;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .stat-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 30px;
    }

    .stat-card small {
        display: block;
        color: #738093;
        font-size: 11px;
        margin-top: 6px;
    }

    .content-section {
        margin-bottom: 35px;
    }

    .report-list {
        display: grid;
        gap: 13px;
    }

    .report-card {
        background: #151922;
        border: 1px solid #292f3a;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        transition: .2s;
    }

    .report-card:hover {
        border-color: #63313a;
        background: #191e28;
    }

    .report-info {
        min-width: 0;
    }

    .report-id {
        color: #ff747b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .report-info h3 {
        font-size: 16px;
        margin-bottom: 7px;
    }

    .report-info p {
        color: #929daf;
        font-size: 13px;
        line-height: 1.6;
    }

    .report-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 10px;
        color: #7f8b9d;
        font-size: 12px;
    }

    .status {
        display: inline-block;
        white-space: nowrap;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #343a48;
        color: #d9e0eb;
    }

    .status-menunggu {
        background: #493719;
        color: #f5cb73;
    }

    .status-selesai {
        background: #173e2d;
        color: #86e0aa;
    }

    .status-diproses,
    .status-dalam-perbaikan {
        background: #193b55;
        color: #85c9f6;
    }

    .empty-state {
        background: #151922;
        border: 1px dashed #394252;
        border-radius: 15px;
        padding: 45px 20px;
        text-align: center;
    }

    .empty-icon {
        font-size: 36px;
        margin-bottom: 12px;
    }

    .empty-state h3 {
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #8994a5;
        font-size: 13px;
    }

    .guide-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .guide-card {
        background: #151922;
        border: 1px solid #292f3a;
        padding: 22px;
        border-radius: 14px;
    }

    .guide-card .guide-icon {
        font-size: 23px;
        margin-bottom: 14px;
    }

    .guide-card h3 {
        font-size: 15px;
        margin-bottom: 8px;
    }

    .guide-card p {
        color: #929daf;
        font-size: 13px;
        line-height: 1.7;
    }

    .status-summary {
        background: #151922;
        border: 1px solid #292f3a;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 35px;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #292f3a;
        font-size: 13px;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-label {
        color: #aab4c3;
    }

    .summary-count {
        color: #ff777d;
        font-weight: 700;
    }

    @media (max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .guide-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .hero {
            padding: 27px 22px;
        }

        .stats-grid {
            gap: 10px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card h3 {
            font-size: 25px;
        }

        .report-card {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

@if (session('success'))
    <div class="alert-success">
        <span>✓</span>
        {{ session('success') }}
    </div>
@endif


{{-- HERO --}}
<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">USER PORTAL · LAB CARE</span>

        <h1>
            Halo, {{ $pengguna['nama_pengguna'] }}!
            👋
        </h1>

        <p>
            Ada perangkat laboratorium yang bermasalah?
            Laporkan kerusakannya melalui LAB CARE dan pantau
            proses penanganannya dengan mudah.
        </p>

        <div class="hero-actions">
            <a href="{{ route('pengguna.laporan.create')}}" class="btn-primary">
                + Buat Laporan Kerusakan
            </a>

            <span class="hero-note">
                Pantau laporanmu dalam satu tempat.
            </span>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="content-section">

    <div class="section-title">
        <div>
            <h2>Ringkasan Laporan</h2>
            <p>Informasi laporan kerusakan yang telah kamu kirim.</p>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">▤</div>
            <p>Total Laporan</p>
            <h3>{{ $totalLaporan }}</h3>
            <small>Seluruh laporan milikmu</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">◷</div>
            <p>Menunggu</p>
            <h3>{{ $laporanMenunggu }}</h3>
            <small>Belum ditangani</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚙</div>
            <p>Sedang Diproses</p>
            <h3>
                {{ $jumlahPerStatus->whereIn('status_laporan', ['Diproses', 'Dalam Perbaikan'])->sum('jumlah') }}
            </h3>
            <small>Dalam proses penanganan</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <p>Selesai</p>
            <h3>
                {{ $jumlahPerStatus->where('status_laporan', 'Selesai')->sum('jumlah') }}
            </h3>
            <small>Sudah diselesaikan</small>
        </div>

    </div>
</section>

{{-- RIWAYAT LAPORAN --}}
<section class="content-section" id="riwayat">

    <div class="section-title">
        <div>
            <h2>Aktivitas Terbaru</h2>
            <p>Lima laporan kerusakan terbaru milikmu.</p>
        </div>
    </div>

    @if ($laporanTerbaru->isEmpty())

        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>Belum Ada Laporan</h3>
            <p>
                Kamu belum mengirim laporan kerusakan.
                Mulai dengan membuat laporan pertamamu.
            </p>
        </div>

    @else

        <div class="report-list">

            @foreach ($laporanTerbaru as $laporan)

                @php
                    $statusClass = strtolower(
                        str_replace(' ', '-', $laporan->status_laporan)
                    );
                @endphp

                <article class="report-card">

                    <div class="report-info">

                        <div class="report-id">
                            {{ $laporan->id_laporan }}
                        </div>

                        <h3>
                            {{ $laporan->nama_kategori }}
                        </h3>

                        <p>
                            Perangkat:
                            {{ $laporan->kode_inventaris_simulasi }}
                        </p>

                        <div class="report-meta">
                            <span>
                                📅 {{ $laporan->tanggal_laporan_simulasi }}
                            </span>

                            <span>
                                Prioritas: {{ $laporan->prioritas }}
                            </span>
                        </div>

                    </div>

                    <span class="status status-{{ $statusClass }}">
                        {{ $laporan->status_laporan }}
                    </span>

                </article>

            @endforeach

        </div>

    @endif

</section>

{{-- RINGKASAN STATUS --}}
<section class="content-section">

    <div class="section-title">
        <div>
            <h2>Status Penanganan</h2>
            <p>Rincian jumlah laporan berdasarkan status.</p>
        </div>
    </div>

    <div class="status-summary">

        @forelse ($jumlahPerStatus as $status)

            <div class="summary-row">
                <span class="summary-label">
                    {{ $status->status_laporan }}
                </span>

                <span class="summary-count">
                    {{ $status->jumlah }} laporan
                </span>
            </div>

        @empty

            <p style="color: #8994a5; font-size: 13px;">
                Belum ada data status laporan.
            </p>

        @endforelse

    </div>

</section>

{{-- SOLUSI DAN PANDUAN --}}
<section class="content-section" id="panduan">

    <div class="section-title">
        <div>
            <h2>Solusi & Panduan</h2>
            <p>Beberapa hal yang perlu diperhatikan sebelum melapor.</p>
        </div>
    </div>

    <div class="guide-grid">

        <div class="guide-card">
            <div class="guide-icon">💻</div>
            <h3>Identifikasi Perangkat</h3>
            <p>
                Periksa kode inventaris dan lokasi perangkat
                sebelum membuat laporan kerusakan.
            </p>
        </div>

        <div class="guide-card">
            <div class="guide-icon">📝</div>
            <h3>Jelaskan Kerusakan</h3>
            <p>
                Tuliskan gejala kerusakan secara jelas agar
                teknisi dapat memahami masalah perangkat.
            </p>
        </div>

        <div class="guide-card">
            <div class="guide-icon">🔔</div>
            <h3>Pantau Status</h3>
            <p>
                Periksa riwayat laporan untuk mengetahui
                perkembangan penanganan kerusakan.
            </p>
        </div>

    </div>

</section>

@endsection
