<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank');         // BRI, BNI, Mandiri, dll
            $table->string('nomor_rekening');    // 1234567890
            $table->string('atas_nama');         // Yayasan SD IT Nurul Ummah tigo Jangko
            $table->text('keterangan')->nullable(); // Info tambahan
            $table->boolean('is_aktif')->default(true);
            $table->integer('urutan')->default(0); // urutan tampil
            $table->timestamps();
        });

        // Seeder data awal
        \DB::table('banks')->insert([
            [
                'nama_bank'      => 'Bank BRI',
                'nomor_rekening' => '1234-5678-9012-345',
                'atas_nama'      => 'Yayasan SD IT Nurul Ummah tigo Jangko',
                'keterangan'     => 'Transfer via ATM, Mobile Banking, atau Internet Banking',
                'is_aktif'       => true,
                'urutan'         => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
