@extends('layouts.app')
@section('title', 'Detail Jadwal Pemeliharaan | Kepala Lab')
@section('content')
<style>
.kd-page{color:#f1f5f9}.kd-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:22px}.kd-head h1{font-size:27px;margin:0 0 7px}.kd-muted{color:#94a3b8;font-size:12px}
.kd-panel{background:#171b24;border:1px solid #303644;border-radius:16px;padding:21px;margin-bottom:18px}.kd-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.kd-item label{display:block;color:#94a3b8;font-size:11px;margin-bottom:6px}.kd-item strong{font-size:13px}
.kd-table-wrap{overflow-x:auto}.kd-table{width:100%;min-width:700px;border-collapse:collapse}.kd-table th,.kd-table td{padding:13px;text-align:left;border-bottom:1px solid #303644;font-size:12px}.kd-table th{background:#202530;color:#aeb9ca}.kd-table a{color:#fb7185;text-decoration:none;font-weight:700}
.kd-badge{padding:5px 9px;border-radius:20px;background:#303644;font-size:10px}.kd-btn{display:inline-block;padding:9px 13px;border-radius:8px;background:#303644;color:white;text-decoration:none;font-size:12px}
@media(max-width:700px){.kd-grid{grid-template-columns:1fr 1fr}.kd-head{align-items:flex-start;flex-direction:column}}@media(max-width:450px){.kd-grid{grid-template-columns:1fr}}
</style>
<div class="kd-page">
    <div class="kd-head"><div><h1>Detail Jadwal Pemeliharaan</h1><p class="kd-muted">Informasi jadwal dan seluruh item pemeriksaan terkait.</p></div><a class="kd-btn" href="{{ route('kepala.jadwal') }}">← Kembali ke Jadwal</a></div>
    <div class="kd-panel">
        <h3 style="margin:0 0 20px">Informasi Jadwal: {{ $item->id_jadwal }}</h3>
        <div class="kd-grid">
            <div class="kd-item"><label>Tanggal Jadwal</label><strong>{{ \Carbon\Carbon::parse($item->tanggal_jadwal_simulasi)->format('d/m/Y') }}</strong></div>
            <div class="kd-item"><label>Jenis Kegiatan</label><strong>{{ $item->jenis_kegiatan }}</strong></div>
            <div class="kd-item"><label>Frekuensi</label><strong>{{ $item->frekuensi ?? '-' }}</strong></div>
            <div class="kd-item"><label>Perangkat</label><strong>{{ $item->kode_inventaris_simulasi }} — {{ $item->jenis_model }}</strong></div>
            <div class="kd-item"><label>Ruangan</label><strong>{{ $item->nama_ruangan ?? '-' }} {{ $item->lokasi ? '— '.$item->lokasi : '' }}</strong></div>
            <div class="kd-item"><label>Penanggung Jawab</label><strong>{{ $item->nama_pengguna }}</strong></div>
            <div class="kd-item"><label>Status Jadwal</label><strong><span class="kd-badge">{{ $item->status_jadwal }}</span></strong></div>
            <div class="kd-item"><label>Status Perangkat</label><strong>{{ $item->status_perangkat }}</strong></div>
        </div>
        @if($item->catatan)<p class="kd-muted" style="margin-top:18px">Catatan jadwal: {{ $item->catatan }}</p>@endif
    </div>
    <div class="kd-panel">
        <h3 style="margin:0 0 16px">Checklist Pemeriksaan ({{ $detail->count() }} item)</h3>
        <div class="kd-table-wrap"><table class="kd-table">
            <thead><tr><th>Area</th><th>Item Pemeriksaan</th><th>Hasil</th><th>Catatan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($detail as $row)
                <tr><td>{{ $row->area_pemeriksaan }}</td><td>{{ $row->item_pemeriksaan }}</td><td><span class="kd-badge">{{ $row->hasil_pemeriksaan }}</span></td><td>{{ $row->catatan ?? '-' }}</td><td><a href="{{ route('kepala.pemeriksaan.show', $row->id_detail) }}">Detail Pemeriksaan →</a></td></tr>
            @empty
                <tr><td colspan="5" style="color:#94a3b8;text-align:center;padding:25px">Belum ada item pemeriksaan untuk jadwal ini.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
