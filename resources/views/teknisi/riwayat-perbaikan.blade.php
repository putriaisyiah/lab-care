@extends('layouts.app')

@section('title', 'Riwayat Perbaikan | LAB CARE')

@section('content')

<style>
/* =========================================
   RIWAYAT PERBAIKAN - LAB CARE
========================================= */

.riwayat-page {
    --rp-bg: #0b0d12;
    --rp-card: #151922;
    --rp-card-soft: #1b202b;
    --rp-border: rgba(255,255,255,.08);
    --rp-text: #f1f5f9;
    --rp-muted: #929baa;
    --rp-red: #ef3340;
    color: var(--rp-text);
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 12px 18px 35px;
}

.riwayat-page * {
    box-sizing: border-box;
}

/* HEADER */

.rp-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 28px;
}

.rp-header h1 {
    margin: 0 0 8px;
    color: #fff;
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -.6px;
}

.rp-header p {
    margin: 0;
    color: var(--rp-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* STATISTIK */

.rp-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

.rp-stat-card {
    position: relative;
    overflow: hidden;
    min-height: 125px;
    padding: 22px;
    background: linear-gradient(145deg, #191e29, #131720);
    border: 1px solid var(--rp-border);
    border-radius: 14px;
    transition: transform .2s ease, border-color .2s ease;
}

.rp-stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(239,51,64,.35);
}

.rp-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.rp-stat-label {
    color: #aab2c0;
    font-size: 13px;
    font-weight: 500;
}

.rp-stat-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    font-size: 17px;
    background: rgba(255,255,255,.06);
}

.rp-stat-number {
    margin-top: 13px;
    color: #fff;
    font-size: 30px;
    font-weight: 750;
    line-height: 1;
}

.rp-stat-card.completed .rp-stat-icon {
    color: #22c55e;
    background: rgba(34,197,94,.12);
}

.rp-stat-card.running .rp-stat-icon {
    color: #f59e0b;
    background: rgba(245,158,11,.12);
}

/* TABEL */

.rp-table-card {
    padding: 22px;
    background: var(--rp-card);
    border: 1px solid var(--rp-border);
    border-radius: 14px;
}

.rp-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.rp-table-title {
    margin: 0;
    color: #fff;
    font-size: 17px;
    font-weight: 700;
}

.rp-table-subtitle {
    margin: 6px 0 0;
    color: var(--rp-muted);
    font-size: 12px;
}

.rp-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--rp-border);
    border-radius: 10px;
}

.rp-table {
    width: 100%;
    min-width: 1000px;
    border-collapse: collapse;
    text-align: left;
}

.rp-table thead {
    background: #202634;
}

.rp-table th {
    padding: 15px 14px;
    color: #b8c0ce;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .45px;
    white-space: nowrap;
    border-bottom: 1px solid var(--rp-border);
}

.rp-table td {
    padding: 15px 14px;
    color: #d7dce5;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255,255,255,.055);
}

.rp-table tbody tr {
    transition: background .2s ease;
}

.rp-table tbody tr:hover {
    background: rgba(255,255,255,.035);
}

.rp-table tbody tr:last-child td {
    border-bottom: none;
}

.rp-id {
    color: #fff !important;
    font-weight: 700;
    white-space: nowrap;
}

.rp-device {
    color: #e7a2a7 !important;
    font-weight: 600;
    white-space: nowrap;
}

.rp-date {
    color: #aeb7c6 !important;
    white-space: nowrap;
}

.rp-description {
    min-width: 160px;
    max-width: 260px;
    color: #cbd2dd !important;
}

.rp-empty-text {
    color: var(--rp-muted);
}

/* STATUS */

.rp-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 650;
    white-space: nowrap;
}

.rp-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.rp-status.selesai {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.rp-status.dikerjakan {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.rp-status.belum {
    color: #a5b4fc;
    background: rgba(99,102,241,.13);
}

/* TOMBOL DETAIL */

.rp-detail-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 75px;
    padding: 8px 13px;
    color: #fff !important;
    background: var(--rp-red);
    border: 1px solid var(--rp-red);
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all .2s ease;
}

.rp-detail-btn:hover {
    color: #fff !important;
    background: #d92331;
    border-color: #d92331;
    transform: translateY(-1px);
}

/* DATA KOSONG */

.rp-empty {
    padding: 55px 20px;
    text-align: center;
}

.rp-empty-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    color: #f87171;
    background: rgba(239,51,64,.12);
    border-radius: 16px;
    font-size: 25px;
}

.rp-empty h3 {
    margin: 0 0 8px;
    color: #fff;
    font-size: 16px;
}

.rp-empty p {
    margin: 0;
    color: var(--rp-muted);
    font-size: 13px;
}

/* PAGINATION */

.rp-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 22px;
    color: var(--rp-muted);
    font-size: 12px;
}

/* Memperbaiki SVG pagination Laravel yang membesar */
.rp-pagination nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.rp-pagination nav svg,
.rp-pagination svg {
    display: inline-block !important;
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    vertical-align: middle;
}

