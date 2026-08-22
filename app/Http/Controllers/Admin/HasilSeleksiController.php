<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\HasilSeleksi;
use App\Models\Notifikasi;
use App\Models\DaftarUlang;
use App\Models\PengaturanSpmb;
use Illuminate\Http\Request;

class HasilSeleksiController extends Controller
{
    public function show(Pendaftaran $pendaftaran)
    {
        $hasilSeleksi = $pendaftaran->hasilSeleksi;
        return view('admin.hasil_seleksi.show', compact('pendaftaran', 'hasilSeleksi'));
    }

    // Simpan hasil seleksi (pertama kali)
    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'nilai_kuis'       => 'nullable|numeric|min:0|max:100',
            'nilai_wawancara'  => 'nullable|numeric|min:0|max:100',
            'keputusan'        => 'required|in:lulus,tidak_lulus',
            'catatan'          => 'nullable|string',
        ]);

        // Nilai kuis/tes diisi manual oleh admin (tidak ada lagi ujian CBT otomatis).
        $nilaiUjian = $request->nilai_kuis;

        // Hitung nilai akhir = rata-rata nilai yang diisi
        $nilaiAkhir = $this->hitungNilaiAkhir(
            $nilaiUjian,
            $request->nilai_wawancara
        );

        // Buat atau update hasil seleksi
        $hasil = HasilSeleksi::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'nilai_kuis'      => $nilaiUjian,
                'nilai_wawancara' => $request->nilai_wawancara,
                'nilai_akhir'     => $nilaiAkhir,
                'keputusan'       => $request->keputusan,
                'catatan'         => $request->catatan,
                'dinilai_oleh'    => auth()->id(),
                'dinilai_at'      => now(),
            ]
        );

        // Update status pendaftaran sesuai keputusan
        $pendaftaran->update(['status' => $request->keputusan]);

        // Jika lulus → buat record DaftarUlang dengan link WA
        if ($request->keputusan === 'lulus') {
            $pengaturan = PengaturanSpmb::aktif()
                ->where('jenjang', $pendaftaran->jenjang)
                ->first();

            DaftarUlang::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                ['link_grup_wa' => $pengaturan?->link_grup_wa]
            );
        }

        // Kirim notifikasi hasil seleksi
        $this->kirimNotifikasiHasil($pendaftaran, $request->keputusan);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Hasil seleksi berhasil disimpan!');
    }

    // Update hasil seleksi yang sudah ada
    public function update(Request $request, HasilSeleksi $hasilSeleksi)
    {
        $request->validate([
            'nilai_kuis'      => 'nullable|numeric|min:0|max:100',
            'nilai_wawancara' => 'nullable|numeric|min:0|max:100',
            'keputusan'       => 'required|in:lulus,tidak_lulus',
            'catatan'         => 'nullable|string',
        ]);

        $pendaftaran = $hasilSeleksi->pendaftaran;

        // Nilai kuis/tes diisi manual oleh admin (tidak ada lagi ujian CBT otomatis).
        $nilaiUjian = $request->nilai_kuis;

        $nilaiAkhir = $this->hitungNilaiAkhir($nilaiUjian, $request->nilai_wawancara);

        $hasilSeleksi->update([
            'nilai_kuis'      => $nilaiUjian,
            'nilai_wawancara' => $request->nilai_wawancara,
            'nilai_akhir'     => $nilaiAkhir,
            'keputusan'       => $request->keputusan,
            'catatan'         => $request->catatan,
            'dinilai_oleh'    => auth()->id(),
            'dinilai_at'      => now(),
        ]);

        $hasilSeleksi->pendaftaran->update(['status' => $request->keputusan]);

        return back()->with('success', 'Hasil seleksi diperbarui!');
    }

    // Hitung nilai akhir dari nilai yang tersedia
    private function hitungNilaiAkhir(?float $kuis, ?float $wawancara): ?float
    {
        $nilais = array_filter([$kuis, $wawancara], fn($v) => $v !== null);
        if (empty($nilais)) return null;
        return round(array_sum($nilais) / count($nilais), 2);
    }

    // Kirim notifikasi hasil seleksi
    private function kirimNotifikasiHasil(Pendaftaran $pendaftaran, string $keputusan): void
    {
        Notifikasi::create([
            'user_id'        => $pendaftaran->user_id,
            'pendaftaran_id' => $pendaftaran->id,
            'judul'          => $keputusan === 'lulus'
                ? '🎉 Selamat! Ananda Dinyatakan LULUS Seleksi'
                : '📋 Hasil Seleksi - Tidak Lulus',
            'pesan'          => $keputusan === 'lulus'
                ? 'Alhamdulillah, ananda ' . $pendaftaran->nama_siswa . ' dinyatakan LULUS seleksi SPMB ' . $pendaftaran->jenjang . ' SD IT Nurul Ummah tigo Jangko. Silakan lakukan daftar ulang melalui dashboard.'
                : 'Kami menyampaikan bahwa ananda ' . $pendaftaran->nama_siswa . ' belum berhasil dalam seleksi SPMB ' . $pendaftaran->jenjang . '. Terima kasih atas partisipasinya.',
            'tipe'           => 'hasil_seleksi',
        ]);
    }
}
