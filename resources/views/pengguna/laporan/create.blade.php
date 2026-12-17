
@extends('layouts.pengguna')

@section('title', 'Buat Laporan Kerusakan - LAB CARE')

@section('content')

<style>
    .report-page {
        max-width: 1000px;
        margin: 0 auto;
        padding-bottom: 40px;
        color: #f4f5f8;
    }

    .report-header {
        margin-bottom: 25px;
    }

    .report-header span {
        display: inline-block;
        color: #ff777d;
        background: #3c2027;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .report-header h1 {
        font-size: clamp(25px, 4vw, 34px);
        margin-bottom: 9px;
        font-family: 'Outfit', sans-serif;
    }

    .report-header p {
        color: #929daf;
        font-size: 14px;
        line-height: 1.7;
    }

    .report-card {
        background: #151922;
        border: 1px solid #292f3a;
        border-radius: 18px;
        padding: 30px;
    }

    .report-card h2 {
        font-size: 19px;
        margin-bottom: 7px;
    }

    .report-description {
        color: #8994a5;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #e2e6ee;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        background: #0f131b;
        color: #f4f5f8;
        border: 1px solid #343c4b;
        border-radius: 9px;
        padding: 13px 14px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: .2s;
    }

    .form-group select {
        cursor: pointer;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
        line-height: 1.6;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #ed303b;
        box-shadow: 0 0 0 3px #ed303b20;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #687386;
    }

    .form-hint {
        color: #778397;
        font-size: 11px;
    }

    .alert-error {
        background: #451d22;
        color: #ffb4b4;
        border: 1px solid #79343d;
        border-radius: 10px;
        padding: 15px 18px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .alert-error ul {
        padding-left: 20px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #292f3a;
        flex-wrap: wrap;
    }

    .btn-back,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 21px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        color: #d4d9e2;
        background: #292f3a;
        border: 1px solid #414958;
    }

    .btn-back:hover {
        background: #343c4b;
    }

    .btn-submit {
        color: white;
        background: #ed303b;
        border: none;
    }

    .btn-submit:hover {
        background: #c9222c;
        transform: translateY(-2px);
    }

    @media (max-width: 650px) {
        .report-card {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-back,
        .btn-submit {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="report-page">

    <div class="report-header">
        <span>USER PORTAL · LAB CARE</span>
        <h1>Buat Laporan Kerusakan</h1>
        <p>
            Laporkan kerusakan perangkat laboratorium agar
            teknisi dapat segera melakukan pemeriksaan.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali formulir kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="report-card">

        <h2>Informasi Kerusakan</h2>
        <p class="report-description">
            Lengkapi informasi berikut dengan benar.
        </p>

        <form action="{{ route('pengguna.laporan.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="id_perangkat">
                        Perangkat Komputer *
                    </label>

                    <select id="id_perangkat"
                            name="id_perangkat" required>
                        <option value="">Pilih perangkat</option>

                        @foreach ($perangkat as $item)
                            <option value="{{ $item->id_perangkat }}"
                                {{ old('id_perangkat') == $item->id_perangkat ? 'selected' : '' }}>
                                {{ $item->kode_inventaris_simulasi }}
                                - {{ $item->jenis_model }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_kategori">
                        Kategori Kerusakan *
                    </label>

                    <select id="id_kategori"
                            name="id_kategori" required>
                        <option value="">Pilih kategori</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_laporan_simulasi">
                        Tanggal Laporan *
                    </label>

                    <input type="date"
                           id="tanggal_laporan_simulasi"
                           name="tanggal_laporan_simulasi"
                           value="{{ old('tanggal_laporan_simulasi', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="prioritas">Prioritas *</label>

                    <select id="prioritas" name="prioritas" required>
                        <option value="Rendah"
                            {{ old('prioritas') == 'Rendah' ? 'selected' : '' }}>
                            Rendah
                        </option>

                        <option value="Sedang"
                            {{ old('prioritas', 'Sedang') == 'Sedang' ? 'selected' : '' }}>
                            Sedang
                        </option>

                        <option value="Tinggi"
                            {{ old('prioritas') == 'Tinggi' ? 'selected' : '' }}>
                            Tinggi
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="gejala">Gejala Kerusakan *</label>

                    <textarea id="gejala"
                              name="gejala"
                              placeholder="Jelaskan gejala kerusakan perangkat secara rinci..."
                              required>{{ old('gejala') }}</textarea>

                    <span class="form-hint">
                        Contoh: Komputer tidak dapat dinyalakan atau layar tidak menampilkan gambar.
                    </span>
                </div>

                <div class="form-group full">
                    <label for="foto_kerusakan">Foto Kerusakan (Opsional)</label>
                    <input type="file" id="foto_kerusakan" name="foto_kerusakan"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <span class="form-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
                </div>

                <div class="form-group full">
                    <label for="catatan">Catatan Tambahan</label>

                    <textarea id="catatan"
                              name="catatan"
                              placeholder="Tambahkan informasi lain jika diperlukan...">{{ old('catatan') }}</textarea>

                    <span class="form-hint">
                        Bagian ini bersifat opsional.
                    </span>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('pengguna.dashboard') }}"
                   class="btn-back">
                    ← Kembali
                </a>

                <button type="submit" class="btn-submit">
                    Kirim Laporan →
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
