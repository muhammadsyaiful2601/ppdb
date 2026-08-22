<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hasil_seleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained()->onDelete('cascade');

            // ── Penilaian ──
            $table->decimal('nilai_kuis', 5, 2)->nullable();         // Nilai kuis / tes
            $table->decimal('nilai_wawancara', 5, 2)->nullable();    // Nilai wawancara
            $table->decimal('nilai_akhir', 5, 2)->nullable();        // Nilai total

            // ── Keputusan ──
            $table->enum('keputusan', ['lulus', 'tidak_lulus', 'menunggu'])->default('menunggu');
            $table->text('catatan')->nullable();                      // Catatan hasil seleksi

            $table->foreignId('dinilai_oleh')->nullable()->constrained('users'); // Admin penilai
            $table->timestamp('dinilai_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_seleksis');
    }
};
