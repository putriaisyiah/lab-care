<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DetailPemeliharaanController extends Controller
{
    /**
     * Menampilkan jadwal pemeliharaan milik teknisi yang login.
     */
    public function index(Request $request)
    {
        $pengguna = $request->session()->get('pengguna');

        abort_if(
            !$pengguna || empty($pengguna['id_pengguna']),
            403
        );

        $idTeknisi = $pengguna['id_pengguna'];

        $jadwal = DB::table('jadwal_pemeliharaan')
            ->join(
                'perangkat',
                'jadwal_pemeliharaan.id_perangkat',
                '=',
                'perangkat.id_perangkat'
            )
            ->leftJoin(
                'detail_pemeliharaan',
                'jadwal_pemeliharaan.id_jadwal',
                '=',
                'detail_pemeliharaan.id_jadwal'
            )
            ->where(
                'jadwal_pemeliharaan.id_penanggung_jawab',
                $idTeknisi
            )
            ->select(
                'jadwal_pemeliharaan.*',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model',
                DB::raw('COUNT(detail_pemeliharaan.id_detail) as jumlah_item'),
                DB::raw("
                    SUM(
                        CASE
                            WHEN detail_pemeliharaan.hasil_pemeriksaan
                                IS NOT NULL
                                AND detail_pemeliharaan.hasil_pemeriksaan
                                <> 'Tidak Diperiksa'
                            THEN 1
                            ELSE 0
                        END
                    ) as item_diperiksa
                ")
            )
            ->groupBy(
                'jadwal_pemeliharaan.id_jadwal',
                'jadwal_pemeliharaan.id_perangkat',
                'jadwal_pemeliharaan.id_penanggung_jawab',
                'jadwal_pemeliharaan.tanggal_jadwal_simulasi',
                'jadwal_pemeliharaan.jenis_kegiatan',
                'jadwal_pemeliharaan.frekuensi',
                'jadwal_pemeliharaan.status_jadwal',
                'jadwal_pemeliharaan.catatan',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model'
            )
            ->orderBy('jadwal_pemeliharaan.tanggal_jadwal_simulasi')
            ->paginate(10);

        return view(
            'teknisi.jadwal-index',
            compact('jadwal', 'pengguna')
        );
    }

    /**
     * Menampilkan checklist untuk jadwal tertentu.
     */
    public function show(Request $request, string $id)
    {
        $pengguna = $request->session()->get('pengguna');

        abort_if(
            !$pengguna || empty($pengguna['id_pengguna']),
            403
        );

        $item = DB::table('jadwal_pemeliharaan')
            ->join(
                'perangkat',
                'jadwal_pemeliharaan.id_perangkat',
                '=',
                'perangkat.id_perangkat'
            )
            ->where('jadwal_pemeliharaan.id_jadwal', $id)
            ->where(
                'jadwal_pemeliharaan.id_penanggung_jawab',
                $pengguna['id_pengguna']
            )
            ->select(
                'jadwal_pemeliharaan.*',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model'
            )
            ->first();

        abort_if(!$item, 404);

        $detail = DB::table('detail_pemeliharaan')
            ->where('id_jadwal', $id)
            ->orderBy('id_detail')
            ->get();

        return view(
            'teknisi.jadwal-show',
            compact('item', 'detail', 'pengguna')
        );
    }

    /**
     * Menyimpan hasil checklist ke database.
     * Data ini juga dibaca oleh halaman Kepala Lab.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = $request->session()->get('pengguna');

        abort_if(
            !$pengguna || empty($pengguna['id_pengguna']),
            403
        );

        $idTeknisi = $pengguna['id_pengguna'];

        // Pastikan jadwal memang milik teknisi yang sedang login.
        $jadwal = DB::table('jadwal_pemeliharaan')
            ->where('id_jadwal', $id)
            ->where('id_penanggung_jawab', $idTeknisi)
            ->first();

        abort_if(!$jadwal, 404);

        $detailJadwal = DB::table('detail_pemeliharaan')
            ->where('id_jadwal', $id)
            ->orderBy('id_detail')
            ->get();

        if ($detailJadwal->isEmpty()) {
            return redirect()
                ->route('teknisi.jadwal.show', $id)
                ->with('error', 'Checklist belum tersedia. Hubungi Admin.');
        }

        // Setiap item wajib mendapatkan hasil pemeriksaan.
        $rules = [
            'hasil' => ['required', 'array'],
            'catatan' => ['nullable', 'array'],
        ];

        foreach ($detailJadwal as $baris) {
            $rules['hasil.' . $baris->id_detail] = [
                'required',
                'in:Tidak Diperiksa,Baik,Perlu Tindakan',
            ];

            $rules['catatan.' . $baris->id_detail] = [
                'nullable',
                'string',
            ];
        }

        $validated = $request->validate($rules);

        // Pastikan tidak ada ID checklist dari jadwal lain.
        $idDetailValid = $detailJadwal
            ->pluck('id_detail')
            ->map(fn ($value) => (string) $value)
            ->all();

        foreach (array_keys($validated['hasil']) as $idDetailInput) {
            if (!in_array((string) $idDetailInput, $idDetailValid, true)) {
                throw ValidationException::withMessages([
                    'hasil' => 'Terdapat item pemeriksaan yang tidak sesuai dengan jadwal.',
                ]);
            }
        }

        DB::transaction(function () use (
            $id,
            $validated,
            $idTeknisi
        ) {
            // Kunci jadwal untuk mencegah perubahan bersamaan.
            $jadwalTerkunci = DB::table('jadwal_pemeliharaan')
                ->where('id_jadwal', $id)
                ->where('id_penanggung_jawab', $idTeknisi)
                ->lockForUpdate()
                ->first();

            if (!$jadwalTerkunci) {
                abort(404);
            }

            $detailJadwal = DB::table('detail_pemeliharaan')
                ->where('id_jadwal', $id)
                ->get();

            foreach ($detailJadwal as $baris) {
                DB::table('detail_pemeliharaan')
                    ->where('id_detail', $baris->id_detail)
                    ->where('id_jadwal', $id)
                    ->update([
                        'hasil_pemeriksaan' =>
                            $validated['hasil'][$baris->id_detail],

                        'catatan' =>
                            $validated['catatan'][$baris->id_detail] ?? null,
                    ]);
            }

            // Hitung item yang masih belum diperiksa.
            $belumDiperiksa = DB::table('detail_pemeliharaan')
                ->where('id_jadwal', $id)
                ->where('hasil_pemeriksaan', 'Tidak Diperiksa')
                ->count();

            // Jadwal selesai hanya jika seluruh checklist telah diperiksa.
            $statusBaru = $belumDiperiksa === 0
                ? 'Selesai'
                : 'Terjadwal';

            DB::table('jadwal_pemeliharaan')
                ->where('id_jadwal', $id)
                ->where('id_penanggung_jawab', $idTeknisi)
                ->update([
                    'status_jadwal' => $statusBaru,
                ]);
        });

        return redirect()
            ->route('teknisi.jadwal.show', $id)
            ->with(
                'success',
                'Hasil pemeriksaan berhasil disimpan. Data sudah tersedia untuk Kepala Lab.'
            );
    }
}
