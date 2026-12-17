<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeknisiDashboardController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = $request->session()->get('pengguna');

        abort_if(
            !$pengguna || empty($pengguna['id_pengguna']),
            403
        );

        $idTeknisi = $pengguna['id_pengguna'];

        $queryTugas = DB::table('tindakan_perbaikan')
            ->where('id_teknisi', $idTeknisi);

        // Statistik pekerjaan
        $totalPekerjaan = (clone $queryTugas)->count();

        $pekerjaanSelesai = (clone $queryTugas)
            ->where('status_tindakan', 'Selesai')
            ->count();

        $pekerjaanBerjalan = (clone $queryTugas)
            ->where('status_tindakan', 'Dikerjakan')
            ->count();

        $pekerjaanBelum = (clone $queryTugas)
            ->where('status_tindakan', 'Belum Dikerjakan')
            ->count();

        $persentaseSelesai = $totalPekerjaan > 0
            ? round(($pekerjaanSelesai / $totalPekerjaan) * 100)
            : 0;

        // Pekerjaan aktif yang melewati target
        $pekerjaanTerlambat = (clone $queryTugas)
            ->whereIn('status_tindakan', [
                'Belum Dikerjakan',
                'Dikerjakan',
            ])
            ->whereNotNull('tanggal_target_selesai')
            ->whereDate('tanggal_target_selesai', '<', now()->toDateString())
            ->count();

        // Total biaya perbaikan
        $totalBiayaPerbaikan = (clone $queryTugas)
            ->sum('biaya_simulasi_Rp');

        // Pekerjaan selesai tepat waktu
        $pekerjaanSelesaiTepatWaktu = (clone $queryTugas)
            ->where('status_tindakan', 'Selesai')
            ->whereNotNull('tanggal_selesai_simulasi')
            ->whereNotNull('tanggal_target_selesai')
            ->whereDate(
                'tanggal_selesai_simulasi',
                '<=',
                DB::raw('tanggal_target_selesai')
            )
            ->count();

        // Pekerjaan selesai terlambat
        $pekerjaanSelesaiTerlambat = (clone $queryTugas)
            ->where('status_tindakan', 'Selesai')
            ->whereNotNull('tanggal_selesai_simulasi')
            ->whereNotNull('tanggal_target_selesai')
            ->whereDate(
                'tanggal_selesai_simulasi',
                '>',
                DB::raw('tanggal_target_selesai')
            )
            ->count();

        // Jumlah pekerjaan selesai yang memiliki tanggal target
        $totalPekerjaanDenganTarget = $pekerjaanSelesaiTepatWaktu
            + $pekerjaanSelesaiTerlambat;

        // Persentase ketepatan waktu
        $persentaseTepatWaktu = $totalPekerjaanDenganTarget > 0
            ? round(
                ($pekerjaanSelesaiTepatWaktu / $totalPekerjaanDenganTarget) * 100
            )
            : 0;

        // Rata-rata durasi penyelesaian dalam hari
        $rataRataHariPenyelesaian = (clone $queryTugas)
            ->where('status_tindakan', 'Selesai')
            ->whereNotNull('tanggal_tindakan_simulasi')
            ->whereNotNull('tanggal_selesai_simulasi')
            ->selectRaw(
                'ROUND(AVG(DATEDIFF(tanggal_selesai_simulasi, tanggal_tindakan_simulasi)), 1) as rata_rata'
            )
            ->value('rata_rata');

        $rataRataHariPenyelesaian =
            $rataRataHariPenyelesaian ?? 0;

        // Aktivitas terbaru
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
                'laporan_kerusakan.prioritas',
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
            'pekerjaanTerlambat',
            'totalBiayaPerbaikan',
            'pekerjaanSelesaiTepatWaktu',
            'pekerjaanSelesaiTerlambat',
            'totalPekerjaanDenganTarget',
            'persentaseTepatWaktu',
            'rataRataHariPenyelesaian',
            'aktivitasTerbaru'
        ));
    }
}
