<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'nik',       // ← TAMBAHKAN INI
        'email',
        'no_hp',
        'password',
        'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- Helper: Cek Role Admin ---
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Pastikan ini sudah ada:
    public function isKepalaSekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }


    public function isStaff(): bool
    {
        // Helper: apakah pengguna ini staff sekolah (admin atau kepala sekolah)?
        return in_array($this->role, ['admin', 'kepala_sekolah']);
    }

    // --- Relasi ke Pendaftaran ---
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    // --- Relasi ke Notifikasi ---
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    // --- Hitung Notifikasi Belum Dibaca ---

    public function notifikasiTidakTerbaca()
    {
        // ✅ Sudah dikonfirmasi: kolom di database bernama 'sudah_dibaca'
        return $this->notifikasis()->where('sudah_dibaca', false)->count();
    }
}
