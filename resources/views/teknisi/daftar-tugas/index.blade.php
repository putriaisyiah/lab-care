@extends('layouts.app')

@section('title', 'Daftar Tugas Perbaikan | LAB CARE')

@section('content')

<div class="container">

    <h1>Daftar Tugas Perbaikan</h1>
    <p>Daftar tugas perbaikan perangkat laboratorium yang menjadi tanggung jawab Anda.</p>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- DAFTAR TUGAS --}}
    <div class="card" style="padding: 20px; margin-top: 20px;">

        <h3>Daftar Pekerjaan Anda</h3>

        @if($tugas->isEmpty())

            <div style="padding: 30px; text-align: center;">
                <p>Belum ada tugas perbaikan yang diberikan kepada Anda.</p>
            </div>

        @else

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">

                    <thead>
                        <tr>
                            <th>ID Tugas</th>
                            <th>Perangkat</th>
                            <th>Gejala Kerusakan</th>
                            <th>Prioritas</th>
                            <th>Tanggal Tugas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($tugas as $item)
                            <tr>
                                <td>{{ $item->id_tindakan }}</td>

                                <td>
                                    {{ $item->kode_inventaris_simulasi }}
                                </td>

                                <td>
                                    {{ $item->gejala }}
                                </td>

                                <td>
                                    {{ $item->prioritas }}
                                </td>

                                <td>
                                    {{ $item->tanggal_tindakan_simulasi }}
                                </td>

                                <td>
                                    {{ $item->status_tindakan }}
                                </td>

                                <td>
                                    <a href="{{ route('teknisi.tugas.show', $item->id_tindakan) }}">
                                        Detail Tugas
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>

</div>

@endsection
