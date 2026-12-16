<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggunaDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil identitas pengguna yang sedang login
        $pengguna = $request->session()->get('pengguna');

        // Menghitung seluruh laporan milik pengguna
        $totalLaporan = DB::table('laporan_kerusakan')
            ->where('id_pelapor', $pengguna['id_pengguna'])
            ->count();

        // Menghitung laporan yang masih menunggu
        $laporanMenunggu = DB::table('laporan_kerusakan')
            ->where('id_pelapor', $pengguna['id_pengguna'])
            ->where('status_laporan', 'Menunggu')
            ->count();

        // Menghitung jumlah laporan berdasarkan status
        $jumlahPerStatus = DB::table('laporan_kerusakan')
            ->select('status_laporan', DB::raw('COUNT(*) as jumlah'))
            ->where('id_pelapor', $pengguna['id_pengguna'])
            ->groupBy('status_laporan')
            ->get();

        // Mengambil lima laporan terbaru milik pengguna
        $laporanTerbaru = DB::table('laporan_kerusakan')
            ->join(
                'perangkat',
                'laporan_kerusakan.id_perangkat',
                '=',
                'perangkat.id_perangkat'
            )
            ->join(
                'kategori_kerusakan',
                'laporan_kerusakan.id_kategori',
                '=',
                'kategori_kerusakan.id_kategori'
            )
            ->select(
                'laporan_kerusakan.*',
                'perangkat.kode_inventaris_simulasi',
                'kategori_kerusakan.nama_kategori'
            )
            ->where('laporan_kerusakan.id_pelapor', $pengguna['id_pengguna'])
            ->orderByDesc('tanggal_laporan_simulasi')
            ->limit(5)
            ->get();

        return view('pengguna.dashboard', compact(
            'pengguna',
            'totalLaporan',
            'laporanMenunggu',
            'jumlahPerStatus',
            'laporanTerbaru'
        ));
    }
}
