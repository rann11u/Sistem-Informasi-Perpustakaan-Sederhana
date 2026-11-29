<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah role pengguna yang sedang login diizinkan (khusus pengguna tabel users: admin, petugas)
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pengguna web (admin/petugas)
        $user = Auth::guard('web')->user();

        // Jika belum login di guard web atau role-nya tidak diizinkan
        if (! $user || ! in_array($user->role, $roles)) {
            abort(403, 'Akses Ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
