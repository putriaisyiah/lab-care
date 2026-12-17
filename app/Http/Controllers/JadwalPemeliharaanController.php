<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalPemeliharaanController extends Controller
{
    public function index()
    {
        $jadwal = DB::table('jadwal_pemeliharaan')
            ->join('perangkat', 'jadwal_pemeliharaan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->join('pengguna', 'jadwal_pemeliharaan.id_penanggung_jawab', '=', 'pengguna.id_pengguna')
            ->leftJoin('detail_pemeliharaan', 'jadwal_pemeliharaan.id_jadwal', '=', 'detail_pemeliharaan.id_jadwal')
            ->select(
                'jadwal_pemeliharaan.*',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model',
                'pengguna.nama_pengguna',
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
                'perangkat.jenis_model',
                'pengguna.nama_pengguna'
            )
            ->orderBy('jadwal_pemeliharaan.tanggal_jadwal_simulasi', 'desc')
            ->paginate(10);

        $totalJadwal = DB::table('jadwal_pemeliharaan')->count();
        $totalTerjadwal = DB::table('jadwal_pemeliharaan')->where('status_jadwal', 'Terjadwal')->count();
        $totalSelesai = DB::table('jadwal_pemeliharaan')->where('status_jadwal', 'Selesai')->count();
        $totalDitunda = DB::table('jadwal_pemeliharaan')->where('status_jadwal', 'Ditunda')->count();

        return view('jadwal.index', compact(
            'jadwal', 'totalJadwal', 'totalTerjadwal', 'totalSelesai', 'totalDitunda'
        ));
    }

    public function create()
    {
        $perangkat = DB::table('perangkat')->orderBy('kode_inventaris_simulasi')->get();
        $teknisi = DB::table('pengguna')
            ->where('peran', 'Teknisi')
            ->where('status', 'Aktif')
            ->orderBy('nama_pengguna')
            ->get();

        return view('jadwal.create', compact('perangkat', 'teknisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_perangkat' => ['required', Rule::exists('perangkat', 'id_perangkat')],
            'id_penanggung_jawab' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')
                    ->where(fn ($query) => $query->where('peran', 'Teknisi')->where('status', 'Aktif')),
            ],
            'tanggal_jadwal_simulasi' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:150',
            'frekuensi' => 'nullable|string|max:40',
            'status_jadwal' => 'required|in:Terjadwal,Selesai,Ditunda',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci tabel jadwal saat menentukan nomor berikutnya agar ID tidak mudah bentrok.
            $idTerakhir = DB::table('jadwal_pemeliharaan')
                ->lockForUpdate()
                ->orderByRaw("CAST(SUBSTRING(id_jadwal, 5) AS UNSIGNED) DESC")
                ->value('id_jadwal');

            $nomor = $idTerakhir ? ((int) substr($idTerakhir, 4)) + 1 : 1;
            $idJadwal = 'JPM-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

            DB::table('jadwal_pemeliharaan')->insert($validated + ['id_jadwal' => $idJadwal]);

            // Checklist awal sesuai pola item pemeriksaan yang sudah ada di database.
            $checklist = [
                ['Pemeriksaan fisik', 'Periksa kondisi casing dan ventilasi'],
                ['Kebersihan', 'Bersihkan debu pada casing dan area ventilasi'],
                ['Daya', 'Periksa kabel daya dan stopkontak'],
                ['Periferal', 'Uji fungsi keyboard, mouse, dan monitor'],
            ];

            foreach ($checklist as $index => [$area, $item]) {
                DB::table('detail_pemeliharaan')->insert([
                    'id_detail' => 'DPM-' . str_pad($nomor, 3, '0', STR_PAD_LEFT) . '-' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'id_jadwal' => $idJadwal,
                    'area_pemeriksaan' => $area,
                    'item_pemeriksaan' => $item,
                    'hasil_pemeriksaan' => 'Tidak Diperiksa',
                    'catatan' => null,
                ]);
            }
        });

        return redirect()->route('jadwal.index')->with('success', 'Jadwal dan checklist pemeriksaan berhasil dibuat.');
    }

    public function edit(string $id)
    {
        $item = DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->first();
        abort_if(!$item, 404);

        $perangkat = DB::table('perangkat')->orderBy('kode_inventaris_simulasi')->get();
        $teknisi = DB::table('pengguna')
            ->where('peran', 'Teknisi')->where('status', 'Aktif')
            ->orderBy('nama_pengguna')->get();

        return view('jadwal.edit', compact('item', 'perangkat', 'teknisi'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_perangkat' => ['required', Rule::exists('perangkat', 'id_perangkat')],
            'id_penanggung_jawab' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')
                    ->where(fn ($query) => $query->where('peran', 'Teknisi')->where('status', 'Aktif')),
            ],
            'tanggal_jadwal_simulasi' => 'required|date',
            'jenis_kegiatan' => 'required|string|max:150',
            'frekuensi' => 'nullable|string|max:40',
            'status_jadwal' => 'required|in:Terjadwal,Selesai,Ditunda',
            'catatan' => 'nullable|string',
        ]);

        $ada = DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->exists();
        abort_if(!$ada, 404);

        DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal pemeliharaan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $ada = DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->exists();
        abort_if(!$ada, 404);

        $punyaDetail = DB::table('detail_pemeliharaan')->where('id_jadwal', $id)->exists();
        if ($punyaDetail) {
            return redirect()->route('jadwal.index')->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki riwayat checklist pemeriksaan.'
            );
        }

        DB::table('jadwal_pemeliharaan')->where('id_jadwal', $id)->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal pemeliharaan berhasil dihapus.');
    }

    public function teknisi()
    {
        $idTeknisi = session('pengguna.id_pengguna');

        $jadwal = DB::table('jadwal_pemeliharaan')
            ->join('perangkat', 'jadwal_pemeliharaan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->where('jadwal_pemeliharaan.id_penanggung_jawab', $idTeknisi)
            ->select(
                'jadwal_pemeliharaan.*',
                'perangkat.kode_inventaris_simulasi',
                'perangkat.jenis_model'
            )
            ->orderBy('jadwal_pemeliharaan.tanggal_jadwal_simulasi', 'desc')
            ->paginate(10);

        return view('teknisi.jadwal.index', compact('jadwal'));
    }
}
