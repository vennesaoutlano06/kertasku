<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaldoMutasi extends Model
{
    protected $table = 'saldo_mutasi';

    protected $fillable = ['user_id', 'tipe', 'jumlah', 'keterangan', 'tanggal'];

    protected $casts = ['tanggal' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
