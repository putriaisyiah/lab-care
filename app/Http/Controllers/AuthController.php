<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Memproses login pengguna
    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mencari akun berdasarkan email dan status aktif
        $pengguna = DB::table('pengguna')
            ->where('email_simulasi', $request->email)
            ->where('status', 'Aktif')
            ->first();

        // Memeriksa akun dan password
        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password salah, atau akun tidak aktif.',
                ]);
        }

        // Menyimpan informasi pengguna ke session
        $request->session()->regenerate();

        $request->session()->put('pengguna', [
            'id_pengguna' => $pengguna->id_pengguna,
            'nama_pengguna' => $pengguna->nama_pengguna,
            'email' => $pengguna->email_simulasi,
            'peran' => $pengguna->peran,
        ]);

        // Mengarahkan pengguna berdasarkan peran
        switch ($pengguna->peran) {
            case 'Admin':
                return redirect()->route('dashboard');

            case 'Teknisi':
                return redirect()->route('teknisi.dashboard');

            case 'Pengguna':
                return redirect()->route('pengguna.dashboard');

            case 'Kepala Lab':
                return redirect()->route('kepala.dashboard');

            default:
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Peran akun tidak dikenali.',
                    ]);
        }
    }

    // Proses logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil keluar dari sistem.');
    }
}
