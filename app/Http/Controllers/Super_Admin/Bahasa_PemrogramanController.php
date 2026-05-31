<?php

namespace App\Http\Controllers\Super_Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahasa_Pemrograman;
use App\Models\Database_Management_System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Exception;

class Bahasa_PemrogramanController extends Controller
{
    public function index(){
        $data_bahasa = Bahasa_Pemrograman::latest()->paginate(10);
        return view("super_admin.bahasa_pemrograman.index", compact("data_bahasa"));
    }

    public function create_bahasa(Request $request){
        $request -> validate([
            "nama" => "required",
            "basis" => "required"
        ]);

        $input["nama"] = $request["nama"];
        $input["type"] = $request["basis"];
        $input["status"] = 1;

        try {
            Bahasa_Pemrograman::create($input);
            return redirect(route("bahasa-pemrograman-index"));
        }catch (Exception $exception){
            return redirect()->back();
        }

    }

    public function update_bahasa(Request $request, $id){
        $request -> validate([
            "edit_nama" => "required",
            "edit_basis" => "required",
            "edit_status" => "required"
        ]);

        $input["nama"] = $request["edit_nama"];
        $input["type"] = $request["edit_basis"];
        $input["status"] = $request["edit_status"];

        try {
            Bahasa_Pemrograman::where('id', $id)->update($input);
            return redirect(route("bahasa-pemrograman-index"));
        }catch (Exception $exception){
            return redirect()->back();
        }
    }
}
