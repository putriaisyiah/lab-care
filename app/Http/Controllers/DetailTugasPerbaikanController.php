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
                'laporan_kerusakan.gejala',
                'laporan_kerusakan.prioritas',
                'laporan_kerusakan.catatan as catatan_laporan',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model'
            )
            ->first();

        abort_if(!$tugas, 404);

        return view('teknisi.daftar-tugas.show', compact('tugas'));
    }

    // Memperbarui status dan hasil penanganan tugas
    public function update(Request $request, $id)
    {
        $idTeknisi = session('pengguna.id_pengguna');

        // Pastikan tugas memang milik teknisi yang login
        $tugas = DB::table('tindakan_perbaikan')
            ->where('id_tindakan', $id)
            ->where('id_teknisi', $idTeknisi)
            ->first();

        abort_if(!$tugas, 404);

        // Validasi data yang dikirim
        $validated = $request->validate([
            'dugaan_penyebab' => ['nullable', 'string'],
            'tindakan_yang_dilakukan' => ['nullable', 'string'],
            'hasil_tindakan' => ['nullable', 'string'],
            'status_tindakan' => [
                'required',
                Rule::in([
                    'Belum Dikerjakan',
                    'Dikerjakan',
                    'Selesai'
                ]),
            ],
        ]);

        // Simpan perubahan
        DB::table('tindakan_perbaikan')
            ->where('id_tindakan', $id)
            ->where('id_teknisi', $idTeknisi)
            ->update($validated);

        return redirect()
            ->route('teknisi.tugas.show', $id)
            ->with('success', 'Data penanganan tugas berhasil diperbarui.');
    }
}
