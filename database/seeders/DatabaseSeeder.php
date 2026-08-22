<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PengaturanSpmb;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Buat akun Admin default ──
        User::updateOrCreate(
            ['email' => 'admin@sditnurulummahtigojangko.sch.id'],
            [
                'name'     => 'Admin PPDB',
                'email'    => 'admin@sditnurulummahtigojangko.sch.id',
                'no_hp'    => '08123456789',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

         User::updateOrCreate(
        ['email' => 'kepsek@sditnurulummahtigojangko.sch.id'],
        [
            'name'              => 'Kepala Sekolah SD IT Nurul Ummahtigo Jangko',
            'password'          => Hash::make('kepsek123'),
            'role'              => 'kepala_sekolah',
            'email_verified_at' => now(),
        ]
    );

        // ── Buat akun User contoh ──
       User::updateOrCreate(
    ['email' => 'user@example.com'],
    [
        'name'              => 'Orang Tua Contoh',
        'nik'               => '1234567890123456', // ← TAMBAHKAN NIK
        'no_hp'             => '081234567890',
        'password'          => Hash::make('password'),
        'role'              => 'user',
        'email_verified_at' => now(),
    ]
);

        // ── Buat Pengaturan SPMB ──
        $jenjangList = ['SDIT'];

        foreach ($jenjangList as $jenjang) {
            PengaturanSpmb::updateOrCreate(
                ['jenjang' => $jenjang, 'tahun_ajaran' => '2024/2025'],
                [
                    'tahun_ajaran'        => '2024/2025',
                    'jenjang'             => $jenjang,
                    'tanggal_buka'        => '2024-01-15',
                    'tanggal_tutup'       => '2024-03-31',
                    'biaya_pendaftaran'   => 250000,
                    'link_google_form'    => 'https://forms.google.com/your-form-id-here',
                    'link_grup_wa'        => 'https://chat.whatsapp.com/your-group-link-here',
                    'is_aktif'            => true,
                    'keterangan'          => 'SPMB Tahun Ajaran 2026/2027 untuk jenjang ' . $jenjang,
                ]
            );
        }
        $this->call(LandingPageSeeder::class);

        // Update pesan output
    $this->command->info('✅ Seeder selesai!');
    $this->command->info('📧 Admin        : admin@sditnurulummahtigojangko.sch.id   | Password: admin123');
    $this->command->info('📧 Kepala Sekolah: kepsek@sditnurulummahtigojangko.sch.id | Password: kepsek123');
    $this->command->info('📧 User         : user@example.com     | Password: password');
}
}
