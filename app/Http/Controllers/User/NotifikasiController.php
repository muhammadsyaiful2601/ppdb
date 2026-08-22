<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = auth()->user()->notifikasis()
            ->with('pendaftaran')
            ->latest()
            ->paginate(10);

        return view('user.notifikasi.index', compact('notifikasis'));
    }

    public function tandaiBaca(Notifikasi $notifikasi)
    {
        // Pastikan notifikasi ini milik user yang login
        if ($notifikasi->user_id !== auth()->id()) {
            abort(403);
        }

        $notifikasi->tandaiDibaca();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
