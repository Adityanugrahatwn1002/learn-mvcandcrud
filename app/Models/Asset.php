<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $table = 'assets';

    protected $fillable = [
        'serial_number',
        'nama_perangkat',
        'kategori',
        'lokasi',
        'stok',
        'status',
    ];
}
