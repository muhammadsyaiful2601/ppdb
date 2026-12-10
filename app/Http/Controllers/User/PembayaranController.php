<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\PengaturanSpmb;
use App\Models\Bank; // 1. PERBAIKAN: Wajib import Model Bank di sini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// 1. WAJIB: Tambahkan import Trait Otorisasi untuk Laravel 12
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PembayaranController extends Controller
{
    // 2. WAJIB: Gunakan trait agar $this->authorize() berfungsi
    use AuthorizesRequests;

    public function fileBukti(Request $request, Pembayaran $pembayaran)
    {
        $user = $request->user();
        abort_unless(
            $user->role === 'admin' || $pembayaran->pendaftaran->user_id === $user->id,
            403
        );

        $storage = Storage::disk('public');
        abort_unless($storage->exists($pembayaran->bukti_file), 404);

        return $storage->response(
            $pembayaran->bukti_file,
            basename($pembayaran->bukti_file),
            [
                'Content-Type' => $storage->mimeType($pembayaran->bukti_file) ?: 'application/octet-stream',
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function show(Pendaftaran $pendaftaran)
    {
        // Sekarang ini tidak akan merah/error lagi
        $this->authorize('view', $pendaftaran);

        $pengaturan = PengaturanSpmb::terbaruPerJenjang()->get($pendaftaran->jenjang);

        // 2. PERBAIKAN: Ambil data bank aktif menggunakan scopeAktif yang sudah kamu buat
        $banks = Bank::aktif()->get();

        // 3. PERBAIKAN: Kirimkan variabel 'banks' ke dalam compact agar tidak Undefined lagi
        return view('user.pembayaran.show', compact('pendaftaran', 'pengaturan', 'banks'));
    }

    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);

        // Validasi: 'jumlah' TIDAK lagi divalidasi dari input user.
        // Nominal transfer sudah ditentukan sekolah (PengaturanSpmb) dan
        // tidak boleh bisa diubah/dimanipulasi lewat form maupun request langsung.
        $validated = $request->validate([
            'bank_tujuan_pilihan' => 'required|exists:banks,id', // Memastikan bank tujuan dipilih dan ada di DB
            'bukti_file'          => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'bank_pengirim'       => 'required|string|max:100',
            'nama_pengirim'       => 'required|string|max:255',
            'tanggal_bayar'       => 'required|date',
        ]);

        // Ambil nominal resmi dari pengaturan sekolah untuk jenjang pendaftaran ini.
        // Sumber kebenaran SATU-SATUNYA ada di sini, bukan dari form.
        $pengaturan = PengaturanSpmb::terbaruPerJenjang()->get($pendaftaran->jenjang);

        abort_if(!$pengaturan || is_null($pengaturan->biaya_pendaftaran), 500,
            'Biaya pendaftaran untuk jenjang ini belum diatur oleh admin.');

        // Simpan file ke storage/app/public/pembayaran/
        $filePath = $request->file('bukti_file')->store('pembayaran', 'public');

        // Update data pembayaran atau buat baru jika belum ada
        $pendaftaran->pembayaran()->updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'bank_id'           => $validated['bank_tujuan_pilihan'], // Menyimpan ID bank tujuan pendaftaran
                'bukti_file'        => $filePath,
                'jumlah'            => $pengaturan->biaya_pendaftaran, // ← dikunci dari sekolah, bukan dari user
                'bank_pengirim'     => $validated['bank_pengirim'],
                'nama_pengirim'     => $validated['nama_pengirim'],
                'tanggal_bayar'     => $validated['tanggal_bayar'],
                'status_verifikasi' => 'menunggu', // Reset status jika upload ulang
            ]
        );

        return redirect()->route('user.pembayaran.show', $pendaftaran)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
        }
}
