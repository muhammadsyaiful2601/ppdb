<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokumen_pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')
                  ->constrained()
                  ->onDelete('cascade');

            // ── Jenis dokumen ──────────────────────────────
            // Nilai yang mungkin:
            //   akte_kelahiran  → wajib
            //   kartu_keluarga  → wajib
            //   pas_foto        → wajib
            //   rapor_tk        → wajib (untuk pendaftar SDIT dari TK/PAUD)
            $table->string('jenis_dokumen');

            // ── File ───────────────────────────────────────
            $table->string('file_path');           // Path file di storage
            $table->string('nama_file_asli');      // Nama file asli dari user
            $table->string('mime_type')->nullable(); // jpg, png, pdf, dsb.
            $table->integer('ukuran_file')->nullable(); // bytes

            // ── Verifikasi oleh Admin ──────────────────────
            $table->enum('status_verifikasi', [
                'menunggu',   // Baru diupload, belum dicek
                'diterima',   // Dokumen valid
                'ditolak',    // Dokumen tidak valid
            ])->default('menunggu');

            $table->text('keterangan')->nullable();  // Catatan admin (alasan ditolak dll.)
            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users');
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            // Satu pendaftaran hanya boleh punya 1 file per jenis dokumen
            $table->unique(['pendaftaran_id', 'jenis_dokumen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendaftarans');
    }
};
