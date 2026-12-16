
@extends('layouts.pengguna')

@section('title', 'Solusi dan Panduan - LAB CARE')

@push('styles')
<style>
    .guide-hero {
        padding: 35px;
        border-radius: 20px;
        background: linear-gradient(115deg, #491a22, #191c26);
        border: 1px solid #69303a;
        margin-bottom: 30px;
    }

    .guide-hero span {
        color: #ff9ba0;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .guide-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 30px;
        margin: 13px 0;
    }

    .guide-hero p {
        color: #d2c4c8;
        line-height: 1.7;
        max-width: 650px;
    }

    .search-box {
        background: #151922;
        border: 1px solid #292f3a;
        padding: 22px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .search-box form {
        display: flex;
        gap: 12px;
    }

    .search-box input {
        flex: 1;
        min-width: 0;
        padding: 13px 15px;
        border: 1px solid #394252;
        border-radius: 9px;
        background: #0d1118;
        color: white;
        outline: none;
    }

    .search-box input:focus {
        border-color: #ed303b;
    }

    .search-box button {
        padding: 12px 20px;
        background: #ed303b;
        border: none;
        border-radius: 9px;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }

    .reset-search {
        display: inline-block;
        margin-top: 12px;
        color: #ff858b;
        font-size: 12px;
    }

    .category-list {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 28px;
    }

    .category-item {
        padding: 8px 13px;
        border: 1px solid #343b49;
        border-radius: 20px;
        background: #151922;
        color: #b9c3d2;
        font-size: 12px;
    }

    .guide-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .guide-heading h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 21px;
    }

    .guide-heading p {
        color: #8792a3;
        font-size: 13px;
        margin-top: 5px;
    }

    .guide-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .guide-card {
        background: #151922;
        border: 1px solid #292f3a;
        border-radius: 15px;
        padding: 23px;
        transition: .2s;
    }

    .guide-card:hover {
        transform: translateY(-3px);
        border-color: #71343d;
    }

    .guide-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
    }

    .guide-category {
        color: #ff858b;
        background: #3c2027;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .guide-id {
        color: #758194;
        font-size: 11px;
    }

    .guide-card h3 {
        font-size: 17px;
        margin-bottom: 17px;
        line-height: 1.5;
    }

    .guide-label {
        display: block;
        color: #ff858b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 8px;
    }

    .guide-description {
        color: #aab4c3;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 19px;
    }

    .guide-role {
        padding-top: 14px;
        border-top: 1px solid #303744;
        color: #8792a3;
        font-size: 12px;
    }

    .guide-role strong {
        color: #e5e9ef;
    }

    .empty-state {
        background: #151922;
        border: 1px dashed #394252;
        border-radius: 15px;
        padding: 45px 20px;
        text-align: center;
        color: #9aa5b5;
    }


.pagination-area {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.custom-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.page-link {
    min-width: 38px;
    height: 38px;
    padding: 0 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #343b49;
    border-radius: 8px;
    background: #151922;
    color: #cbd5e1;
    font-size: 13px;
    text-decoration: none;
    transition: .2s;
}

.page-link:hover {
    background: #3c2027;
    border-color: #ed303b;
    color: white;
}

.page-link.active {
    background: #ed303b;
    border-color: #ed303b;
    color: white;
    font-weight: 700;
}

.page-link.disabled {
    opacity: .35;
    pointer-events: none;
}

.pagination-info {
    text-align: center;
    color: #8490a1;
    font-size: 12px;
    margin-bottom: 13px;
}

@media (max-width: 480px) {
    .custom-pagination {
        gap: 5px;
    }

    .page-link {
        min-width: 34px;
        height: 34px;
        padding: 0 9px;
    }
}

    @media (max-width: 700px) {
        .guide-grid {
            grid-template-columns: 1fr;
        }

        .guide-hero {
            padding: 25px;
        }

        .guide-hero h1 {
            font-size: 25px;
        }

        .search-box form {
            flex-direction: column;
        }

        .search-box button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="guide-hero">
    <span>USER PORTAL / PUSAT BANTUAN</span>

    <h1>Solusi dan Panduan</h1>

    <p>
        Temukan informasi dan langkah penanganan awal
        untuk berbagai masalah perangkat laboratorium.
        Cari gejala kerusakan yang kamu alami sebelum
        mengirimkan laporan kepada teknisi.
    </p>
</section>

{{-- PENCARIAN --}}
<section class="search-box">

    <form action="{{ route('pengguna.solusi-panduan') }}" method="GET">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari gejala, kategori, atau solusi..."
        >

        <button type="submit">
            Cari Panduan
        </button>

    </form>

    @if ($search)
        <a href="{{ route('pengguna.solusi-panduan') }}"
           class="reset-search">
            ✕ Hapus pencarian
        </a>
    @endif

</section>

{{-- KATEGORI --}}
<div class="category-list">
    @foreach ($kategori as $item)
        <span class="category-item">
            {{ $item }}
        </span>
    @endforeach
</div>

{{-- DAFTAR PANDUAN --}}
<section>

    <div class="guide-heading">
        <div>
            <h2>Panduan Penanganan</h2>
            <p>
                Menampilkan {{ $panduan->total() }} panduan
                yang tersedia.
            </p>
        </div>
    </div>

    @if ($panduan->isEmpty())

        <div class="empty-state">
            <h3>Belum Ada Panduan yang Cocok</h3>

            <p style="margin-top: 10px;">
                Coba gunakan kata kunci pencarian yang berbeda.
            </p>
        </div>

    @else

        <div class="guide-grid">

            @foreach ($panduan as $item)

                <article class="guide-card">

                    <div class="guide-top">

                        <span class="guide-category">
                            {{ $item->kategori }}
                        </span>

                        <span class="guide-id">
                            {{ $item->id_solusi }}
                        </span>

                    </div>

                    <h3>
                        {{ $item->kata_kunci_gejala }}
                    </h3>

                    <span class="guide-label">
                        Langkah Awal Penanganan
                    </span>

                    <p class="guide-description">
                        {{ $item->langkah_awal_penanganan }}
                    </p>

                    <div class="guide-role">
                        Disarankan ditangani oleh:
                        <strong>
                            {{ $item->peran_yang_disarankan }}
                        </strong>
                    </div>

                </article>

            @endforeach

        </div>


<div class="pagination-area">
    <div>

        <div class="pagination-info">
            Menampilkan {{ $panduan->firstItem() }}
            sampai {{ $panduan->lastItem() }}
            dari {{ $panduan->total() }} panduan
        </div>

        <div class="custom-pagination">

            {{-- Tombol Sebelumnya --}}
            <a href="{{ $panduan->previousPageUrl() ?? '#' }}"
               class="page-link {{ $panduan->onFirstPage() ? 'disabled' : '' }}">
                &laquo;
            </a>

            {{-- Nomor halaman --}}
            @foreach ($panduan->getUrlRange(1, $panduan->lastPage()) as $page => $url)

                <a href="{{ $url }}"
                   class="page-link {{ $panduan->currentPage() == $page ? 'active' : '' }}">
                    {{ $page }}
                </a>

            @endforeach

            {{-- Tombol Berikutnya --}}
            <a href="{{ $panduan->nextPageUrl() ?? '#' }}"
               class="page-link {{ $panduan->hasMorePages() ? '' : 'disabled' }}">
                &raquo;
            </a>

        </div>

    </div>
</div>


    @endif

</section>

@endsection
