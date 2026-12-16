<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolusiPanduanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil kata pencarian
        $search = $request->input('search');

        // Mengambil daftar kategori
        $kategori = DB::table('solusi_dan_panduan')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Mengambil data solusi dan panduan
        $panduan = DB::table('solusi_dan_panduan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kategori', 'like', "%{$search}%")
                        ->orWhere('kata_kunci_gejala', 'like', "%{$search}%")
                        ->orWhere('langkah_awal_penanganan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id_solusi')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.solusi-panduan', compact(
            'panduan',
            'kategori',
            'search'
        ));
    }
}
