<?php

namespace App\Http\Controllers;

use App\Models\LandingPageContent;
use App\Models\PengaturanSpmb;

class LandingController extends Controller
{
    public function index()
    {
        // Jika user sudah login, redirect ke dashboard sesuai role
        if (auth()->check()) {
            $user = auth()->user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isKepalaSekolah()) {
                return redirect()->route('kepala_sekolah.dashboard');
            }

            return redirect()->route('user.dashboard');
        }

        // Ambil semua konten landing page dari DB (cached)
        $konten = LandingPageContent::semuaKonten();

        $pengaturans = PengaturanSpmb::terbaruPerJenjang();
        $spmbDibuka = $pengaturans->contains(fn (PengaturanSpmb $pengaturan) => $pengaturan->is_aktif);
        $tahunAjaran = $pengaturans->first()?->tahun_ajaran
            ?: now()->year . '/' . (now()->year + 1);
        $jadwalRows = collect($konten['jadwal'] ?? []);
        $jadwalHeader = $jadwalRows->where('urut', 0)->pluck('value', 'key');
        $jadwalCards = $jadwalRows->where('urut', '>', 0)
            ->groupBy('urut')
            ->map(fn ($rows) => $rows->pluck('value', 'key')->all());

        $jadwal = [
            'judul' => $jadwalHeader->get('judul', 'Jadwal PPDB'),
            'deskripsi' => $jadwalHeader->get('deskripsi', 'Perhatikan jadwal berikut agar tidak melewatkan tahapan penting.'),
            'buka' => array_merge(
                ['event' => 'Buka Pendaftaran', 'detail' => 'Sistem online dibuka'],
                $jadwalCards->get(1, [])
            ),
            'tutup' => array_merge(
                ['event' => 'Tutup Pendaftaran', 'detail' => 'Batas upload berkas'],
                $jadwalCards->get(2, [])
            ),
            'tahapan' => $jadwalCards->filter(fn ($card, $urut) => $urut > 2)
                ->sortKeys()
                ->values(),
        ];

        if ($jadwal['tahapan']->isEmpty()) {
            $jadwal['tahapan'] = collect([
                ['angka' => '7–10', 'bulan' => 'Apr ' . now()->year, 'event' => 'Tes & Wawancara', 'detail' => 'Jadwal via notifikasi'],
                ['angka' => '20', 'bulan' => 'Apr ' . now()->year, 'event' => 'Pengumuman Hasil', 'detail' => 'Via dashboard'],
                ['angka' => '1–15', 'bulan' => 'Mei ' . now()->year, 'event' => 'Daftar Ulang', 'detail' => 'Khusus yang lulus'],
                ['angka' => 'Jul', 'bulan' => (string) now()->year, 'event' => 'Tahun Ajaran Baru', 'detail' => 'Belajar dimulai'],
            ]);
        }

        return view('landing', compact('konten', 'pengaturans', 'spmbDibuka', 'jadwal', 'tahunAjaran'));
    }
}

