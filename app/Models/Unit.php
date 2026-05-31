<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = "unit_kerja";
    protected $primaryKey = "unitId";

    protected $fillable = [
        "unitName",
        "isActive",
        "companyCode"
    ];
    public function  pegawai(){
        return $this->hasMany(Pegawai::class, 'unit_id');
    }
    public function  perencanaanmodel(){
        return $this->belongsTo(Perencanaanmodel::class);
    }

}
