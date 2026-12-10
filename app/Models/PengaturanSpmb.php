<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PengaturanSpmb extends \Illuminate\Database\Eloquent\Model
{
    protected $table = 'pengaturan_spmbs';

    protected $fillable = [
        'tahun_ajaran', 'jenjang', 'tanggal_buka', 'tanggal_tutup',
        'biaya_pendaftaran', 'link_google_form', 'link_grup_wa',
        'durasi_ujian_menit', 'is_aktif', 'keterangan',
    ];

    protected $casts = [
        'tanggal_buka'  => 'date',
        'tanggal_tutup' => 'date',
        'is_aktif'      => 'boolean',
    ];

    // ── Scope: ambil pengaturan yang aktif ──
    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    public static function terbaruPerJenjang(): Collection
    {
        return static::query()
            ->orderByDesc('id')
            ->get()
            ->unique('jenjang')
            ->keyBy('jenjang');
    }
}
