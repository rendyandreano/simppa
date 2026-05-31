<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarManager extends Model
{
    protected $table = 'daftar_managers';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'unit_id', 'nama', 'nik', 'status', 'log_user', 'created_at', 'updated_at'];

    public function unit()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_id', 'unitId');
    }
}
