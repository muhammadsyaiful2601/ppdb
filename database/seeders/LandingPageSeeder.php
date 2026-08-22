<?php

namespace Database\Seeders;

use App\Models\LandingPageContent;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        LandingPageContent::truncate();

        $data = [];

        // ══════════════════════════════
        // SECTION: profil (identitas sekolah)
        // ══════════════════════════════
        $profil = [
            'nama_sekolah' => 'SD IT Nurul Ummah tigo Jangko',
            'singkatan'    => 'SDIT',
            'slogan'       => 'Mencetak Generasi Qurani yang Unggul dan Berakhlak Mulia',
            'alamat'       => 'Jl. Abdullah No. 24, Kec. Padang Panjang Barat, Kota Padang Panjang',
            'no_telp'      => '(021) 1234-5678',
            'email'        => 'spmb@sditnurulummahtigojangko.sch.id',
            'jam_layanan'  => 'Senin–Jumat, 08.00–16.00 WIB',
            'wa_admin'     => '6281234567890',
        ];
        foreach ($profil as $key => $value) {
            $data[] = ['section' => 'profil', 'key' => $key, 'value' => $value, 'urut' => 0];
        }

        // ══════════════════════════════
        // SECTION: hero
        // ══════════════════════════════
        $hero = [
            'badge_teks'   => 'SPMB Tahun Ajaran 2025/2026 Dibuka',
            'judul_1'      => 'Seleksi Penerimaan Murid Baru',
            'judul_2'      => 'SD IT Nurul Ummahtigo Jangko',
            'sub_judul'    => 'Daftarkan putra-putri Anda di sekolah Islam terpadu berkualitas. Proses pendaftaran online, mudah, cepat, dan transparan.',
            'btn_daftar'   => 'Mulai Pendaftaran',
            'btn_info'     => 'Pelajari Alurnya',
            // Statistik hero
            'stat_1_angka' => '500+',
            'stat_1_label' => 'Siswa Aktif',
            'stat_2_angka' => '3',
            'stat_2_label' => 'Jenjang Pendidikan',
            'stat_3_angka' => '15+',
            'stat_3_label' => 'Tahun Pengalaman',
            'stat_4_angka' => '98%',
            'stat_4_label' => 'Kepuasan Orang Tua',
        ];
        foreach ($hero as $key => $value) {
            $data[] = ['section' => 'hero', 'key' => $key, 'value' => $value, 'urut' => 0];
        }

        // ══════════════════════════════
        // SECTION: jenjang
        // ══════════════════════════════
        $jenjangList = [
            [
                'key'    => 'SDIT',
                'urut'   => 1,
                'fields' => [
                    'nama'      => 'SDIT',
                    'nama_panjang' => 'Sekolah Dasar Islam Terpadu',
                    'usia'      => 'Usia 6–12 Tahun',
                    'deskripsi' => 'Kurikulum nasional dipadukan dengan nilai-nilai Islam dan program tahfizh Al-Qur\'an secara intensif.',
                    'ikon'      => '📚',
                    'warna'     => '#1a6b3a',
                    'warna_bg'  => '#eaf3fb',
                ],
            ],
        ];

        foreach ($jenjangList as $j) {
            foreach ($j['fields'] as $fieldKey => $fieldValue) {
                $data[] = [
                    'section' => 'jenjang',
                    'key'     => $fieldKey,
                    'value'   => $fieldValue,
                    'urut'    => $j['urut'],
                    'jenjang' => $j['key'],
                ];
            }
        }

        // ══════════════════════════════
        // SECTION: faq
        // ══════════════════════════════
        $faqs = [
            ['Apakah pendaftaran bisa dilakukan secara offline?', 'Pendaftaran dilakukan secara online melalui sistem ini. Namun untuk tes dan wawancara, calon siswa diwajibkan hadir langsung ke sekolah sesuai jadwal yang ditetapkan panitia.'],
            ['Bisakah satu akun mendaftar untuk lebih dari satu anak?', 'Bisa. Satu akun dapat membuat beberapa formulir pendaftaran untuk anak yang berbeda. Namun setiap anak hanya dapat mendaftar pada satu jenjang yang sesuai usianya.'],
            ['Apa yang terjadi jika bukti pembayaran saya ditolak admin?', 'Anda akan menerima notifikasi di dashboard beserta keterangan alasan penolakan. Anda dapat mengunggah ulang bukti pembayaran yang benar melalui halaman pembayaran.'],
            ['Bagaimana cara mengetahui hasil seleksi?', 'Hasil seleksi akan tampil sebagai notifikasi di dashboard pendaftaran Anda. Status akan berubah menjadi Lulus atau Tidak Lulus disertai catatan dari panitia SPMB.'],
            ['Apakah ada program beasiswa atau keringanan biaya?', 'Program beasiswa tersedia untuk calon siswa berprestasi dan keluarga kurang mampu. Silakan hubungi langsung pihak sekolah untuk informasi lebih lanjut.'],
            ['Dokumen apa yang perlu dibawa saat tes dan wawancara?', 'Bawa dokumen asli yang sudah diunggah (akta kelahiran, KK, pas foto) serta print bukti pendaftaran dari dashboard. Panitia akan mengkonfirmasi persyaratan via notifikasi.'],
        ];

        foreach ($faqs as $i => [$pertanyaan, $jawaban]) {
            $data[] = ['section' => 'faq', 'key' => 'pertanyaan', 'value' => $pertanyaan, 'urut' => $i + 1];
            $data[] = ['section' => 'faq', 'key' => 'jawaban',    'value' => $jawaban,    'urut' => $i + 1];
        }

        // ══════════════════════════════
        // SECTION: syarat (per jenjang)
        // ══════════════════════════════
        $syarats = [
            'SDIT'  => [
                'Akta kelahiran anak (scan/foto jelas)',
                'Kartu Keluarga (KK)',
                'Pas foto terbaru 3×4',
                'Rapor TK/PAUD (opsional jika ada)',
                'Bukti pembayaran biaya pendaftaran',
            ],
        ];

        foreach ($syarats as $jenjang => $items) {
            foreach ($items as $i => $item) {
                $data[] = [
                    'section' => 'syarat',
                    'key'     => 'item',
                    'value'   => $item,
                    'urut'    => $i + 1,
                    'jenjang' => $jenjang,
                ];
            }
        }

        // ══════════════════════════════
        // SECTION: kontak
        // ══════════════════════════════
        $kontak = [
            'alamat'      => 'Jl. Abdullah No. 24, Kec. Padang Panjang Barat, Kota Padang Panjang',
            'no_telp'     => '(021) 1234-5678',
            'email'       => 'spmb@sditnurulummahtigojangko.sch.id',
            'jam_layanan' => 'Senin–Jumat, 08.00–16.00 WIB',
            'wa_admin'    => '6281234567890',
            'maps_embed'  => '',
        ];
        foreach ($kontak as $key => $value) {
            $data[] = ['section' => 'kontak', 'key' => $key, 'value' => $value, 'urut' => 0];
        }

        // ══════════════════════════════
        // SECTION: cta (call to action)
        // ══════════════════════════════
        $cta = [
            'judul'     => 'Daftarkan Putra-Putri Anda Sekarang',
            'sub_judul' => 'Bergabunglah bersama ratusan keluarga yang telah mempercayakan pendidikan anak mereka kepada SD IT Nurul Ummah tigo Jangko. Pendaftaran online, mudah, dan transparan.',
            'btn_daftar'=> 'Daftar Sekarang',
            'btn_masuk' => 'Sudah Punya Akun? Masuk',
        ];
        foreach ($cta as $key => $value) {
            $data[] = ['section' => 'cta', 'key' => $key, 'value' => $value, 'urut' => 0];
        }

        // Insert semua data
        foreach ($data as &$row) {
            $row['is_active']  = true;
            $row['created_at'] = now();
            $row['updated_at'] = now();
            if (!isset($row['jenjang'])) $row['jenjang'] = null;
        }

        LandingPageContent::insert($data);

        $this->command->info('✅ Landing page seeder selesai! ' . count($data) . ' baris konten ditambahkan.');
    }
}
