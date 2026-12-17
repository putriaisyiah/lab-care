
@extends('layouts.app')

@section('title', 'Daftar Tugas Perbaikan | LAB CARE')

@section('content')

@php
    $dataTugas = $tugas instanceof \Illuminate\Pagination\AbstractPaginator
        ? $tugas->getCollection()
        : $tugas;

    $totalTugas = $tugas instanceof \Illuminate\Pagination\AbstractPaginator
        ? $tugas->total()
        : $dataTugas->count();

    $jumlahSelesai = $dataTugas->where('status_tindakan', 'Selesai')->count();
    $jumlahDikerjakan = $dataTugas->where('status_tindakan', 'Dikerjakan')->count();
    $jumlahBelum = $dataTugas->where('status_tindakan', 'Belum Dikerjakan')->count();
@endphp

<style>
/* ==========================================
   DAFTAR TUGAS PERBAIKAN - LAB CARE
========================================== */

.tugas-page {
    --tugas-bg: #0b0e14;
    --tugas-card: #171c26;
    --tugas-border: rgba(255,255,255,.08);
    --tugas-text: #f1f5f9;
    --tugas-muted: #929cac;
    --tugas-red: #ef3340;

    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 10px 18px 35px;
    color: var(--tugas-text);
}

.tugas-page * {
    box-sizing: border-box;
}

/* HEADER */

.tugas-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 27px;
}

.tugas-header h1 {
    margin: 0 0 7px;
    color: #fff;
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -.5px;
}

