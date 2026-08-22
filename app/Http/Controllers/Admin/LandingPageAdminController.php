<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageContent;
use Illuminate\Http\Request;

class LandingPageAdminController extends Controller
{
    // Halaman utama manajemen landing page
    public function index()
    {
        // Ambil semua konten, kelompokkan per section untuk tampilan
        $sections = [
            'profil'  => ['label' => '🏫 Profil Sekolah',    'type' => 'key-value'],
            'hero'    => ['label' => '🎯 Hero (Banner Atas)', 'type' => 'key-value'],
            'jenjang' => ['label' => '🎓 Kartu Jenjang',     'type' => 'jenjang'],
            'faq'     => ['label' => '❓ FAQ',               'type' => 'faq'],
            'syarat'  => ['label' => '📋 Syarat Pendaftaran','type' => 'syarat'],
            'kontak'  => ['label' => '📞 Kontak',            'type' => 'key-value'],
            'cta'     => ['label' => '🚀 Tombol CTA',        'type' => 'key-value'],
        ];

        $konten = [];
        foreach (array_keys($sections) as $section) {
            $konten[$section] = LandingPageContent::section($section)
                ->orderBy('urut')
                ->orderBy('key')
                ->get();
        }

        return view('admin.landing_page.index', compact('sections', 'konten'));
    }

    // Update satu field key-value (hero, profil, kontak, cta)
    public function updateField(Request $request)
    {
        $request->validate([
            'section' => 'required|string',
            'key'     => 'required|string',
            'value'   => 'nullable|string',
        ]);

        LandingPageContent::updateOrCreate(
            ['section' => $request->section, 'key' => $request->key],
            ['value' => $request->value, 'is_active' => true, 'urut' => 0]
        );

        return response()->json(['success' => true, 'message' => 'Tersimpan!']);
    }

    // ── FAQ: simpan semua FAQ sekaligus ──
    public function updateFaq(Request $request)
    {
        $request->validate([
            'faqs'              => 'required|array',
            'faqs.*.pertanyaan' => 'required|string|max:500',
            'faqs.*.jawaban'    => 'required|string',
        ]);

        // Hapus semua FAQ lama
        LandingPageContent::where('section', 'faq')->delete();

        // Simpan FAQ baru
        $rows = [];
        foreach ($request->faqs as $i => $faq) {
            $urut = $i + 1;
            $rows[] = ['section' => 'faq', 'key' => 'pertanyaan', 'value' => $faq['pertanyaan'], 'urut' => $urut, 'jenjang' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()];
            $rows[] = ['section' => 'faq', 'key' => 'jawaban',    'value' => $faq['jawaban'],    'urut' => $urut, 'jenjang' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()];
        }

        LandingPageContent::insert($rows);
        LandingPageContent::hapusCache();

        return back()->with('success', '✅ FAQ berhasil diperbarui!');
    }

    // ── Syarat: simpan syarat per jenjang ──
    public function updateSyarat(Request $request)
    {
        $request->validate([
            'jenjang' => 'required|in:SDIT',
            'items'   => 'required|array',
            'items.*' => 'required|string|max:300',
        ]);

        // Hapus syarat jenjang ini saja
        LandingPageContent::where('section', 'syarat')
            ->where('jenjang', $request->jenjang)
            ->delete();

        // Simpan yang baru
        $rows = [];
        foreach ($request->items as $i => $item) {
            if (empty(trim($item))) continue;
            $rows[] = [
                'section'    => 'syarat',
                'key'        => 'item',
                'value'      => $item,
                'urut'       => $i + 1,
                'jenjang'    => $request->jenjang,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        LandingPageContent::insert($rows);
        LandingPageContent::hapusCache();

        return back()->with('success', '✅ Syarat ' . $request->jenjang . ' berhasil diperbarui!');
    }

    // ── Jenjang: update field kartu jenjang tertentu ──
    public function updateJenjang(Request $request)
    {
        $request->validate([
            'jenjang'    => 'required|in:SDIT',
            'key'        => 'required|string',
            'value'      => 'nullable|string',
            'urut'       => 'required|integer',
        ]);

        LandingPageContent::updateOrCreate(
            ['section' => 'jenjang', 'key' => $request->key, 'jenjang' => $request->jenjang],
            ['value' => $request->value, 'urut' => $request->urut, 'is_active' => true]
        );

        LandingPageContent::hapusCache();
        return response()->json(['success' => true, 'message' => 'Tersimpan!']);
    }

    // ── Toggle tampil/sembunyikan item ──
    public function toggleItem(LandingPageContent $item)
    {
        $item->update(['is_active' => !$item->is_active]);
        LandingPageContent::hapusCache();
        return response()->json(['is_active' => $item->is_active]);
    }

    // ── Preview landing page di tab baru ──
    public function preview()
    {
        return redirect('/');
    }
}
