<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LandingPageContent extends Model
{
    protected $table = 'landing_page_contents';

    protected $fillable = [
        'section', 'key', 'value', 'urut', 'jenjang', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urut'      => 'integer',
    ];

    // ── Scope: hanya yang aktif ──
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    // ── Scope: filter section ──
    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section);
    }

    // ── Ambil satu nilai (key-value) dari section tertentu ──
    // Contoh: LandingPageContent::get('hero', 'judul')
    public static function getValue(string $section, string $key, string $default = ''): string
    {
        return static::where('section', $section)
            ->where('key', $key)
            ->where('is_active', true)
            ->value('value') ?? $default;
    }

    // ── Ambil semua konten landing page, dikelompokkan per section ──
    // Hasilnya di-cache 10 menit agar tidak query DB tiap request
    public static function semuaKonten(): array
    {
        return Cache::remember('landing_page_contents', 600, function () {
            $all = static::where('is_active', true)
                ->orderBy('section')
                ->orderBy('urut')
                ->get();

            $result = [];
            foreach ($all as $item) {
                // section dengan key tunggal (hero, profil, kontak)
                // → simpan sebagai $result['hero']['judul'] = 'nilai'
                if (in_array($item->section, ['hero', 'profil', 'kontak'])) {
                    $result[$item->section][$item->key] = $item->value;
                }
                // section dengan baris ganda (faq, jenjang, syarat)
                // → simpan sebagai array of items
                else {
                    if ($item->jenjang) {
                        // Syarat per jenjang: $result['syarat']['SDIT'][] = item
                        $result[$item->section][$item->jenjang][] = $item;
                    } else {
                        $result[$item->section][] = $item;
                    }
                }
            }

            return $result;
        });
    }

    // ── Hapus cache saat ada perubahan ──
    public static function hapusCache(): void
    {
        Cache::forget('landing_page_contents');
    }

    // ── Boot: hapus cache otomatis setelah save/delete ──
    protected static function boot()
    {
        parent::boot();
        static::saved(fn() => static::hapusCache());
        static::deleted(fn() => static::hapusCache());
    }
}
