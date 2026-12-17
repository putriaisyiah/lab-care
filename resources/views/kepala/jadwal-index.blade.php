@extends('layouts.app')
@section('title', 'Jadwal Pemeliharaan | Kepala Lab')
@section('content')
<style>
.kp-page{color:#f1f5f9}.kp-head{margin-bottom:22px}.kp-head h1{font-size:27px;margin:0 0 7px}.kp-muted{color:#94a3b8;font-size:12px}
.kp-panel{background:#171b24;border:1px solid #303644;border-radius:16px;overflow:hidden}.kp-top{padding:20px;border-bottom:1px solid #303644;display:flex;justify-content:space-between;gap:12px}
.kp-wrap{overflow-x:auto}.kp-table{width:100%;min-width:900px;border-collapse:collapse}.kp-table th,.kp-table td{padding:14px;text-align:left;border-bottom:1px solid #303644;font-size:12px}.kp-table th{background:#202530;color:#aeb9ca}.kp-table a{color:#fb7185;text-decoration:none;font-weight:700}
.kp-badge{display:inline-block;padding:5px 9px;border-radius:20px;background:#303644;font-size:10px}.kp-badge.selesai{background:#123326;color:#4ade80}.kp-badge.terjadwal{background:#172b47;color:#60a5fa}.kp-badge.ditunda{background:#3b3015;color:#fbbf24}
.kp-pagination{padding:18px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.kp-pagination a,.kp-pagination span{color:#cbd5e1;padding:7px 10px;border-radius:7px;background:#252b37;text-decoration:none;font-size:12px}
</style>
<div class="kp-page">
    <div class="kp-head"><h1>Jadwal Pemeliharaan</h1><p class="kp-muted">Daftar jadwal pemeliharaan perangkat laboratorium yang dikelola Admin dan dilaksanakan Teknisi.</p></div>
    <div class="kp-panel">
        <div class="kp-top"><strong>📅 Seluruh Jadwal Pemeliharaan</strong><span class="kp-muted">{{ $jadwal->total() }} jadwal terdaftar</span></div>
        <div class="kp-wrap"><table class="kp-table">
            <thead><tr><th>ID Jadwal</th><th>Tanggal</th><th>Perangkat</th><th>Ruangan</th><th>Kegiatan</th><th>Teknisi</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($jadwal as $row)
                <tr>
                    <td><strong>{{ $row->id_jadwal }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal_jadwal_simulasi)->format('d/m/Y') }}</td>
                    <td>{{ $row->kode_inventaris_simulasi }}<br><span class="kp-muted">{{ $row->jenis_model }}</span></td>
                    <td>{{ $row->nama_ruangan ?? '-' }}<br><span class="kp-muted">{{ $row->lokasi ?? '' }}</span></td>
                    <td>{{ $row->jenis_kegiatan }}<br><span class="kp-muted">{{ $row->frekuensi ?? '-' }}</span></td>
                    <td>{{ $row->nama_pengguna }}</td>
                    <td><span class="kp-badge {{ strtolower($row->status_jadwal) }}">{{ $row->status_jadwal }}</span></td>
                    <td><a href="{{ route('kepala.jadwal.show', $row->id_jadwal) }}">Lihat Detail →</a></td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;padding:35px;color:#94a3b8">Belum ada jadwal pemeliharaan pada database.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="kp-pagination"><span>Menampilkan {{ $jadwal->firstItem() ?? 0 }}–{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} data</span><div>{{ $jadwal->links() }}</div></div>
    </div>
</div>
@endsection
