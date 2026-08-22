<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KepalaSekolahMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) { 
            return redirect()->route('login');
        }

        if (!in_array(auth()->user()->role, ['admin', 'kepala_sekolah'])) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Kepala Sekolah.');
        }

        return $next($request);
    }
}
