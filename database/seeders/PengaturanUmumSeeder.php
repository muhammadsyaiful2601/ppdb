<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Pastikan ini di-import

class PengaturanUmumSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan kode Anda di sini
        DB::table('pengaturan_umums')->insert([
            [
                'key' => 'link_wa_umum',
                'value' => null, // link grup umum pasca bayar
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
