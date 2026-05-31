<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log_Aktivitas extends Model
{
    protected $table = "log_aktifitas";
    protected $fillable = [
        "user_id",
        "aktivitas"
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'user_id', 'nik');
    }
}
