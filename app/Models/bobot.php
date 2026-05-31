<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bobot extends Model
{
    protected $table = 'detail_kategori';
    protected $primaryKey = 'id';
    protected $fillable = [
        "nama_activity",
        "deliverable",
        "confident_level",
        "bobot",
        "jenis_pengadaan",
        "created_by",
        "updated_by"
    ];
}
