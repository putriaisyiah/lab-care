<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HasilPemeliharaanController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. DATA JADWAL PEMELIHARAAN
        // ==========================================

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

        // ==========================================
        // 2. DETAIL PEMERIKSAAN
        // ==========================================

        $detail = DB::table('detail_pemeliharaan')
            ->whereIn('id_jadwal', $jadwal->pluck('id_jadwal'))
            ->get()
            ->groupBy('id_jadwal');

        // ==========================================
        // 3. STATISTIK PEMELIHARAAN
        // ==========================================

        $totalJadwal = DB::table('jadwal_pemeliharaan')
            ->count();

        $jadwalSelesai = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Selesai')
            ->count();

        $jadwalTerjadwal = DB::table('jadwal_pemeliharaan')
            ->where('status_jadwal', 'Terjadwal')
            ->count();

        // ==========================================
        // 4. EVALUASI KINERJA SELURUH TEKNISI
        // ==========================================

        $kinerjaTeknisi = DB::table('pengguna as u')
            ->leftJoin(
                'tindakan_perbaikan as t',
                'u.id_pengguna',
                '=',
                't.id_teknisi'
            )
            ->where('u.peran', 'Teknisi')
            ->select(
                'u.id_pengguna',
                'u.nama_pengguna',

                DB::raw('COUNT(t.id_tindakan) as total_pekerjaan'),

                DB::raw("
                    SUM(
                        CASE
                            WHEN t.status_tindakan = 'Selesai'
                            THEN 1 ELSE 0
                        END
                    ) as pekerjaan_selesai
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN t.status_tindakan = 'Dikerjakan'
                            THEN 1 ELSE 0
                        END
                    ) as pekerjaan_berjalan
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN t.status_tindakan = 'Belum Dikerjakan'
                            THEN 1 ELSE 0
                        END
                    ) as pekerjaan_belum
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN t.status_tindakan = 'Selesai'
                            AND t.tanggal_selesai_simulasi IS NOT NULL
                            AND t.tanggal_target_selesai IS NOT NULL
                            AND t.tanggal_selesai_simulasi <= t.tanggal_target_selesai
                            THEN 1 ELSE 0
                        END
                    ) as selesai_tepat_waktu
                "),

                DB::raw("
                    SUM(
                        CASE
                            WHEN t.status_tindakan = 'Selesai'
                            AND t.tanggal_selesai_simulasi IS NOT NULL
                            AND t.tanggal_target_selesai IS NOT NULL
                            AND t.tanggal_selesai_simulasi > t.tanggal_target_selesai
                            THEN 1 ELSE 0
                        END
                    ) as selesai_terlambat
                "),

                DB::raw("
                    COALESCE(
                        ROUND(
                            AVG(
                                CASE
                                    WHEN t.status_tindakan = 'Selesai'
                                    AND t.tanggal_tindakan_simulasi IS NOT NULL
                                    AND t.tanggal_selesai_simulasi IS NOT NULL
                                    THEN DATEDIFF(
                                        t.tanggal_selesai_simulasi,
                                        t.tanggal_tindakan_simulasi
                                    )
                                    ELSE NULL
                                END
                            ),
                            1
                        ),
                        0
                    ) as rata_rata_hari
                "),

                DB::raw("
                    COALESCE(SUM(t.biaya_simulasi_Rp), 0)
                    as total_biaya
                ")
            )
            ->groupBy(
                'u.id_pengguna',
                'u.nama_pengguna'
            )
            ->orderBy('u.nama_pengguna')
            ->get();

        // Hitung persentase ketepatan waktu setiap teknisi
        $kinerjaTeknisi = $kinerjaTeknisi->map(function ($teknisi) {

            $totalDenganTarget =
                $teknisi->selesai_tepat_waktu
                + $teknisi->selesai_terlambat;

            $teknisi->persentase_tepat_waktu = $totalDenganTarget > 0
                ? round(
                    ($teknisi->selesai_tepat_waktu / $totalDenganTarget) * 100
                )
                : 0;

            return $teknisi;
        });

        // ==========================================
        // 5. TOTAL EVALUASI SELURUH TEKNISI
        // ==========================================

        $totalTeknisi = $kinerjaTeknisi->count();

        $totalPekerjaanTeknisi = $kinerjaTeknisi->sum('total_pekerjaan');

        $totalPekerjaanSelesai = $kinerjaTeknisi->sum('pekerjaan_selesai');

        $totalSelesaiTepatWaktu = $kinerjaTeknisi->sum('selesai_tepat_waktu');

        $totalSelesaiTerlambat = $kinerjaTeknisi->sum('selesai_terlambat');

        $totalBiayaTeknisi = $kinerjaTeknisi->sum('total_biaya');

        $totalPekerjaanDenganTarget =
            $totalSelesaiTepatWaktu + $totalSelesaiTerlambat;

        $persentaseKetepatanWaktu = $totalPekerjaanDenganTarget > 0
            ? round(
                ($totalSelesaiTepatWaktu / $totalPekerjaanDenganTarget) * 100
            )
            : 0;

        // ==========================================
        // 6. KIRIM DATA KE HALAMAN KEPALA LAB
        // ==========================================

        return view('kepala.hasil-pemeliharaan', compact(
            'jadwal',
            'detail',
            'totalJadwal',
            'jadwalSelesai',
            'jadwalTerjadwal',
            'kinerjaTeknisi',
            'totalTeknisi',
            'totalPekerjaanTeknisi',
            'totalPekerjaanSelesai',
            'totalSelesaiTepatWaktu',
            'totalSelesaiTerlambat',
            'totalBiayaTeknisi',
            'persentaseKetepatanWaktu'
        ));
    }
}
