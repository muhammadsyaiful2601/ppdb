<?php

namespace Tests\Feature;

use App\Models\DokumenPendaftaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadedFileAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_uploaded_document_from_storage(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $document = $this->createDocumentFor($user);
        Storage::disk('public')->put($document->file_path, 'test image content');

        $response = $this->actingAs($user)->get(route('dokumen.file', $document));

        $response->assertOk();
        $response->assertHeader('content-type', 'image/jpeg');
    }

    public function test_other_users_cannot_view_uploaded_documents(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $document = $this->createDocumentFor($owner);
        Storage::disk('public')->put($document->file_path, 'test image content');

        $this->actingAs($otherUser)
            ->get(route('dokumen.file', $document))
            ->assertForbidden();
    }

    public function test_admin_can_view_uploaded_documents(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $document = $this->createDocumentFor($owner);
        Storage::disk('public')->put($document->file_path, 'test image content');

        $this->actingAs($admin)
            ->get(route('dokumen.file', $document))
            ->assertOk();
    }

    public function test_owner_can_download_all_uploaded_documents_as_a_zip(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $document = $this->createDocumentFor($user);
        Storage::disk('public')->put($document->file_path, 'test image content');

        $response = $this->actingAs($user)
            ->get(route('dokumen.download-all', $document->pendaftaran));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/zip');
        $this->assertStringStartsWith("PK\x03\x04", $response->streamedContent());
    }

    public function test_other_users_cannot_download_all_uploaded_documents(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $document = $this->createDocumentFor($owner);
        Storage::disk('public')->put($document->file_path, 'test image content');

        $this->actingAs($otherUser)
            ->get(route('dokumen.download-all', $document->pendaftaran))
            ->assertForbidden();
    }

    private function createDocumentFor(User $user): DokumenPendaftaran
    {
        $pendaftaran = Pendaftaran::create([
            'user_id' => $user->id,
            'jenjang' => 'SDIT',
            'nama_siswa' => 'Anak Contoh',
            'tanggal_lahir' => '2020-01-01',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Tigo Jangko',
            'alamat' => 'Alamat Contoh',
            'nama_ayah' => 'Ayah Contoh',
            'nama_ibu' => 'Ibu Contoh',
            'no_hp_ortu' => '08123456789',
            'status' => 'draft',
        ]);

        return $pendaftaran->dokumens()->create([
            'jenis_dokumen' => 'akte_kelahiran',
            'file_path' => "dokumen/{$pendaftaran->id}/akte.jpg",
            'nama_file_asli' => 'akte.jpg',
            'mime_type' => 'image/jpeg',
        ]);
    }
}
