<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pegawai extends Model
{
    use Notifiable;
    protected $table = "data_pegawai";
    protected $primaryKey = "nik";
    protected $casts = ['nik' => 'string'];
    protected $fillable = [
        "nama",
        "email",
        "foto",
        "grade",
        "gradeName",
        "unit_id",
        "superiorNik",
        "superiorName",
        "idKomp",
        "namaKomp",
        "idDep",
        "idBag",
        "namaBag",
        "aktif",
        "created_at",
        "updated_at",
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'nik');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unitId');
    }

    public function logAktivitas()
    {
        return $this->hasMany(Log_Aktivitas::class, 'user_id', 'nik');
    }
}
