@extends('layouts.app')

@section('title', 'Jadwal Pemeliharaan | LAB CARE')

@section('content')
<div class="header">
    <div>
        <h1>Jadwal Pemeliharaan</h1>
        <p class="subtitle">Kelola jadwal pemeriksaan dan perawatan perangkat laboratorium.</p>
    </div>
    <div class="admin">Administrator</div>
</div>

<div class="welcome">
    <h2>Maintenance Schedule</h2>
    <p style="margin-top:12px;color:#cbd5e1;">Pantau jadwal, perangkat, penanggung jawab, dan perkembangan checklist pemeriksaan.</p>
</div>

@if(session('success')) <div class="notice success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="notice danger">{{ session('error') }}</div> @endif
@if($errors->any())
    <div class="notice danger"><strong>Periksa kembali data:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="summary-grid">
    <div class="summary-card"><span>Total Jadwal</span><strong>{{ $totalJadwal }}</strong></div>
    <div class="summary-card"><span>Terjadwal</span><strong>{{ $totalTerjadwal }}</strong></div>
    <div class="summary-card"><span>Selesai</span><strong>{{ $totalSelesai }}</strong></div>
    <div class="summary-card"><span>Ditunda</span><strong>{{ $totalDitunda }}</strong></div>
</div>

<div class="content-card">
    <div class="section-heading">
        <div>
            <h2>Daftar Jadwal Pemeliharaan</h2>
            <p class="muted">Jadwal yang tersimpan pada database LAB CARE.</p>
        </div>
        <a href="{{ route('jadwal.create') }}" class="btn">+ Tambah Jadwal</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Jadwal</th><th>Tanggal</th><th>Perangkat</th><th>Jenis Kegiatan</th>
                    <th>Teknisi</th><th>Checklist</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($jadwal as $item)
                <tr>
                    <td>{{ $item->id_jadwal }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_jadwal_simulasi)->format('d-m-Y') }}</td>
                    <td><strong>{{ $item->kode_inventaris_simulasi }}</strong><small class="sub-cell">{{ $item->jenis_model }}</small></td>
                    <td>{{ $item->jenis_kegiatan }}</td>
                    <td>{{ $item->nama_pengguna }}</td>
                    <td>
                        <strong>{{ (int) $item->item_diperiksa }}/{{ (int) $item->jumlah_item }}</strong>
                        <small class="sub-cell">item diperiksa</small>
                    </td>
                    <td><span class="status status-{{ \Illuminate\Support\Str::slug($item->status_jadwal) }}">{{ $item->status_jadwal }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="btn-small" href="{{ route('jadwal.edit', $item->id_jadwal) }}">Edit</a>
                            <form action="{{ route('jadwal.destroy', $item->id_jadwal) }}" method="POST"
                                  onsubmit="return confirm('Hapus jadwal {{ $item->id_jadwal }}? Jadwal yang sudah memiliki checklist tidak dapat dihapus.')">
                                @csrf @method('DELETE')
                                <button class="btn-delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">Belum ada jadwal pemeliharaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">
        <span>Menampilkan {{ $jadwal->firstItem() ?? 0 }}–{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} jadwal</span>
        {{ $jadwal->links() }}
    </div>
</div>

<style>
.summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:25px}
.summary-card{background:#151920;border:1px solid #292d37;border-radius:12px;padding:20px}
.summary-card span{display:block;color:#94a3b8;font-size:13px;margin-bottom:10px}.summary-card strong{font-size:27px}
.section-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}.section-heading h2{font-size:21px}
.muted,.sub-cell{display:block;color:#94a3b8;font-size:13px;margin-top:6px}
.table-wrap{width:100%;overflow-x:auto}table{min-width:1120px}
.status{display:inline-block;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600}
.status-terjadwal{background:#18334b;color:#8ecaff}.status-selesai{background:#173b28;color:#8de0a9}.status-ditunda{background:#49351a;color:#ffd18a}
.actions{display:flex;gap:7px;align-items:center}.btn-small,.btn-delete{display:inline-block;padding:8px 11px;border-radius:7px;text-decoration:none;font-size:12px;border:0;cursor:pointer}
.btn-small{background:#25354a;color:#c7e2ff}.btn-delete{background:#492027;color:#ff9aa1}.actions form{margin:0}
.empty{text-align:center;padding:28px;color:#94a3b8}.pagination{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-top:22px;color:#94a3b8;font-size:13px}
.notice{padding:13px 16px;border-radius:8px;margin-bottom:18px}.success{background:#173b28;color:#9be2b4}.danger{background:#451e24;color:#ffb4ba}
@media(max-width:900px){.summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.summary-grid{grid-template-columns:1fr 1fr}.section-heading{align-items:flex-start;flex-direction:column}.pagination{align-items:flex-start;flex-direction:column}}
</style>
@endsection
