<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSetoran extends Model
{
    protected $table = 'detail_setoran';

    protected $fillable = [
        'setoran_id',
        'jenis_kertas_id',
        'berat_estimasi',
        'berat_aktual',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'berat_estimasi' => 'decimal:2',
            'berat_aktual'   => 'decimal:2',
        ];
    }

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class, 'setoran_id');
    }

    public function jenisKertas(): BelongsTo
    {
        return $this->belongsTo(JenisKertas::class, 'jenis_kertas_id');
    }
}
