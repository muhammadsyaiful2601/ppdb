<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained()->onDelete('cascade');

            $table->string('bukti_file');               // Path file upload
            $table->decimal('jumlah', 12, 2)->nullable(); // Nominal pembayaran
            $table->string('bank_pengirim')->nullable(); // Bank asal transfer
            $table->string('nama_pengirim')->nullable(); // Nama rekening pengirim
            $table->date('tanggal_bayar')->nullable();

            // Status verifikasi oleh admin
            $table->enum('status_verifikasi', [
                'menunggu',    // Belum diverifikasi
                'diterima',    // Pembayaran valid
                'ditolak'      // Pembayaran tidak valid
            ])->default('menunggu');

            $table->text('keterangan')->nullable();      // Catatan admin saat verifikasi
            $table->foreignId('verified_by')->nullable()->constrained('users'); // Admin yang verifikasi
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
