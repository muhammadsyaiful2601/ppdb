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

        $pengaturans = PengaturanSpmb::terbaruPerJenjang();
        $spmbDibuka = $pengaturans->contains(fn (PengaturanSpmb $pengaturan) => $pengaturan->is_aktif);

        return view('landing', compact('konten', 'pengaturans', 'spmbDibuka'));
    }
}

