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
    public function teknisi()
    {
        $idTeknisi = session('pengguna.id_pengguna');

        $totalPekerjaan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->count();

        $pekerjaanSelesai = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Selesai')
            ->count();

        $pekerjaanBerjalan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Dikerjakan')
            ->count();

        $pekerjaanBelum = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Belum Dikerjakan')
            ->count();

        $persentaseSelesai = $totalPekerjaan > 0
            ? round(($pekerjaanSelesai / $totalPekerjaan) * 100)
            : 0;

        return view('teknisi.dashboard', compact(
            'totalPekerjaan',
            'pekerjaanSelesai',
            'pekerjaanBerjalan',
            'pekerjaanBelum',
            'persentaseSelesai'
        ));
    }
}
