@extends('layouts.app')

@section('title', 'Jadwal Saya | LAB CARE')

@section('content')
<div class="header">
    <div><h1>Jadwal Pemeliharaan Saya</h1><p class="subtitle">Daftar perangkat dan checklist yang menjadi tanggung jawabmu.</p></div>
    <div class="admin">{{ $pengguna['nama_pengguna'] }}</div>
</div>

<div class="welcome">
    <h2>Technician Workspace</h2>
    <p style="margin-top:12px;color:#cbd5e1;">Pilih jadwal untuk mengisi hasil pemeriksaan perangkat laboratorium.</p>
</div>

<div class="content-card">
    <h2>Daftar Tugas Pemeliharaan</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID Jadwal</th><th>Tanggal</th><th>Perangkat</th><th>Kegiatan</th><th>Progress Checklist</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($jadwal as $item)
                <tr>
                    <td>{{ $item->id_jadwal }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_jadwal_simulasi)->format('d-m-Y') }}</td>
                    <td><strong>{{ $item->kode_inventaris_simulasi }}</strong><small class="sub-cell">{{ $item->jenis_model }}</small></td>
                    <td>{{ $item->jenis_kegiatan }}</td>
                    <td>
                        <strong>{{ (int) $item->item_diperiksa }}/{{ (int) $item->jumlah_item }}</strong>
                        <div class="progress"><span style="width:{{ $item->jumlah_item ? ((int)$item->item_diperiksa / (int)$item->jumlah_item * 100) : 0 }}%"></span></div>
                    </td>
                    <td><span class="status status-{{ \Illuminate\Support\Str::slug($item->status_jadwal) }}">{{ $item->status_jadwal }}</span></td>
                    <td><a class="btn-small" href="{{ route('teknisi.jadwal.show', $item->id_jadwal) }}">Isi Checklist</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Belum ada jadwal yang ditugaskan kepadamu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $jadwal->links() }}</div>
</div>

<style>
.table-wrap{overflow-x:auto}table{min-width:950px}.sub-cell{display:block;color:#94a3b8;font-size:12px;margin-top:5px}
.status{display:inline-block;padding:6px 10px;border-radius:20px;font-size:12px;font-weight:600}
.status-terjadwal{background:#18334b;color:#8ecaff}.status-selesai{background:#173b28;color:#8de0a9}.status-ditunda{background:#49351a;color:#ffd18a}
.btn-small{display:inline-block;padding:9px 12px;border-radius:7px;text-decoration:none;background:#ed303b;color:white;font-size:12px}
.progress{height:6px;width:100px;background:#303744;border-radius:10px;margin-top:7px;overflow:hidden}.progress span{display:block;height:100%;background:#55bd7b}
.empty{text-align:center;padding:25px;color:#94a3b8}.pagination{margin-top:20px}
</style>
@endsection
