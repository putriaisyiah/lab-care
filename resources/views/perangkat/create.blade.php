
@extends('layouts.app')

@section('title', 'Tambah Perangkat | LAB CARE')

@section('content')

<style>
    .form-card {
        max-width: 1000px;
    }

    .form-card h2 {
        font-size: 21px;
        margin-bottom: 8px;
    }

    .description {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 14px;
        color: #d8dbe2;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 13px;
        background: #0d1118;
        color: white;
        border: 1px solid #343946;
        border-radius: 8px;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #ed303b;
    }

    .form-group select option {
        background: #141820;
    }

    .error {
        color: #ff747b;
        font-size: 12px;
    }

    .alert-error {
        background: #421c22;
        border: 1px solid #85323a;
        color: #ff9ba0;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .buttons {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #303541;
    }

    .btn-cancel {
        background: #292e39;
        color: #ddd;
    }

    .btn-save {
        background: #ed303b;
        color: white;
        font-weight: bold;
    }

    .btn-save:hover {
        background: #ff4b53;
    }

    @media(max-width: 800px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>

<div class="header">
    <div>
        <h1>Tambah Perangkat</h1>
        <p class="subtitle">
            Tambahkan inventaris komputer baru ke sistem LAB CARE.
        </p>
    </div>

    <div class="admin">Administrator</div>
</div>

<div class="content-card form-card">

    <h2>Informasi Perangkat</h2>

    <p class="description">
        Lengkapi informasi komputer pada formulir berikut.
    </p>

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('perangkat.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Kode Inventaris *</label>
                <input
                    type="text"
                    name="kode_inventaris_simulasi"
                    value="{{ old('kode_inventaris_simulasi') }}"
                    placeholder="Contoh: PC-31"
                    required
                >
                @error('kode_inventaris_simulasi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Ruangan *</label>
                <select name="id_ruangan" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($ruangan as $item)
                        <option value="{{ $item->id_ruangan }}"
                            {{ old('id_ruangan') == $item->id_ruangan ? 'selected' : '' }}>
                            {{ $item->nama_ruangan }}
                        </option>
                    @endforeach
                </select>
                @error('id_ruangan')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label>Jenis / Model Komputer *</label>
                <input
                    type="text"
                    name="jenis_model"
                    value="{{ old('jenis_model') }}"
                    placeholder="Contoh: Desktop Lenovo ThinkCentre"
                    required
                >
                @error('jenis_model')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Prosesor</label>
                <input
                    type="text"
                    name="prosesor"
                    value="{{ old('prosesor') }}"
                    placeholder="Contoh: Intel Core i5"
                >
            </div>

            <div class="form-group">
                <label>RAM</label>
                <input
                    type="text"
                    name="ram"
                    value="{{ old('ram') }}"
                    placeholder="Contoh: 8 GB"
                >
            </div>

            <div class="form-group">
                <label>Penyimpanan</label>
                <input
                    type="text"
                    name="penyimpanan"
                    value="{{ old('penyimpanan') }}"
                    placeholder="Contoh: SSD 512 GB"
                >
            </div>

            <div class="form-group">
                <label>Sistem Operasi</label>
                <input
                    type="text"
                    name="sistem_operasi"
                    value="{{ old('sistem_operasi') }}"
                    placeholder="Contoh: Windows 11"
                >
            </div>

            <div class="form-group">
                <label>Status Perangkat *</label>
                <select name="status_perangkat" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Aktif" {{ old('status_perangkat') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Perlu Pemeriksaan" {{ old('status_perangkat') == 'Perlu Pemeriksaan' ? 'selected' : '' }}>Perlu Pemeriksaan</option>
                    <option value="Rusak" {{ old('status_perangkat') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="Dalam Perbaikan" {{ old('status_perangkat') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                </select>
                @error('status_perangkat')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Pengadaan</label>
                <input
                    type="date"
                    name="tanggal_pengadaan_simulasi"
                    value="{{ old('tanggal_pengadaan_simulasi') }}"
                >
            </div>

        </div>

        <div class="buttons">
            <a href="{{ route('perangkat.index') }}" class="btn btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Perangkat
            </button>
        </div>

    </form>

</div>

@endsection
