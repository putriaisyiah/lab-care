@extends('layouts.app')

@section('title', 'Checklist Pemeriksaan | LAB CARE')

@section('content')
<div class="header">
    <div><h1>Checklist Pemeriksaan</h1><p class="subtitle">Catat kondisi setiap bagian perangkat sesuai hasil pemeriksaan.</p></div>
    <div class="admin">{{ $pengguna['nama_pengguna'] }}</div>
</div>

@if(session('success')) <div class="notice success">{{ session('success') }}</div> @endif
@if($errors->any())
    <div class="notice danger"><strong>Periksa kembali input:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="content-card">
    <div class="schedule-head">
        <div><span class="muted">ID Jadwal</span><h2>{{ $item->id_jadwal }}</h2></div>
        <span class="status status-{{ \Illuminate\Support\Str::slug($item->status_jadwal) }}">{{ $item->status_jadwal }}</span>
    </div>
    <div class="info-grid">
        <div><small>Perangkat</small><strong>{{ $item->kode_inventaris_simulasi }} — {{ $item->jenis_model }}</strong></div>
        <div><small>Tanggal Pemeliharaan</small><strong>{{ \Carbon\Carbon::parse($item->tanggal_jadwal_simulasi)->format('d-m-Y') }}</strong></div>
        <div><small>Jenis Kegiatan</small><strong>{{ $item->jenis_kegiatan }}</strong></div>
        <div><small>Frekuensi</small><strong>{{ $item->frekuensi ?: '-' }}</strong></div>
    </div>
</div>

<div class="content-card">
    <h2>Daftar Item Pemeriksaan</h2>
    <p class="muted">Pilih hasil untuk setiap item. Status jadwal otomatis menjadi Selesai jika semua item sudah diperiksa.</p>

    @if($detail->isEmpty())
        <div class="empty">Checklist untuk jadwal ini belum tersedia. Hubungi administrator.</div>
    @else
    <form action="{{ route('teknisi.jadwal.update', $item->id_jadwal) }}" method="POST">
        @csrf @method('PUT')
        @foreach($detail as $index => $baris)
            <div class="check-item">
                <div class="check-title">
                    <span class="number">{{ $index + 1 }}</span>
                    <div><small>{{ $baris->area_pemeriksaan }}</small><strong>{{ $baris->item_pemeriksaan }}</strong></div>
                </div>
                <label for="hasil_{{ $baris->id_detail }}">Hasil Pemeriksaan</label>
                <select id="hasil_{{ $baris->id_detail }}" name="hasil[{{ $baris->id_detail }}]" required>
                    @foreach(['Tidak Diperiksa','Baik','Perlu Tindakan'] as $hasil)
                        <option value="{{ $hasil }}" @selected(old('hasil.'.$baris->id_detail, $baris->hasil_pemeriksaan) === $hasil)>{{ $hasil }}</option>
                    @endforeach
                </select>
                <label for="catatan_{{ $baris->id_detail }}">Catatan</label>
                <textarea id="catatan_{{ $baris->id_detail }}" name="catatan[{{ $baris->id_detail }}]" rows="2" placeholder="Catatan tambahan (opsional)">{{ old('catatan.'.$baris->id_detail, $baris->catatan) }}</textarea>
            </div>
        @endforeach
        <div class="form-actions">
            <a href="{{ route('teknisi.jadwal.index') }}" class="btn-secondary">Kembali</a>
            <button type="submit">Simpan Hasil Pemeriksaan</button>
        </div>
    </form>
    @endif
</div>

<style>
.muted{display:block;color:#94a3b8;font-size:13px;margin:8px 0 20px}.schedule-head{display:flex;justify-content:space-between;align-items:center}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:22px}.info-grid small{display:block;color:#94a3b8;margin-bottom:7px}.info-grid strong{font-size:14px}
.status{display:inline-block;padding:7px 12px;border-radius:20px;font-size:12px;font-weight:600}.status-terjadwal{background:#18334b;color:#8ecaff}.status-selesai{background:#173b28;color:#8de0a9}.status-ditunda{background:#49351a;color:#ffd18a}
.check-item{padding:20px 0;border-bottom:1px solid #292d37}.check-title{display:flex;align-items:center;gap:12px;margin-bottom:15px}.check-title small{display:block;color:#94a3b8;margin-bottom:5px}.check-title strong{font-size:15px}
.number{display:flex;align-items:center;justify-content:center;width:32px;height:32px;flex-shrink:0;border-radius:50%;background:#401c20;color:#ff7c83;font-weight:bold}
.check-item label{display:block;font-size:13px;color:#cbd5e1;margin-top:12px}.check-item select,.check-item textarea{margin-bottom:4px}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:24px}.btn-secondary{display:inline-block;padding:12px 18px;border-radius:8px;background:#252b36;color:#e5e7eb;text-decoration:none}
.notice{padding:13px 16px;border-radius:8px;margin-bottom:18px}.success{background:#173b28;color:#9be2b4}.danger{background:#451e24;color:#ffb4ba}.empty{color:#94a3b8;padding:25px;text-align:center}
@media(max-width:650px){.info-grid{grid-template-columns:1fr}.form-actions{flex-direction:column}.form-actions>*{text-align:center}}
</style>
@endsection
