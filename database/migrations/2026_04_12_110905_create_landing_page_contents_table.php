<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('landing_page_contents', function (Blueprint $table) {
            $table->id();

            // Section = bagian landing page (hero, jenjang, faq, dll.)
            $table->string('section');

            // Key = nama field dalam section tersebut
            // Contoh: section='hero', key='judul'
            $table->string('key');

            // Value = isi konten (teks, angka, url, dsb.)
            $table->text('value')->nullable();

            // Untuk item yang punya banyak baris (FAQ, Jenjang, Syarat)
            // urut = nomor urut tampil
            $table->integer('urut')->default(0);

            // Untuk item yang terkait jenjang tertentu (Syarat per jenjang)
            $table->string('jenjang')->nullable();

            // is_active = apakah item ini ditampilkan
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Index: cepat cari berdasarkan section
            $table->index(['section', 'key']);
            $table->index(['section', 'urut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_page_contents');
    }
};
