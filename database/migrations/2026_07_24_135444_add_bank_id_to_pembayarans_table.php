<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            // Kolom bank_id: relasi ke tabel banks (bank tujuan transfer yang dipilih user).
            // Dibuat nullable() karena data pembayaran LAMA (sebelum kolom ini ada)
            // tidak punya nilai untuk field ini — supaya tidak error saat migration jalan.
            $table->foreignId('bank_id')
                ->nullable()
                ->after('pendaftaran_id')
                ->constrained('banks')
                ->nullOnDelete(); // Jika bank dihapus admin, data pembayaran lama tidak ikut terhapus
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropColumn('bank_id');
        });
    }
};
