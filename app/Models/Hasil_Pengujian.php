<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil_Pengujian extends Model
{
    protected $table = "hasil_pengujian";
    protected $fillable = [
        "kode_unik",
        "status",
        "name_file"
    ];
}
