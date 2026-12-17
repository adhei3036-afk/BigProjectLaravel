<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'kode_promo',
        'nama_promo',
        'potongan_harga',
        'status',
    ];
}
