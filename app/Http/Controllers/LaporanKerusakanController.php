<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanKerusakanController extends Controller
{
    public function index()
    {
        $laporan = DB::table('laporan_kerusakan')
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
                'teknisi.nama_pengguna as nama_teknisi',
                'tindakan_perbaikan.id_tindakan',
                'tindakan_perbaikan.tanggal_target_selesai',
                'tindakan_perbaikan.status_tindakan'
            )
            ->orderByDesc('laporan_kerusakan.tanggal_laporan_simulasi')
            ->paginate(10);

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        $perangkat = DB::table('perangkat')->get();

        $pengguna = DB::table('pengguna')
            ->where('peran', 'Pengguna')
            ->where('status', 'Aktif')
            ->get();

        $kategori = DB::table('kategori_kerusakan')->get();

        $teknisi = DB::table('pengguna')
            ->where('peran', 'Teknisi')
            ->where('status', 'Aktif')
            ->get();

        return view('laporan.create', compact(
            'perangkat',
            'pengguna',
            'kategori',
            'teknisi'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_perangkat' => 'required|exists:perangkat,id_perangkat',
            'id_pelapor' => 'required|exists:pengguna,id_pengguna',
            'id_kategori' => 'required|exists:kategori_kerusakan,id_kategori',
            'tanggal_laporan_simulasi' => 'required|date',
            'gejala' => 'required|string',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
            'catatan' => 'nullable|string',
            'foto_kerusakan' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Data penugasan teknisi
            'id_teknisi' => [
                'nullable',
                'exists:pengguna,id_pengguna',
                function ($attribute, $value, $fail) {
                    if ($value && !DB::table('pengguna')
                        ->where('id_pengguna', $value)
                        ->where('peran', 'Teknisi')
                        ->where('status', 'Aktif')
                        ->exists()) {
                        $fail('Teknisi yang dipilih tidak aktif atau tidak valid.');
                    }
                },
            ],
            'tanggal_target_selesai' => 'required_with:id_teknisi|nullable|date|after_or_equal:tanggal_laporan_simulasi',
        ]);

        DB::transaction(function () use ($request, $validated) {

            $foto = null;

            if ($request->hasFile('foto_kerusakan')) {
                $foto = $request->file('foto_kerusakan')
                    ->store('laporan-kerusakan', 'public');
            }

            // Membuat nomor laporan berikutnya
            $terakhir = DB::table('laporan_kerusakan')
                ->orderByDesc('id_laporan')
                ->lockForUpdate()
                ->value('id_laporan');

            $nomor = $terakhir
                ? ((int) substr($terakhir, 3)) + 1
                : 1;

            $idLaporan = 'LP-' . str_pad(
                $nomor,
                3,
                '0',
                STR_PAD_LEFT
            );

            // Menyimpan laporan
            DB::table('laporan_kerusakan')->insert([
                'id_laporan' => $idLaporan,
                'id_perangkat' => $validated['id_perangkat'],
                'id_pelapor' => $validated['id_pelapor'],
                'id_kategori' => $validated['id_kategori'],
                'tanggal_laporan_simulasi' => $validated['tanggal_laporan_simulasi'],
                'gejala' => $validated['gejala'],
                'prioritas' => $validated['prioritas'],
                'status_laporan' => $validated['id_teknisi']
                    ? 'Dalam Proses'
                    : 'Menunggu',
                'catatan' => $validated['catatan'] ?? null,
                'foto_kerusakan' => $foto,
            ]);

            // Jika admin memilih teknisi, buat tugas perbaikan
            if (!empty($validated['id_teknisi'])) {

                $terakhirTindakan = DB::table('tindakan_perbaikan')
                    ->orderByDesc('id_tindakan')
                    ->lockForUpdate()
                    ->value('id_tindakan');

                $nomorTindakan = $terakhirTindakan
                    ? ((int) substr($terakhirTindakan, 3)) + 1
                    : 1;

                $idTindakan = 'TP-' . str_pad(
                    $nomorTindakan,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                DB::table('tindakan_perbaikan')->insert([
                    'id_tindakan' => $idTindakan,
                    'id_laporan' => $idLaporan,
                    'id_teknisi' => $validated['id_teknisi'],
                    'tanggal_tindakan_simulasi' => now()->toDateString(),
                    'tanggal_target_selesai' => $validated['tanggal_target_selesai'],
                    'dugaan_penyebab' => null,
                    'tindakan_yang_dilakukan' => 'Menunggu pemeriksaan teknisi',
                    'hasil_tindakan' => null,
                    'status_tindakan' => 'Belum Dikerjakan',
                    'biaya_simulasi_Rp' => 0,
                ]);
            }
        });

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan kerusakan berhasil ditambahkan dan penugasan teknisi berhasil disimpan.');
    }

    // Form laporan untuk pengguna
    public function userCreate()
    {
        $perangkat = DB::table('perangkat')->get();
        $kategori = DB::table('kategori_kerusakan')->get();

        return view('pengguna.laporan.create', compact(
            'perangkat',
            'kategori'
        ));
    }

    // Menyimpan laporan dari pengguna
    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'id_perangkat' => 'required|exists:perangkat,id_perangkat',
            'id_kategori' => 'required|exists:kategori_kerusakan,id_kategori',
            'tanggal_laporan_simulasi' => 'required|date',
            'gejala' => 'required|string',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
            'catatan' => 'nullable|string',
            'foto_kerusakan' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $pengguna = $request->session()->get('pengguna');

        if (!$pengguna || empty($pengguna['id_pengguna'])) {
            return redirect()->route('login')
                ->with('error', 'Silakan login kembali.');
        }

        $foto = null;

        if ($request->hasFile('foto_kerusakan')) {
            $foto = $request->file('foto_kerusakan')
                ->store('laporan-kerusakan', 'public');
        }

        DB::transaction(function () use ($validated, $pengguna, $foto) {

            $terakhir = DB::table('laporan_kerusakan')
                ->orderByDesc('id_laporan')
                ->lockForUpdate()
                ->value('id_laporan');

            $nomor = $terakhir
                ? ((int) substr($terakhir, 3)) + 1
                : 1;

            $idLaporan = 'LP-' . str_pad(
                $nomor,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('laporan_kerusakan')->insert([
                'id_laporan' => $idLaporan,
                'id_perangkat' => $validated['id_perangkat'],
                'id_pelapor' => $pengguna['id_pengguna'],
                'id_kategori' => $validated['id_kategori'],
                'tanggal_laporan_simulasi' => $validated['tanggal_laporan_simulasi'],
                'gejala' => $validated['gejala'],
                'prioritas' => $validated['prioritas'],
                'status_laporan' => 'Menunggu',
                'catatan' => $validated['catatan'] ?? null,
                'foto_kerusakan' => $foto,
            ]);
        });

        return redirect()->route('pengguna.dashboard')
            ->with('success', 'Laporan kerusakan berhasil dikirim!');
    }
}
