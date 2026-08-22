<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Nama lengkap
            $table->string('email')->unique();          // Email login
            $table->string('no_hp')->nullable();        // No. HP / WA
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user'); // Role pengguna
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
