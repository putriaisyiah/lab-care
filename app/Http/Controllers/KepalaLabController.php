<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KepalaLabController extends Controller
{
    public function dashboard()
    {
        $totalJadwal = DB::table('jadwal_pemeliharaan')->count();
        $jadwalSelesai = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Selesai')->count();
        $jadwalTerjadwal = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Terjadwal')->count();
        $jadwalDitunda = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Ditunda')->count();

        $perluTindakan = DB::table('detail_pemeliharaan')
            ->where('hasil_pemeriksaan', 'Perlu Tindakan')->count();

        $jadwalTerbaru = $this->jadwalQuery()
            ->orderByDesc('j.tanggal_jadwal_simulasi')
            ->limit(5)
            ->get();

        return view('kepala.dashboard', compact(
            'totalJadwal',
            'jadwalSelesai',
            'jadwalTerjadwal',
            'jadwalDitunda',
            'perluTindakan',
            'jadwalTerbaru'
        ));
    }

    public function jadwal()
    {
        $jadwal = $this->jadwalQuery()
            ->orderByDesc('j.tanggal_jadwal_simulasi')
            ->paginate(10);

        return view('kepala.jadwal-index', compact('jadwal'));
    }

    public function detailJadwal(string $id)
    {
        $item = $this->jadwalQuery()
            ->where('j.id_jadwal', $id)
            ->first();

        abort_if(!$item, 404);

        $detail = DB::table('detail_pemeliharaan')
            ->where('id_jadwal', $id)
            ->orderBy('id_detail')
            ->get();

        return view('kepala.detail-jadwal', compact('item', 'detail'));
    }

    public function detailPemeriksaan(string $id)
    {
        $pemeriksaan = DB::table('detail_pemeliharaan as d')
            ->join('jadwal_pemeliharaan as j', 'd.id_jadwal', '=', 'j.id_jadwal')
            ->join('perangkat as p', 'j.id_perangkat', '=', 'p.id_perangkat')
            ->join('pengguna as u', 'j.id_penanggung_jawab', '=', 'u.id_pengguna')
            ->where('d.id_detail', $id)
            ->select(
                'd.*',
                'j.id_jadwal',
                'j.tanggal_jadwal_simulasi',
                'j.jenis_kegiatan',
                'j.frekuensi',
                'j.status_jadwal',
                'j.catatan as catatan_jadwal',
                'p.kode_inventaris_simulasi',
                'p.jenis_model',
                'u.nama_pengguna'
            )
            ->first();

        abort_if(!$pemeriksaan, 404);

        return view('kepala.detail-pemeriksaan', compact('pemeriksaan'));
    }

    private function jadwalQuery()
    {
        return DB::table('jadwal_pemeliharaan as j')
            ->join('perangkat as p', 'j.id_perangkat', '=', 'p.id_perangkat')
            ->join('pengguna as u', 'j.id_penanggung_jawab', '=', 'u.id_pengguna')
            ->leftJoin('ruangan as r', 'p.id_ruangan', '=', 'r.id_ruangan')
            ->select(
                'j.id_jadwal',
                'j.id_perangkat',
                'j.id_penanggung_jawab',
                'j.tanggal_jadwal_simulasi',
                'j.jenis_kegiatan',
                'j.frekuensi',
                'j.status_jadwal',
                'j.catatan',
                'p.kode_inventaris_simulasi',
                'p.jenis_model',
                'p.status_perangkat',
                'u.nama_pengguna',
                'r.nama_ruangan',
                'r.lokasi'
            );
    }
}
