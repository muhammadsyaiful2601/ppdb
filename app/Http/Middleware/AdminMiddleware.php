<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Middleware ini dipanggil setiap ada request ke route admin.
     * Jika user bukan admin → redirect ke dashboard user dengan pesan error.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN rolenya admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request); // Lanjutkan request jika admin
    }
}
