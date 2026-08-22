<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPendaftaran extends Model
{
    protected $table = 'dokumen_pendaftarans';

    protected $fillable = [
        'pendaftaran_id',
        'jenis_dokumen',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'ukuran_file',
        'status_verifikasi',
        'keterangan',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    // ── Relasi ke pendaftaran ──
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    // ── Relasi ke admin verifikator ──
    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ── URL lengkap file ──
    public function urlFile(): string
    {
        return asset('storage/' . $this->file_path);
    }

    // ── Ukuran file dalam format manusia (KB/MB) ──
    public function ukuranFormat(): string
    {
        if (!$this->ukuran_file) return '-';
        if ($this->ukuran_file >= 1048576) {
            return round($this->ukuran_file / 1048576, 1) . ' MB';
        }
        return round($this->ukuran_file / 1024, 0) . ' KB';
    }

    // ── Daftar semua jenis dokumen beserta label & aturannya ──
    // Dipanggil dari controller & view untuk generate form secara dinamis
    public static function daftarJenis(): array
    {
        return [
            // key => [label, wajib untuk jenjang apa saja, ikon]
            'akte_kelahiran' => [
                'label'   => 'Akta Kelahiran',
                'jenjang' => ['SDIT'],
                'opsional'=> false,
                'icon'    => 'bi-file-earmark-person',
                'info'    => 'Scan/foto akta kelahiran yang jelas. Format JPG, PNG, atau PDF.',
            ],
            'kartu_keluarga' => [
                'label'   => 'Kartu Keluarga (KK)',
                'jenjang' => ['SDIT'],
                'opsional'=> false,
                'icon'    => 'bi-people-fill',
                'info'    => 'Scan/foto KK yang memuat nama calon siswa.',
            ],
            'pas_foto' => [
                'label'   => 'Pas Foto (3×4)',
                'jenjang' => ['SDIT'],
                'opsional'=> false,
                'icon'    => 'bi-person-bounding-box',
                'info'    => 'Foto terbaru, latar merah/biru, berpakaian rapi. Format JPG atau PNG.',
            ],
            'rapor_tk' => [
                'label'   => 'Rapor TK / PAUD',
                'jenjang' => ['SDIT'],
                'opsional'=> true,                   // opsional
                'icon'    => 'bi-journal-text',
                'info'    => 'Rapor TK/PAUD jika tersedia. Tidak wajib jika belum bersekolah.',
            ],
        ];
    }

    // ── Filter jenis dokumen yang berlaku untuk jenjang tertentu ──
    public static function untukJenjang(string $jenjang): array
    {
        return array_filter(
            self::daftarJenis(),
            fn($d) => in_array($jenjang, $d['jenjang'])
        );
    }

    // ── Cek apakah dokumen wajib sudah semua diupload & diterima ──
    public static function cekKelengkapan(Pendaftaran $pendaftaran): array
    {
        $jenisList  = self::untukJenjang($pendaftaran->jenjang);
        $dokumenAda = $pendaftaran->dokumens->keyBy('jenis_dokumen');

        $wajibSelesai  = true;
        $totalWajib    = 0;
        $totalSelesai  = 0;
        $detail        = [];

        foreach ($jenisList as $key => $info) {
            $doc    = $dokumenAda->get($key);
            $status = 'belum_upload';

            if ($doc) {
                $status = $doc->status_verifikasi; // menunggu / diterima / ditolak
            }

            if (!$info['opsional']) {
                $totalWajib++;
                if ($status === 'diterima') {
                    $totalSelesai++;
                } else {
                    $wajibSelesai = false;
                }
            }

            $detail[$key] = [
                'info'   => $info,
                'dokumen'=> $doc,
                'status' => $status,
            ];
        }

        return [
            'lengkap'       => $wajibSelesai,
            'total_wajib'   => $totalWajib,
            'total_selesai' => $totalSelesai,
            'detail'        => $detail,
        ];
    }
}
