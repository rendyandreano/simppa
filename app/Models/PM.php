<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PM extends Model
{
    //projectmanager
    protected $table = 'projectmanager';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nama_pm','perusahaan','jabatan', 'no_tlp', 'created_at', 'updated_at', 'deleted_at', 'aktif'];
    
}
