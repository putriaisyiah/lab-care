<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPemeliharaanController extends Controller
{
    // Menampilkan jadwal yang menjadi tanggung jawab teknisi yang sedang login.
    public function index(Request $request)
    {
        $pengguna = $request->session()->get('pengguna');

        $jadwal = DB::table('jadwal_pemeliharaan')
            ->join('perangkat', 'jadwal_pemeliharaan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->leftJoin('detail_pemeliharaan', 'jadwal_pemeliharaan.id_jadwal', '=', 'detail_pemeliharaan.id_jadwal')
            ->where('jadwal_pemeliharaan.id_penanggung_jawab', $pengguna['id_pengguna'])
            ->select(
                'jadwal_pemeliharaan.*',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model',
                DB::raw('COUNT(detail_pemeliharaan.id_detail) as jumlah_item'),
                DB::raw("SUM(CASE WHEN detail_pemeliharaan.hasil_pemeriksaan <> 'Tidak Diperiksa' THEN 1 ELSE 0 END) as item_diperiksa")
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

        return view('teknisi.jadwal-index', compact('jadwal', 'pengguna'));
    }

    // Menampilkan checklist dari jadwal milik teknisi yang sedang login.
    public function show(Request $request, string $id)
    {
        $pengguna = $request->session()->get('pengguna');

        $item = DB::table('jadwal_pemeliharaan')
            ->join('perangkat', 'jadwal_pemeliharaan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->where('jadwal_pemeliharaan.id_jadwal', $id)
            ->where('jadwal_pemeliharaan.id_penanggung_jawab', $pengguna['id_pengguna'])
            ->select('jadwal_pemeliharaan.*', 'perangkat.kode_inventaris_simulasi', 'perangkat.jenis_model')
            ->first();

        abort_if(!$item, 404);

        $detail = DB::table('detail_pemeliharaan')
            ->where('id_jadwal', $id)
            ->orderBy('id_detail')
            ->get();

        return view('teknisi.jadwal-show', compact('item', 'detail', 'pengguna'));
    }

    // Menyimpan hasil checklist. Teknisi hanya dapat mengubah jadwal yang ditugaskan kepadanya.
    public function update(Request $request, string $id)
    {
        $pengguna = $request->session()->get('pengguna');

        $jadwal = DB::table('jadwal_pemeliharaan')
            ->where('id_jadwal', $id)
            ->where('id_penanggung_jawab', $pengguna['id_pengguna'])
            ->first();

        abort_if(!$jadwal, 404);

        $validated = $request->validate([
            'hasil' => 'required|array',
            'hasil.*' => 'required|in:Baik,Perlu Tindakan,Tidak Diperiksa',
            'catatan' => 'nullable|array',
            'catatan.*' => 'nullable|string',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $detailJadwal = DB::table('detail_pemeliharaan')
                ->where('id_jadwal', $id)
                ->get();

            foreach ($detailJadwal as $baris) {
                if (!array_key_exists($baris->id_detail, $validated['hasil'])) {
                    continue;
                }

                DB::table('detail_pemeliharaan')
                    ->where('id_detail', $baris->id_detail)
                    ->where('id_jadwal', $id)
                    ->update([
                        'hasil_pemeriksaan' => $validated['hasil'][$baris->id_detail],
                        'catatan' => $validated['catatan'][$baris->id_detail] ?? null,
                    ]);
            }

            $masihBelumDiperiksa = DB::table('detail_pemeliharaan')
                ->where('id_jadwal', $id)
                ->where('hasil_pemeriksaan', 'Tidak Diperiksa')
                ->exists();

            // Status selesai berarti seluruh item checklist sudah diberi hasil.
            DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->update([
                'status_jadwal' => $masihBelumDiperiksa ? 'Terjadwal' : 'Selesai',
            ]);
        });

        return redirect()->route('teknisi.jadwal.show', $id)
            ->with('success', 'Hasil checklist pemeriksaan berhasil disimpan.');
    }
}
