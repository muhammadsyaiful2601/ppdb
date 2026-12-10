<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DokumenPendaftaran;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\PengaturanSpmb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    // ── List semua pendaftaran milik user ──
    public function index()
    {
        $pendaftarans = Pendaftaran::where('user_id', auth()->id())
            ->with(['pembayaran', 'hasilSeleksi', 'dokumens', 'daftarUlang'])
            ->latest()
            ->get();

        return view('user.pendaftaran.index', compact('pendaftarans'));
    }

    // ── Form pendaftaran baru ──
    public function create()
    {
        $jenjangAktif = PengaturanSpmb::terbaruPerJenjang()
            ->filter(fn (PengaturanSpmb $pengaturan) => $pengaturan->is_aktif)
            ->keys()
            ->all();

        if (empty($jenjangAktif)) {
            return redirect()->route('user.dashboard')
                ->with('info', 'SPMB sedang tidak dibuka saat ini.');
        }

        return view('user.pendaftaran.form', [
            'pendaftaran'  => null,
            'jenjangAktif' => $jenjangAktif,
            'dokumenList'  => collect(),
            'jenisDokumen' => [],
            'mode'         => 'create',
        ]);
    }

    // ── Simpan pendaftaran baru ──
    public function store(Request $request)
    {
        $validated = $this->validatePendaftaran($request);

        $pengaturan = PengaturanSpmb::terbaruPerJenjang()->get($validated['jenjang']);

        if (!$pengaturan || !$pengaturan->is_aktif) {
            return back()->withInput()->with('error', 'SPMB untuk jenjang ' . $validated['jenjang'] . ' belum dibuka.');
        }

        $sudahDaftar = Pendaftaran::where('user_id', auth()->id())
            ->where('jenjang', $validated['jenjang'])
            ->where('tahun_ajaran', $pengaturan->tahun_ajaran)
            ->exists();

        if ($sudahDaftar) {
            return back()->withInput()->with('error', 'Anda sudah mendaftar untuk jenjang ' . $validated['jenjang'] . '.');
        }

        $pendaftaran = Pendaftaran::create([
            ...$validated,
            'user_id'      => auth()->id(),
            'tahun_ajaran' => $pengaturan->tahun_ajaran,
            'status'       => 'draft',
        ]);

        $this->prosesUploadDokumen($request, $pendaftaran);

        return redirect()->route('user.pendaftaran.index')
            ->with('success', 'Formulir berhasil disimpan!');
    }

    // ── Edit Form ──
    public function edit(Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);

        if ($pendaftaran->status !== 'draft') {
            return redirect()->route('user.pendaftaran.index')->with('error', 'Pendaftaran terkunci.');
        }

        $pendaftaran->load('dokumens');

        return view('user.pendaftaran.form', [
            'pendaftaran'  => $pendaftaran,
            'jenjangAktif' => [$pendaftaran->jenjang],
            'dokumenList'  => $pendaftaran->dokumens->keyBy('jenis_dokumen'),
            'jenisDokumen' => DokumenPendaftaran::untukJenjang($pendaftaran->jenjang),
            'mode'         => 'edit',
        ]);
    }

    public function preview(Pendaftaran $pendaftaran)
    {
        $this->authorize('view', $pendaftaran);
        return view('user.pendaftaran.preview', compact('pendaftaran'));
    }

    // ── Update data ──
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);
        if ($pendaftaran->status !== 'draft') return back()->with('error', 'Tidak dapat diubah.');

        $pendaftaran->update($this->validatePendaftaran($request, false));
        $this->prosesUploadDokumen($request, $pendaftaran);

        return redirect()->route('user.pendaftaran.index')->with('success', 'Data berhasil diperbarui!');
    }
    public function status($id)
{
    // 1. Ambil data pendaftaran berdasarkan ID
    $pendaftaran = \App\Models\Pendaftaran::findOrFail($id);

    // 2. Pastikan user hanya bisa melihat status pendaftaran miliknya sendiri (keamanan)
    if ($pendaftaran->user_id !== auth()->id()) {
        abort(403, 'Anda tidak memiliki akses.');
    }

    // 3. Tampilkan view status
    return view('user.pendaftaran.status', compact('pendaftaran'));
}

    // ── Submit pendaftaran (Satu-satunya fungsi submit) ──
    public function submit(Pendaftaran $pendaftaran)
    {
        $this->authorize('update', $pendaftaran);

        if ($pendaftaran->status !== 'draft') {
            return back()->with('error', 'Pendaftaran sudah dikirim.');
        }

        $pendaftaran->load(['dokumens', 'pembayaran']);
        $masalah = $pendaftaran->bisaSubmit();

        if (!empty($masalah)) {
            return back()->with('error', 'Pendaftaran belum lengkap')->with('masalah_submit', $masalah);
        }

        $pendaftaran->update(['status' => 'submitted']);

        Notifikasi::create([
            'user_id' => auth()->id(),
            'pendaftaran_id' => $pendaftaran->id,
            'judul' => '✅ Pendaftaran Berhasil Dikirim',
            'pesan' => 'Pendaftaran atas nama ' . $pendaftaran->nama_siswa . ' telah dikirim.',
            'tipe' => 'info',
        ]);

        return redirect()->route('user.pendaftaran.index')->with('success', 'Pendaftaran berhasil dikirim!');
    }

    // ── Helper Validasi ──
    private function validatePendaftaran(Request $request, bool $isCreate = true)
    {
        return $request->validate([
            'jenjang'        => $isCreate ? 'required|in:SDIT' : 'nullable',
            'nama_siswa'     => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date|before:today',
            'jenis_kelamin'  => 'required|in:L,P',
            'tempat_lahir'   => 'required|string|max:100',
            'asal_sekolah'   => 'nullable|string|max:255',
            'alamat'         => 'required|string',
            'agama'          => 'required|string',
            'nama_ayah'      => 'required|string|max:255',
            'nama_ibu'       => 'required|string|max:255',
            'no_hp_ortu'     => 'required|string|max:20',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ibu'  => 'nullable|string|max:100',
            'alamat_ortu'    => 'nullable|string',
            'dokumen.*'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
    }

    // ── Helper Upload Dokumen ──
    private function prosesUploadDokumen(Request $request, Pendaftaran $pendaftaran): void
    {
        if (!$request->hasFile('dokumen')) return;
        foreach ($request->file('dokumen') as $jenisKey => $file) {
            if (!$file || !$file->isValid()) continue;

            $dokumenLama = $pendaftaran->dokumens()->where('jenis_dokumen', $jenisKey)->first();
            if ($dokumenLama && $dokumenLama->status_verifikasi === 'diterima') continue;

            if ($dokumenLama && Storage::disk('public')->exists($dokumenLama->file_path)) {
                Storage::disk('public')->delete($dokumenLama->file_path);
            }


            $filePath = $file->store('dokumen/' . $pendaftaran->id, 'public');

            $pendaftaran->dokumens()->updateOrCreate(
                ['jenis_dokumen' => $jenisKey],
                ['file_path' => $filePath, 'nama_file_asli' => $file->getClientOriginalName(), 'status_verifikasi' => 'menunggu']
            );
        }
    }
}
