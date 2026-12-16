<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mencari akun yang aktif.
        $pengguna = DB::table('pengguna')
            ->where('email_simulasi', $request->email)
            ->where('status', 'Aktif')
            ->first();

        // Memeriksa akun dan password.
        if (
            !$pengguna ||
            !Hash::check($request->password, $pengguna->password)
        ) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password salah, atau akun tidak aktif.',
                ]);
        }

        // Normalisasi role.
        $peran = trim((string) $pengguna->peran);

        // Memastikan role dikenali.
        $daftarPeran = [
            'Admin',
            'Teknisi',
            'Pengguna',
            'Kepala Lab',
        ];

        if (!in_array($peran, $daftarPeran, true)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Peran akun tidak dikenali.',
                ]);
        }

        // Membuat session baru setelah login berhasil.
        $request->session()->regenerate();

        $request->session()->put('pengguna', [
            'id_pengguna' => $pengguna->id_pengguna,
            'nama_pengguna' => $pengguna->nama_pengguna,
            'email' => $pengguna->email_simulasi,
            'peran' => $peran,
        ]);

        // Mengarahkan pengguna berdasarkan role.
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
                return redirect()->route('login');
        }
    }

    /**
     * Mengakhiri sesi login.
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Kamu berhasil keluar dari sistem.');
    }
}
