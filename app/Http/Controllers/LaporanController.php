<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Menghitung seluruh laporan
        $totalLaporan = DB::table('laporan_kerusakan')->count();

        // 2. Menghitung jumlah laporan berdasarkan status
        $rekapStatus = DB::table('laporan_kerusakan')
            ->select(
                'status_laporan',
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('status_laporan')
            ->get();

        // 3. Mengambil data laporan dan menghubungkan tabel terkait
        $query = DB::table('laporan_kerusakan')
            ->join(
                'perangkat',
                'laporan_kerusakan.id_perangkat',
                '=',
                'perangkat.id_perangkat'
            )
            ->join(
                'pengguna',
                'laporan_kerusakan.id_pelapor',
                '=',
                'pengguna.id_pengguna'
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
                'pengguna.nama_pengguna',
                'kategori_kerusakan.nama_kategori'
            );

        // 4. Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'laporan_kerusakan.tanggal_laporan_simulasi',
                '>=',
                $request->tanggal_mulai
            );
        }

        // 5. Filter berdasarkan tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'laporan_kerusakan.tanggal_laporan_simulasi',
                '<=',
                $request->tanggal_akhir
            );
        }

        // 6. Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where(
                'laporan_kerusakan.status_laporan',
                $request->status
            );
        }

        // 7. Mengurutkan laporan dari tanggal terbaru
        $laporan = $query
            ->orderByDesc(
                'laporan_kerusakan.tanggal_laporan_simulasi'
            )
            ->paginate(10)
            ->withQueryString();

        // 8. Mengirim data ke halaman Laporan Admin
        return view('admin.laporan.index', compact(
            'totalLaporan',
            'rekapStatus',
            'laporan'
        ));
    }
}
