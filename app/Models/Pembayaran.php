<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'pendaftaran_id', 'bank_id', 'bukti_file', 'jumlah', 'bank_pengirim',
        'nama_pengirim', 'tanggal_bayar', 'status_verifikasi',
        'keterangan', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'verified_at'   => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    // Bank tujuan transfer yang dipilih user saat upload bukti pembayaran
    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ── URL lengkap file bukti pembayaran ──
    public function urlBukti(): string
    {
        return asset('storage/' . $this->bukti_file);
    }
}
