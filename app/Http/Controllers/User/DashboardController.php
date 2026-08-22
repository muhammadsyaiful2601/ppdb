<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil semua pendaftaran milik user ini
        $pendaftarans = Pendaftaran::where('user_id', $user->id)
            ->with(['pembayaran', 'hasilSeleksi', 'daftarUlang'])
            ->latest()
            ->get();

        // Hitung notifikasi yang belum dibaca
        $notifTidakTerbaca = $user->notifikasiTidakTerbaca();

        // Ambil 5 notifikasi terbaru
        $notifikasiTerbaru = $user->notifikasis()
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'pendaftarans',
            'notifTidakTerbaca',
            'notifikasiTerbaru'
        ));
    }
}
