<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DaftarUlangController extends Controller
{
    public function show(Pendaftaran $pendaftaran)
    {
        $this->authorize('view', $pendaftaran);

        // Hanya bisa akses jika lulus
        if ($pendaftaran->status !== 'lulus') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Halaman ini hanya tersedia bagi pendaftar yang lulus.');
        }

        $daftarUlang = $pendaftaran->daftarUlang;

        return view('user.daftar_ulang.show', compact('pendaftaran', 'daftarUlang'));
    }

    public function konfirmasi(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);

        if ($pendaftaran->status !== 'lulus') {
            abort(403);
        }

        $pendaftaran->daftarUlang()->update([
            'sudah_daftar_ulang' => true,
            'daftar_ulang_at'    => now(),
        ]);

        return redirect()->route('user.daftar_ulang.show', $pendaftaran)
            ->with('success', '🎉 Daftar ulang berhasil dikonfirmasi! Selamat bergabung di SD IT Nurul Ummahtigo Jangko!');
    }
}
