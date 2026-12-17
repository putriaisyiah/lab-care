<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DaftarTugasPerbaikanController extends Controller
{
    public function index()
    {
        $idTeknisi = session('pengguna.id_pengguna');

        // Ambil seluruh tugas milik teknisi yang sedang login.
        $tugas = DB::table('tindakan_perbaikan')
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
                'tindakan_perbaikan.tanggal_target_selesai',
                'laporan_kerusakan.gejala',
                'laporan_kerusakan.prioritas',
                'perangkat.kode_inventaris_simulasi'
            )
            ->orderByDesc('tindakan_perbaikan.tanggal_tindakan_simulasi')
            ->get();

        // Statistik dihitung dari seluruh tugas teknisi, bukan hanya halaman tertentu.
        $totalTugas = $tugas->count();

        $jumlahSelesai = $tugas
            ->where('status_tindakan', 'Selesai')
            ->count();

        $jumlahDikerjakan = $tugas
            ->where('status_tindakan', 'Dikerjakan')
            ->count();

        $jumlahBelum = $tugas
            ->where('status_tindakan', 'Belum Dikerjakan')
            ->count();

        return view('teknisi.daftar-tugas.index', compact(
            'tugas',
            'totalTugas',
            'jumlahSelesai',
            'jumlahDikerjakan',
            'jumlahBelum'
        ));
    }
}
