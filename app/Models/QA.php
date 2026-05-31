<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QA extends Model
{
    //qualityassurance
    protected $table = 'quality_assurance';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'nama_qa','perusahaan','jabatan', 'no_tlp', 'created_at', 'updated_at', 'deleted_at', 'aktif'];
}
