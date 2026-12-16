<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKerusakanController extends Controller
{
    public function index()
    {
        $laporan = DB::table('laporan_kerusakan')
            ->join('perangkat', 'laporan_kerusakan.id_perangkat', '=', 'perangkat.id_perangkat')
            ->join('pengguna', 'laporan_kerusakan.id_pelapor', '=', 'pengguna.id_pengguna')
            ->join('kategori_kerusakan', 'laporan_kerusakan.id_kategori', '=', 'kategori_kerusakan.id_kategori')
            ->select(
                'laporan_kerusakan.*',
                'perangkat.kode_inventaris_simulasi',
                'pengguna.nama_pengguna',
                'kategori_kerusakan.nama_kategori'
            )
            ->orderByDesc('tanggal_laporan_simulasi')
            ->paginate(10);

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        $perangkat = DB::table('perangkat')->get();
        $pengguna = DB::table('pengguna')
            ->where('peran', 'Pengguna')
            ->get();
        $kategori = DB::table('kategori_kerusakan')->get();

        return view('laporan.create', compact(
            'perangkat',
            'pengguna',
            'kategori'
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
        ]);

        $terakhir = DB::table('laporan_kerusakan')
            ->orderByDesc('id_laporan')
            ->value('id_laporan');

        $nomor = $terakhir
            ? ((int) substr($terakhir, 3)) + 1
            : 1;

        $validated['id_laporan'] = 'LP-' . str_pad(
            $nomor,
            3,
            '0',
            STR_PAD_LEFT
        );

        $validated['status_laporan'] = 'Menunggu';

        DB::table('laporan_kerusakan')->insert($validated);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan kerusakan berhasil ditambahkan!');
    }

// Menampilkan formulir laporan untuk pengguna
    public function userCreate()
    {
        $perangkat = DB::table('perangkat')
            ->get();

        $kategori = DB::table('kategori_kerusakan')
            ->get();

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
        ]);

        // Identitas pelapor diambil dari session login
        $pengguna = $request->session()->get('pengguna');

        $terakhir = DB::table('laporan_kerusakan')
            ->orderByDesc('id_laporan')
            ->value('id_laporan');

        $nomor = $terakhir
            ? ((int) substr($terakhir, 3)) + 1
            : 1;

        $validated['id_laporan'] = 'LP-' . str_pad(
            $nomor, 3, '0', STR_PAD_LEFT
        );

        $validated['id_pelapor'] = $pengguna['id_pengguna'];
        $validated['status_laporan'] = 'Menunggu';

        DB::table('laporan_kerusakan')->insert($validated);

        return redirect()->route('pengguna.dashboard')
            ->with('success', 'Laporan kerusakan berhasil dikirim!');
    }

}
