<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\PengaturanSpmb;
use App\Exports\PendaftaranExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class KepalaSekolahController extends Controller
{
    // ── Dashboard: statistik & rekap per jenjang ──
    public function dashboard()
    {
        // Statistik utama
        $statistik = [
            'total'       => Pendaftaran::count(),
            'lulus'       => Pendaftaran::where('status', 'lulus')->count(),
            'tidak_lulus' => Pendaftaran::where('status', 'tidak_lulus')->count(),
            'proses'      => Pendaftaran::whereNotIn('status',
                                ['lulus', 'tidak_lulus', 'draft'])->count(),
            'draft'       => Pendaftaran::where('status', 'draft')->count(),
        ];

        // Rekap per jenjang
        $perJenjang = Pendaftaran::selectRaw('jenjang, status, COUNT(*) as total')
            ->groupBy('jenjang', 'status')
            ->get()
            ->groupBy('jenjang');

        // Pengaturan PPDB aktif per jenjang
        $pengaturans = PengaturanSpmb::aktif()
            ->get()
            ->keyBy('jenjang');

        // ── Grafik 1: Pendaftaran per bulan (tahun berjalan) ──
        $grafikBulanan = Pendaftaran::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as total'
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

        // Format untuk Chart.js: 12 bulan, isi 0 jika tidak ada data
        $dataBulanan = array_fill(1, 12, 0);
        foreach ($grafikBulanan as $row) {
            $dataBulanan[$row->bulan] = $row->total;
        }

        // ── Grafik 2: Perbandingan pendaftaran per jenjang per bulan ──
        $grafikJenjangBulanan = Pendaftaran::selectRaw(
            'MONTH(created_at) as bulan, jenjang, COUNT(*) as total'
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('bulan', 'jenjang')
        ->orderBy('bulan')
        ->get();

        $dataJenjang = [
            'SDIT'  => array_fill(1, 12, 0),
        ];
        foreach ($grafikJenjangBulanan as $row) {
            if (isset($dataJenjang[$row->jenjang])) {
                $dataJenjang[$row->jenjang][$row->bulan] = $row->total;
            }
        }

        // ── Grafik 3: Proporsi status pendaftar (donut) ──
        $grafikStatus = Pendaftaran::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        return view('kepala_sekolah.dashboard', compact(
            'statistik', 'perJenjang', 'pengaturans',
            'dataBulanan', 'dataJenjang', 'grafikStatus'
        ));
    }

    // ── Data pendaftar: read-only, bisa filter ──
    public function dataPendaftar(Request $request)
    {
        $query = Pendaftaran::with(['user', 'pembayaran', 'hasilSeleksi'])
            ->latest();

        // Filter jenjang
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter search nama
        if ($request->filled('search')) {
            $query->where('nama_siswa', 'like', '%' . $request->search . '%');
        }

        $pendaftarans = $query->paginate(20)->withQueryString();

        return view('kepala_sekolah.data_pendaftar', compact('pendaftarans'));
    }

    // ── Export Excel data pendaftar ──
    public function exportExcel(Request $request)
    {
        $jenjang     = $request->get('jenjang');
        $status      = $request->get('status');
        $namaFile    = 'Rekap_PPDB_' . date('Ymd_His') . '.xlsx';

        return Excel::download(
            new PendaftaranExport($jenjang, $status),
            $namaFile
        );
    }
}
