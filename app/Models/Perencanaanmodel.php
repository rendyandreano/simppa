<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PerencanaanApprovalmodel;
use App\Models\PerencanaanApprovalMaxmodel;
use App\Models\Pegawai;
use App\Models\Unit;
use App\Models\UnitModel;
use App\Models\PeriodeModel;
use App\Models\ItmpModel;

class Perencanaanmodel extends Model
{
    protected $table = "formulir_perencanaan";
    protected $primaryKey = "id";

    function periodemodel()
    {
        return $this->hasOne(PeriodeModel::class, 'id', 'periode')->orderBy('id', 'desc')->whereNull('deleted_at');
    }

    function perencanaan_approval()
    {
        return $this->hasOne(PerencanaanApprovalmodel::class, 'id_formulir_perencanaan', 'id')->orderBy('id', 'desc')->whereNull('deleted_at');
    }
    function perencanaan_approval_max()
    {
        return $this->hasOne(PerencanaanApprovalMaxmodel::class, 'id_formulir_perencanaan', 'id')->orderBy('id', 'desc')->whereNull('deleted_at');
    }
    function pegawai()
    {
        return $this->hasOne(pegawai::class, 'nik', 'created_by');
    }

    function itmp()
    {
        return $this->hasOne(ItmpModel::class, 'id', 'id_itmp');
    }
    function UnitModel()
    {
        return $this->hasOne(UnitModel::class, 'unitId', 'unit_id');
    }
    function get_periode()
    {
        $data = '-';
        $periode = $this->periodemodel;
        //    dd($periode['nama']);
        //    if (isset($periode['nama'])) {
        //        $data = $periode['name'];
        //    }
        return $data['nama'];
    }
    public function pascaPerencanaan()
    {
        return $this->hasOne(PascaPerencanaan::class, 'id_formulir_perencanaan', 'id_formulir_perencanaan');
    }

    public function notHasRejected()
    {
        return $this->whereHas('perencanaan_approval_max', function ($q) {
            $q->where('status', '!=', '7');
        });
    }
}
