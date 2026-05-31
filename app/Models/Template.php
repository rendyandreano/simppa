<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'template';
    protected $fillable = ['nama_template','template_desc','cretaed_by' , 'updated_by' ];
}

?>
