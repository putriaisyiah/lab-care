<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DaftarTugasPerbaikanController extends Controller
{
    public function index()
    {
        $idTeknisi = session('pengguna.id_pengguna');

        $tugas = DB::table('tindakan_perbaikan')
            ->join('laporan_kerusakan', 'tindakan_perbaikan.id_laporan', '=', 'laporan_kerusakan.id_laporan')
            ->join('perangkat', 'laporan_kerusakan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->where('tindakan_perbaikan.id_teknisi', $idTeknisi)
            ->select(
                'tindakan_perbaikan.*',
                'laporan_kerusakan.gejala',
                'laporan_kerusakan.prioritas',
                'perangkat.kode_inventaris_simulasi'
            )
            ->orderBy('tindakan_perbaikan.tanggal_tindakan_simulasi', 'desc')
            ->get();

        return view('teknisi.daftar-tugas.index', compact('tugas'));
    }
}
