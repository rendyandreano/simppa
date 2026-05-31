<?php

namespace App\Http\Controllers\All;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Dokumen_Controller extends Controller
{
    public function index($type, $file){
        return response()->file(storage_path("app/public/file/".$type."/".$file));
    }
}
