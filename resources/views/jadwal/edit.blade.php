@extends('layouts.app')

@section('title', 'Edit Jadwal | LAB CARE')

@section('content')
<div class="header">
    <div>
        <h1>Edit Jadwal Pemeliharaan</h1>
        <p class="subtitle">Perbarui informasi jadwal {{ $item->id_jadwal }}.</p>
    </div>
    <div class="admin">Administrator</div>
</div>

<div class="content-card">
    <h2>Form Edit Jadwal</h2>
    <p class="muted">ID Jadwal: <strong>{{ $item->id_jadwal }}</strong></p>

    @if($errors->any())
        <div class="alert-error">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('jadwal.update', $item->id_jadwal) }}" method="POST">
        @csrf
        @method('PUT')
        @include('jadwal.form-fields')
        <div class="form-actions">
            <a href="{{ route('jadwal.index') }}" class="btn-secondary">Kembali</a>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

<style>
.content-card{max-width:950px}
.muted{color:#94a3b8;font-size:13px;margin:8px 0 24px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:4px 22px}
.form-grid label{display:block;font-weight:600;font-size:14px;margin-top:12px}
.form-grid input,.form-grid select,.form-grid textarea{width:100%;padding:12px;margin:8px 0 4px;background:#0d1118;color:#fff;border:1px solid #343946;border-radius:8px}
.form-grid .full{grid-column:1/-1}
.error{display:block;color:#ff9299;margin:4px 0 10px}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:25px}
.btn-secondary{background:#252b36;color:#e5e7eb;padding:12px 18px;border-radius:8px;text-decoration:none}
.alert-error{background:#451e24;color:#ffb4ba;padding:12px;border-radius:8px;margin:15px 0}
@media(max-width:650px){.form-grid{grid-template-columns:1fr}.form-grid .full{grid-column:auto}}
</style>
@endsection
