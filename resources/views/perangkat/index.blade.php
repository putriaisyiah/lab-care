
@extends('layouts.app')

@section('title', 'Data Perangkat | LAB CARE')

@section('content')

<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #151920;
        border: 1px solid #292d37;
        border-radius: 14px;
        padding: 24px;
    }

    .stat-card p {
        color: #94a3b8;
        margin-bottom: 16px;
    }

    .stat-card h2 {
        font-size: 28px;
    }

    .accent {
        color: #ff4249;
    }

    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        color: #94a3b8;
        font-size: 13px;
        font-weight: normal;
        padding: 15px 12px;
        border-bottom: 1px solid #303541;
    }

    td {
        padding: 16px 12px;
        font-size: 13px;
        border-bottom: 1px solid #292d37;
    }

    tr:hover td {
        background: #1b202a;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #153b2b;
        color: #5fe0a0;
        font-size: 11px;
    }

    .status.nonaktif {
        background: #402326;
        color: #ff777e;
    }

    .action {
        color: #ff555d;
        text-decoration: none;
        margin-right: 8px;
    }

    .delete-btn {
        background: none;
        border: none;
        color: #ff555d;
        cursor: pointer;
        padding: 0;
    }

    .alert {
        background: #173c2b;
        color: #75e5a7;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty {
        text-align: center;
        padding: 30px;
        color: #94a3b8;
    }

    .pagination {
        margin-top: 22px;
        overflow-x: auto;
    }

    @media(max-width: 800px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .content-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }


    /* PAGINATION LAB CARE */
    .pagination {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #292d37;
        overflow-x: auto;
    }

    .pagination nav {
        display: block;
        width: 100%;
    }

    .pagination nav > div:first-child {
        display: flex !important;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .pagination nav > div:last-child {
        display: none !important;
    }

    .pagination nav p,
    .pagination nav span,
    .pagination nav a {
        color: #aeb8c9 !important;
        font-size: 13px !important;
    }

    .pagination nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        min-height: 34px;
        padding: 7px 11px;
        margin: 2px;
        border: 1px solid #303541;
        border-radius: 7px;
        background: #151920;
        text-decoration: none !important;
    }

    .pagination nav a:hover {
        background: #492025;
        color: #ff4249 !important;
        border-color: #ff4249;
    }

    .pagination nav span[aria-current="page"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        min-height: 34px;
        padding: 7px 11px;
        margin: 2px;
        background: #ed303b;
        color: white !important;
        border-radius: 7px;
    }

    .pagination svg {
        width: 15px !important;
        height: 15px !important;
        max-width: 15px !important;
        display: inline-block;
    }

</style>

<div class="header">
    <div>
        <h1>Data Perangkat</h1>
        <p class="subtitle">
            Kelola inventaris komputer laboratorium.
        </p>
    </div>

    <div class="admin">Administrator</div>
</div>

<div class="welcome">
    <h2>Computer Inventory Management</h2>
    <p style="margin-top:12px; color:#cbd5e1;">
        Pantau dan kelola seluruh perangkat komputer
        laboratorium melalui LAB CARE.
    </p>
</div>

<div class="stats">

    <div class="stat-card">
        <p>Total Perangkat</p>
        <h2>{{ $perangkat->total() }}</h2>
    </div>

    <div class="stat-card">
        <p>Perangkat Aktif (data halaman ini)</p>
        <h2 class="accent">
            {{ $perangkat->getCollection()->where('status_perangkat', 'Aktif')->count() }}
        </h2>
    </div>

    <div class="stat-card">
        <p>Data Ditampilkan</p>
        <h2>{{ $perangkat->count() }}</h2>
    </div>

</div>

<div class="content-card">

    <div class="content-header">
        <h2>Daftar Komputer</h2>

        <a href="{{ route('perangkat.create') }}" class="btn">
            + Tambah Perangkat
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode Inventaris</th>
                    <th>Jenis / Model</th>
                    <th>Ruangan</th>
                    <th>Prosesor</th>
                    <th>RAM</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($perangkat as $item)
                    <tr>
                        <td>{{ $item->id_perangkat }}</td>
                        <td>{{ $item->kode_inventaris_simulasi }}</td>
                        <td>{{ $item->jenis_model }}</td>
                        <td>{{ $item->nama_ruangan }}</td>
                        <td>{{ $item->prosesor ?? '-' }}</td>
                        <td>{{ $item->ram ?? '-' }}</td>

                        <td>
                            @if($item->status_perangkat == 'Aktif')
                                <span class="status">Aktif</span>
                            @else
                                <span class="status nonaktif">
                                    {{ $item->status_perangkat }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <a class="action"
                               href="{{ route('perangkat.show', $item->id_perangkat) }}">
                                Detail
                            </a>

                            <a class="action"
                               href="{{ route('perangkat.edit', $item->id_perangkat) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('perangkat.destroy', $item->id_perangkat) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus perangkat ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="delete-btn" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada data perangkat komputer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $perangkat->links() }}
    </div>

</div>

@endsection
