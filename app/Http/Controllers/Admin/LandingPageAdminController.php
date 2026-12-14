<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageContent;
use App\Models\PengaturanSpmb;
use Illuminate\Support\Facades\DB;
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

    public function jadwal()
    {
        $records = LandingPageContent::section('jadwal')->orderBy('urut')->get();
        $header = $records->where('urut', 0)->pluck('value', 'key');
        $cards = $records->where('urut', '>', 0)
            ->groupBy('urut')
            ->map(fn ($rows) => $rows->pluck('value', 'key')->all());

        $registrationCards = [
            1 => ['event' => 'Buka Pendaftaran', 'detail' => 'Sistem online dibuka'],
            2 => ['event' => 'Tutup Pendaftaran', 'detail' => 'Batas upload berkas'],
        ];
        foreach ($registrationCards as $urut => $defaults) {
            $registrationCards[$urut] = array_merge($defaults, $cards->get($urut, []));
        }

        $defaultMilestones = [
            ['angka' => '7–10', 'bulan' => 'Apr ' . now()->year, 'event' => 'Tes & Wawancara', 'detail' => 'Jadwal via notifikasi'],
            ['angka' => '20', 'bulan' => 'Apr ' . now()->year, 'event' => 'Pengumuman Hasil', 'detail' => 'Via dashboard'],
            ['angka' => '1–15', 'bulan' => 'Mei ' . now()->year, 'event' => 'Daftar Ulang', 'detail' => 'Khusus yang lulus'],
            ['angka' => 'Jul', 'bulan' => (string) now()->year, 'event' => 'Tahun Ajaran Baru', 'detail' => 'Belajar dimulai'],
        ];
        $milestones = $cards->filter(fn ($card, $urut) => $urut > 2)
            ->sortKeys()
            ->values()
            ->all();
        if ($milestones === []) {
            $milestones = $defaultMilestones;
        }

        $pengaturans = PengaturanSpmb::terbaruPerJenjang();
        $saveRoute = request()->user()->isKepalaSekolah()
            ? 'kepala_sekolah.jadwal.update'
            : 'admin.landing-page.jadwal.update';
        $backUrl = request()->user()->isKepalaSekolah()
            ? route('kepala_sekolah.dashboard')
            : route('admin.dashboard');

        return view('admin.landing_page.jadwal', [
            'judul' => $header->get('judul', 'Jadwal PPDB'),
            'deskripsi' => $header->get('deskripsi', 'Perhatikan jadwal berikut agar tidak melewatkan tahapan penting.'),
            'registrationCards' => $registrationCards,
            'milestones' => $milestones,
            'pengaturans' => $pengaturans,
            'saveRoute' => $saveRoute,
            'backUrl' => $backUrl,
        ]);
    }

    public function updateJadwal(Request $request)
    {
        $pengaturans = PengaturanSpmb::terbaruPerJenjang();
        $rules = [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'registration.1.event' => ['required', 'string', 'max:100'],
            'registration.1.detail' => ['nullable', 'string', 'max:200'],
            'registration.2.event' => ['required', 'string', 'max:100'],
            'registration.2.detail' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1', 'max:8'],
            'items.*.angka' => ['required', 'string', 'max:30'],
            'items.*.bulan' => ['required', 'string', 'max:50'],
            'items.*.event' => ['required', 'string', 'max:100'],
            'items.*.detail' => ['nullable', 'string', 'max:200'],
        ];

        foreach ($pengaturans as $pengaturan) {
            $prefix = 'spmb.' . $pengaturan->id . '.';
            $rules[$prefix . 'tanggal_buka'] = ['required', 'date'];
            $rules[$prefix . 'tanggal_tutup'] = [
                'required',
                'date',
                'after_or_equal:' . $prefix . 'tanggal_buka',
            ];
            $rules[$prefix . 'biaya_pendaftaran'] = ['required', 'numeric', 'min:0'];
            $rules[$prefix . 'is_aktif'] = ['required', 'boolean'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $pengaturans) {
            foreach ($pengaturans as $pengaturan) {
                $settings = $validated['spmb'][$pengaturan->id];
                $pengaturan->update([
                    'tanggal_buka' => $settings['tanggal_buka'],
                    'tanggal_tutup' => $settings['tanggal_tutup'],
                    'biaya_pendaftaran' => $settings['biaya_pendaftaran'],
                    'is_aktif' => $settings['is_aktif'],
                ]);
            }

            LandingPageContent::where('section', 'jadwal')->delete();

            $rows = [
                ['urut' => 0, 'key' => 'judul', 'value' => $validated['judul']],
                ['urut' => 0, 'key' => 'deskripsi', 'value' => $validated['deskripsi'] ?? ''],
            ];

            foreach ($validated['registration'] as $urut => $card) {
                $rows[] = ['urut' => (int) $urut, 'key' => 'event', 'value' => $card['event']];
                $rows[] = ['urut' => (int) $urut, 'key' => 'detail', 'value' => $card['detail'] ?? ''];
            }

            foreach (array_values($validated['items']) as $index => $card) {
                $urut = $index + 3;
                foreach (['angka', 'bulan', 'event', 'detail'] as $key) {
                    $rows[] = ['urut' => $urut, 'key' => $key, 'value' => $card[$key] ?? ''];
                }
            }

            $now = now();
            LandingPageContent::insert(array_map(fn ($row) => [
                'section' => 'jadwal',
                'key' => $row['key'],
                'value' => $row['value'],
                'urut' => $row['urut'],
                'jenjang' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ], $rows));
        });

        LandingPageContent::hapusCache();

        $route = $request->user()->isKepalaSekolah()
            ? 'kepala_sekolah.jadwal'
            : 'admin.landing-page.jadwal';

        return redirect()->route($route)->with('success', 'Jadwal PPDB berhasil diperbarui.');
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

        return back()->with('success', 'FAQ berhasil diperbarui!');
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

        return back()->with('success', 'Syarat ' . $request->jenjang . ' berhasil diperbarui!');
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
