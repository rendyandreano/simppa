<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Database_Management_System extends Model
{
    protected $table = "database_management_system";
    protected $fillable = [
        "nama",
        "status"
    ];
}
