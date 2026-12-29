<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id', 'nama_customer', 'tipe_customer', 'metode', 'area',
        'alamat', 'jenis_bahan', 'berat', 'estimasi_nilai', 'status',
    ];

    protected $casts = [
        'berat' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Kode pesanan, contoh: AK-1001 */
    protected function kode(): Attribute
    {
        return Attribute::get(fn () => 'AK-' . (1000 + $this->id));
    }

    /** Berat tanpa nol di belakang koma, contoh: 25 atau 12,5 */
    protected function beratTeks(): Attribute
    {
        return Attribute::get(fn () => rtrim(rtrim(number_format($this->berat, 2, ',', ''), '0'), ','));
    }

    /** Contoh: Rp 55.000 */
    protected function estimasiRupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->estimasi_nilai, 0, ',', '.'));
    }
}
