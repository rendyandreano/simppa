<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerencanaanApprovalmodel extends Model
{
    protected $table = "formulir_perencanaan_approval";

    function pegawai()
    {
        return $this->hasOne(pegawai::class, 'nik', 'created_by');
    }
}
