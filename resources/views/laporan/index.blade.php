
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Laporan Kerusakan</h1>
        <p>Kelola dan pantau laporan kerusakan perangkat komputer.</p>
    </div>

    <a href="{{ route('laporan.create') }}" class="btn-primary">
        + Tambah Laporan
    </a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="content-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Laporan</th>
                    <th>Perangkat</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                    <tr>
                        <td>{{ $item->id_laporan }}</td>
                        <td>{{ $item->kode_inventaris_simulasi }}</td>
                        <td>{{ $item->nama_pengguna }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>{{ $item->tanggal_laporan_simulasi }}</td>
                        <td>{{ $item->prioritas }}</td>
                        <td>{{ $item->status_laporan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada laporan kerusakan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


<div class="pagination-wrapper">
    <div class="pagination-info">
        Menampilkan {{ $laporan->firstItem() ?? 0 }}
        - {{ $laporan->lastItem() ?? 0 }}
        dari {{ $laporan->total() }} laporan
    </div>

    <div class="pagination-buttons">

        @if ($laporan->onFirstPage())
            <span class="page-btn disabled">« Previous</span>
        @else
            <a href="{{ $laporan->previousPageUrl() }}"
               class="page-btn">« Previous</a>
        @endif

        @foreach ($laporan->getUrlRange(1, $laporan->lastPage()) as $page => $url)
            @if ($page == $laporan->currentPage())
                <span class="page-btn active">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
            @endif
        @endforeach

        @if ($laporan->hasMorePages())
            <a href="{{ $laporan->nextPageUrl() }}"
               class="page-btn">Next »</a>
        @else
            <span class="page-btn disabled">Next »</span>
        @endif

    </div>
</div>

</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 25px;
}
.page-header h1 { color: #fff; margin: 0 0 8px; }
.page-header p { color: #999; margin: 0; }
.btn-primary {
    display: inline-block;
    background: #e32636;
    color: white;
    padding: 11px 17px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}
.btn-primary:hover { background: #bd1e2d; }
.content-card {
    background: #171717;
    border: 1px solid #303030;
    border-radius: 12px;
    padding: 20px;
}
.table-responsive { overflow-x: auto; }
.data-table {
    width: 100%;
    border-collapse: collapse;
    color: #eee;
    min-width: 750px;
}
.data-table th, .data-table td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #303030;
}
.data-table th { color: #aaa; font-size: 13px; }
.data-table td { font-size: 14px; }
.empty-state { text-align: center !important; color: #999; }

.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #303030;
}

.pagination-info {
    color: #999;
    font-size: 13px;
}

.pagination-buttons {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.page-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 38px;
    padding: 9px 12px;
    border: 1px solid #343946;
    border-radius: 7px;
    background: #171b24;
    color: #ddd;
    text-decoration: none;
    font-size: 13px;
    transition: 0.2s;
}

.page-btn:hover {
    background: #401c20;
    border-color: #e32636;
    color: #ff4249;
}

.page-btn.active {
    background: #e32636;
    border-color: #e32636;
    color: white;
}

.page-btn.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

@media (max-width: 600px) {
    .pagination-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }
}

.alert-success {
    background: #173b28;
    color: #9be2b4;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
}
</style>
@endsection
