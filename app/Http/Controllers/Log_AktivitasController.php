<?php

namespace App\Http\Controllers;

use App\Models\Log_Aktivitas;
use Illuminate\Http\Request;

class Log_AktivitasController extends Controller
{
    public function index(){
        //
    }

    public function create($aktivitas){
        $data = Log_Aktivitas::create([
            "user_id" => auth()->user()->nik,
            "aktivitas" => $aktivitas
        ]);

        return $data;
    }
}
