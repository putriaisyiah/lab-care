
@extends('layouts.app')

@section('title', 'Hasil Pemeliharaan | LAB CARE')

@section('content')

<style>
    .hp-page {
        color: #f1f5f9;
    }

    /* HEADER */
    .hp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .hp-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .hp-header p {
        color: #94a3b8;
        font-size: 14px;
        margin: 0;
    }

    .hp-profile {
        padding: 13px 18px;
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 650;
        white-space: nowrap;
    }

    /* HERO */
    .hp-hero {
        padding: 25px;
        border-radius: 17px;
        border: 1px solid #74313a;
        background:
            radial-gradient(circle at 90% 20%, rgba(255,65,75,.18), transparent 35%),
            linear-gradient(110deg, #401e28, #171b24 75%);
        margin-bottom: 25px;
    }

    .hp-hero h2 {
        font-size: 21px;
        margin: 0 0 9px;
    }

    .hp-hero p {
        color: #cbd5e1;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
        max-width: 750px;
    }

    .hp-tag {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: rgba(255,255,255,.09);
        color: #fda4af;
        font-size: 11px;
        margin-bottom: 13px;
    }

    /* STATISTIK */
    .maintenance-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin: 25px 0;
    }

    .maintenance-card {
        position: relative;
        overflow: hidden;
        background: #171b24;
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #303644;
        transition: .25s;
    }

    .maintenance-card:hover {
        transform: translateY(-4px);
        border-color: #a83b46;
    }

    .maintenance-card::after {
        content: "";
        position: absolute;
        width: 90px;
        height: 90px;
        border-radius: 50%;
        right: -30px;
        top: -35px;
        background: rgba(239,68,68,.07);
        pointer-events: none;
    }

    .hp-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .maintenance-card h3 {
        font-size: 13px;
        color: #aeb9ca;
        font-weight: 600;
        margin: 0;
    }

    .hp-stat-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        background: #30232b;
        border-radius: 11px;
        font-size: 19px;
    }

    .maintenance-card strong {
        display: block;
        font-size: 32px;
        color: #f8fafc;
        margin-top: 17px;
    }

    .hp-stat-note {
        display: block;
        color: #8290a5;
        font-size: 12px;
        margin-top: 5px;
    }

    .hp-green {
        color: #4ade80 !important;
    }

    .hp-blue {
        color: #60a5fa !important;
    }

    /* PANEL TABEL */
    .hp-table-panel {
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 17px;
        overflow: hidden;
        margin-top: 25px;
    }

    .hp-table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 21px 22px;
        border-bottom: 1px solid #303644;
    }

    .hp-table-heading h3 {
        font-size: 17px;
        margin: 0;
    }

    .hp-table-heading span {
        font-size: 12px;
        color: #94a3b8;
    }

    /* TABEL */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .maintenance-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        background: #171b24;
        margin: 0;
    }

    .maintenance-table th,
    .maintenance-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #303644;
        text-align: left;
        font-size: 13px;
        vertical-align: top;
        color: #dbe3ee;
    }

    .maintenance-table th {
        background: #202530;
        color: #aeb9ca;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .maintenance-table tbody tr {
        transition: background .2s;
    }

    .maintenance-table tbody tr:hover {
        background: #202530;
    }

    .hp-id {
        display: inline-block;
        color: #fb7185;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .hp-muted {
        color: #94a3b8;
        font-size: 12px;
        display: inline-block;
        margin-top: 5px;
    }

    /* STATUS */
    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        background: #303644;
        color: #cbd5e1;
    }

    .status-selesai {
        background: rgba(34,197,94,.13);
        color: #4ade80;
    }

    .status-terjadwal {
        background: rgba(59,130,246,.13);
        color: #60a5fa;
    }

    .status-ditunda {
        background: rgba(251,191,36,.13);
        color: #fbbf24;
    }

    /* DETAIL PEMERIKSAAN */
    .detail-box {
        background: #202530;
        padding: 13px;
        border: 1px solid #343c4b;
        border-radius: 11px;
        margin-bottom: 9px;
    }

    .detail-box:last-child {
        margin-bottom: 0;
    }

    .detail-box strong {
        display: block;
        color: #f8fafc;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .detail-item {
        font-size: 12px;
        color: #cbd5e1;
        line-height: 1.6;
    }

    .detail-box p {
        color: #aeb9ca;
        font-size: 12px;
        line-height: 1.6;
        margin: 8px 0 0;
    }

    /* DATA KOSONG */
    .hp-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #94a3b8 !important;
    }

    .hp-empty-icon {
        display: block;
        font-size: 28px;
        margin-bottom: 9px;
    }

    /* PAGINATION CUSTOM */
    .hp-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px 22px;
        border-top: 1px solid #303644;
        background: #171b24;
    }

    .hp-page-info {
        color: #94a3b8;
        font-size: 13px;
    }

    .hp-page-info strong {
        color: #f1f5f9;
    }

    .hp-page-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .hp-page-links a,
    .hp-page-links span {
        min-width: 36px;
        min-height: 36px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #343c4b;
        border-radius: 8px;
        background: #202530;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 13px;
        line-height: 1;
        transition: .2s;
    }

    .hp-page-links a:hover {
        background: #401c20;
        border-color: #ed303b;
        color: #ff6972;
    }

    .hp-page-links .active {
        background: #ed303b;
        border-color: #ed303b;
        color: #fff;
        font-weight: 700;
    }

    .hp-page-links .disabled {
        opacity: .4;
        cursor: not-allowed;
    }



    /* EVALUASI KINERJA TEKNISI */
    .hp-evaluation {
        margin-top: 30px;
    }

    .hp-evaluation-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin: 18px 0 22px;
    }

    .hp-evaluation-card {
        background: #171b24;
        border: 1px solid #303644;
        border-radius: 14px;
        padding: 19px;
    }

    .hp-evaluation-card span {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .hp-evaluation-card strong {
        display: block;
        color: #f8fafc;
        font-size: 25px;
        font-weight: 800;
    }

    .hp-evaluation-card small {
        display: block;
        color: #8290a5;
        font-size: 11px;
        margin-top: 7px;
    }

    .hp-evaluation-table {
        min-width: 1120px;
        width: 100%;
        border-collapse: collapse;
        background: #171b24;
    }

    .hp-evaluation-table th,
    .hp-evaluation-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #303644;
        text-align: left;
        font-size: 12px;
        color: #dbe3ee;
        vertical-align: middle;
    }

    .hp-evaluation-table th {
        background: #202530;
        color: #aeb9ca;
        white-space: nowrap;
    }

    .hp-progress-track {
        width: 100px;
        height: 7px;
        background: #303644;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 6px;
    }

    .hp-progress-fill {
        height: 100%;
        background: #4ade80;
        border-radius: 20px;
    }

    .hp-evaluation-empty {
        text-align: center !important;
        padding: 30px !important;
        color: #94a3b8 !important;
    }


    /* RESPONSIVE */
    @media(max-width: 850px) {
        .maintenance-stats,
        .hp-evaluation-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hp-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 560px) {
        .hp-hero {
            padding: 19px;
        }

        .maintenance-stats,
        .hp-evaluation-grid {
            grid-template-columns: 1fr;
        }

        .maintenance-card {
            padding: 18px;
        }

        .hp-table-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .hp-pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>


<div class="hp-page">

    {{-- HEADER --}}
    <div class="hp-header">

        <div>
            <h1>Hasil Pemeliharaan</h1>

            <p>
                Rekap hasil pemeriksaan dan pemeliharaan perangkat laboratorium.
            </p>
        </div>

        <div class="hp-profile">
            👨‍💼 Kepala Laboratorium
        </div>

    </div>


    {{-- HERO --}}
    <div class="hp-hero">

        <span class="hp-tag">
            ● MONITORING PEMELIHARAAN
        </span>

        <h2>Rekap dan Evaluasi Kondisi Perangkat</h2>

        <p>
            Pantau pelaksanaan pemeliharaan, periksa hasil pemeriksaan,
            dan tinjau catatan kegiatan perangkat laboratorium
            melalui satu halaman.
        </p>

    </div>


    {{-- STATISTIK --}}
    <div class="maintenance-stats">

        <div class="maintenance-card">

            <div class="hp-stat-top">
                <h3>Total Jadwal Pemeliharaan</h3>
                <div class="hp-stat-icon">📅</div>
            </div>

            <strong>{{ $totalJadwal }}</strong>

            <span class="hp-stat-note">
                Seluruh jadwal terdaftar
            </span>

        </div>


        <div class="maintenance-card">

            <div class="hp-stat-top">
                <h3>Pemeliharaan Selesai</h3>
                <div class="hp-stat-icon">✅</div>
            </div>

            <strong class="hp-green">
                {{ $jadwalSelesai }}
            </strong>

            <span class="hp-stat-note">
                Kegiatan telah diselesaikan
            </span>

        </div>


        <div class="maintenance-card">

            <div class="hp-stat-top">
                <h3>Masih Terjadwal</h3>
                <div class="hp-stat-icon">⏳</div>
            </div>

            <strong class="hp-blue">
                {{ $jadwalTerjadwal }}
            </strong>

            <span class="hp-stat-note">
                Menunggu pelaksanaan
            </span>

        </div>

    </div>




    {{-- EVALUASI KINERJA TEKNISI --}}
    <div class="hp-evaluation">

        <div class="hp-table-panel">
            <div class="hp-table-heading">
                <div>
                    <h3>📊 Evaluasi Kinerja Teknisi</h3>
                    <span>Rekap pekerjaan perbaikan berdasarkan data penugasan teknisi.</span>
                </div>
                <span>{{ $totalTeknisi }} teknisi terdaftar</span>
            </div>

            <div style="padding:20px 22px 5px;">
                <div class="hp-evaluation-grid">
                    <div class="hp-evaluation-card">
                        <span>Total Pekerjaan</span>
                        <strong>{{ number_format($totalPekerjaanTeknisi) }}</strong>
                        <small>Seluruh tugas yang ditugaskan</small>
                    </div>
                    <div class="hp-evaluation-card">
                        <span>Pekerjaan Selesai</span>
                        <strong class="hp-green">{{ number_format($totalPekerjaanSelesai) }}</strong>
                        <small>Tugas dengan status selesai</small>
                    </div>
                    <div class="hp-evaluation-card">
                        <span>Selesai Tepat Waktu</span>
                        <strong class="hp-green">{{ number_format($totalSelesaiTepatWaktu) }}</strong>
                        <small>Selesai pada atau sebelum target</small>
                    </div>
                    <div class="hp-evaluation-card">
                        <span>Ketepatan Waktu</span>
                        @if (($totalSelesaiTepatWaktu + $totalSelesaiTerlambat) > 0)
                            <strong class="hp-blue">{{ $persentaseKetepatanWaktu }}%</strong>
                            <small>
                                {{ $totalSelesaiTepatWaktu + $totalSelesaiTerlambat }} pekerjaan selesai yang memiliki target
                                ({{ $totalSelesaiTerlambat }} terlambat)
                            </small>
                        @else
                            <strong class="hp-blue" style="font-size:20px;">Belum ada data</strong>
                            <small>Belum ada pekerjaan selesai yang memiliki tanggal target.</small>
                        @endif
                    </div>
                </div>

                <div class="hp-evaluation-card" style="margin-bottom:18px;">
                    <span>Total Biaya Perbaikan Seluruh Teknisi</span>
                    <strong class="hp-blue">Rp {{ number_format((float) $totalBiayaTeknisi, 0, ',', '.') }}</strong>
                    <small>Akumulasi biaya yang tercatat pada tindakan perbaikan</small>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="hp-evaluation-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Teknisi</th>
                            <th>Total Tugas</th>
                            <th>Selesai</th>
                            <th>Dikerjakan</th>
                            <th>Belum Dikerjakan</th>
                            <th>Rata-rata Penyelesaian</th>
                            <th>Tepat Waktu</th>
                            <th>Terlambat</th>
                            <th>Ketepatan Waktu</th>
                            <th>Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kinerjaTeknisi as $index => $teknisi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $teknisi->nama_pengguna }}</strong>
                                    <br>
                                    <span class="hp-muted">{{ $teknisi->id_pengguna }}</span>
                                </td>
                                <td>{{ $teknisi->total_pekerjaan }}</td>
                                <td class="hp-green">{{ $teknisi->pekerjaan_selesai }}</td>
                                <td>{{ $teknisi->pekerjaan_berjalan }}</td>
                                <td>{{ $teknisi->pekerjaan_belum }}</td>
                                <td>{{ number_format((float) $teknisi->rata_rata_hari, 1, ',', '.') }} hari</td>
                                <td class="hp-green">{{ $teknisi->selesai_tepat_waktu }}</td>
                                <td>{{ $teknisi->selesai_terlambat }}</td>
                                <td>
                                    @if (($teknisi->selesai_tepat_waktu + $teknisi->selesai_terlambat) > 0)
                                        <strong>{{ $teknisi->persentase_tepat_waktu }}%</strong>
                                        <div class="hp-progress-track">
                                            <div class="hp-progress-fill" style="width: {{ min(100, max(0, $teknisi->persentase_tepat_waktu)) }}%;"></div>
                                        </div>
                                    @else
                                        <strong style="color:#94a3b8;">Belum ada data</strong>
                                        <small style="display:block;color:#8290a5;margin-top:5px;">
                                            Belum ada pekerjaan selesai dengan target.
                                        </small>
                                    @endif
                                </td>
                                <td>Rp {{ number_format((float) $teknisi->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="hp-evaluation-empty">
                                    Belum ada data teknisi untuk dievaluasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- TABEL HASIL --}}
    <div class="hp-table-panel">

        <div class="hp-table-heading">

            <h3>📋 Daftar Hasil Pemeliharaan</h3>

            <span>
                Data kegiatan dan pemeriksaan perangkat
            </span>

        </div>


        <div class="table-wrapper">

            <table class="maintenance-table">

                <thead>
                    <tr>
                        <th>Jadwal</th>
                        <th>Perangkat</th>
                        <th>Kegiatan</th>
                        <th>Penanggung Jawab</th>
                        <th>Status</th>
                        <th>Hasil Pemeriksaan</th>
                        <th>Detail</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($jadwal as $item)

                        @php
                            $statusJadwal = strtolower(
                                trim($item->status_jadwal ?? '')
                            );

                            $statusClass = match($statusJadwal) {
                                'selesai' => 'status-selesai',
                                'terjadwal' => 'status-terjadwal',
                                'ditunda' => 'status-ditunda',
                                default => '',
                            };
                        @endphp


                        <tr>

                            {{-- JADWAL --}}
                            <td>

                                <span class="hp-id">
                                    {{ $item->id_jadwal }}
                                </span>

                                <br>

                                {{ $item->tanggal_jadwal_simulasi }}

                            </td>


                            {{-- PERANGKAT --}}
                            <td>

                                <strong>
                                    {{ $item->kode_inventaris_simulasi }}
                                </strong>

                                <br>

                                <span class="hp-muted">
                                    {{ $item->jenis_model }}
                                </span>

                            </td>


                            {{-- KEGIATAN --}}
                            <td>

                                {{ $item->jenis_kegiatan }}

                                <br>

                                <span class="hp-muted">
                                    {{ $item->frekuensi }}
                                </span>

                            </td>


                            {{-- PENANGGUNG JAWAB --}}
                            <td>
                                {{ $item->nama_pengguna ?? 'Belum ditentukan' }}
                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="status {{ $statusClass }}">
                                    {{ $item->status_jadwal }}
                                </span>

                            </td>


                            {{-- HASIL PEMERIKSAAN --}}
                            <td>

                                @forelse($detail->get($item->id_jadwal, collect()) as $hasil)

                                    <div class="detail-box">

                                        <strong>
                                            {{ $hasil->area_pemeriksaan }}
                                        </strong>

                                        <div class="detail-item">
                                            {{ $hasil->item_pemeriksaan }}
                                        </div>

                                        <br>

                                        <span class="status">
                                            {{ $hasil->hasil_pemeriksaan }}
                                        </span>

                                        @if($hasil->catatan)

                                            <p>
                                                📝 {{ $hasil->catatan }}
                                            </p>

                                        @endif

                                    </div>

                                @empty

                                    <span class="hp-muted">
                                        Belum ada detail pemeriksaan.
                                    </span>

                                @endforelse

                            </td>

                            <td>
                                <a href="{{ route('kepala.jadwal.show', $item->id_jadwal) }}"
                                   style="display:inline-block;padding:8px 11px;background:#e93443;color:#fff;text-decoration:none;border-radius:8px;font-size:11px;font-weight:700;">
                                    Detail Jadwal →
                                </a>
                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="7" class="hp-empty">

                                <span class="hp-empty-icon">📭</span>

                                <strong>
                                    Belum ada data pemeliharaan
                                </strong>

                                <p style="margin-top:7px;">
                                    Data akan muncul setelah jadwal pemeliharaan tersedia.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION CUSTOM --}}
        <div class="hp-pagination">

            <div class="hp-page-info">

                Menampilkan

                <strong>
                    {{ $jadwal->firstItem() ?? 0 }}
                </strong>

                sampai

                <strong>
                    {{ $jadwal->lastItem() ?? 0 }}
                </strong>

                dari

                <strong>
                    {{ $jadwal->total() }}
                </strong>

                data pemeliharaan

            </div>


            @if($jadwal->hasPages())

                <div class="hp-page-links">

                    {{-- SEBELUMNYA --}}
                    @if($jadwal->onFirstPage())

                        <span class="disabled">
                            ‹ Sebelumnya
                        </span>

                    @else

                        <a href="{{ $jadwal->previousPageUrl() }}">
                            ‹ Sebelumnya
                        </a>

                    @endif


                    {{-- NOMOR HALAMAN --}}
                    @foreach($jadwal->getUrlRange(1, $jadwal->lastPage()) as $page => $url)

                        @if($page == $jadwal->currentPage())

                            <span class="active">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    {{-- SELANJUTNYA --}}
                    @if($jadwal->hasMorePages())

                        <a href="{{ $jadwal->nextPageUrl() }}">
                            Selanjutnya ›
                        </a>

                    @else

                        <span class="disabled">
                            Selanjutnya ›
                        </span>

                    @endif

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
