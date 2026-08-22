<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   // Penerima notif
            $table->foreignId('pendaftaran_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('judul');                    // Judul notifikasi
            $table->text('pesan');                      // Isi pesan
            $table->enum('tipe', [
                'info',
                'pembayaran',
                'hasil_seleksi',
                'daftar_ulang',
                'umum'
            ])->default('info');

            $table->boolean('sudah_dibaca')->default(false); // Sudah dibaca atau belum
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};

