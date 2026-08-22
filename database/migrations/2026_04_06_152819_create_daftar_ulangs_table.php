<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('daftar_ulangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained()->onDelete('cascade');

            $table->string('link_grup_wa')->nullable();  // Link grup WhatsApp
            $table->boolean('sudah_daftar_ulang')->default(false);
            $table->timestamp('daftar_ulang_at')->nullable();
            $table->text('keterangan')->nullable();

            // File pendukung daftar ulang (opsional)
            $table->string('bukti_bayar_daftar_ulang')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_ulangs');
    }
};
