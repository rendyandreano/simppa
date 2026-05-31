<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'vendor';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',   
        'nama_vendor',
        'aktif',
        'deleted_at',
        'created_at',
        'updated_at',
    ];
}
