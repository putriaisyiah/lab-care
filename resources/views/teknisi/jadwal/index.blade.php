
@extends('layouts.app')

@section('title', 'Jadwal Pemeliharaan Saya | LAB CARE')

@section('content')

@php
    $dataJadwal = $jadwal->getCollection();

    $totalJadwal = $jadwal->total();
    $jumlahTerjadwal = $dataJadwal->where('status_jadwal', 'Terjadwal')->count();
    $jumlahDitunda = $dataJadwal->where('status_jadwal', 'Ditunda')->count();
    $jumlahSelesai = $dataJadwal->where('status_jadwal', 'Selesai')->count();
@endphp

<style>
/* ==========================================
   JADWAL PEMELIHARAAN TEKNISI - LAB CARE
========================================== */

.jadwal-page {
    --jp-card: #171c26;
    --jp-border: rgba(255,255,255,.08);
    --jp-text: #f1f5f9;
    --jp-muted: #929cac;
    --jp-red: #ef3340;

    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 10px 18px 35px;
    color: var(--jp-text);
}

.jadwal-page * {
    box-sizing: border-box;
}

/* HEADER */

.jp-header {
    margin-bottom: 27px;
}

.jp-header h1 {
    margin: 0 0 7px;
    color: #fff;
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -.5px;
}

.jp-header p {
    margin: 0;
    color: var(--jp-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* ALERT */

.jp-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 22px;
    color: #4ade80;
    background: rgba(34,197,94,.10);
    border: 1px solid rgba(34,197,94,.2);
    border-radius: 9px;
    font-size: 13px;
}

/* STATISTIK */

.jp-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 27px;
}

.jp-stat {
    min-height: 125px;
    padding: 20px;
    background: linear-gradient(145deg, #1b2130, #151a24);
    border: 1px solid var(--jp-border);
    border-radius: 13px;
    transition: .2s ease;
}

.jp-stat:hover {
    transform: translateY(-3px);
    border-color: rgba(239,51,64,.3);
}

.jp-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.jp-stat-label {
    color: #aab4c3;
    font-size: 12px;
    font-weight: 600;
}

.jp-stat-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: rgba(255,255,255,.07);
    font-size: 17px;
}

.jp-stat-number {
    margin-top: 13px;
    color: #fff;
    font-size: 29px;
    font-weight: 750;
    line-height: 1;
}

.jp-stat.terjadwal .jp-stat-icon {
    color: #60a5fa;
    background: rgba(59,130,246,.13);
}

.jp-stat.ditunda .jp-stat-icon {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.jp-stat.selesai .jp-stat-icon {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

/* TABEL CARD */

.jp-table-card {
    padding: 22px;
    background: var(--jp-card);
    border: 1px solid var(--jp-border);
    border-radius: 13px;
}

.jp-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 19px;
}

.jp-table-heading h2 {
    margin: 0;
    color: #fff;
    font-size: 17px;
    font-weight: 700;
}

.jp-table-heading p {
    margin: 5px 0 0;
    color: var(--jp-muted);
    font-size: 12px;
}

.jp-total-label {
    padding: 7px 11px;
    color: #fca5a5;
    background: rgba(239,51,64,.11);
    border: 1px solid rgba(239,51,64,.18);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* TABEL */

.jp-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--jp-border);
    border-radius: 9px;
}

.jp-table {
    width: 100%;
    min-width: 1050px;
    margin: 0;
    border-collapse: collapse;
    text-align: left;
}

.jp-table thead {
    background: #202634;
}

.jp-table th {
    padding: 14px 13px;
    color: #aeb9ca;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
    border-bottom: 1px solid var(--jp-border);
}

.jp-table td {
    padding: 15px 13px;
    color: #d8deea;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255,255,255,.055);
}

.jp-table tbody tr {
    transition: background .2s ease;
}

.jp-table tbody tr:hover {
    background: rgba(255,255,255,.035);
}

.jp-table tbody tr:last-child td {
    border-bottom: none;
}

.jp-id {
    color: #fff !important;
    font-weight: 700;
    white-space: nowrap;
}

.jp-device {
    min-width: 160px;
}

.jp-device-code {
    display: block;
    color: #f0a1a7;
    font-weight: 700;
}

.jp-device-model {
    display: block;
    margin-top: 3px;
    color: #aeb8c8;
    font-size: 11px;
}

.jp-activity {
    min-width: 220px;
    max-width: 330px;
    color: #d5dce7 !important;
}

.jp-date {
    color: #aeb8c8 !important;
    white-space: nowrap;
}

.jp-frequency {
    color: #cbd5e1 !important;
    white-space: nowrap;
}

.jp-note {
    min-width: 140px;
    max-width: 200px;
    color: #aeb8c8 !important;
}

/* BADGE STATUS */

.jp-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.jp-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.jp-status.terjadwal {
    color: #60a5fa;
    background: rgba(59,130,246,.13);
}

.jp-status.ditunda {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.jp-status.selesai {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.jp-status.lainnya {
    color: #c4b5fd;
    background: rgba(139,92,246,.13);
}

/* EMPTY STATE */

.jp-empty {
    padding: 55px 20px;
    text-align: center;
}

.jp-empty-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    color: #f87171;
    background: rgba(239,51,64,.12);
    border-radius: 15px;
    font-size: 25px;
}

.jp-empty h3 {
    margin: 0 0 8px;
    color: #fff;
    font-size: 16px;
}

.jp-empty p {
    margin: 0;
    color: var(--jp-muted);
    font-size: 13px;
}

/* PAGINATION */

.jp-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 22px;
    color: var(--jp-muted);
    font-size: 12px;
}

