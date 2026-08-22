<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PengaturanUmum extends Model
{
    protected $table    = 'pengaturan_umums';
    protected $fillable = ['key', 'value', 'label'];

    // Ambil satu nilai
    public static function getValue(string $key, string $default = ''): string
    {
        return Cache::remember('pengaturan_umum_' . $key, 600, function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    // Set satu nilai
    public static function setValue(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('pengaturan_umum_' . $key);
    }

    // Ambil semua sebagai array key=>value
    public static function semuaKonfigurasi(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
