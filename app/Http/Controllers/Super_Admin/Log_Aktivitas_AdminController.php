<?php

namespace App\Http\Controllers\Super_Admin;

use App\Http\Controllers\Controller;
use App\Models\Log_Aktivitas;
use Illuminate\Http\Request;

class Log_Aktivitas_AdminController extends Controller
{
    public function index(){
        $data_aktivitas = Log_Aktivitas::leftJoin("data_pegawai","data_pegawai.nik", "=", "log_aktifitas.user_id")
            ->select("log_aktifitas.*", "data_pegawai.nama")
            ->latest()->paginate(10);
//        dd($data_aktivitas);
        return view("super_admin.log_aktivitas.index", compact("data_aktivitas"));
    }
}

