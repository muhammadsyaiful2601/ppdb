<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanSpmb;
use App\Models\PengaturanUmum;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturans    = PengaturanSpmb::orderBy('jenjang')->get()->keyBy('jenjang');
        $pengaturanUmum = PengaturanUmum::semuaKonfigurasi();

        return view(
            'admin.pengaturan.index',
            compact('pengaturans', 'pengaturanUmum')
        );
    }
    public function edit(PengaturanSpmb $pengaturan)
    {
        return view('admin.pengaturan.edit', compact('pengaturan'));
    }
    // Tambahkan fungsi ini di dalam PengaturanController
    public function editUmum()
    {
        $linkWaUmum = \App\Models\PengaturanUmum::getValue('link_wa_umum');
        return view('admin.pengaturan.edit_umum', compact('linkWaUmum'));
    }
    public function updateUmum(Request $request)
{
    $request->validate([
        'link_wa_umum' => 'nullable|url',
    ], [
        'link_wa_umum.url' => 'Link WA harus berupa URL yang valid (https://...)',
    ]);

    PengaturanUmum::setValue('link_wa_umum', $request->link_wa_umum ?? '');

    return redirect()->route('admin.pengaturan.index')
        ->with('success', '✅ Pengaturan umum berhasil disimpan!');
}

    public function update(Request $request, PengaturanSpmb $pengaturan)
    {
        $request->validate([
            'jenjang'               => 'required|in:SDIT',
            'tahun_ajaran'          => 'nullable|string',
            'tanggal_buka'          => 'required|date',
            'tanggal_tutup'         => 'required|date|after_or_equal:tanggal_buka',
            'biaya_pendaftaran'     => 'required|numeric|min:0',
            'link_google_form'      => 'nullable|url',
            'link_grup_wa'          => 'nullable|url',
            'is_aktif'              => 'nullable|boolean',
            'keterangan'            => 'nullable|string',
            'link_wa_umum'          => 'nullable|url',
        ]);

        // Update pengaturan per jenjang langsung
        $pengaturan->update([
            'tahun_ajaran'       => $request->tahun_ajaran,
            'tanggal_buka'       => $request->tanggal_buka,
            'tanggal_tutup'      => $request->tanggal_tutup,
            'biaya_pendaftaran'  => $request->biaya_pendaftaran,
            'link_google_form'   => $request->link_google_form,
            'link_grup_wa'       => $request->link_grup_wa,
            'is_aktif'           => $request->boolean('is_aktif'),
            'keterangan'         => $request->keterangan,
        ]);

        // Update link WA umum jika diisi
        if ($request->filled('link_wa_umum')) {
            PengaturanUmum::setValue('link_wa_umum', $request->link_wa_umum);
        }

        return back()->with(
            'success',
            '✅ Pengaturan ' . $pengaturan->jenjang . ' berhasil disimpan!'
        );
    }

    public function toggleAktif(Request $request, string $jenjang)
    {
        $pengaturan = PengaturanSpmb::where('jenjang', $jenjang)->firstOrFail();
        $pengaturan->update(['is_aktif' => !$pengaturan->is_aktif]);

        return back()->with(
            'success',
            'Status PPDB ' . $jenjang . ' berhasil diperbarui.'
        );
    }
}
