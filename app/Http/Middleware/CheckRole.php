<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Memeriksa apakah pengguna sudah login
        $pengguna = $request->session()->get('pengguna');

        if (!$pengguna) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login terlebih dahulu.'
                ]);
        }

        // Memeriksa apakah peran sesuai dengan akses halaman
        if (!in_array($pengguna['peran'], $roles)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
