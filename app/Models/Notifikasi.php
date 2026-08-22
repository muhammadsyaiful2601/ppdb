<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'user_id', 'pendaftaran_id', 'judul', 'pesan',
        'tipe', 'sudah_dibaca', 'dibaca_at',
    ];

    protected $casts = [
        'sudah_dibaca' => 'boolean',
        'dibaca_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    // ── Tandai sudah dibaca ──
    public function tandaiDibaca(): void
    {
        $this->update([
            'sudah_dibaca' => true,
            'dibaca_at'    => now(),
        ]);
    }
}

