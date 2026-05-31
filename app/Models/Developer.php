<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class developer extends Model
{
    protected $table = 'internal';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nama_internal', 'created_at', 'updated_up', 'deleted_at', 'aktif'];
   
}
