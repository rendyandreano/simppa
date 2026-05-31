<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BA extends Model
{
    protected $table = 'bussines_analys';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nama_ba','perusahaan','jabatan', 'no_tlp', 'created_at', 'updated_at', 'deleted_at', 'aktif'];
}
