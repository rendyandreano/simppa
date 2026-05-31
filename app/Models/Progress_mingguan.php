<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Progress_mingguan extends Model
{
    protected $table = 'progress_mingguan';
    protected $primaryKey = 'id';
    protected $fillable = [
        "id_pasca_perencanaan",
        "id_kategori",
        "keterangan_progress",
        "rencana_progress_selanjutnya",
        "status",
        "pic",
        "progress",
        "bulan",
        "minggu",
        "tanggal",
        "created_by",
        "updated_by",
        "updated_at",
        "created_at",
        "deleted_at",

    ];

    public function progres_mingguan(){
        return $this->belongsTo('App\progres_mingguan');
    }
}
