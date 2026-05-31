<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PascaPerencanaan extends Model
{
    protected $table = 'pasca_perencanaan';

    // Define the inverse one-to-one relationship with Perencanaan
    public function perencanaan()
    {
        return $this->belongsTo(Perencanaanmodel::class, 'id_formulir_perencanaan', 'id_formulir_perencanaan');
    }
}
