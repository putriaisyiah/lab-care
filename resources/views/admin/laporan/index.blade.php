
@extends('layouts.app')

@section('title', 'Laporan Admin | LAB CARE')

@section('content')

<style>
    /* =========================
       HEADER
    ========================= */
    .report-header {
        margin-bottom: 28px;
    }

    .report-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #f1f5f9;
    }

    .report-header p {
        color: #94a3b8;
        font-size: 14px;
    }

    /* =========================
       STATISTIK
    ========================= */
    .report-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #151920;
        border: 1px solid #292d37;
        border-radius: 13px;
        padding: 22px;
        min-width: 0;
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        border-color: #444b59;
    }

    .stat-card p {
        color: #94a3b8;
        margin-bottom: 14px;
        font-size: 14px;
    }

    .stat-card h2 {
        font-size: 30px;
        font-weight: 700;
        color: #f8fafc;
    }

    .stat-card.total {
        border-left: 4px solid #ed303b;
    }

    .stat-card.waiting {
        border-left: 4px solid #e5a33b;
    }

    .stat-card.process {
        border-left: 4px solid #3b9ddd;
    }

    .stat-card.done {
        border-left: 4px solid #36b879;
    }

    /* =========================
       FILTER
    ========================= */
    .filter-card {
        margin-bottom: 25px;
    }

    .filter-card h3,
    .report-table-card h3 {
        color: #f1f5f9;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto auto;
        gap: 14px;
        align-items: end;
    }

    .filter-form label {
        display: block;
        color: #cbd5e1;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .filter-form input,
    .filter-form select {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        background: #10141c;
        border: 1px solid #343b49;
        border-radius: 8px;
        color: #e2e8f0;
        outline: none;
        font-size: 13px;
        margin: 0;
        color-scheme: dark;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #ed303b;
    }

    .filter-form button {
        height: 43px;
        padding: 0 20px;
        border: none;
        border-radius: 8px;
        background: #ed303b;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .filter-form button:hover {
        background: #c92530;
    }

    .btn-reset {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 43px;
        padding: 0 18px;
        background: #343946;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        transition: 0.2s;
    }

    .btn-reset:hover {
        background: #454c5c;
        color: white;
    }

    /* =========================
       TABEL LAPORAN
    ========================= */
    .report-table-card {
        background: #151920;
        border: 1px solid #292d37;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 25px;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .table-heading h3 {
        margin-bottom: 7px;
    }

    .table-heading p {
        color: #94a3b8;
        font-size: 13px;
    }

    .btn-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        background: #ed303b;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-print:hover {
        background: #c92530;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 8px;
    }

    .report-table-card table {
        width: 100%;
        min-width: 1450px;
        border-collapse: collapse;
    }

    .report-table-card table thead {
        background: #202530;
    }

    .report-table-card table th {
        color: #cbd5e1;
        font-size: 12px;
        font-weight: 600;
        padding: 15px 13px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #343b49;
    }

    .report-table-card table td {
        color: #e2e8f0;
        font-size: 13px;
        padding: 15px 13px;
        border-bottom: 1px solid #292d37;
        white-space: nowrap;
    }

    .report-table-card table tbody tr {
        transition: background 0.2s;
    }

    .report-table-card table tbody tr:hover {
        background: #202530;
    }

    .report-table-card table tbody tr:last-child td {
        border-bottom: none;
    }

    .empty-data {
        text-align: center !important;
        padding: 40px !important;
        color: #94a3b8 !important;
    }

    /* =========================
       STATUS
    ========================= */
    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #493719;
        color: #f5c76c;
    }

    .status-diproses {
        background: #193b52;
        color: #78c8f5;
    }

    .status-dalam-perbaikan {
        background: #39305a;
        color: #c4b5fd;
    }

    .status-selesai {
        background: #17432e;
        color: #78dfa7;
    }

    /* =========================
       PAGINATION CUSTOM
       Menghindari SVG panah raksasa
    ========================= */
    .custom-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #292d37;
    }

    .pagination-info {
        color: #94a3b8;
        font-size: 13px;
    }

    .pagination-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 8px 14px;
        background: #252a35;
        color: #e5e7eb;
        border: 1px solid #3a4050;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        transition: 0.2s;
    }

    .page-btn:hover {
        background: #ed303b;
        border-color: #ed303b;
        color: white;
    }

    .page-btn.disabled {
        opacity: 0.4;
        pointer-events: none;
    }

    .page-number {
        color: #cbd5e1;
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 1100px) {
        .report-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-header h1 {
            font-size: 23px;
        }

        .report-stats {
            grid-template-columns: 1fr;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .report-table-card {
            padding: 15px;
        }

        .custom-pagination {
            flex-direction: column;
            align-items: flex-start;
        }

        .pagination-buttons {
            flex-wrap: wrap;
        }
    }

    /* =========================
       CETAK LAPORAN
    ========================= */
    @media print {
        .sidebar,
        .filter-card,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            padding: 10px !important;
        }

        body {
            background: white !important;
            color: black !important;
        }

        .report-header h1,
        .report-header p,
        .report-table-card h3,
        .report-table-card p,
        .report-table-card table th,
        .report-table-card table td,
        .stat-card h2,
        .stat-card p {
            color: black !important;
        }

        .report-table-card,
        .stat-card {
            background: white !important;
            border: 1px solid #ccc !important;
            box-shadow: none !important;
        }

        .report-table-card table th,
        .report-table-card table td {
            border: 1px solid #ccc !important;
        }
    }
