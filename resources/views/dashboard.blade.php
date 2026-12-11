
@extends('layouts.app')

@section('title', 'Dashboard | LAB CARE')

@section('content')

<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #151920;
        border: 1px solid #292d37;
        border-radius: 14px;
        padding: 24px;
    }

    .stat-card p {
        color: #94a3b8;
        margin-bottom: 20px;
    }

    .stat-card h2 {
        font-size: 30px;
    }

    .red {
        color: #ff4249;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
    }

    .chart {
        height: 260px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        border-bottom: 1px solid #343946;
        padding: 20px 5px 0;
        margin-top: 20px;
    }

    .bar-item {
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
    }

    .bar {
        width: 30px;
        background: linear-gradient(#ff555b, #a71924);
        border-radius: 6px 6px 0 0;
        margin: 0 auto 12px;
    }

    .activity {
        padding: 18px 0;
        border-bottom: 1px solid #292d37;
    }

    .activity p {
        color: #94a3b8;
        margin-top: 8px;
        font-size: 14px;
    }

    @media(max-width: 1000px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="header">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">
            Ringkasan sistem pemeliharaan laboratorium komputer.
        </p>
    </div>

    <div class="admin">Administrator</div>
</div>

<div class="welcome">
    <h2>Selamat Datang di LAB CARE</h2>
    <p style="margin-top:12px;color:#cbd5e1;">
        Kelola perangkat, laporan kerusakan, dan pemeliharaan komputer
        dalam satu sistem.
    </p>
</div>

<div class="stats">
    <div class="stat-card">
        <p>Total Komputer</p>
        <h2>30</h2>
        <span class="subtitle">Perangkat terdaftar</span>
    </div>

    <div class="stat-card">
        <p>Laporan Kerusakan</p>
        <h2 class="red">40</h2>
        <span class="subtitle">Data simulasi</span>
    </div>

    <div class="stat-card">
        <p>Jadwal Pemeliharaan</p>
        <h2>15</h2>
        <span class="subtitle">Jadwal terdaftar</span>
    </div>

    <div class="stat-card">
        <p>Data Teknisi</p>
        <h2>3</h2>
        <span class="subtitle">Petugas simulasi</span>
    </div>
</div>

<div class="dashboard-grid">

    <div class="content-card">
        <h3>Statistik Kerusakan</h3>

        <div class="chart">
            @foreach([
                ['Jan', 40],
                ['Feb', 65],
                ['Mar', 50],
                ['Apr', 80],
                ['Mei', 55],
                ['Jun', 32]
            ] as $item)
                <div class="bar-item">
                    <div class="bar"
                         style="height: {{ $item[1] * 2.5 }}px;">
                    </div>
                    {{ $item[0] }}
                </div>
            @endforeach
        </div>
        <p class="subtitle" style="margin-top:15px;font-size:13px;">
            Grafik ilustrasi data kerusakan bulanan.
        </p>
    </div>

    <div class="content-card">
        <h3>Aktivitas Terbaru</h3>

        <div class="activity">
            <strong>Laporan kerusakan komputer</strong>
            <p>Komputer LAB-01</p>
            <p class="red">● Menunggu penanganan</p>
        </div>

        <div class="activity">
            <strong>Pemeliharaan perangkat</strong>
            <p>Komputer LAB-02</p>
            <p class="red">● Selesai</p>
        </div>

        <div class="activity">
            <strong>Pemeriksaan perangkat</strong>
            <p>Komputer LAB-03</p>
            <p class="red">● Dalam proses</p>
        </div>
    </div>

</div>

@endsection
