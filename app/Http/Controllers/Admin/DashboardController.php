<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Pembayaran; // Pastikan model ini di-import
use App\Models\User;       // Pastikan model ini di-import
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik utama (Sesuai Query Pilihanmu) ──
        $totalPendaftar  = Pendaftaran::count();
        $totalLulus      = Pendaftaran::where('status', 'lulus')->count();
        $totalProses     = Pendaftaran::whereNotIn('status', ['lulus', 'tidak_lulus', 'draft'])->count();
        $totalTidakLulus = Pendaftaran::where('status', 'tidak_lulus')->count();

        // ── Penyelamat Error: Kita buat array $stats untuk kebutuhan Blade kamu ──
        $stats = [
            'total_pendaftar'     => $totalPendaftar,
            'total_lulus'         => $totalLulus,
            'total_tidak_lulus'   => $totalTidakLulus,
            'menunggu_verifikasi' => $totalProses,
            'pembayaran_menunggu' => Pembayaran::where('status_verifikasi', 'menunggu')->count(), // Menggunakan kolom asli database-mu
            'total_user'          => User::where('role', 'user')->count(), // Menghitung total akun pendaftar
        ];

        // ── Rekap per jenjang (Sesuai Query Pilihanmu) ──
        $perJenjang = Pendaftaran::selectRaw('jenjang, COUNT(*) as total')
            ->groupBy('jenjang')
            ->get()
            ->keyBy('jenjang');

        // ── Grafik 1: Pendaftaran per bulan (tahun ini) ──
        $grafikBulanan = Pendaftaran::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as total'
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

        // Format untuk chart.js: 12 bulan, isi 0 jika tidak ada data
        $dataBulanan = array_fill(1, 12, 0);
        foreach ($grafikBulanan as $row) {
            $dataBulanan[$row->bulan] = $row->total;
        }

        // ── Grafik 2: Pendaftaran per jenjang per bulan ──
        $grafikJenjang = Pendaftaran::selectRaw(
            'MONTH(created_at) as bulan, jenjang, COUNT(*) as total'
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('bulan', 'jenjang')
        ->orderBy('bulan')
        ->get();

        $dataJenjang = [
            'SDIT'  => array_fill(1, 12, 0),
        ];
        foreach ($grafikJenjang as $row) {
            if (isset($dataJenjang[$row->jenjang])) {
                $dataJenjang[$row->jenjang][$row->bulan] = $row->total;
            }
        }

        // ── Grafik 3: Status pendaftar (pie chart) ──
        $grafikStatus = Pendaftaran::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        // ── Pendaftaran terbaru ──
        $pendaftaranTerbaru = Pendaftaran::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Kita masukkan 'stats' ke dalam compact agar dibaca oleh $stats['...'] di blade
        return view('admin.dashboard', compact(
            'stats', // <── Kuncinya ada di sini agar terbebas dari Undefined Variable
            'totalPendaftar', 'totalLulus', 'totalProses', 'totalTidakLulus',
            'perJenjang', 'dataBulanan', 'dataJenjang', 'grafikStatus',
            'pendaftaranTerbaru'
        ));
    }
}
