<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeknisiDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil identitas teknisi yang sedang login
        $pengguna = $request->session()->get('pengguna');
        $idTeknisi = $pengguna['id_pengguna'];

        // Total pekerjaan teknisi
        $totalPekerjaan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->count();

        // Pekerjaan yang sudah selesai
        $pekerjaanSelesai = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Selesai')
            ->count();

        // Pekerjaan yang masih berjalan
        $pekerjaanBerjalan = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Dikerjakan')
            ->count();

        // Pekerjaan yang belum dikerjakan
        $pekerjaanBelum = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi)
            ->where('status_tindakan', 'Belum Dikerjakan')
            ->count();

        // Persentase pekerjaan yang sudah selesai
        $persentaseSelesai = $totalPekerjaan > 0
            ? round(($pekerjaanSelesai / $totalPekerjaan) * 100)
            : 0;

        // Aktivitas penanganan terbaru
        $aktivitasTerbaru = DB::table('tindakan_perbaikan')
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
                'perangkat.kode_inventaris_simulasi'
            )
            ->orderByDesc('tindakan_perbaikan.tanggal_tindakan_simulasi')
            ->limit(5)
            ->get();

        return view('teknisi.dashboard', compact(
            'pengguna',
            'totalPekerjaan',
            'pekerjaanSelesai',
            'pekerjaanBerjalan',
            'pekerjaanBelum',
            'persentaseSelesai',
            'aktivitasTerbaru'

        ));
    }
}
