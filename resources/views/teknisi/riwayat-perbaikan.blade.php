@extends('layouts.app')

@section('title', 'Riwayat Perbaikan | LAB CARE')

@section('content')

<div class="container">

    <h1>Riwayat Perbaikan</h1>
    <p>Daftar seluruh pekerjaan perbaikan perangkat laboratorium yang telah ditangani.</p>

    {{-- RINGKASAN PEKERJAAN --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 25px;">

        <div class="card" style="padding: 20px;">
            <p>Total Pekerjaan</p>
            <h2>{{ $totalPekerjaan }}</h2>
        </div>

        <div class="card" style="padding: 20px;">
            <p>Pekerjaan Selesai</p>
            <h2 style="color: #16a34a;">{{ $pekerjaanSelesai }}</h2>
        </div>

        <div class="card" style="padding: 20px;">
            <p>Pekerjaan Berjalan</p>
            <h2 style="color: #d97706;">{{ $pekerjaanBerjalan }}</h2>
        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="card" style="padding: 20px; margin-top: 25px;">

        <h3>Riwayat Pekerjaan Anda</h3>

        @if($riwayat->isEmpty())

            <div style="padding: 35px; text-align: center;">
                <p>Belum ada riwayat pekerjaan perbaikan.</p>
            </div>

        @else

            <div style="overflow-x: auto; margin-top: 15px;">

                <table style="width: 100%; border-collapse: collapse;">

                    <thead>
                        <tr>
                            <th style="padding: 12px; text-align: left;">ID Tugas</th>
                            <th style="padding: 12px; text-align: left;">ID Laporan</th>
                            <th style="padding: 12px; text-align: left;">Perangkat</th>
                            <th style="padding: 12px; text-align: left;">Tanggal</th>
                            <th style="padding: 12px; text-align: left;">Tindakan</th>
                            <th style="padding: 12px; text-align: left;">Hasil</th>
                            <th style="padding: 12px; text-align: left;">Status</th>
                            <th style="padding: 12px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($riwayat as $item)

                            <tr>
                                <td style="padding: 12px;">
                                    {{ $item->id_tindakan }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $item->id_laporan }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $item->kode_inventaris_simulasi }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $item->tanggal_tindakan_simulasi }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $item->tindakan_yang_dilakukan ?: '-' }}
                                </td>

                                <td style="padding: 12px;">
                                    {{ $item->hasil_tindakan ?: '-' }}
                                </td>

                                <td style="padding: 12px;">
                                    @if($item->status_tindakan === 'Selesai')
                                        <span style="color: #16a34a; font-weight: bold;">
                                            Selesai
                                        </span>
                                    @elseif($item->status_tindakan === 'Dikerjakan')
                                        <span style="color: #d97706; font-weight: bold;">
                                            Dikerjakan
                                        </span>
                                    @else
                                        <span style="color: #64748b; font-weight: bold;">
                                            Belum Dikerjakan
                                        </span>
                                    @endif
                                </td>

                                {{-- TOMBOL DETAIL TUGAS --}}
                                <td style="padding: 12px; text-align: center;">
                                    <a href="{{ route('teknisi.tugas.show', $item->id_tindakan) }}"
                                       style="display: inline-block; padding: 8px 12px; background: #ef3340; color: white; text-decoration: none; border-radius: 6px;">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div style="margin-top: 20px;">
                {{ $riwayat->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
