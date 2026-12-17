
@extends('layouts.app')

@section('title', 'Dashboard Teknisi | LAB CARE')

@section('content')

<style>
    .tc-dashboard {
        color: #f1f5f9;
    }

    .tc-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 25px;
    }

    .tc-header h1 {
        font-size: 28px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .tc-subtitle {
        color: #94a3b8;
        font-size: 14px;
        margin: 0;
    }

    .tc-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 14px;
        padding: 11px 16px;
    }

    .tc-avatar {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff4249, #941e2b);
        font-size: 20px;
    }

    .tc-profile strong {
        display: block;
        font-size: 14px;
    }

    .tc-profile small {
        color: #94a3b8;
        font-size: 12px;
    }

    .tc-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border: 1px solid #74313a;
        border-radius: 20px;
        background:
            radial-gradient(circle at 90% 20%, rgba(255,65,75,.22), transparent 35%),
            linear-gradient(115deg, #3d1d27, #191b25 75%);
        margin-bottom: 25px;
    }

    .tc-hero h2 {
        font-size: 24px;
        margin: 0 0 10px;
    }

    .tc-hero p {
        color: #cbd5e1;
        margin: 0;
        line-height: 1.7;
        max-width: 650px;
    }

    .tc-hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 20px;
        background: rgba(255,255,255,.09);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 30px;
        padding: 8px 13px;
        font-size: 12px;
        color: #fda4af;
    }

    .tc-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .tc-stat {
        position: relative;
        overflow: hidden;
        background: #171b24;
        border: 1px solid #2b3240;
        border-radius: 17px;
        padding: 21px;
        transition: .25s ease;
    }

    .tc-stat:hover {
        transform: translateY(-4px);
        border-color: #a83b46;
        box-shadow: 0 12px 25px rgba(0,0,0,.2);
    }

    .tc-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .tc-stat-label {
        color: #a8b4c7;
        font-size: 13px;
    }

    .tc-stat-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: rgba(255,255,255,.07);
        font-size: 19px;
    }

    .tc-stat h3 {
        font-size: 31px;
        margin: 17px 0 5px;
        font-weight: 750;
    }

    .tc-stat-note {
        font-size: 12px;
        color: #94a3b8;
    }

    .tc-red { color: #ff626a; }
    .tc-green { color: #4ade80; }
    .tc-blue { color: #60a5fa; }
    .tc-yellow { color: #fbbf24; }

    /* EVALUASI KINERJA */
    .tc-evaluation {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .tc-evaluation-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #171b24;
        border: 1px solid #2b3240;
        border-radius: 17px;
        padding: 22px;
        transition: .25s ease;
    }

    .tc-evaluation-card:hover {
        transform: translateY(-3px);
        border-color: #a83b46;
    }

    .tc-evaluation-card small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .tc-evaluation-card h3 {
        font-size: 27px;
        margin: 0 0 5px;
    }

    .tc-evaluation-card p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    .tc-evaluation-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        background: rgba(255,255,255,.07);
        font-size: 23px;
    }

    .tc-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr);
        gap: 18px;
        margin-bottom: 22px;
    }

    .tc-panel {
        background: #171b24;
        border: 1px solid #2b3240;
        border-radius: 18px;
        padding: 23px;
    }

    .tc-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .tc-panel-heading h3 {
        font-size: 17px;
        margin: 0;
    }

    .tc-panel-heading span {
        color: #94a3b8;
        font-size: 12px;
    }

    .tc-progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .tc-progress-info strong {
        font-size: 14px;
    }

    .tc-progress-info span {
        color: #4ade80;
        font-weight: 700;
    }

    .tc-progress-track {
        height: 11px;
        width: 100%;
        background: #303644;
        border-radius: 30px;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .tc-progress-fill {
        height: 100%;
        width: {{ $persentaseSelesai }}%;
        background: linear-gradient(90deg, #e93443, #ff8188);
        border-radius: 30px;
        transition: width .5s ease;
    }

    .tc-work-list {
        display: grid;
        gap: 13px;
    }

    .tc-work-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        background: #202530;
        border: 1px solid #303644;
        border-radius: 13px;
    }

    .tc-work-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tc-work-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #303644;
    }

    .tc-work-item strong {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .tc-work-item small {
        color: #94a3b8;
        font-size: 12px;
    }

    .tc-work-number {
        font-size: 17px;
        font-weight: 750;
    }

    .tc-tips {
        background: linear-gradient(145deg, #29202a, #202530);
        border: 1px solid #49313b;
        border-radius: 15px;
        padding: 19px;
        margin-top: 18px;
    }

    .tc-tips h4 {
        margin: 0 0 9px;
        font-size: 14px;
    }

    .tc-tips p {
        color: #aeb9ca;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    .tc-activity-list {
        display: grid;
        gap: 0;
    }

    .tc-activity {
        display: flex;
        gap: 13px;
        padding: 15px 0;
        border-bottom: 1px solid #303644;
    }

    .tc-activity:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .tc-activity-icon {
        flex-shrink: 0;
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        background: #30232b;
        border-radius: 11px;
    }

    .tc-activity-content {
        min-width: 0;
    }

    .tc-activity-content strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .tc-activity-content p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0 0 6px;
    }

    .tc-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 650;
        background: #303644;
        color: #cbd5e1;
    }

    .tc-status-selesai {
        background: rgba(34,197,94,.13);
        color: #4ade80;
    }

    .tc-status-proses {
        background: rgba(59,130,246,.13);
        color: #60a5fa;
    }

    .tc-status-belum {
        background: rgba(251,191,36,.13);
        color: #fbbf24;
    }

    .tc-empty {
        text-align: center;
        color: #94a3b8;
        padding: 30px 12px;
        font-size: 13px;
    }

    .tc-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 22px;
        padding: 18px 0 5px;
        border-top: 1px solid #2b3240;
        color: #8491a5;
        font-size: 12px;
    }

    .tc-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: white;
        background: #e93443;
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 650;
        transition: .2s;
    }

    .tc-button:hover {
        background: #c92332;
        color: white;
        transform: translateY(-2px);
    }

    @media(max-width: 1100px) {
        .tc-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 760px) {
        .tc-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .tc-main-grid {
            grid-template-columns: 1fr;
        }

        .tc-hero {
            padding: 23px;
        }

        .tc-evaluation {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 480px) {
        .tc-stats {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .tc-stat {
            padding: 15px;
        }

        .tc-stat h3 {
            font-size: 25px;
        }

        .tc-panel {
            padding: 17px;
        }

        .tc-evaluation-card {
            padding: 17px;
        }
    }
</style>

<div class="tc-dashboard">

    {{-- HEADER --}}
    <div class="tc-header">
        <div>
            <h1>Dashboard Teknisi</h1>
            <p class="tc-subtitle">
                Pantau pekerjaan dan progres penanganan kerusakan perangkat.
            </p>
        </div>

        <div class="tc-profile">
            <div class="tc-avatar">🔧</div>
            <div>
                <strong>{{ $pengguna['nama_pengguna'] ?? 'Teknisi' }}</strong>
                <small>Petugas Teknisi</small>
            </div>
        </div>
    </div>

    {{-- WELCOME --}}
    <div class="tc-hero">
        <h2>Halo, {{ $pengguna['nama_pengguna'] ?? 'Teknisi' }}! 👋</h2>
        <p>
            Selamat datang di ruang kerja teknisi LAB CARE.
            Kelola tugas perbaikan, pantau pekerjaan yang sedang berlangsung,
            dan pastikan setiap perangkat mendapatkan penanganan terbaik.
        </p>
        <div class="tc-hero-tag">
            <span>●</span> Panel Kerja Teknisi
        </div>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="tc-stats">

        <div class="tc-stat">
            <div class="tc-stat-top">
                <span class="tc-stat-label">Total Pekerjaan</span>
                <div class="tc-stat-icon">📋</div>
            </div>
            <h3>{{ $totalPekerjaan }}</h3>
            <span class="tc-stat-note">Seluruh tugas perbaikan Anda</span>
        </div>

        <div class="tc-stat">
            <div class="tc-stat-top">
                <span class="tc-stat-label">Pekerjaan Selesai</span>
                <div class="tc-stat-icon">✅</div>
            </div>
            <h3 class="tc-green">{{ $pekerjaanSelesai }}</h3>
            <span class="tc-stat-note">Tugas berhasil diselesaikan</span>
        </div>

        <div class="tc-stat">
            <div class="tc-stat-top">
                <span class="tc-stat-label">Sedang Dikerjakan</span>
                <div class="tc-stat-icon">🛠️</div>
            </div>
            <h3 class="tc-blue">{{ $pekerjaanBerjalan }}</h3>
            <span class="tc-stat-note">Tugas dalam proses penanganan</span>
        </div>

        <div class="tc-stat">
            <div class="tc-stat-top">
                <span class="tc-stat-label">Belum Dikerjakan</span>
                <div class="tc-stat-icon">⏳</div>
            </div>
            <h3 class="tc-yellow">{{ $pekerjaanBelum }}</h3>
            <span class="tc-stat-note">Tugas yang perlu ditangani</span>
        </div>

    </div>

    {{-- EVALUASI KINERJA --}}
    <div class="tc-panel" style="margin-bottom:23px;">

        <div class="tc-panel-heading">
            <h3>📈 Evaluasi Kinerja Teknisi</h3>
            <span>Berdasarkan data penanganan</span>
        </div>

        <div class="tc-evaluation">

            <div class="tc-evaluation-card">
                <div>
                    <small>Pekerjaan Terlambat</small>
                    <h3 class="{{ $pekerjaanTerlambat > 0 ? 'tc-red' : 'tc-green' }}">
                        {{ $pekerjaanTerlambat }}
                    </h3>
                    <p>
                        Pekerjaan aktif yang melewati target penyelesaian
                    </p>
                </div>
                <div class="tc-evaluation-icon">⚠️</div>
            </div>

            <div class="tc-evaluation-card">
                <div>
                    <small>Total Biaya Perbaikan</small>
                    <h3 class="tc-blue" style="font-size:23px;">
                        Rp {{ number_format((float) $totalBiayaPerbaikan, 0, ',', '.') }}
                    </h3>
                    <p>
                        Akumulasi biaya seluruh pekerjaan teknisi
                    </p>
                </div>
                <div class="tc-evaluation-icon">💰</div>
            </div>

            <div class="tc-evaluation-card">
                <div>
                    <small>Selesai Tepat Waktu</small>
                    <h3 class="tc-green">
                        {{ $pekerjaanSelesaiTepatWaktu }}
                    </h3>
                    <p>
                        Pekerjaan selesai pada atau sebelum tanggal target
                    </p>
                </div>
                <div class="tc-evaluation-icon">✅</div>
            </div>

            <div class="tc-evaluation-card">
                <div>
                    <small>Selesai Terlambat</small>
                    <h3 class="{{ $pekerjaanSelesaiTerlambat > 0 ? 'tc-red' : 'tc-green' }}">
                        {{ $pekerjaanSelesaiTerlambat }}
                    </h3>
                    <p>
                        Pekerjaan selesai setelah melewati tanggal target
                    </p>
                </div>
                <div class="tc-evaluation-icon">⏰</div>
            </div>

            <div class="tc-evaluation-card">
                <div>
                    <small>Rata-rata Waktu Penyelesaian</small>
                    <h3 class="tc-blue">
                        {{ number_format((float) $rataRataHariPenyelesaian, 1, ',', '.') }} hari
                    </h3>
                    <p>
                        Dihitung dari tanggal tugas sampai tanggal selesai
                    </p>
                </div>
                <div class="tc-evaluation-icon">📅</div>
            </div>

            <div class="tc-evaluation-card">
                <div>
                    <small>Ketepatan Waktu</small>
                    <h3 class="tc-green">
                        {{ $persentaseTepatWaktu }}%
                    </h3>
                    <p>
                        {{ $pekerjaanSelesaiTepatWaktu }} dari {{ $totalPekerjaanDenganTarget }} pekerjaan selesai yang memiliki target
                    </p>
                </div>
                <div class="tc-evaluation-icon">🎯</div>
            </div>

        </div>

        <div class="tc-progress-info">
            <strong>Persentase Penyelesaian Pekerjaan</strong>
            <span>{{ $persentaseSelesai }}%</span>
        </div>

        <div class="tc-progress-track" style="margin-bottom:0;">
            <div class="tc-progress-fill"></div>
        </div>

    </div>

    {{-- KONTEN UTAMA --}}
    <div class="tc-main-grid">

        {{-- PROGRES PEKERJAAN --}}
        <div class="tc-panel">

            <div class="tc-panel-heading">
                <h3>📊 Ringkasan Pekerjaan</h3>
                <span>Data pekerjaan Anda</span>
            </div>

            <div class="tc-progress-info">
                <strong>Progres penyelesaian</strong>
                <span>{{ $persentaseSelesai }}%</span>
            </div>

            <div class="tc-progress-track">
                <div class="tc-progress-fill"></div>
            </div>

            <div class="tc-work-list">

                <div class="tc-work-item">
                    <div class="tc-work-left">
                        <div class="tc-work-icon">✅</div>
                        <div>
                            <strong>Pekerjaan Selesai</strong>
                            <small>Penanganan telah diselesaikan</small>
                        </div>
                    </div>
                    <span class="tc-work-number tc-green">
                        {{ $pekerjaanSelesai }}
                    </span>
                </div>

                <div class="tc-work-item">
                    <div class="tc-work-left">
                        <div class="tc-work-icon">🔧</div>
                        <div>
                            <strong>Sedang Dikerjakan</strong>
                            <small>Penanganan sedang berlangsung</small>
                        </div>
                    </div>
                    <span class="tc-work-number tc-blue">
                        {{ $pekerjaanBerjalan }}
                    </span>
                </div>

                <div class="tc-work-item">
                    <div class="tc-work-left">
                        <div class="tc-work-icon">🕒</div>
                        <div>
                            <strong>Belum Dikerjakan</strong>
                            <small>Menunggu proses penanganan</small>
                        </div>
                    </div>
                    <span class="tc-work-number tc-yellow">
                        {{ $pekerjaanBelum }}
                    </span>
                </div>

            </div>

            <div class="tc-tips">
                <h4>💡 Pengingat Teknisi</h4>
                <p>
                    Periksa detail laporan sebelum melakukan perbaikan.
                    Catat tindakan yang dilakukan dan perbarui status pekerjaan
                    setelah penanganan selesai. Pastikan pekerjaan diselesaikan
                    sesuai target waktu.
                </p>
            </div>

        </div>

        {{-- AKTIVITAS --}}
        <div class="tc-panel">

            <div class="tc-panel-heading">
                <h3>🕘 Aktivitas Terbaru</h3>
                <span>5 aktivitas terakhir</span>
            </div>

            <div class="tc-activity-list">

                @forelse($aktivitasTerbaru as $aktivitas)

                    @php
                        $status = $aktivitas->status_tindakan ?? '';
                        $statusClass = 'tc-status-belum';

                        if ($status === 'Selesai') {
                            $statusClass = 'tc-status-selesai';
                        } elseif ($status === 'Dikerjakan') {
                            $statusClass = 'tc-status-proses';
                        }
                    @endphp

                    <div class="tc-activity">
                        <div class="tc-activity-icon">🖥️</div>

                        <div class="tc-activity-content">
                            <strong>
                                {{ $aktivitas->kode_inventaris_simulasi ?? 'Perangkat' }}
                            </strong>

                            <p>
                                {{ $aktivitas->tindakan_yang_dilakukan ?: 'Belum ada keterangan tindakan.' }}
                            </p>

                            <span class="tc-status {{ $statusClass }}">
                                {{ $status ?: 'Belum Dikerjakan' }}
                            </span>

                            @if(!empty($aktivitas->tanggal_tindakan_simulasi))
                                <p style="margin-top:7px;">
                                    📅 {{ $aktivitas->tanggal_tindakan_simulasi }}
                                </p>
                            @endif
                        </div>
                    </div>

                @empty

                    <div class="tc-empty">
                        <div style="font-size:35px;margin-bottom:12px;">📭</div>
                        <strong>Belum ada aktivitas</strong>
                        <p style="margin-top:7px;">
                            Aktivitas perbaikan Anda akan muncul di sini.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- FOOTER --}}
    <div class="tc-footer">
        <span>LAB CARE · Sistem Pemeliharaan Laboratorium Komputer</span>

        <a href="{{ route('teknisi.riwayat-perbaikan') }}" class="tc-button">
            📋 Lihat Riwayat Perbaikan →
        </a>
    </div>

</div>

@endsection
