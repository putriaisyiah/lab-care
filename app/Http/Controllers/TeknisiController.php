<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TeknisiController extends Controller
{
    // Menampilkan daftar teknisi
    public function index()
    {
        $teknisi = DB::table('pengguna')
            ->where('peran', 'Teknisi')
            ->orderBy('id_pengguna', 'asc')
            ->paginate(10);

        return view('teknisi.index', compact('teknisi'));
    }
}
