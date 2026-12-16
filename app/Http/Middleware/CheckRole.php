<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Mengambil data pengguna dari session
        $pengguna = $request->session()->get('pengguna');

        // Memastikan pengguna sudah login
        if (!$pengguna) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login terlebih dahulu.'
                ]);
        }

        // Membersihkan spasi pada peran pengguna
        $peranPengguna = trim($pengguna['peran'] ?? '');

        // Memastikan peran pengguna sesuai dengan akses halaman
        if (!in_array($peranPengguna, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
