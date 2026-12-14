<?php

namespace Tests\Feature;

use App\Models\PengaturanSpmb;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPpdbManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_kepala_sekolah_can_manage_public_timeline(): void
    {
        $pengaturan = PengaturanSpmb::create([
            'tahun_ajaran' => '2026/2027',
            'jenjang' => 'SDIT',
            'tanggal_buka' => '2026-03-01',
            'tanggal_tutup' => '2026-03-31',
            'biaya_pendaftaran' => 250000,
            'is_aktif' => true,
        ]);
        $kepalaSekolah = User::factory()->create([
            'role' => 'kepala_sekolah',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($kepalaSekolah)
            ->get(route('kepala_sekolah.jadwal'))
            ->assertOk()
            ->assertSee('Kelola Jadwal PPDB');

        $this->actingAs($kepalaSekolah)
            ->put(route('kepala_sekolah.jadwal.update'), $this->validPayload($pengaturan))
            ->assertRedirect(route('kepala_sekolah.jadwal'));

        $this->assertDatabaseHas('landing_page_contents', [
            'section' => 'jadwal',
            'key' => 'judul',
            'value' => 'Jadwal SPMB',
        ]);
        $this->assertDatabaseHas('pengaturan_spmbs', [
            'id' => $pengaturan->id,
            'tanggal_buka' => '2026-03-05',
            'biaya_pendaftaran' => 300000,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.landing-page.jadwal'))
            ->assertOk()
            ->assertSee('Tahapan Jadwal Lainnya');

        $adminPayload = $this->validPayload($pengaturan);
        $adminPayload['judul'] = 'Jadwal PPDB Admin';
        $this->actingAs($admin)
            ->put(route('admin.landing-page.jadwal.update'), $adminPayload)
            ->assertRedirect(route('admin.landing-page.jadwal'));

        $this->assertDatabaseHas('landing_page_contents', [
            'section' => 'jadwal',
            'key' => 'judul',
            'value' => 'Jadwal PPDB Admin',
        ]);
    }

    public function test_non_staff_cannot_manage_the_timeline(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.landing-page.jadwal'))
            ->assertRedirect(route('user.dashboard'));
    }

    private function validPayload(PengaturanSpmb $pengaturan): array
    {
        return [
            'judul' => 'Jadwal SPMB',
            'deskripsi' => 'Jadwal penerimaan murid baru.',
            'registration' => [
                1 => ['event' => 'Mulai Daftar', 'detail' => 'Pendaftaran online dibuka'],
                2 => ['event' => 'Akhir Daftar', 'detail' => 'Pastikan berkas lengkap'],
            ],
            'items' => [
                ['angka' => '10', 'bulan' => 'April 2026', 'event' => 'Tes', 'detail' => 'Tes calon murid'],
            ],
            'spmb' => [
                $pengaturan->id => [
                    'tanggal_buka' => '2026-03-05',
                    'tanggal_tutup' => '2026-04-05',
                    'biaya_pendaftaran' => 300000,
                    'is_aktif' => '1',
                ],
            ],
        ];
    }
}
