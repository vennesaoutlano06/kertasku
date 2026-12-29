<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaBahan extends Model
{
    protected $table = 'harga_bahan';

    protected $fillable = ['nama', 'harga_per_kg'];
}
