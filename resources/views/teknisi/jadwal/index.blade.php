```php
@extends('layouts.app')

@section('title', 'Jadwal Pemeliharaan Saya | LAB CARE')

@section('content')
<div class="container">
    <h1>Jadwal Pemeliharaan Saya</h1>
    <p>Daftar jadwal pemeliharaan perangkat yang menjadi tanggung jawab Anda.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="overflow-x:auto; margin-top:20px;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>ID Jadwal</th>
                    <th>Perangkat</th>
                    <th>Jenis Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Frekuensi</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $item)
                    <tr>
                        <td>{{ $item->id_jadwal }}</td>
                        <td>
                            {{ $item->kode_inventaris_simulasi }}
                            <br>
                            {{ $item->jenis_model }}
                        </td>
                        <td>{{ $item->jenis_kegiatan }}</td>
                        <td>{{ $item->tanggal_jadwal_simulasi }}</td>
                        <td>{{ $item->frekuensi ?? '-' }}</td>
                        <td>{{ $item->status_jadwal }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px;">
                            Belum ada jadwal pemeliharaan untuk Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $jadwal->links() }}
    </div>
</div>
@endsection
```
