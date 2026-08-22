<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('banks', function (Blueprint $table) {
        // Tambahkan kolom logo setelah kolom nama_bank (boleh kosong/nullable)
        $table->string('logo')->nullable()->after('nama_bank');
    });
}

public function down(): void
{
    Schema::table('banks', function (Blueprint $table) {
        $table->dropColumn('logo');
    });
}
};
