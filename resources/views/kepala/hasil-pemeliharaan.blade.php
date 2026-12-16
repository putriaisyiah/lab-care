
@extends('layouts.app')

@section('title', 'Hasil Pemeliharaan | LAB CARE')

@section('content')

<div class="header">
    <div>
        <h1>Hasil Pemeliharaan</h1>
        <p class="subtitle">
            Rekap hasil pemeriksaan dan pemeliharaan perangkat laboratorium.
        </p>
    </div>
    <div class="admin">Kepala Laboratorium</div>
</div>

<style>
    .maintenance-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin: 25px 0;
    }

    .maintenance-card {
        background: #fff;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid #eee;
    }

    .maintenance-card h3 {
        font-size: 14px;
        color: #777;
        margin-bottom: 10px;
    }

    .maintenance-card strong {
        font-size: 28px;
        color: #252525;
    }

    .maintenance-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 15px;
    }

    .maintenance-table th,
    .maintenance-table td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
        font-size: 13px;
        vertical-align: top;
    }

    .maintenance-table th {
        background: #f7f7f7;
    }

    .detail-box {
        background: #fafafa;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eee;
        font-size: 12px;
    }

    @media(max-width: 800px) {
        .maintenance-stats {
            grid-template-columns: 1fr;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    }
</style>

<div class="maintenance-stats">
    <div class="maintenance-card">
        <h3>Total Jadwal Pemeliharaan</h3>
        <strong>{{ $totalJadwal }}</strong>
    </div>

    <div class="maintenance-card">
        <h3>Pemeliharaan Selesai</h3>
        <strong>{{ $jadwalSelesai }}</strong>
    </div>

    <div class="maintenance-card">
        <h3>Masih Terjadwal</h3>
        <strong>{{ $jadwalTerjadwal }}</strong>
    </div>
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
            </tr>
        </thead>

        <tbody>
            @forelse($jadwal as $item)
                <tr>
                    <td>
                        <strong>{{ $item->id_jadwal }}</strong><br>
                        {{ $item->tanggal_jadwal_simulasi }}
                    </td>

                    <td>
                        {{ $item->kode_inventaris_simulasi }}<br>
                        {{ $item->jenis_model }}
                    </td>

                    <td>
                        {{ $item->jenis_kegiatan }}<br>
                        <small>{{ $item->frekuensi }}</small>
                    </td>

                    <td>{{ $item->nama_pengguna }}</td>

                    <td>
                        <span class="status">
                            {{ $item->status_jadwal }}
                        </span>
                    </td>

                    <td>
                        @forelse($detail->get($item->id_jadwal, collect()) as $hasil)
                            <div class="detail-box">
                                <strong>{{ $hasil->area_pemeriksaan }}</strong><br>
                                {{ $hasil->item_pemeriksaan }}<br>
                                <span class="status">
                                    {{ $hasil->hasil_pemeriksaan }}
                                </span>

                                @if($hasil->catatan)
                                    <p>{{ $hasil->catatan }}</p>
                                @endif
                            </div>
                        @empty
                            Belum ada detail pemeriksaan.
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Belum ada data pemeliharaan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $jadwal->links() }}
</div>

@endsection