.tugas-header p {
    margin: 0;
    color: var(--tugas-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* ALERT */

.tugas-alert {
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

.tugas-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 27px;
}

.tugas-stat {
    min-height: 125px;
    padding: 20px;
    background: linear-gradient(145deg, #1b2130, #151a24);
    border: 1px solid var(--tugas-border);
    border-radius: 13px;
    transition: .2s ease;
}

.tugas-stat:hover {
    transform: translateY(-3px);
    border-color: rgba(239,51,64,.3);
}

.tugas-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.tugas-stat-label {
    color: #aab4c3;
    font-size: 12px;
    font-weight: 600;
}

.tugas-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: rgba(255,255,255,.07);
    font-size: 17px;
}

.tugas-stat-number {
    margin-top: 13px;
    color: #fff;
    font-size: 29px;
    font-weight: 750;
    line-height: 1;
}

.tugas-stat.selesai .tugas-stat-icon {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.tugas-stat.dikerjakan .tugas-stat-icon {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-stat.belum .tugas-stat-icon {
    color: #a5b4fc;
    background: rgba(99,102,241,.13);
}

/* TABEL */

.tugas-table-card {
    padding: 22px;
    background: var(--tugas-card);
    border: 1px solid var(--tugas-border);
    border-radius: 13px;
}

.tugas-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 19px;
}

.tugas-table-heading h2 {
    margin: 0;
    color: #fff;
    font-size: 17px;
    font-weight: 700;
}

.tugas-table-heading p {
    margin: 5px 0 0;
    color: var(--tugas-muted);
    font-size: 12px;
}

.tugas-total-label {
    padding: 7px 11px;
    color: #fca5a5;
    background: rgba(239,51,64,.11);
    border: 1px solid rgba(239,51,64,.18);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--tugas-border);
    border-radius: 9px;
}

.tugas-table {
    width: 100%;
    min-width: 1080px;
    margin: 0;
    border-collapse: collapse;
    text-align: left;
}

.tugas-table thead {
    background: #202634;
}

.tugas-table th {
    padding: 14px 13px;
    color: #aeb9ca;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
    border-bottom: 1px solid var(--tugas-border);
}

.tugas-table td {
    padding: 14px 13px;
    color: #d8deea;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255,255,255,.055);
}

.tugas-table tbody tr {
    transition: background .2s ease;
}

.tugas-table tbody tr:hover {
    background: rgba(255,255,255,.035);
}

.tugas-table tbody tr:last-child td {
    border-bottom: none;
}

.tugas-id {
    color: #fff !important;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-perangkat {
    color: #f0a1a7 !important;
    font-weight: 650;
    white-space: nowrap;
}

.tugas-gejala {
    min-width: 190px;
    max-width: 300px;
    color: #cbd5e1 !important;
}

.tugas-tanggal {
    white-space: nowrap;
    color: #aeb8c8 !important;
}

/* PRIORITAS */

.tugas-prioritas {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-prioritas.tinggi {
    color: #fb8585;
    background: rgba(239,68,68,.13);
}

.tugas-prioritas.sedang {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-prioritas.rendah {
    color: #86efac;
    background: rgba(34,197,94,.11);
}

/* STATUS */

.tugas-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.tugas-status.selesai {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.tugas-status.dikerjakan {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-status.belum {
    color: #a5b4fc;
    background: rgba(99,102,241,.13);
}

/* TOMBOL DETAIL */

.tugas-detail-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 95px;
    padding: 8px 12px;
    color: #fff !important;
    background: var(--tugas-red);
    border: 1px solid var(--tugas-red);
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    transition: .2s ease;
}

.tugas-detail-btn:hover {
    color: #fff !important;
    background: #d92331;
    border-color: #d92331;
    transform: translateY(-1px);
}

/* DATA KOSONG */

.tugas-empty {
    padding: 55px 20px;
    text-align: center;
}

.tugas-empty-icon {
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

.tugas-empty h3 {
    margin: 0 0 8px;
    color: #fff;
    font-size: 16px;
}

.tugas-empty p {
    margin: 0;
    color: var(--tugas-muted);
    font-size: 13px;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .tugas-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .tugas-page {
        padding: 8px 10px 25px;
    }

    .tugas-header h1 {
        font-size: 22px;
    }

    .tugas-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .tugas-stat {
        min-height: 108px;
        padding: 15px;
    }

    .tugas-stat-number {
        font-size: 25px;
    }

    .tugas-table-card {
        padding: 13px;
    }

    .tugas-table-heading {
        align-items: flex-start;
    }
}

@media (max-width: 380px) {
    .tugas-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="tugas-page">

    {{-- HEADER --}}
    <div class="tugas-header">
        <div>
            <h1>Daftar Tugas Perbaikan</h1>
            <p>
                Kelola dan pantau tugas perbaikan perangkat laboratorium
                yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="tugas-alert">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="tugas-stats">

        <div class="tugas-stat">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Total Tugas</span>
                <span class="tugas-stat-icon">📋</span>
            </div>
            <div class="tugas-stat-number">{{ $totalTugas }}</div>
        </div>

        <div class="tugas-stat selesai">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Tugas Selesai</span>
                <span class="tugas-stat-icon">✓</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahSelesai }}</div>
        </div>

        <div class="tugas-stat dikerjakan">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Sedang Dikerjakan</span>
                <span class="tugas-stat-icon">◷</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahDikerjakan }}</div>
        </div>

        <div class="tugas-stat belum">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Belum Dikerjakan</span>
                <span class="tugas-stat-icon">○</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahBelum }}</div>
        </div>

    </div>

    {{-- DAFTAR TUGAS --}}
    <div class="tugas-table-card">

        <div class="tugas-table-heading">
            <div>
                <h2>Daftar Pekerjaan Anda</h2>
                <p>Informasi tugas perbaikan yang ditugaskan kepada Anda.</p>
            </div>

            <span class="tugas-total-label">
                {{ $totalTugas }} Tugas
            </span>
        </div>

        @if($tugas->isEmpty())

            <div class="tugas-empty">
                <div class="tugas-empty-icon">📂</div>
                <h3>Belum Ada Tugas Perbaikan</h3>
                <p>
                    Tugas perbaikan akan muncul di sini ketika Admin
                    memberikan penugasan kepada Anda.
                </p>
            </div>

        @else

            <div class="tugas-table-wrapper">

                <table class="tugas-table">

                    <thead>
                        <tr>
                            <th>ID Tugas</th>
                            <th>Perangkat</th>
                            <th>Gejala Kerusakan</th>
                            <th>Prioritas</th>
                            <th>Tanggal Tugas</th>
                            <th>Target Penyelesaian</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($tugas as $item)

                            <tr>
                                <td class="tugas-id">
                                    {{ $item->id_tindakan }}
                                </td>

                                <td class="tugas-perangkat">
                                    {{ $item->kode_inventaris_simulasi }}
                                </td>

                                <td class="tugas-gejala">
                                    {{ $item->gejala }}
                                </td>

                                <td>
                                    @if(strtolower($item->prioritas) === 'tinggi')
                                        <span class="tugas-prioritas tinggi">
                                            Tinggi
                                        </span>
                                    @elseif(strtolower($item->prioritas) === 'sedang')
                                        <span class="tugas-prioritas sedang">
                                            Sedang
                                        </span>
                                    @else
                                        <span class="tugas-prioritas rendah">
                                            {{ $item->prioritas ?: '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="tugas-tanggal">
                                    {{ $item->tanggal_tindakan_simulasi }}
                                </td>

                                <td class="tugas-tanggal">
                                    @if($item->tanggal_target_selesai)
                                        {{ \Carbon\Carbon::parse($item->tanggal_target_selesai)->format('d-m-Y') }}
                                    @else
                                        <span style="color:#929cac;">Belum ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_tindakan === 'Selesai')
                                        <span class="tugas-status selesai">
                                            Selesai
                                        </span>
                                    @elseif($item->status_tindakan === 'Dikerjakan')
                                        <span class="tugas-status dikerjakan">
                                            Dikerjakan
                                        </span>
                                    @else
                                        <span class="tugas-status belum">
                                            Belum Dikerjakan
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    <a
                                        href="{{ route('teknisi.tugas.show', $item->id_tindakan) }}"
                                        class="tugas-detail-btn"
                                    >
                                        Detail Tugas
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION JIKA CONTROLLER MENGGUNAKAN PAGINATE --}}
            @if($tugas instanceof \Illuminate\Pagination\AbstractPaginator)
                <div style="margin-top:20px;">
                    {{ $tugas->links() }}
                </div>
            @endif

        @endif

    </div>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Daftar Tugas Perbaikan | LAB CARE')

