<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DokumenPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipStream\ZipStream;

class DokumenController extends Controller
{
    public function file(Request $request, DokumenPendaftaran $dokumen)
    {
        $this->authorizeFileAccess($request, $dokumen->pendaftaran);

        $storage = Storage::disk('public');
        abort_unless($storage->exists($dokumen->file_path), 404);

        return $storage->response($dokumen->file_path, $dokumen->nama_file_asli, [
            'Content-Type' => $dokumen->mime_type ?? 'application/octet-stream',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadAll(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorizeFileAccess($request, $pendaftaran);

        $documents = $pendaftaran->dokumens()->get();
        if ($documents->isEmpty()) {
            return back()->with('error', 'Belum ada dokumen yang dapat diunduh.');
        }

        $storage = Storage::disk('public');
        foreach ($documents as $document) {
            abort_unless($storage->exists($document->file_path), 404, 'Salah satu file dokumen tidak ditemukan.');
        }

        $downloadName = 'dokumen-' . Str::slug($pendaftaran->nomor_pendaftaran ?: (string) $pendaftaran->id) . '.zip';

        return response()->streamDownload(function () use ($documents, $storage): void {
            $zip = new ZipStream(sendHttpHeaders: false);

            foreach ($documents as $document) {
                $extension = strtolower(pathinfo($document->nama_file_asli, PATHINFO_EXTENSION));
                if (!preg_match('/\A[a-z0-9]{1,10}\z/', $extension)) {
                    $extension = 'bin';
                }

                $zip->addFileFromPath(
                    fileName: Str::slug($document->jenis_dokumen) . '.' . $extension,
                    path: str_replace('\\', '/', $storage->path($document->file_path))
                );
            }

            $zip->finish();
        }, $downloadName, ['Content-Type' => 'application/zip']);
    }

    private function authorizeFileAccess(Request $request, Pendaftaran $pendaftaran): void
    {
        $user = $request->user();
        abort_unless(
            $user->role === 'admin' || $pendaftaran->user_id === $user->id,
            403
        );
    }

    // ── Halaman upload dokumen ──
    public function show(Pendaftaran $pendaftaran)
    {
        $this->authorize('view', $pendaftaran);

        // Load dokumen yang sudah ada
        $pendaftaran->load('dokumens');

        // Ambil daftar jenis dokumen sesuai jenjang + status masing-masing
        $kelengkapan = DokumenPendaftaran::cekKelengkapan($pendaftaran);

        return view('user.dokumen.upload', compact('pendaftaran', 'kelengkapan'));
    }

    // ── Proses upload satu dokumen ──
    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);

        // Validasi jenis dokumen yang dikirim valid untuk jenjang ini
        $jenisList = array_keys(DokumenPendaftaran::untukJenjang($pendaftaran->jenjang));

        $request->validate([
            'jenis_dokumen' => ['required', 'in:' . implode(',', $jenisList)],
            'file'          => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',  // hanya format ini
                'max:2048',                // maks 2 MB
            ],
        ], [
            'file.mimes' => 'File harus berformat JPG, PNG, atau PDF.',
            'file.max'   => 'Ukuran file maksimal 2 MB.',
        ]);

        $jenis = $request->jenis_dokumen;
        $file  = $request->file('file');

        // Cek apakah sudah ada dokumen jenis ini sebelumnya
        $dokumenLama = $pendaftaran->dokumens
            ->where('jenis_dokumen', $jenis)
            ->first();

        // Jika ada file lama & sudah diterima, tidak boleh diganti
        if ($dokumenLama && $dokumenLama->status_verifikasi === 'diterima') {
            return back()->with('error', 'Dokumen ' . DokumenPendaftaran::daftarJenis()[$jenis]['label'] . ' sudah diterima dan tidak dapat diganti.');
        }

        // Hapus file lama dari storage jika ada
        if ($dokumenLama && Storage::disk('public')->exists($dokumenLama->file_path)) {
            Storage::disk('public')->delete($dokumenLama->file_path);
        }

        // Simpan file baru ke storage/app/public/dokumen/{id_pendaftaran}/
        $folder   = 'dokumen/' . $pendaftaran->id;
        $filePath = $file->store($folder, 'public');

        // Simpan atau update record di database
        $pendaftaran->dokumens()->updateOrCreate(
            ['jenis_dokumen' => $jenis],
            [
                'file_path'        => $filePath,
                'nama_file_asli'   => $file->getClientOriginalName(),
                'mime_type'        => $file->getMimeType(),
                'ukuran_file'      => $file->getSize(),
                'status_verifikasi'=> 'menunggu', // reset ke menunggu setiap upload
                'keterangan'       => null,
                'verified_by'      => null,
                'verified_at'      => null,
            ]
        );

        $labelDokumen = DokumenPendaftaran::daftarJenis()[$jenis]['label'];

        return back()->with('success', "Dokumen {$labelDokumen} berhasil diunggah! Menunggu verifikasi admin.");
    }

    // ── Hapus dokumen (hanya jika statusnya bukan 'diterima') ──
    public function destroy(Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen)
    {
        $this->authorize('update', $pendaftaran);

        // Pastikan dokumen ini milik pendaftaran yang dimaksud
        if ($dokumen->pendaftaran_id !== $pendaftaran->id) {
            abort(403);
        }

        // Tidak bisa hapus dokumen yang sudah diterima
        if ($dokumen->status_verifikasi === 'diterima') {
            return back()->with('error', 'Dokumen yang sudah diterima tidak dapat dihapus.');
        }

        // Hapus file dari storage
        if (Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
