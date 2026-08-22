<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaturan_spmbs', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran');              // e.g. "2024/2025"
            $table->enum('jenjang', ['SDIT']);

            $table->date('tanggal_buka')->nullable();    // Kapan pendaftaran dibuka
            $table->date('tanggal_tutup')->nullable();   // Kapan pendaftaran ditutup
            $table->decimal('biaya_pendaftaran', 12, 2)->default(0);
            $table->string('link_google_form')->nullable(); // Link formulir eksternal (opsional, jika ada)
            $table->string('link_grup_wa')->nullable();  // Default link WA grup
            $table->boolean('is_aktif')->default(true);  // Apakah SPMB sedang berjalan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_spmbs');
    }
};
