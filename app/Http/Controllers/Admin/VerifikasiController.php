<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use App\Models\DokumenPendaftaran;

class VerifikasiController extends Controller
{
    // Verifikasi bukti pembayaran
    public function pembayaran(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:diterima,ditolak',
            'keterangan'        => 'nullable|string|max:500',
        ]);

        $pembayaran->update([
            'status_verifikasi' => $request->status_verifikasi,
            'keterangan'        => $request->keterangan,
            'verified_by'       => auth()->id(),
            'verified_at'       => now(),
        ]);

        // Jika pembayaran diterima, ubah status pendaftaran ke 'review'
        if ($request->status_verifikasi === 'diterima') {
            $pembayaran->pendaftaran->update(['status' => 'review']);
        }

        // Kirim notifikasi otomatis ke user
        $this->kirimNotifikasiPembayaran($pembayaran, $request->status_verifikasi);

        return back()->with('success', 'Verifikasi pembayaran berhasil!');
    }

    // ── Private helper: kirim notif pembayaran ──
    private function kirimNotifikasiPembayaran(Pembayaran $pembayaran, string $status): void
    {
        $pendaftaran = $pembayaran->pendaftaran;

        Notifikasi::create([
            'user_id'        => $pendaftaran->user_id,
            'pendaftaran_id' => $pendaftaran->id,
            'judul'          => $status === 'diterima'
                ? '✅ Pembayaran Diterima'
                : '❌ Pembayaran Ditolak',
            'pesan'          => $status === 'diterima'
                ? 'Bukti pembayaran Anda untuk ' . $pendaftaran->nama_siswa . ' telah diterima. Pendaftaran Anda sedang dalam proses seleksi.'
                : 'Bukti pembayaran Anda ditolak. Alasan: ' . ($pembayaran->keterangan ?? 'Tidak ada keterangan.') . ' Silakan upload ulang.',
            'tipe'           => 'pembayaran',
        ]);
    }
    // Verifikasi satu dokumen
    public function dokumen(Request $request, DokumenPendaftaran $dokumen)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:diterima,ditolak',
            'keterangan'        => 'nullable|string|max:500',
        ]);

        $dokumen->update([
            'status_verifikasi' => $request->status_verifikasi,
            'keterangan'        => $request->keterangan,
            'verified_by'       => auth()->id(),
            'verified_at'       => now(),
        ]);

        // Kirim notifikasi ke user
        $labelDokumen = \App\Models\DokumenPendaftaran::daftarJenis()[$dokumen->jenis_dokumen]['label'] ?? $dokumen->jenis_dokumen;
        $pendaftaran  = $dokumen->pendaftaran;

        \App\Models\Notifikasi::create([
            'user_id'        => $pendaftaran->user_id,
            'pendaftaran_id' => $pendaftaran->id,
            'judul'          => $request->status_verifikasi === 'diterima'
                ? "✅ Dokumen {$labelDokumen} Diterima"
                : "❌ Dokumen {$labelDokumen} Ditolak",
            'pesan'          => $request->status_verifikasi === 'diterima'
                ? "Dokumen {$labelDokumen} Anda telah diverifikasi dan diterima."
                : "Dokumen {$labelDokumen} Anda ditolak. Alasan: " . ($request->keterangan ?? '-') . ". Silakan upload ulang.",
            'tipe'           => 'info',
        ]);

        return back()->with('success', "Verifikasi dokumen {$labelDokumen} berhasil!");
    }
}

