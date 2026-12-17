@extends('layouts.app')
@section('title', 'Detail Pemeriksaan | Kepala Lab')
@section('content')
<style>
.dp-page{color:#f1f5f9}.dp-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:22px}.dp-head h1{font-size:27px;margin:0 0 7px}.dp-muted{color:#94a3b8;font-size:12px}
.dp-panel{background:#171b24;border:1px solid #303644;border-radius:16px;padding:22px;margin-bottom:18px}.dp-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.dp-item label{display:block;color:#94a3b8;font-size:11px;margin-bottom:6px}.dp-item strong{font-size:14px}.dp-result{padding:15px;border-radius:10px;background:#202530;border:1px solid #394253;font-size:15px;font-weight:700;display:inline-block}
.dp-btn{display:inline-block;padding:9px 13px;border-radius:8px;background:#303644;color:white;text-decoration:none;font-size:12px}
@media(max-width:600px){.dp-head{align-items:flex-start;flex-direction:column}.dp-grid{grid-template-columns:1fr}}
</style>
<div class="dp-page">
    <div class="dp-head"><div><h1>Detail Pemeriksaan</h1><p class="dp-muted">Rincian area, item, hasil, dan catatan pemeriksaan teknisi.</p></div><a class="dp-btn" href="{{ route('kepala.jadwal.show', $pemeriksaan->id_jadwal) }}">← Kembali ke Detail Jadwal</a></div>
    <div class="dp-panel">
        <h3 style="margin:0 0 20px">Informasi Pemeriksaan</h3>
        <div class="dp-grid">
            <div class="dp-item"><label>ID Detail</label><strong>{{ $pemeriksaan->id_detail }}</strong></div>
            <div class="dp-item"><label>ID Jadwal</label><strong>{{ $pemeriksaan->id_jadwal }}</strong></div>
            <div class="dp-item"><label>Area Pemeriksaan</label><strong>{{ $pemeriksaan->area_pemeriksaan }}</strong></div>
            <div class="dp-item"><label>Item Pemeriksaan</label><strong>{{ $pemeriksaan->item_pemeriksaan }}</strong></div>
            <div class="dp-item"><label>Perangkat</label><strong>{{ $pemeriksaan->kode_inventaris_simulasi }} — {{ $pemeriksaan->jenis_model }}</strong></div>
            <div class="dp-item"><label>Teknisi Penanggung Jawab</label><strong>{{ $pemeriksaan->nama_pengguna }}</strong></div>
            <div class="dp-item"><label>Tanggal Jadwal</label><strong>{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_jadwal_simulasi)->format('d/m/Y') }}</strong></div>
            <div class="dp-item"><label>Jenis Kegiatan</label><strong>{{ $pemeriksaan->jenis_kegiatan }}</strong></div>
        </div>
    </div>
    <div class="dp-panel">
        <h3 style="margin:0 0 15px">Hasil Pemeriksaan</h3>
        <div class="dp-result">{{ $pemeriksaan->hasil_pemeriksaan }}</div>
        <div style="margin-top:20px"><div class="dp-item"><label>Catatan Teknisi</label><strong>{{ $pemeriksaan->catatan ?: 'Tidak ada catatan pemeriksaan.' }}</strong></div></div>
        @if($pemeriksaan->catatan_jadwal)<div style="margin-top:18px"><div class="dp-item"><label>Catatan Jadwal</label><strong>{{ $pemeriksaan->catatan_jadwal }}</strong></div></div>@endif
    </div>
</div>
@endsection
