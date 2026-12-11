<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PerangkatController extends Controller
{
    // Menampilkan daftar perangkat
    public function index()
    {
        $perangkat = DB::table('perangkat')
            ->join('ruangan', 'perangkat.id_ruangan', '=', 'ruangan.id_ruangan')
            ->select('perangkat.*', 'ruangan.nama_ruangan')
            ->orderBy('id_perangkat', 'asc')
            ->paginate(10);

        return view('perangkat.index', compact('perangkat'));
    }

    // Menampilkan formulir tambah perangkat
    public function create()
    {
        $ruangan = DB::table('ruangan')->get();

        return view('perangkat.create', compact('ruangan'));
    }

    // Menyimpan perangkat baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_inventaris_simulasi' => 'required|max:30|unique:perangkat',
            'id_ruangan' => 'required|exists:ruangan,id_ruangan',
            'jenis_model' => 'required|max:120',
            'prosesor' => 'nullable|max:80',
            'ram' => 'nullable|max:30',
            'penyimpanan' => 'nullable|max:50',
            'sistem_operasi' => 'nullable|max:60',
            'status_perangkat' => 'required|max:30',
            'tanggal_pengadaan_simulasi' => 'nullable|date',
        ]);

        $terakhir = DB::table('perangkat')
            ->orderByDesc('id_perangkat')
            ->value('id_perangkat');

        $nomor = $terakhir ? ((int) substr($terakhir, 2)) + 1 : 1;
        $validated['id_perangkat'] = 'A-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        DB::table('perangkat')->insert($validated);

        return redirect()->route('perangkat.index')
            ->with('success', 'Data perangkat berhasil ditambahkan!');
    }

    // Menampilkan detail perangkat
    public function show(string $id)
    {
        $perangkat = DB::table('perangkat')
            ->join('ruangan', 'perangkat.id_ruangan', '=', 'ruangan.id_ruangan')
            ->where('id_perangkat', $id)
            ->select('perangkat.*', 'ruangan.nama_ruangan')
            ->first();

        abort_if(!$perangkat, 404);

        return view('perangkat.show', compact('perangkat'));
    }

    // Menampilkan formulir edit
    public function edit(string $id)
    {
        $perangkat = DB::table('perangkat')
            ->where('id_perangkat', $id)
            ->first();

        abort_if(!$perangkat, 404);

        $ruangan = DB::table('ruangan')->get();

        return view('perangkat.edit', compact('perangkat', 'ruangan'));
    }

    // Memperbarui data perangkat
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kode_inventaris_simulasi' => [
                'required',
                'max:30',
                Rule::unique('perangkat', 'kode_inventaris_simulasi')
                    ->ignore($id, 'id_perangkat'),
            ],
            'id_ruangan' => 'required|exists:ruangan,id_ruangan',
            'jenis_model' => 'required|max:120',
            'prosesor' => 'nullable|max:80',
            'ram' => 'nullable|max:30',
            'penyimpanan' => 'nullable|max:50',
            'sistem_operasi' => 'nullable|max:60',
            'status_perangkat' => 'required|max:30',
            'tanggal_pengadaan_simulasi' => 'nullable|date',
        ]);

        DB::table('perangkat')
            ->where('id_perangkat', $id)
            ->update($validated);

        return redirect()->route('perangkat.index')
            ->with('success', 'Data perangkat berhasil diperbarui!');
    }

    // Menghapus perangkat
    public function destroy(string $id)
    {
        DB::table('perangkat')
            ->where('id_perangkat', $id)
            ->delete();

        return redirect()->route('perangkat.index')
            ->with('success', 'Data perangkat berhasil dihapus!');
    }
}
