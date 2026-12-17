@extends('layouts.app')

@section('title', 'Dashboard Kepala Lab | LAB CARE')

@section('content')
<style>
.kl-page{color:#f1f5f9}.kl-head{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:24px}
.kl-head h1{font-size:28px;margin:0 0 7px;font-weight:800}.kl-muted{color:#94a3b8;font-size:13px}
.kl-hero{padding:27px;border:1px solid #74313a;border-radius:17px;background:radial-gradient(circle at 90% 20%,rgba(255,65,75,.18),transparent 35%),linear-gradient(110deg,#401e28,#171b24 75%);margin-bottom:22px}
.kl-hero h2{font-size:22px;margin:0 0 9px}.kl-hero p{max-width:760px;color:#cbd5e1;line-height:1.7;font-size:13px;margin:0}
.kl-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:20px 0 25px}
.kl-stat,.kl-panel,.kl-link-card{background:#171b24;border:1px solid #303644;border-radius:15px;padding:19px}
.kl-stat small{color:#94a3b8}.kl-stat strong{display:block;font-size:30px;margin-top:9px}.kl-green{color:#4ade80}.kl-blue{color:#60a5fa}.kl-yellow{color:#fbbf24}.kl-red{color:#fb7185}
.kl-section{font-size:17px;margin:25px 0 13px}.kl-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.kl-link-card h3{font-size:16px;margin:0 0 8px}.kl-link-card p{font-size:12px;color:#94a3b8;line-height:1.6;min-height:38px}
.kl-btn{display:inline-block;margin-top:8px;padding:9px 13px;border-radius:8px;background:#e93443;color:#fff;text-decoration:none;font-size:12px;font-weight:700}
.kl-table-wrap{overflow-x:auto}.kl-table{width:100%;min-width:700px;border-collapse:collapse}.kl-table th,.kl-table td{padding:13px;text-align:left;border-bottom:1px solid #303644;font-size:12px}.kl-table th{color:#94a3b8;background:#202530}.kl-table a{color:#fb7185;text-decoration:none;font-weight:700}
.kl-status{display:inline-block;border-radius:20px;padding:5px 9px;font-size:10px;background:#303644}.kl-status.selesai{color:#4ade80;background:#123326}.kl-status.terjadwal{color:#60a5fa;background:#172b47}.kl-status.ditunda{color:#fbbf24;background:#3b3015}
@media(max-width:850px){.kl-stats{grid-template-columns:repeat(2,1fr)}}@media(max-width:600px){.kl-head{align-items:flex-start;flex-direction:column}.kl-stats,.kl-links{grid-template-columns:1fr}}
</style>
<div class="kl-page">
    <div class="kl-head">
        <div><h1>Dashboard Kepala Laboratorium</h1><p class="kl-muted">Ringkasan kondisi dan kegiatan pemeliharaan laboratorium komputer.</p></div>
        <div class="kl-muted">👨‍💼 {{ session('pengguna.nama_pengguna', 'Kepala Lab') }}</div>
    </div>
    <section class="kl-hero">
        <h2>Monitoring Pemeliharaan Laboratorium</h2>
        <p>Pantau jadwal pemeliharaan, penanggung jawab, hasil checklist pemeriksaan, serta item yang masih memerlukan tindakan. Informasi ditampilkan langsung dari database LAB CARE.</p>
    </section>
    <div class="kl-stats">
        <div class="kl-stat"><small>Total Jadwal</small><strong>{{ $totalJadwal }}</strong></div>
        <div class="kl-stat"><small>Jadwal Selesai</small><strong class="kl-green">{{ $jadwalSelesai }}</strong></div>
        <div class="kl-stat"><small>Masih Terjadwal</small><strong class="kl-blue">{{ $jadwalTerjadwal }}</strong></div>
        <div class="kl-stat"><small>Perlu Tindakan</small><strong class="kl-yellow">{{ $perluTindakan }}</strong></div>
    </div>

    <h2 class="kl-section">Pusat Monitoring</h2>
    <div class="kl-links">
        <div class="kl-link-card"><h3>📅 Jadwal Pemeliharaan</h3><p>Melihat seluruh jadwal, perangkat, tanggal kegiatan, status, dan teknisi penanggung jawab.</p><a class="kl-btn" href="{{ route('kepala.jadwal') }}">Buka Jadwal →</a></div>
        <div class="kl-link-card"><h3>🔎 Detail Jadwal Pemeliharaan</h3><p>Melihat informasi lengkap suatu jadwal dan daftar item checklist yang terkait.</p><a class="kl-btn" href="{{ route('kepala.jadwal') }}">Pilih Jadwal →</a></div>
        <div class="kl-link-card"><h3>🧾 Detail Pemeriksaan</h3><p>Meninjau area pemeriksaan, item, hasil pemeriksaan, dan catatan teknisi.</p><a class="kl-btn" href="{{ route('kepala.jadwal') }}">Lihat Pemeriksaan →</a></div>
        <div class="kl-link-card"><h3>📊 Hasil Pemeliharaan</h3><p>Melihat rekap hasil seluruh kegiatan pemeliharaan laboratorium.</p><a class="kl-btn" href="{{ route('kepala.hasil-pemeliharaan') }}">Buka Hasil →</a></div>
    </div>

    <h2 class="kl-section">Jadwal Terbaru</h2>
    <div class="kl-panel">
        <div class="kl-table-wrap">
            <table class="kl-table">
                <thead><tr><th>ID Jadwal</th><th>Tanggal</th><th>Perangkat</th><th>Penanggung Jawab</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($jadwalTerbaru as $row)
                    <tr>
                        <td>{{ $row->id_jadwal }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal_jadwal_simulasi)->format('d/m/Y') }}</td>
                        <td>{{ $row->kode_inventaris_simulasi }}<br><span class="kl-muted">{{ $row->jenis_model }}</span></td>
                        <td>{{ $row->nama_pengguna }}</td>
                        <td><span class="kl-status {{ strtolower($row->status_jadwal) }}">{{ $row->status_jadwal }}</span></td>
                        <td><a href="{{ route('kepala.jadwal.show', $row->id_jadwal) }}">Detail →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="kl-muted">Belum ada jadwal pemeliharaan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
