<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSeleksi extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'pendaftaran_id', 'nilai_kuis', 'nilai_wawancara',
        'nilai_akhir', 'keputusan', 'catatan',
        'dinilai_oleh', 'dinilai_at',
    ];

    protected $casts = [
        'dinilai_at' => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }
}

