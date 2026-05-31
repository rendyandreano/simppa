<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahasa_Pemrograman extends Model
{
    protected $table = "bahasa_pemrograman";
    protected $fillable = [
        "nama",
        "type",
        "status"
    ];
}
