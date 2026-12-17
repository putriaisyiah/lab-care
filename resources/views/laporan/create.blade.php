
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Tambah Laporan Kerusakan</h1>
        <p>Masukkan informasi kerusakan perangkat komputer.</p>
    </div>

    <a href="{{ route('laporan.index') }}" class="btn-secondary">
        Kembali
    </a>
</div>

<div class="content-card">

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Perangkat</label>
        <select name="id_perangkat" required>
            <option value="">Pilih Perangkat</option>
            @foreach ($perangkat as $item)
                <option value="{{ $item->id_perangkat }}"
                    {{ old('id_perangkat') == $item->id_perangkat ? 'selected' : '' }}>
                    {{ $item->kode_inventaris_simulasi }}
                </option>
            @endforeach
        </select>

        <label>Nama Pelapor</label>
        <select name="id_pelapor" required>
            <option value="">Pilih Pelapor</option>
            @foreach ($pengguna as $item)
                <option value="{{ $item->id_pengguna }}"
                    {{ old('id_pelapor') == $item->id_pengguna ? 'selected' : '' }}>
                    {{ $item->nama_pengguna }}
                </option>
            @endforeach
        </select>

        <label>Kategori Kerusakan</label>
        <select name="id_kategori" required>
            <option value="">Pilih Kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id_kategori }}"
                    {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label>Tanggal Laporan</label>
        <input type="date"
               name="tanggal_laporan_simulasi"
               value="{{ old('tanggal_laporan_simulasi', date('Y-m-d')) }}"
               required>

        <label>Gejala Kerusakan</label>
        <textarea name="gejala" rows="4"
                  placeholder="Jelaskan gejala kerusakan..."
                  required>{{ old('gejala') }}</textarea>

        <label>Prioritas</label>
        <select name="prioritas" required>
            <option value="">Pilih Prioritas</option>
            <option value="Rendah" {{ old('prioritas') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
            <option value="Sedang" {{ old('prioritas') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="Tinggi" {{ old('prioritas') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
        </select>

        <div class="section-divider">
            <h3>Penugasan Teknisi</h3>
            <p>Admin dapat menentukan teknisi dan target penyelesaian laporan.</p>
        </div>

        <label>Pilih Teknisi (Opsional)</label>
        <select name="id_teknisi">
            <option value="">Belum Ditugaskan</option>
            @foreach ($teknisi as $item)
                <option value="{{ $item->id_pengguna }}"
                    {{ old('id_teknisi') == $item->id_pengguna ? 'selected' : '' }}>
                    {{ $item->nama_pengguna }}
                </option>
            @endforeach
        </select>

        <label>Target Penyelesaian (Opsional)</label>
        <input type="date"
               name="tanggal_target_selesai"
               value="{{ old('tanggal_target_selesai') }}"
               min="{{ old('tanggal_laporan_simulasi', date('Y-m-d')) }}">

        <small class="field-hint">
            Jika teknisi dipilih, tentukan juga tanggal target penyelesaian.
        </small>

        <label>Foto Kerusakan (Opsional)</label>
        <input type="file"
               name="foto_kerusakan"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <small class="field-hint">
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
        </small>

        <label>Catatan Tambahan</label>
        <textarea name="catatan" rows="3"
                  placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>

        <div class="form-actions">
            <a href="{{ route('laporan.index') }}" class="btn-secondary">
                Batal
            </a>

            <button type="submit">
                Simpan Laporan
            </button>
        </div>
    </form>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 15px;
}

.page-header h1 {
    color: white;
    margin-bottom: 8px;
}

.page-header p {
    color: #999;
}

.content-card {
    background: #171717;
    border: 1px solid #303030;
    border-radius: 12px;
    padding: 25px;
}

.content-card label {
    display: block;
    color: #eee;
    font-weight: 600;
    margin-top: 12px;
}

.content-card input,
.content-card select,
.content-card textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 12px;
    background: #0d1118;
    color: white;
    border: 1px solid #343946;
    border-radius: 8px;
}

.content-card textarea {
    resize: vertical;
}

.section-divider {
    border-top: 1px solid #343946;
    margin-top: 25px;
    padding-top: 18px;
}

.section-divider h3 {
    color: white;
    margin: 0 0 6px;
}

.section-divider p {
    color: #999;
    margin: 0 0 12px;
    font-size: 13px;
}

.field-hint {
    color: #aaa;
    display: block;
    margin-top: -6px;
    margin-bottom: 12px;
    font-size: 12px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 20px;
}

.btn-secondary {
    display: inline-block;
    padding: 11px 17px;
    background: #303030;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

.alert-error {
    background: #451d22;
    color: #ffb4b4;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

@media (max-width: 600px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions a,
    .form-actions button {
        text-align: center;
        width: 100%;
    }
}
</style>

@endsection
