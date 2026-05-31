<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerencanaanApprovalMaxmodel extends Model
{
    protected $table = "formulir_perencanaan_approval_max";

    function pegawai()
    {
        return $this->hasOne(pegawai::class, 'nik', 'created_by');
    }
}
