<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang daftar

            // ── Jenjang Pendidikan ──
            $table->enum('jenjang', ['SDIT']); // Pilih jenjang

            // ── Data Anak / Calon Siswa ──
            $table->string('nama_siswa');               // Nama calon siswa
            $table->date('tanggal_lahir');              // Untuk kalkulasi umur & kuis
            $table->enum('jenis_kelamin', ['L', 'P']); // L=Laki, P=Perempuan
            $table->string('tempat_lahir');
            $table->string('asal_sekolah')->nullable(); // Sekolah/TK asal
            $table->text('alamat');
            $table->string('agama')->default('Islam');

            // ── Data Orang Tua ──
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->string('no_hp_ortu');              // No. HP orang tua (untuk kirim pesan)
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->text('alamat_ortu')->nullable();

            // ── Status Pendaftaran ──
            // draft = belum lengkap, submitted = sudah kirim, review = sedang diproses
            $table->enum('status', [
                'draft',
                'submitted',
                'review',
                'lulus',
                'tidak_lulus'
            ])->default('draft');

            $table->string('nomor_pendaftaran')->unique()->nullable(); // Nomor unik pendaftaran
            $table->text('catatan_admin')->nullable();  // Catatan dari admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
