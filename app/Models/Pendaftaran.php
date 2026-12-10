<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Pendaftaran extends Model
{
    protected $fillable = [
        'user_id',
        'jenjang',
        'tahun_ajaran',
        'nama_siswa',
        'tanggal_lahir',
        'jenis_kelamin',
        'tempat_lahir',
        'asal_sekolah',
        'alamat',
        'agama',
        'nama_ayah',
        'nama_ibu',
        'no_hp_ortu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat_ortu',
        'status',
        'nomor_pendaftaran',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // ── Boot: otomatis generate nomor pendaftaran ──
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pendaftaran) {
            // 1. Auto-ambil tahun ajaran dari pengaturan yang aktif sesuai jenjang
            $pengaturan = \App\Models\PengaturanSpmb::terbaruPerJenjang()
                ->get($pendaftaran->jenjang);

            $pendaftaran->tahun_ajaran = $pendaftaran->tahun_ajaran
                ?? $pengaturan?->tahun_ajaran
                ?? date('Y') . '/' . (date('Y') + 1);

            // 2. Generate nomor pendaftaran jika masih kosong
            if (empty($pendaftaran->nomor_pendaftaran)) {
                $pendaftaran->nomor_pendaftaran =
                    $pendaftaran->jenjang . '-' .
                    date('Y') . '-' .
                    str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * FUNGSI KRUSIAL: Mengecek apakah pendaftaran sudah bisa di-submit.
     * Dipanggil oleh PendaftaranController@submit
     */
    public function bisaSubmit(): array
    {
        $errors = [];

        // 1. Ambil daftar dokumen wajib untuk jenjang ini
        $daftarWajib = DokumenPendaftaran::untukJenjang($this->jenjang);

        // 2. Ambil dokumen yang sudah diupload user
        $dokumenUser = $this->dokumens->keyBy('jenis_dokumen');

        foreach ($daftarWajib as $key => $info) {
            // Jika dokumen tersebut WAJIB (opsional == false)
            if (isset($info['opsional']) && $info['opsional'] === false) {
                // Cek apakah user sudah upload atau belum
                if (!isset($dokumenUser[$key]) || empty($dokumenUser[$key]->file_path)) {
                    $errors[] = "Berkas wajib belum diunggah: " . $info['label'];
                }
            }
        }

        return $errors;
    }

    // ── Helper: hitung umur calon siswa ──
    public function umurSiswa(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    // ── Relasi-Relasi ──
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function hasilSeleksi(): HasOne
    {
        return $this->hasOne(HasilSeleksi::class);
    }

    public function daftarUlang(): HasOne
    {
        return $this->hasOne(DaftarUlang::class);
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(DokumenPendaftaran::class);
    }

    // ── Scopes ──
    public function scopeJenjang($query, $jenjang)
    {
        return $query->where('jenjang', $jenjang);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', '!=', 'draft');
    }

    // ── Label status yang ramah pengguna ──
    public function labelStatus(): string
    {
        return match ($this->status) {
            'draft'         => '📝 Belum Lengkap',
            'submitted'     => '✅ Terkirim',
            'review'        => '🔍 Sedang Diverifikasi',
            'lulus'         => '🎉 Lulus',
            'tidak_lulus'   => '❌ Tidak Lulus',
            default         => 'Tidak Diketahui',
        };
    }

    // ── Ambil satu dokumen berdasarkan jenisnya ──
    public function dokumen(string $jenis): ?DokumenPendaftaran
    {
        return $this->dokumens->where('jenis_dokumen', $jenis)->first();
    }
}
