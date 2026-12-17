<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DetailTugasPerbaikanController extends Controller
{
    // Menampilkan detail tugas perbaikan
    public function show($id)
    {
        $idTeknisi = session('pengguna.id_pengguna');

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
            ->where('tindakan_perbaikan.id_tindakan', $id)
            ->where('tindakan_perbaikan.id_teknisi', $idTeknisi)
            ->select(
                'tindakan_perbaikan.*',
                'laporan_kerusakan.id_laporan',
                'laporan_kerusakan.gejala',
                'laporan_kerusakan.prioritas',
                'laporan_kerusakan.catatan as catatan_laporan',
                'laporan_kerusakan.foto_kerusakan',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model'
            )
            ->first();

        abort_if(!$tugas, 404);

        return view('teknisi.daftar-tugas.show', compact('tugas'));
    }

    // Memperbarui data penanganan tugas
    public function update(Request $request, $id)
    {
        $idTeknisi = session('pengguna.id_pengguna');

        // Pastikan tugas milik teknisi yang login
        $tugas = DB::table('tindakan_perbaikan')
            ->where('id_tindakan', $id)
            ->where('id_teknisi', $idTeknisi)
            ->first();

        abort_if(!$tugas, 404);

        // Validasi input
        $validated = $request->validate([
            'dugaan_penyebab' => [
                'nullable',
                'string',
            ],

            'tindakan_yang_dilakukan' => [
                'nullable',
                'string',
            ],

            'hasil_tindakan' => [
                'nullable',
                'string',
            ],

            'biaya_simulasi_Rp' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'status_tindakan' => [
                'required',
                Rule::in([
                    'Belum Dikerjakan',
                    'Dikerjakan',
                    'Selesai',
                ]),
            ],
        ]);

        $validated['biaya_simulasi_Rp'] =
            $validated['biaya_simulasi_Rp'] ?? 0;

        DB::transaction(function () use (
            $validated,
            $id,
            $idTeknisi,
            $tugas
        ) {
            // Simpan tanggal aktual ketika tugas selesai.
            $tanggalSelesai = $validated['status_tindakan'] === 'Selesai'
                ? now()->toDateString()
                : null;

            // Perbarui tindakan perbaikan.
            DB::table('tindakan_perbaikan')
                ->where('id_tindakan', $id)
                ->where('id_teknisi', $idTeknisi)
                ->update([
                    'dugaan_penyebab' =>
                        $validated['dugaan_penyebab'] ?? '',

                    'tindakan_yang_dilakukan' =>
                        $validated['tindakan_yang_dilakukan'] ?? '',

                    'hasil_tindakan' =>
                        $validated['hasil_tindakan'] ?? '',

                    'biaya_simulasi_Rp' =>
                        $validated['biaya_simulasi_Rp'],

                    'status_tindakan' =>
                        $validated['status_tindakan'],

                    // Gunakan kolom yang dibaca evaluasi.
                    'tanggal_selesai_simulasi' => $tanggalSelesai,
                ]);

            // Sinkronisasi status laporan.
            $statusLaporan = match ($validated['status_tindakan']) {
                'Belum Dikerjakan' => 'Menunggu',
                'Dikerjakan' => 'Dalam Proses',
                'Selesai' => 'Selesai',
            };

            DB::table('laporan_kerusakan')
                ->where('id_laporan', $tugas->id_laporan)
                ->update([
                    'status_laporan' => $statusLaporan,
                ]);
        });

        return redirect()
            ->route('teknisi.tugas.show', $id)
            ->with(
                'success',
                'Data penanganan, status laporan, dan tanggal penyelesaian berhasil diperbarui.'
            );
    }
}
