<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarUlang extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'pendaftaran_id', 'link_grup_wa', 'sudah_daftar_ulang',
        'daftar_ulang_at', 'keterangan', 'bukti_bayar_daftar_ulang',
    ];

    protected $casts = [
        'sudah_daftar_ulang' => 'boolean',
        'daftar_ulang_at'    => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}