.jp-pagination nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.jp-pagination nav svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
}

.jp-pagination nav a,
.jp-pagination nav span {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 34px;
    min-height: 34px;
    padding: 7px 10px;
    color: #cbd5e1;
    background: #202634;
    border: 1px solid var(--jp-border);
    border-radius: 7px;
    font-size: 12px;
    text-decoration: none;
}

.jp-pagination nav a:hover {
    color: #fff;
    background: var(--jp-red);
    border-color: var(--jp-red);
}

.jp-pagination nav span[aria-current="page"] {
    color: #fff;
    background: var(--jp-red);
    border-color: var(--jp-red);
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .jp-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .jadwal-page {
        padding: 8px 10px 25px;
    }

    .jp-header h1 {
        font-size: 22px;
    }

    .jp-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .jp-stat {
        min-height: 108px;
        padding: 15px;
    }

    .jp-stat-number {
        font-size: 25px;
    }

    .jp-table-card {
        padding: 13px;
    }

    .jp-table-heading {
        align-items: flex-start;
    }

    .jp-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 380px) {
    .jp-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="jadwal-page">

    {{-- HEADER --}}
    <div class="jp-header">
        <h1>Jadwal Pemeliharaan Saya</h1>
        <p>
            Pantau jadwal pemeriksaan dan pemeliharaan perangkat
            laboratorium yang menjadi tanggung jawab Anda.
        </p>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="jp-alert">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="jp-stats">

        <div class="jp-stat">
            <div class="jp-stat-top">
                <span class="jp-stat-label">Total Jadwal</span>
                <span class="jp-stat-icon">📋</span>
            </div>
            <div class="jp-stat-number">{{ $totalJadwal }}</div>
        </div>

        <div class="jp-stat terjadwal">
            <div class="jp-stat-top">
                <span class="jp-stat-label">Terjadwal</span>
                <span class="jp-stat-icon">◷</span>
            </div>
            <div class="jp-stat-number">{{ $jumlahTerjadwal }}</div>
        </div>

        <div class="jp-stat ditunda">
            <div class="jp-stat-top">
                <span class="jp-stat-label">Ditunda</span>
                <span class="jp-stat-icon">Ⅱ</span>
            </div>
            <div class="jp-stat-number">{{ $jumlahDitunda }}</div>
        </div>

        <div class="jp-stat selesai">
            <div class="jp-stat-top">
                <span class="jp-stat-label">Selesai</span>
                <span class="jp-stat-icon">✓</span>
            </div>
            <div class="jp-stat-number">{{ $jumlahSelesai }}</div>
        </div>

    </div>

    {{-- TABEL JADWAL --}}
    <div class="jp-table-card">

        <div class="jp-table-heading">
            <div>
                <h2>Daftar Jadwal Anda</h2>
                <p>
                    Informasi kegiatan pemeliharaan perangkat
                    yang ditugaskan kepada Anda.
                </p>
            </div>

            <span class="jp-total-label">
                {{ $totalJadwal }} Jadwal
            </span>
        </div>

        @if($jadwal->isEmpty())

            <div class="jp-empty">
                <div class="jp-empty-icon">📅</div>
                <h3>Belum Ada Jadwal Pemeliharaan</h3>
                <p>
                    Jadwal pemeliharaan akan muncul di sini
                    ketika Admin memberikan penugasan kepada Anda.
                </p>
            </div>

        @else

            <div class="jp-table-wrapper">

                <table class="jp-table">

                    <thead>
                        <tr>
                            <th>ID Jadwal</th>
                            <th>Perangkat</th>
                            <th>Jenis Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Frekuensi</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($jadwal as $item)

                            <tr>
                                <td class="jp-id">
                                    {{ $item->id_jadwal }}
                                </td>

                                <td class="jp-device">
                                    <span class="jp-device-code">
                                        {{ $item->kode_inventaris_simulasi }}
                                    </span>

                                    <span class="jp-device-model">
                                        {{ $item->jenis_model }}
                                    </span>
                                </td>

                                <td class="jp-activity">
                                    {{ $item->jenis_kegiatan }}
                                </td>

                                <td class="jp-date">
                                    {{ $item->tanggal_jadwal_simulasi }}
                                </td>

                                <td class="jp-frequency">
                                    {{ $item->frekuensi ?: '-' }}
                                </td>

                                <td>
                                    @if($item->status_jadwal === 'Terjadwal')
                                        <span class="jp-status terjadwal">
                                            Terjadwal
                                        </span>
                                    @elseif($item->status_jadwal === 'Ditunda')
                                        <span class="jp-status ditunda">
                                            Ditunda
                                        </span>
                                    @elseif($item->status_jadwal === 'Selesai')
                                        <span class="jp-status selesai">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="jp-status lainnya">
                                            {{ $item->status_jadwal }}
                                        </span>
                                    @endif
                                </td>

                                <td class="jp-note">
                                    {{ $item->catatan ?: '-' }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="jp-pagination">

                <span>
                    Menampilkan {{ $jadwal->firstItem() ?? 0 }}
                    – {{ $jadwal->lastItem() ?? 0 }}
                    dari {{ $jadwal->total() }} jadwal
                </span>

                <div>
                    {{ $jadwal->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

@endsection
