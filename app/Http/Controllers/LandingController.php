<?php

namespace App\Http\Controllers;

use App\Models\LandingPageContent;
use App\Models\PengaturanSpmb;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil semua konten landing page dari DB (cached)
        $konten = LandingPageContent::semuaKonten();

        // Jadwal tetap dari tabel pengaturan_spmbs (sudah ada)
        $pengaturans = PengaturanSpmb::aktif()
            ->orderBy('jenjang')
            ->get()
            ->keyBy('jenjang');

        // Status apakah SPMB sedang dibuka
        $spmbDibuka = PengaturanSpmb::aktif()->exists();

        return view('landing', compact('konten', 'pengaturans', 'spmbDibuka'));
    }
}

