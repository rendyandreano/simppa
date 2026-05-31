<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan_formulir extends Model
{
    protected $table = "formulir_pengajuan";
    protected $fillable = [
        "user_id",
        "pic_id",
        "unit_id",
        "idKomp",
        "kode_unik",
        "nama_aplikasi",
        "deskripsi_aplikasi",
        "alamat_subdomain",
        "versi_mobile",
        "keterangan_versi_mobile",
        "bahasa_pemrograman",
        "bahasa_pemrograman_lainnya",
        "bahasa_pemrograman_mobile",
        "dbms",
        "operating_system",
        "memory",
        "storage",
        "prosessor",
        "versi_bahasa_pemrograman",
        "add_on_khusus",
        "internet",
        "jam_traffic",
        "jam_operasional",
        "web_server",
        "pertumbuhan_data",
        "versi_database",
        "unit_kerja",
        "user_ba",
        "catatan_ba",
        "a_vp_unit",
        "a_svp_unit",
        "a_vp_ti",
        "a_svp_ti",
        "keterangan",
        "no_lampiran",
        "type",
        "status",
        "brd",
        "uat",
        "eut",
        "user_manual",
        "bast",
        "type_development"
    ];

//    protected $appends = ['website', 'mobile'];
//
//    public function getWebsiteAttribute(){
//        return $this->where('type', 'website')->count();
//    }
}
