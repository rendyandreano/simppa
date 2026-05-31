<?php

namespace App\Http\Controllers\Super_Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahasa_Pemrograman;
use App\Models\Database_Management_System;
use Illuminate\Http\Request;
use mysql_xdevapi\Exception;

class DatabaseController extends Controller
{
    public function index(){
        $data_dbms = Database_Management_System::latest()->paginate(10);
        return view("super_admin.dbms.index", compact("data_dbms"));
    }

    public function create_dbms(Request $request){
        $request -> validate([
            "nama" => "required",

        ]);

        $input["nama"] = $request["nama"];
        $input["status"] = 1;

        try {
            Database_Management_System::create($input);
            return redirect(route("dbms-index"));
        }catch (Exception $exception){
            return redirect()->back();
        }

    }

    public function update_dbms(Request $request, $id){
        $request -> validate([
            "edit_nama" => "required",
            "edit_status" => "required"
        ]);

        $input["nama"] = $request["edit_nama"];
        $input["status"] = $request["edit_status"];

        try {
            Database_Management_System::where('id', $id)->update($input);
            return redirect(route("dbms-index"));
        }catch (Exception $exception){
            return redirect()->back();
        }
    }
}
