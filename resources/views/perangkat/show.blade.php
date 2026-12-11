
@extends('layouts.app')

@section('title', 'Detail Perangkat | LAB CARE')

@section('content')

<style>
    .detail-card {
        max-width: 1000px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-heading p {
        color: #94a3b8;
        font-size: 14px;
        margin-top: 8px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .detail-item {
        background: #0d1118;
        border: 1px solid #292d37;
        border-radius: 10px;
        padding: 18px;
    }

    .detail-item label {
        display: block;
        color: #94a3b8;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .detail-item strong {
        color: #f1f5f9;
        font-size: 15px;
    }

    .status-detail {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        background: #153b2b;
        color: #5fe0a0;
        font-size: 13px;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #303541;
    }

    .btn-back {
        background: #292e39;
        color: white;
    }

    .btn-edit {
        background: #ed303b;
        color: white;
    }

    @media(max-width: 700px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="header">
    <div>
        <h1>Detail Perangkat</h1>
        <p class="subtitle">
            Informasi lengkap inventaris komputer laboratorium.
        </p>
    </div>

    <div class="admin">Administrator</div>
</div>

<div class="content-card detail-card">

    <div class="detail-heading">
        <div>
            <h2>Informasi Komputer</h2>
            <p>
                Kode Inventaris:
                {{ $perangkat->kode_inventaris_simulasi }}
            </p>
        </div>

        <span class="status-detail">
            {{ $perangkat->status_perangkat }}
        </span>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <label>ID Perangkat</label>
            <strong>{{ $perangkat->id_perangkat }}</strong>
        </div>

        <div class="detail-item">
            <label>Kode Inventaris</label>
            <strong>{{ $perangkat->kode_inventaris_simulasi }}</strong>
        </div>

        <div class="detail-item">
            <label>Jenis / Model</label>
            <strong>{{ $perangkat->jenis_model }}</strong>
        </div>

        <div class="detail-item">
            <label>Ruangan</label>
            <strong>{{ $perangkat->nama_ruangan }}</strong>
        </div>

        <div class="detail-item">
            <label>Prosesor</label>
            <strong>{{ $perangkat->prosesor ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <label>RAM</label>
            <strong>{{ $perangkat->ram ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <label>Penyimpanan</label>
            <strong>{{ $perangkat->penyimpanan ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <label>Sistem Operasi</label>
            <strong>{{ $perangkat->sistem_operasi ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <label>Status Perangkat</label>
            <strong>{{ $perangkat->status_perangkat }}</strong>
        </div>

        <div class="detail-item">
            <label>Tanggal Pengadaan</label>
            <strong>
                {{ $perangkat->tanggal_pengadaan_simulasi
                    ? \Carbon\Carbon::parse($perangkat->tanggal_pengadaan_simulasi)->format('d-m-Y')
                    : '-' }}
            </strong>
        </div>

    </div>

    <div class="detail-actions">
        <a href="{{ route('perangkat.index') }}" class="btn btn-back">
            Kembali
        </a>

        <a href="{{ route('perangkat.edit', $perangkat->id_perangkat) }}"
           class="btn btn-edit">
            Edit Perangkat
        </a>
    </div>

</div>

@endsection
