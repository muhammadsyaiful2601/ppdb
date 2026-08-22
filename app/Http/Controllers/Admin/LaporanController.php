<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Exports\PendaftaranExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ──────────────────────────────────────────
    // CETAK PDF — Bukti Pendaftaran
    // ──────────────────────────────────────────
    public function cetakPdf(Pendaftaran $pendaftaran)
    {
        // Load semua relasi yang dibutuhkan
        $pendaftaran->load([
            'user',
            'dokumens',
            'pembayaran',
            'hasilSeleksi',
            'daftarUlang',
        ]);

        // Generate PDF dari view
        $pdf = Pdf::loadView('pdf.bukti_pendaftaran', compact('pendaftaran'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'          => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'dpi'                  => 150,
            ]);

        $namaFile = 'Bukti_Pendaftaran_' . $pendaftaran->nomor_pendaftaran . '.pdf';

        return $pdf->download($namaFile);
    }

    // ──────────────────────────────────────────
    // EXPORT EXCEL — Data Semua Pendaftar
    // ──────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $jenjang     = $request->get('jenjang');
        $status      = $request->get('status');
        $tahunAjaran = $request->get('tahun_ajaran');

        // Nama file dengan timestamp agar unik
        $namaFile = 'Data_Pendaftar_PPDB_' . date('Ymd_His') . '.xlsx';

        return Excel::download(
            new PendaftaranExport($jenjang, $status, $tahunAjaran),
            $namaFile
        );
    }
    // ──────────────────────────────────────────
    // EXPORT PDF — Laporan Semua Pendaftar
    // ──────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $query = Pendaftaran::query();

        // Ambil filter jika ada
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pendaftarans = $query->latest()->get();

        // Pastikan Anda sudah membuat file view: resources/views/pdf/laporan_semua_pendaftar.blade.php
        $pdf = Pdf::loadView('pdf.laporan_semua_pendaftar', compact('pendaftarans'))
            ->setPaper('a4', 'landscape'); // Landscape agar kolom muat banyak

        return $pdf->download('Laporan_Pendaftar_PPDB_' . date('Ymd_His') . '.pdf');
    }
}