.rp-pagination nav a,
.rp-pagination nav span {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 34px;
    min-height: 34px;
    padding: 7px 10px;
    color: #cbd5e1;
    background: #202634;
    border: 1px solid var(--rp-border);
    border-radius: 7px;
    font-size: 12px;
    text-decoration: none;
}

.rp-pagination nav a:hover {
    color: #fff;
    background: var(--rp-red);
    border-color: var(--rp-red);
}

.rp-pagination nav span[aria-current="page"] {
    color: #fff;
    background: var(--rp-red);
    border-color: var(--rp-red);
}

.rp-pagination nav span[aria-disabled="true"] {
    color: #687386;
    opacity: .6;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .rp-stats {
        gap: 12px;
    }

    .rp-stat-card {
        padding: 17px;
    }

    .rp-table-card {
        padding: 16px;
    }
}

@media (max-width: 600px) {
    .riwayat-page {
        padding: 8px 10px 25px;
    }

    .rp-header h1 {
        font-size: 22px;
    }

    .rp-stats {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .rp-stat-card {
        min-height: 105px;
    }

    .rp-table-card {
        padding: 13px;
    }

    .rp-table-header {
        align-items: flex-start;
    }

    .rp-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<div class="riwayat-page">

    {{-- HEADER --}}
    <div class="rp-header">
        <div>
            <h1>Riwayat Perbaikan</h1>
            <p>
                Pantau seluruh aktivitas dan hasil pekerjaan perbaikan
                perangkat laboratorium yang telah kamu tangani.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="rp-stats">

        <div class="rp-stat-card">
            <div class="rp-stat-top">
                <span class="rp-stat-label">Total Pekerjaan</span>
                <span class="rp-stat-icon">📋</span>
            </div>
            <div class="rp-stat-number">{{ $totalPekerjaan }}</div>
        </div>

        <div class="rp-stat-card completed">
            <div class="rp-stat-top">
                <span class="rp-stat-label">Pekerjaan Selesai</span>
                <span class="rp-stat-icon">✓</span>
            </div>
            <div class="rp-stat-number">{{ $pekerjaanSelesai }}</div>
        </div>

        <div class="rp-stat-card running">
            <div class="rp-stat-top">
                <span class="rp-stat-label">Pekerjaan Berjalan</span>
                <span class="rp-stat-icon">◷</span>
            </div>
            <div class="rp-stat-number">{{ $pekerjaanBerjalan }}</div>
        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="rp-table-card">

        <div class="rp-table-header">
            <div>
                <h2 class="rp-table-title">Riwayat Pekerjaan Anda</h2>
                <p class="rp-table-subtitle">
                    Daftar tugas perbaikan yang ditugaskan kepada Anda.
                </p>
            </div>
        </div>

        @if($riwayat->isEmpty())

            <div class="rp-empty">
                <div class="rp-empty-icon">📂</div>
                <h3>Belum Ada Riwayat Pekerjaan</h3>
                <p>Riwayat tugas perbaikan akan muncul di sini setelah tersedia.</p>
            </div>

        @else

            <div class="rp-table-wrapper">

                <table class="rp-table">

                    <thead>
                        <tr>
                            <th>ID Tugas</th>
                            <th>ID Laporan</th>
                            <th>Perangkat</th>
                            <th>Tanggal</th>
                            <th>Tindakan</th>
                            <th>Hasil</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($riwayat as $item)

                            <tr>
                                <td class="rp-id">
                                    {{ $item->id_tindakan }}
                                </td>

                                <td>
                                    {{ $item->id_laporan }}
                                </td>

                                <td class="rp-device">
                                    {{ $item->kode_inventaris_simulasi }}
                                </td>

                                <td class="rp-date">
                                    {{ $item->tanggal_tindakan_simulasi }}
                                </td>

                                <td class="rp-description">
                                    {{ $item->tindakan_yang_dilakukan ?: '-' }}
                                </td>

                                <td class="rp-description">
                                    {{ $item->hasil_tindakan ?: '-' }}
                                </td>

                                <td>
                                    @if($item->status_tindakan === 'Selesai')
                                        <span class="rp-status selesai">
                                            Selesai
                                        </span>
                                    @elseif($item->status_tindakan === 'Dikerjakan')
                                        <span class="rp-status dikerjakan">
                                            Dikerjakan
                                        </span>
                                    @else
                                        <span class="rp-status belum">
                                            Belum Dikerjakan
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align: center;">
                                    <a
                                        href="{{ route('teknisi.tugas.show', $item->id_tindakan) }}"
                                        class="rp-detail-btn"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="rp-pagination">

                <span>
                    Menampilkan {{ $riwayat->firstItem() ?? 0 }}
                    – {{ $riwayat->lastItem() ?? 0 }}
                    dari {{ $riwayat->total() }} pekerjaan
                </span>

                <div>
                    {{ $riwayat->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

@endsection
