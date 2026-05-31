<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItmpModel extends Model
{
    //
    protected $table = "ref.itmp";
    protected $primaryKey = "id";
    protected $casts = ['id' => 'string'];
}
