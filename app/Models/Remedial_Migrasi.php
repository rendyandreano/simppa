<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remedial_Migrasi extends Model
{
    protected $table = "remedial_test";
    protected $fillable = [
        "kode_unik",
        "keterangan",
        "status",
        "file_remedial"
    ];
}