@section('content')

@php
    $dataTugas = $tugas instanceof \Illuminate\Pagination\AbstractPaginator
        ? $tugas->getCollection()
        : $tugas;

    $totalTugas = $tugas instanceof \Illuminate\Pagination\AbstractPaginator
        ? $tugas->total()
        : $dataTugas->count();

    $jumlahSelesai = $dataTugas->where('status_tindakan', 'Selesai')->count();
    $jumlahDikerjakan = $dataTugas->where('status_tindakan', 'Dikerjakan')->count();
    $jumlahBelum = $dataTugas->where('status_tindakan', 'Belum Dikerjakan')->count();
@endphp

<style>
/* ==========================================
   DAFTAR TUGAS PERBAIKAN - LAB CARE
========================================== */

.tugas-page {
    --tugas-bg: #0b0e14;
    --tugas-card: #171c26;
    --tugas-border: rgba(255,255,255,.08);
    --tugas-text: #f1f5f9;
    --tugas-muted: #929cac;
    --tugas-red: #ef3340;

    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 10px 18px 35px;
    color: var(--tugas-text);
}

.tugas-page * {
    box-sizing: border-box;
}

/* HEADER */

.tugas-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 27px;
}

.tugas-header h1 {
    margin: 0 0 7px;
    color: #fff;
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -.5px;
}

