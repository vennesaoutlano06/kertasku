<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKertas extends Model
{
    protected $table = 'jenis_kertas';

    protected $fillable = ['nama', 'harga_per_kg', 'keterangan'];
}
