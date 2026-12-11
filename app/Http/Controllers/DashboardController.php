<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPerangkat = DB::table('perangkat')->count();
        $totalRuangan = DB::table('ruangan')->count();
        $totalLaporan = DB::table('laporan_kerusakan')->count();

        $laporanMenunggu = DB::table('laporan_kerusakan')
            ->where('status_laporan', 'Menunggu')
            ->count();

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
            ->orderByDesc('tanggal_laporan_simulasi')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPerangkat',
            'totalRuangan',
            'totalLaporan',
            'laporanMenunggu',
            'laporanTerbaru'
        ));
    }
}
