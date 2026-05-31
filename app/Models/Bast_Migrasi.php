<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bast_Migrasi extends Model
{
    protected $table = "bast_migrasi";
    protected $fillable = [
        "kode_unik",
        "deskripsi_pekerjaan",
        "date_migrasi",
        "date_serah_terima",
        "note",
        "coment",
        "a_vp_unit",
        "a_vp_ti",
        "a_bpo",
        "a_staff_ti",
        "no_lampiran",
        "status",
        "keterangan"
    ];
}

