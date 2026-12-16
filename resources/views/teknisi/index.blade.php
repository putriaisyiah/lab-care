
@extends('layouts.app')

@section('title', 'Data Teknisi | LAB CARE')

@section('content')

<div class="header">
    <div>
        <h1>Data Teknisi</h1>
        <p class="subtitle">
            Kelola informasi teknisi laboratorium.
        </p>
    </div>

    <div class="admin">Administrator</div>
</div>

<div class="welcome">
    <h2>Technician Management</h2>
    <p style="margin-top:12px; color:#cbd5e1;">
        Pantau informasi teknisi yang bertanggung jawab
        terhadap pemeliharaan laboratorium.
    </p>
</div>

<div class="content-card">

    <h2>Daftar Teknisi</h2>

    <table>
        <thead>
            <tr>
                <th>ID Teknisi</th>
                <th>Nama Teknisi</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($teknisi as $item)
                <tr>
                    <td>{{ $item->id_pengguna }}</td>
                    <td>{{ $item->nama_pengguna }}</td>
                    <td>{{ $item->email_simulasi }}</td>
                    <td>{{ $item->peran }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:25px;">
                        Belum ada data teknisi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $teknisi->links() }}
    </div>

</div>

@endsection
