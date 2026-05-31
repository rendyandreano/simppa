<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    protected $table = 'hari_libur';
    protected $fillable = [
        'nama_hari_libur',
        'keterangan_hari_libur',
        'tanggal_hari_libur',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
}