</style>

{{-- HEADER --}}
<div class="report-header">
    <h1>Laporan Admin</h1>
    <p>Rekapitulasi laporan kerusakan perangkat laboratorium komputer.</p>
</div>

{{-- KARTU STATISTIK --}}
<div class="report-stats">

    <div class="stat-card total">
        <p>Total Laporan</p>
        <h2>{{ $totalLaporan }}</h2>
    </div>

    <div class="stat-card waiting">
        <p>Menunggu</p>
        <h2>{{ $rekapStatus->firstWhere('status_laporan', 'Menunggu')->jumlah ?? 0 }}</h2>
    </div>

    <div class="stat-card process">
        <p>Diproses</p>
        <h2>{{ ($rekapStatus->firstWhere('status_laporan', 'Diproses')->jumlah ?? 0) + ($rekapStatus->firstWhere('status_laporan', 'Dalam Proses')->jumlah ?? 0) }}</h2>
    </div>

    <div class="stat-card done">
        <p>Selesai</p>
        <h2>{{ $rekapStatus->firstWhere('status_laporan', 'Selesai')->jumlah ?? 0 }}</h2>
    </div>

</div>

{{-- FILTER LAPORAN --}}
<div class="content-card filter-card">

    <h3>Filter Laporan</h3>

    <form action="{{ route('admin.laporan') }}"
          method="GET"
          class="filter-form">

        <div>
            <label>Tanggal Mulai</label>
            <input type="date"
                   name="tanggal_mulai"
                   value="{{ request('tanggal_mulai') }}">
        </div>

        <div>
            <label>Tanggal Akhir</label>
            <input type="date"
                   name="tanggal_akhir"
                   value="{{ request('tanggal_akhir') }}">
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>

                <option value="Menunggu"
                    {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="Diproses"
                    {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="Dalam Proses"
                    {{ request('status') == 'Dalam Proses' ? 'selected' : '' }}>
                    Dalam Proses
                </option>

                <option value="Dalam Perbaikan"
                    {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>
                    Dalam Perbaikan
                </option>

                <option value="Selesai"
                    {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>
        </div>

        <button type="submit">
            Terapkan
        </button>

        <a href="{{ route('admin.laporan') }}" class="btn-reset">
            Reset
        </a>

    </form>

</div>

@if (session('success'))
    <div style="padding:13px 16px;margin-bottom:18px;background:#17432e;color:#78dfa7;border-radius:8px;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="padding:13px 16px;margin-bottom:18px;background:#493719;color:#f5c76c;border-radius:8px;">
        <ul style="margin:0;padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- TABEL LAPORAN --}}
<div class="report-table-card">

    <div class="table-heading">

        <div>
            <h3>Rekapitulasi Laporan Kerusakan</h3>

            <p>
                Daftar laporan berdasarkan data database LAB CARE.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="btn-print no-print">
            Cetak Laporan
        </button>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Laporan</th>
                    <th>Perangkat</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Teknisi</th>
                    <th>Target Penyelesaian</th>
                    <th>Penugasan</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($laporan as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration + ($laporan->currentPage() - 1) * $laporan->perPage() }}
                        </td>

                        <td>{{ $item->id_laporan }}</td>

                        <td>{{ $item->kode_inventaris_simulasi }}</td>

                        <td>{{ $item->nama_pengguna }}</td>

                        <td>{{ $item->nama_kategori }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_laporan_simulasi)->format('d/m/Y') }}
                        </td>

                        <td>{{ $item->prioritas }}</td>

                        <td>
                            <span class="status status-{{ strtolower(str_replace(' ', '-', $item->status_laporan)) }}">
                                {{ $item->status_laporan }}
                            </span>
                        </td>

                        <td>
                            {{ $item->nama_teknisi ?? 'Belum ditugaskan' }}
                        </td>

                        <td>
                            @if ($item->tanggal_target_selesai)
                                {{ \Carbon\Carbon::parse($item->tanggal_target_selesai)->format('d/m/Y') }}
                            @else
                                <span style="color:#94a3b8;">Belum ditentukan</span>
                            @endif
                        </td>

                        <td style="min-width:260px;white-space:normal;">
                            <form action="{{ route('admin.laporan.tugaskan', $item->id_laporan) }}"
                                  method="POST"
                                  style="display:grid;gap:8px;min-width:230px;">
                                @csrf
                                <select name="id_teknisi" required
                                        style="height:38px;padding:0 9px;background:#10141c;border:1px solid #343b49;border-radius:7px;color:#e2e8f0;">
                                    <option value="">Pilih Teknisi</option>
                                    @foreach ($teknisi as $orang)
                                        <option value="{{ $orang->id_pengguna }}"
                                            {{ (string) old('id_teknisi') === (string) $orang->id_pengguna ? 'selected' : ((string) $item->id_teknisi === (string) $orang->id_pengguna ? 'selected' : '') }}>
                                            {{ $orang->nama_pengguna }}
                                        </option>
                                    @endforeach
                                </select>

                                <input type="date"
                                       name="tanggal_target_selesai"
                                       value="{{ old('tanggal_target_selesai', $item->tanggal_target_selesai) }}"
                                       min="{{ $item->tanggal_laporan_simulasi }}"
                                       required
                                       style="height:38px;padding:0 9px;background:#10141c;border:1px solid #343b49;border-radius:7px;color:#e2e8f0;color-scheme:dark;">

                                <button type="submit"
                                        style="height:36px;padding:0 12px;background:#ed303b;color:white;border:0;border-radius:7px;font-weight:600;cursor:pointer;">
                                    {{ $item->id_tindakan ? 'Perbarui Penugasan' : 'Tugaskan Teknisi' }}
                                </button>
                            </form>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="11" class="empty-data">
                            Belum ada data laporan kerusakan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION CUSTOM --}}
    <div class="custom-pagination no-print">

        <div class="pagination-info">
            Menampilkan {{ $laporan->firstItem() ?? 0 }}
            sampai {{ $laporan->lastItem() ?? 0 }}
            dari {{ $laporan->total() }} laporan
        </div>

        <div class="pagination-buttons">

            @if ($laporan->onFirstPage())

                <span class="page-btn disabled">
                    ‹ Sebelumnya
                </span>

            @else

                <a href="{{ $laporan->previousPageUrl() }}"
                   class="page-btn">
                    ‹ Sebelumnya
                </a>

            @endif

            <span class="page-number">
                Halaman {{ $laporan->currentPage() }}
                dari {{ $laporan->lastPage() }}
            </span>

            @if ($laporan->hasMorePages())

                <a href="{{ $laporan->nextPageUrl() }}"
                   class="page-btn">
                    Selanjutnya ›
                </a>

            @else

                <span class="page-btn disabled">
                    Selanjutnya ›
                </span>

            @endif

        </div>

    </div>

</div>

@endsection
