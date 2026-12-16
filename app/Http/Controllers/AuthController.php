<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mencari akun aktif
        $pengguna = DB::table('pengguna')
            ->where('email_simulasi', $request->email)
            ->where('status', 'Aktif')
            ->first();

        // Memeriksa password
        if (!$pengguna || !Hash::check($request->password, $pengguna->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password salah, atau akun tidak aktif.',
                ]);
        }

        // Memperbarui session
        $request->session()->regenerate();

        $peran = trim($pengguna->peran);

        $request->session()->put('pengguna', [
            'id_pengguna' => $pengguna->id_pengguna,
            'nama_pengguna' => $pengguna->nama_pengguna,
            'email' => $pengguna->email_simulasi,
            'peran' => $peran,
        ]);

        // Mengarahkan berdasarkan peran
        switch ($peran) {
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
