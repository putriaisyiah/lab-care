@extends('layouts.app')

@section('title', 'Detail Tugas Perbaikan | LAB CARE')

@section('content')

<style>
    .detail-page {
        max-width: 1250px;
        margin: 0 auto;
        color: #f1f5f9;
    }

    .detail-header {
        margin-bottom: 28px;
    }

    .detail-header h1 {
        font-size: 30px;
        font-weight: 750;
        margin: 0 0 8px;
        color: #f8fafc;
    }

    .detail-header p {
        color: #94a3b8;
        margin: 0;
        font-size: 14px;
    }

    .detail-alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .detail-alert.success {
        background: rgba(22, 163, 74, .12);
        border: 1px solid rgba(34, 197, 94, .35);
        color: #86efac;
    }

    .detail-alert.danger {
        background: rgba(220, 38, 38, .12);
        border: 1px solid rgba(248, 113, 113, .35);
        color: #fca5a5;
    }

    .detail-card {
        background: #11151d;
        border: 1px solid #293241;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .15);
    }

    .detail-card-title {
        font-size: 18px;
        font-weight: 700;
        color: #f8fafc;
        margin: 0 0 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-card-title::before {
        content: "";
        width: 4px;
        height: 23px;
        border-radius: 5px;
        background: #ef3340;
    }

    .detail-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .detail-info-item {
        background: #0c1017;
        border: 1px solid #252d3a;
        border-radius: 9px;
        padding: 14px 16px;
        min-width: 0;
    }

    .detail-info-item.full {
        grid-column: 1 / -1;
    }

    .detail-info-label {
        display: block;
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 7px;
    }

    .detail-info-value {
        color: #f1f5f9;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-done {
        color: #86efac;
        background: rgba(22, 163, 74, .15);
    }

    .status-progress {
        color: #fbbf24;
        background: rgba(217, 119, 6, .15);
    }

    .status-pending {
        color: #cbd5e1;
        background: rgba(100, 116, 139, .2);
    }

    .detail-note {
        background: #0c1017;
        border: 1px solid #293241;
        border-radius: 10px;
        padding: 17px;
        color: #cbd5e1;
        line-height: 1.7;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .detail-form-group {
        margin-bottom: 23px;
    }

    .detail-form-group label {
        display: block;
        color: #e2e8f0;
        font-size: 14px;
        font-weight: 650;
        margin-bottom: 9px;
    }

    .detail-form-group textarea,
    .detail-form-group select,
    .detail-form-group input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        background: #0c1017;
        color: #f8fafc;
        border: 1px solid #374151;
        border-radius: 9px;
        padding: 13px 15px;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.6;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .detail-form-group textarea {
        resize: vertical;
        min-height: 105px;
    }

    .detail-form-group textarea:focus,
    .detail-form-group select:focus,
    .detail-form-group input:focus {
        border-color: #ef3340;
        box-shadow: 0 0 0 3px rgba(239, 51, 64, .12);
    }

    .detail-form-group textarea::placeholder,
    .detail-form-group input::placeholder {
        color: #64748b;
    }

    .detail-form-group input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        background: #0c1017;
        color: #f8fafc;
        border: 1px solid #374151;
        border-radius: 9px;
        padding: 13px 15px;
        font-family: inherit;
        font-size: 14px;
        outline: none;
    }

    .detail-photo {
        display: block;
        max-width: 100%;
        max-height: 360px;
        object-fit: contain;
        border-radius: 10px;
        border: 1px solid #293241;
        margin-top: 10px;
    }

    .detail-error {
        display: block;
        color: #fca5a5;
        margin-top: 7px;
        font-size: 12px;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 8px;
    }

    .detail-btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        background: #ef3340;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .detail-btn-save:hover {
        background: #d92330;
        transform: translateY(-1px);
    }

    .detail-btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        background: #202938;
        color: #cbd5e1;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .detail-btn-back:hover {
        background: #303b4d;
        color: white;
    }

    @media (max-width: 700px) {
        .detail-header h1 {
            font-size: 24px;
        }

        .detail-card {
            padding: 17px;
        }

        .detail-info-grid {
            grid-template-columns: 1fr;
        }

        .detail-info-item.full {
            grid-column: auto;
        }

        .detail-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .detail-btn-save,
        .detail-btn-back {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="container detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <h1>Detail Tugas Perbaikan</h1>
        <p>Informasi lengkap dan proses penanganan kerusakan perangkat.</p>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="detail-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="detail-alert danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin-bottom: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI TUGAS --}}
    <div class="detail-card">

        <h3 class="detail-card-title">Informasi Tugas</h3>

        <div class="detail-info-grid">

            <div class="detail-info-item">
                <span class="detail-info-label">ID Tugas</span>
                <div class="detail-info-value">{{ $tugas->id_tindakan }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">ID Laporan</span>
                <div class="detail-info-value">{{ $tugas->id_laporan }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">Perangkat</span>
                <div class="detail-info-value">{{ $tugas->kode_inventaris_simulasi }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">Jenis / Model</span>
                <div class="detail-info-value">{{ $tugas->jenis_model }}</div>
            </div>

            <div class="detail-info-item full">
                <span class="detail-info-label">Gejala Kerusakan</span>
                <div class="detail-info-value">{{ $tugas->gejala }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">Prioritas</span>
                <div class="detail-info-value">{{ $tugas->prioritas }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">Tanggal Tindakan</span>
                <div class="detail-info-value">{{ $tugas->tanggal_tindakan_simulasi }}</div>
            </div>

            <div class="detail-info-item">
                <span class="detail-info-label">Target Penyelesaian</span>
                <div class="detail-info-value">
                    @if (!empty($tugas->tanggal_target_selesai))
                        {{ \Carbon\Carbon::parse($tugas->tanggal_target_selesai)->format('d/m/Y') }}
                    @else
                        Belum ditentukan
                    @endif
                </div>
            </div>

            <div class="detail-info-item full">
                <span class="detail-info-label">Status Saat Ini</span>

                <div class="detail-info-value">
                    @if($tugas->status_tindakan === 'Selesai')
                        <span class="detail-status status-done">Selesai</span>
                    @elseif($tugas->status_tindakan === 'Dikerjakan')
                        <span class="detail-status status-progress">Dikerjakan</span>
                    @else
                        <span class="detail-status status-pending">Belum Dikerjakan</span>
                    @endif
                </div>
            </div>

        </div>

    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="detail-card">

        <h3 class="detail-card-title">Informasi Laporan</h3>

        <span class="detail-info-label">Catatan Pelapor</span>

        <div class="detail-note">
            {{ $tugas->catatan_laporan ?? 'Tidak ada catatan dari pelapor.' }}
        </div>

        @if (!empty($tugas->foto_kerusakan))
            <div style="margin-top:20px;">
                <span class="detail-info-label">Foto Kerusakan</span>
                <a href="{{ asset('storage/' . $tugas->foto_kerusakan) }}" target="_blank" rel="noopener">
                    <img
                        src="{{ asset('storage/' . $tugas->foto_kerusakan) }}"
                        alt="Foto kerusakan {{ $tugas->id_laporan }}"
                        class="detail-photo">
                </a>
            </div>
        @endif

    </div>

    {{-- FORM PENANGANAN --}}
    <div class="detail-card">

        <h3 class="detail-card-title">Formulir Penanganan Perbaikan</h3>

        <form action="{{ route('teknisi.tugas.update', $tugas->id_tindakan) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- DUGAAN PENYEBAB --}}
            <div class="detail-form-group">

                <label for="dugaan_penyebab">
                    Dugaan Penyebab Kerusakan
                </label>

                <textarea
                    name="dugaan_penyebab"
                    id="dugaan_penyebab"
                    rows="3"
                    placeholder="Tuliskan dugaan penyebab kerusakan..."
                >{{ old('dugaan_penyebab', $tugas->dugaan_penyebab) }}</textarea>

                @error('dugaan_penyebab')
                    <small class="detail-error">{{ $message }}</small>
                @enderror

            </div>

            {{-- TINDAKAN --}}
            <div class="detail-form-group">

                <label for="tindakan_yang_dilakukan">
                    Tindakan yang Dilakukan
                </label>

                <textarea
                    name="tindakan_yang_dilakukan"
                    id="tindakan_yang_dilakukan"
                    rows="4"
                    placeholder="Jelaskan tindakan perbaikan yang dilakukan..."
                >{{ old('tindakan_yang_dilakukan', $tugas->tindakan_yang_dilakukan) }}</textarea>

                @error('tindakan_yang_dilakukan')
                    <small class="detail-error">{{ $message }}</small>
                @enderror

            </div>

            {{-- HASIL --}}
            <div class="detail-form-group">

                <label for="hasil_tindakan">
                    Hasil Tindakan Perbaikan
                </label>

                <textarea
                    name="hasil_tindakan"
                    id="hasil_tindakan"
                    rows="4"
                    placeholder="Tuliskan hasil setelah perangkat diperbaiki..."
                >{{ old('hasil_tindakan', $tugas->hasil_tindakan) }}</textarea>

                @error('hasil_tindakan')
                    <small class="detail-error">{{ $message }}</small>
                @enderror

            </div>

            {{-- BIAYA PERBAIKAN --}}
            <div class="detail-form-group">
                <label for="biaya_simulasi_Rp">
                    Biaya Perbaikan (Rp)
                </label>

                <input
                    type="number"
                    name="biaya_simulasi_Rp"
                    id="biaya_simulasi_Rp"
                    min="0"
                    step="1"
                    value="{{ old('biaya_simulasi_Rp', $tugas->biaya_simulasi_Rp ?? 0) }}"
                    placeholder="Masukkan biaya perbaikan, isi 0 jika tidak ada biaya">

                @error('biaya_simulasi_Rp')
                    <small class="detail-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="detail-form-group">

                <label for="status_tindakan">
                    Status Pekerjaan
                </label>

                <select name="status_tindakan" id="status_tindakan" required>

                    <option value="Belum Dikerjakan"
                        {{ old('status_tindakan', $tugas->status_tindakan) == 'Belum Dikerjakan' ? 'selected' : '' }}>
                        Belum Dikerjakan
                    </option>

                    <option value="Dikerjakan"
                        {{ old('status_tindakan', $tugas->status_tindakan) == 'Dikerjakan' ? 'selected' : '' }}>
                        Dikerjakan
                    </option>

                    <option value="Selesai"
                        {{ old('status_tindakan', $tugas->status_tindakan) == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                </select>

                @error('status_tindakan')
                    <small class="detail-error">{{ $message }}</small>
                @enderror

            </div>

            {{-- TOMBOL --}}
            <div class="detail-actions">

                <button type="submit" class="detail-btn-save">
                    💾 Simpan Perubahan
                </button>

                <a href="{{ url()->previous() }}" class="detail-btn-back">
                    ← Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
