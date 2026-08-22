<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PengaturanSpmb; // Sesuaikan dengan nama model kamu
use Carbon\Carbon;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tahun_ajaran' => '2026/2027',
                'jenjang' => 'SDIT',
                'tanggal_buka' => Carbon::now(),
                'tanggal_tutup' => Carbon::now()->addMonths(3),
                'biaya_pendaftaran' => 350000,
                'link_google_form' => 'https://forms.gle/example2',
                'link_grup_wa' => 'https://chat.whatsapp.com/example2',
                'is_aktif' => true,
                'keterangan' => 'Penerimaan Siswa Baru SDIT',
            ],
        ];

        foreach ($data as $item) {
            // Gunakan updateOrCreate supaya kalau dijalankan ulang tidak duplikat
            PengaturanSpmb::updateOrCreate(
                ['jenjang' => $item['jenjang'], 'tahun_ajaran' => $item['tahun_ajaran']],
                $item
            );
        }
    }
}