.tugas-header p {
    margin: 0;
    color: var(--tugas-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* ALERT */

.tugas-alert {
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

.tugas-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 27px;
}

.tugas-stat {
    min-height: 125px;
    padding: 20px;
    background: linear-gradient(145deg, #1b2130, #151a24);
    border: 1px solid var(--tugas-border);
    border-radius: 13px;
    transition: .2s ease;
}

.tugas-stat:hover {
    transform: translateY(-3px);
    border-color: rgba(239,51,64,.3);
}

.tugas-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.tugas-stat-label {
    color: #aab4c3;
    font-size: 12px;
    font-weight: 600;
}

.tugas-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: rgba(255,255,255,.07);
    font-size: 17px;
}

.tugas-stat-number {
    margin-top: 13px;
    color: #fff;
    font-size: 29px;
    font-weight: 750;
    line-height: 1;
}

.tugas-stat.selesai .tugas-stat-icon {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.tugas-stat.dikerjakan .tugas-stat-icon {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-stat.belum .tugas-stat-icon {
    color: #a5b4fc;
    background: rgba(99,102,241,.13);
}

/* TABEL */

.tugas-table-card {
    padding: 22px;
    background: var(--tugas-card);
    border: 1px solid var(--tugas-border);
    border-radius: 13px;
}

.tugas-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 19px;
}

.tugas-table-heading h2 {
    margin: 0;
    color: #fff;
    font-size: 17px;
    font-weight: 700;
}

.tugas-table-heading p {
    margin: 5px 0 0;
    color: var(--tugas-muted);
    font-size: 12px;
}

.tugas-total-label {
    padding: 7px 11px;
    color: #fca5a5;
    background: rgba(239,51,64,.11);
    border: 1px solid rgba(239,51,64,.18);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--tugas-border);
    border-radius: 9px;
}

.tugas-table {
    width: 100%;
    min-width: 1080px;
    margin: 0;
    border-collapse: collapse;
    text-align: left;
}

.tugas-table thead {
    background: #202634;
}

.tugas-table th {
    padding: 14px 13px;
    color: #aeb9ca;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
    border-bottom: 1px solid var(--tugas-border);
}

.tugas-table td {
    padding: 14px 13px;
    color: #d8deea;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255,255,255,.055);
}

.tugas-table tbody tr {
    transition: background .2s ease;
}

.tugas-table tbody tr:hover {
    background: rgba(255,255,255,.035);
}

.tugas-table tbody tr:last-child td {
    border-bottom: none;
}

.tugas-id {
    color: #fff !important;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-perangkat {
    color: #f0a1a7 !important;
    font-weight: 650;
    white-space: nowrap;
}

.tugas-gejala {
    min-width: 190px;
    max-width: 300px;
    color: #cbd5e1 !important;
}

.tugas-tanggal {
    white-space: nowrap;
    color: #aeb8c8 !important;
}

/* PRIORITAS */

.tugas-prioritas {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-prioritas.tinggi {
    color: #fb8585;
    background: rgba(239,68,68,.13);
}

.tugas-prioritas.sedang {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-prioritas.rendah {
    color: #86efac;
    background: rgba(34,197,94,.11);
}

/* STATUS */

.tugas-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.tugas-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.tugas-status.selesai {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

.tugas-status.dikerjakan {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
}

.tugas-status.belum {
    color: #a5b4fc;
    background: rgba(99,102,241,.13);
}

/* TOMBOL DETAIL */

.tugas-detail-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 95px;
    padding: 8px 12px;
    color: #fff !important;
    background: var(--tugas-red);
    border: 1px solid var(--tugas-red);
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    transition: .2s ease;
}

.tugas-detail-btn:hover {
    color: #fff !important;
    background: #d92331;
    border-color: #d92331;
    transform: translateY(-1px);
}

/* DATA KOSONG */

.tugas-empty {
    padding: 55px 20px;
    text-align: center;
}

.tugas-empty-icon {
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

.tugas-empty h3 {
    margin: 0 0 8px;
    color: #fff;
    font-size: 16px;
}

.tugas-empty p {
    margin: 0;
    color: var(--tugas-muted);
    font-size: 13px;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .tugas-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .tugas-page {
        padding: 8px 10px 25px;
    }

    .tugas-header h1 {
        font-size: 22px;
    }

    .tugas-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .tugas-stat {
        min-height: 108px;
        padding: 15px;
    }

    .tugas-stat-number {
        font-size: 25px;
    }

    .tugas-table-card {
        padding: 13px;
    }

    .tugas-table-heading {
        align-items: flex-start;
    }
}

@media (max-width: 380px) {
    .tugas-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="tugas-page">

    {{-- HEADER --}}
    <div class="tugas-header">
        <div>
            <h1>Daftar Tugas Perbaikan</h1>
            <p>
                Kelola dan pantau tugas perbaikan perangkat laboratorium
                yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="tugas-alert">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="tugas-stats">

        <div class="tugas-stat">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Total Tugas</span>
                <span class="tugas-stat-icon">📋</span>
            </div>
            <div class="tugas-stat-number">{{ $totalTugas }}</div>
        </div>

        <div class="tugas-stat selesai">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Tugas Selesai</span>
                <span class="tugas-stat-icon">✓</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahSelesai }}</div>
        </div>

        <div class="tugas-stat dikerjakan">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Sedang Dikerjakan</span>
                <span class="tugas-stat-icon">◷</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahDikerjakan }}</div>
        </div>

        <div class="tugas-stat belum">
            <div class="tugas-stat-top">
                <span class="tugas-stat-label">Belum Dikerjakan</span>
                <span class="tugas-stat-icon">○</span>
            </div>
            <div class="tugas-stat-number">{{ $jumlahBelum }}</div>
        </div>

    </div>

    {{-- DAFTAR TUGAS --}}
    <div class="tugas-table-card">

        <div class="tugas-table-heading">
            <div>
                <h2>Daftar Pekerjaan Anda</h2>
                <p>Informasi tugas perbaikan yang ditugaskan kepada Anda.</p>
            </div>

            <span class="tugas-total-label">
                {{ $totalTugas }} Tugas
            </span>
        </div>

        @if($tugas->isEmpty())

            <div class="tugas-empty">
                <div class="tugas-empty-icon">📂</div>
                <h3>Belum Ada Tugas Perbaikan</h3>
                <p>
                    Tugas perbaikan akan muncul di sini ketika Admin
                    memberikan penugasan kepada Anda.
                </p>
            </div>

        @else

            <div class="tugas-table-wrapper">

                <table class="tugas-table">

                    <thead>
                        <tr>
                            <th>ID Tugas</th>
                            <th>Perangkat</th>
                            <th>Gejala Kerusakan</th>
                            <th>Prioritas</th>
                            <th>Tanggal Tugas</th>
                            <th>Target Penyelesaian</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($tugas as $item)

                            <tr>
                                <td class="tugas-id">
                                    {{ $item->id_tindakan }}
                                </td>

                                <td class="tugas-perangkat">
                                    {{ $item->kode_inventaris_simulasi }}
                                </td>

                                <td class="tugas-gejala">
                                    {{ $item->gejala }}
                                </td>

                                <td>
                                    @if(strtolower($item->prioritas) === 'tinggi')
                                        <span class="tugas-prioritas tinggi">
                                            Tinggi
                                        </span>
                                    @elseif(strtolower($item->prioritas) === 'sedang')
                                        <span class="tugas-prioritas sedang">
                                            Sedang
                                        </span>
                                    @else
                                        <span class="tugas-prioritas rendah">
                                            {{ $item->prioritas ?: '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="tugas-tanggal">
                                    {{ $item->tanggal_tindakan_simulasi }}
                                </td>

                                <td class="tugas-tanggal">
                                    @if($item->tanggal_target_selesai)
                                        {{ \Carbon\Carbon::parse($item->tanggal_target_selesai)->format('d-m-Y') }}
                                    @else
                                        <span style="color:#929cac;">Belum ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_tindakan === 'Selesai')
                                        <span class="tugas-status selesai">
                                            Selesai
                                        </span>
                                    @elseif($item->status_tindakan === 'Dikerjakan')
                                        <span class="tugas-status dikerjakan">
                                            Dikerjakan
                                        </span>
                                    @else
                                        <span class="tugas-status belum">
                                            Belum Dikerjakan
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    <a
                                        href="{{ route('teknisi.tugas.show', $item->id_tindakan) }}"
                                        class="tugas-detail-btn"
                                    >
                                        Detail Tugas
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION JIKA CONTROLLER MENGGUNAKAN PAGINATE --}}
            @if($tugas instanceof \Illuminate\Pagination\AbstractPaginator)
                <div style="margin-top:20px;">
                    {{ $tugas->links() }}
                </div>
            @endif

        @endif

    </div>

</div>

@endsection
