<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $totalLaporan = DB::table('laporan_kerusakan')->count();

        $rekapStatus = DB::table('laporan_kerusakan')
            ->select('status_laporan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_laporan')
            ->get();

        $teknisi = DB::table('pengguna')
            ->where('peran', 'Teknisi')
            ->where('status', 'Aktif')
            ->orderBy('nama_pengguna')
            ->get(['id_pengguna', 'nama_pengguna']);

        $query = DB::table('laporan_kerusakan')
            ->join('perangkat', 'laporan_kerusakan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->join('pengguna', 'laporan_kerusakan.id_pelapor', '=', 'pengguna.id_pengguna')
            ->join('kategori_kerusakan', 'laporan_kerusakan.id_kategori', '=', 'kategori_kerusakan.id_kategori')
            ->leftJoin('tindakan_perbaikan', 'laporan_kerusakan.id_laporan', '=', 'tindakan_perbaikan.id_laporan')
            ->leftJoin('pengguna as teknisi', 'tindakan_perbaikan.id_teknisi', '=', 'teknisi.id_pengguna')
            ->select(
                'laporan_kerusakan.*',
                'perangkat.kode_inventaris_simulasi',
                'pengguna.nama_pengguna',
                'kategori_kerusakan.nama_kategori',
                'tindakan_perbaikan.id_tindakan',
                'tindakan_perbaikan.id_teknisi',
                'tindakan_perbaikan.tanggal_target_selesai',
                'teknisi.nama_pengguna as nama_teknisi'
            );

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'laporan_kerusakan.tanggal_laporan_simulasi',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'laporan_kerusakan.tanggal_laporan_simulasi',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'laporan_kerusakan.status_laporan',
                $request->status
            );
        }

        $laporan = $query
            ->orderByDesc('laporan_kerusakan.tanggal_laporan_simulasi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.laporan.index', compact(
            'totalLaporan',
            'rekapStatus',
            'laporan',
            'teknisi'
        ));
    }

    public function tugaskan(Request $request, $id)
    {
        $laporan = DB::table('laporan_kerusakan')
            ->where('id_laporan', $id)
            ->first();

        abort_if(!$laporan, 404);

        $validated = $request->validate([
            'id_teknisi' => [
                'required',
                'exists:pengguna,id_pengguna',
            ],
            'tanggal_target_selesai' => [
                'required',
                'date',
                'after_or_equal:' . $laporan->tanggal_laporan_simulasi,
            ],
        ]);

        $validTeknisi = DB::table('pengguna')
            ->where('id_pengguna', $validated['id_teknisi'])
            ->where('peran', 'Teknisi')
            ->where('status', 'Aktif')
            ->exists();

        if (!$validTeknisi) {
            throw ValidationException::withMessages([
                'id_teknisi' => 'Pilih akun teknisi yang aktif.',
            ]);
        }

        DB::transaction(function () use ($id, $validated) {

            $tindakan = DB::table('tindakan_perbaikan')
                ->where('id_laporan', $id)
                ->first();

            if ($tindakan) {

                // Perbarui penugasan yang sudah ada.
                DB::table('tindakan_perbaikan')
                    ->where('id_tindakan', $tindakan->id_tindakan)
                    ->update([
                        'id_teknisi' => $validated['id_teknisi'],
                        'tanggal_target_selesai' => $validated['tanggal_target_selesai'],
                    ]);

            } else {

                // Buat nomor tindakan berikutnya.
                $lastId = DB::table('tindakan_perbaikan')
                    ->orderByDesc('id_tindakan')
                    ->lockForUpdate()
                    ->value('id_tindakan');

                $nextNumber = $lastId
                    ? ((int) substr($lastId, 3)) + 1
                    : 1;

                $idTindakan = 'TP-' . str_pad(
                    $nextNumber,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                // Simpan penugasan beserta nilai awal kolom wajib.
                DB::table('tindakan_perbaikan')->insert([
                    'id_tindakan' => $idTindakan,
                    'id_laporan' => $id,
                    'id_teknisi' => $validated['id_teknisi'],
                    'tanggal_tindakan_simulasi' => now()->toDateString(),
                    'tanggal_target_selesai' => $validated['tanggal_target_selesai'],

                    'dugaan_penyebab' => '',
                    'tindakan_yang_dilakukan' => '',
                    'hasil_tindakan' => '',
                    'status_tindakan' => 'Belum Dikerjakan',
                    'biaya_simulasi_Rp' => 0,
                ]);
            }

            DB::table('laporan_kerusakan')
                ->where('id_laporan', $id)
                ->update([
                    'status_laporan' => 'Dalam Proses',
                ]);
        });

        return redirect()
            ->route('admin.laporan')
            ->with(
                'success',
                'Teknisi dan target penyelesaian berhasil ditugaskan.'
            );
    }
}
