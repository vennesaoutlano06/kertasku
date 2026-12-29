<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    protected static ?array $cache = null;

    /** Ambil satu isian, contoh: Pengaturan::ambil('banner') */
    public static function ambil(string $kunci, $default = null)
    {
        static::$cache ??= static::query()->pluck('nilai', 'kunci')->all();

        return static::$cache[$kunci] ?? config("layanan.pengaturan.$kunci", $default);
    }

    /** Simpan satu isian, contoh: Pengaturan::simpan('banner', 'Halo!') */
    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        static::$cache = null;
    }
}
