<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Tambah kolom tahun ajaran setelah kolom 'jenjang'
            $table->string('tahun_ajaran', 9)
                  ->after('jenjang')
                  ->default('2024/2025')
                  ->comment('Format: 2024/2025');

            // Hapus unique lama di nomor_pendaftaran (sudah ada)
            // Tambah unique constraint: 1 user hanya bisa daftar
            // 1 kali per jenjang per tahun ajaran
            $table->unique(
                ['user_id', 'jenjang', 'tahun_ajaran'],
                'unik_pendaftaran_per_tahun'
            );
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropUnique('unik_pendaftaran_per_tahun');
            $table->dropColumn('tahun_ajaran');
        });
    }
};
