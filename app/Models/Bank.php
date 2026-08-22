<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'banks';

    // Perapian susunan kolom fillable agar mudah dibaca jika bertambah
    protected $fillable = [
        'nama_bank',
        'logo',
        'nomor_rekening',
        'atas_nama',
        'keterangan',
        'is_aktif',
        'urutan',
    ];

    // Cast attributes
    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    /**
     * Scope untuk mengambil bank yang aktif dan diurutkan
     */
    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan', 'asc');
    }
}
