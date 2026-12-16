<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HasilPemeliharaanController extends Controller
{
    public function index()
    {
        // Mengambil seluruh jadwal pemeliharaan
        $jadwal = DB::table('jadwal_pemeliharaan as j')
            ->join('perangkat as p', 'j.id_perangkat', '=', 'p.id_perangkat')
            ->join('pengguna as u', 'j.id_penanggung_jawab', '=', 'u.id_pengguna')
            ->select(
                'j.id_jadwal',
                'j.tanggal_jadwal_simulasi',
                'j.jenis_kegiatan',
                'j.frekuensi',
                'j.status_jadwal',
                'j.catatan',
                'p.kode_inventaris_simulasi',
                'p.jenis_model',
                'u.nama_pengguna'
            )
            ->orderByDesc('j.tanggal_jadwal_simulasi')
            ->paginate(10);

        // Mengambil detail pemeriksaan untuk jadwal yang tampil
        $detail = DB::table('detail_pemeliharaan')
            ->whereIn('id_jadwal', $jadwal->pluck('id_jadwal'))
            ->get()
            ->groupBy('id_jadwal');

        // Statistik pemeliharaan
        $totalJadwal = DB::table('jadwal_pemeliharaan')->count();

        $jadwalSelesai = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Selesai')
            ->count();

        $jadwalTerjadwal = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Terjadwal')
            ->count();

        return view('kepala.hasil-pemeliharaan', compact(
            'jadwal',
            'detail',
            'totalJadwal',
            'jadwalSelesai',
            'jadwalTerjadwal'
        ));
    }
}
