<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatPerbaikanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil identitas teknisi dari session login
        $pengguna = $request->session()->get('pengguna');

        $idTeknisi = $pengguna['id_pengguna'];

        // Mengambil seluruh riwayat tindakan teknisi
        $riwayat = DB::table('tindakan_perbaikan')
            ->join(
                'laporan_kerusakan',
                'tindakan_perbaikan.id_laporan',
                '=',
                'laporan_kerusakan.id_laporan'
            )
            ->join(
                'perangkat',
                'laporan_kerusakan.id_perangkat',
                '=',
                'perangkat.id_perangkat'
            )
            ->where('tindakan_perbaikan.id_teknisi', $idTeknisi)
            ->select(
                'tindakan_perbaikan.*',
                'laporan_kerusakan.id_laporan',
                'laporan_kerusakan.prioritas',
                'perangkat.kode_inventaris_simulasi'
            )
            ->orderByDesc('tindakan_perbaikan.tanggal_tindakan_simulasi')
            ->paginate(10);

        // Menghitung jumlah pekerjaan teknisi
        $totalPekerjaan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->count();

        // Menghitung pekerjaan yang sudah selesai
        $pekerjaanSelesai = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Selesai')
            ->count();

        // Menghitung pekerjaan yang belum selesai
        $pekerjaanBerjalan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', '!=', 'Selesai')
            ->count();

        return view('teknisi.riwayat-perbaikan', compact(
            'riwayat',
            'totalPekerjaan',
            'pekerjaanSelesai',
            'pekerjaanBerjalan'
        ));
    }
}
