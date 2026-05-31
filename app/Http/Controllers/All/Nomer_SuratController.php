<?php

namespace App\Http\Controllers\All;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Nomer_SuratController extends Controller
{
    public function create_surat($kode, $permintaan){
        $last_nomer = DB::table("nomer_surat_migrasi")
            ->where("type_permintaan", $permintaan)
            ->latest()->first();


        if ($last_nomer == null){
            $input["kode_unik"] = $kode;
            $input["nomer_surat"] = 1;
            $input["type_surat"] = "TI.01.01";
            $input["kode_unit"] = "83";
            $input["type_permintaan"] = $permintaan;
            $input["created_at"] = Carbon::now();
            $input["updated_at"] = Carbon::now();
            DB::table("nomer_surat_migrasi")->insert($input);
        }else{
            $input["kode_unik"] = $kode;
            if (Carbon::createFromFormat('Y-m-d H:i:s', $last_nomer->created_at)->year == Carbon::now()->year){
                $input["nomer_surat"] = $last_nomer->nomer_surat + 1;
            }else{
                $input["nomer_surat"] = 1;
            }
            $input["type_surat"] = "TI.01.01";
            $input["kode_unit"] = "83";
            $input["type_permintaan"] = $permintaan;
            $input["created_at"] = Carbon::now();
            $input["updated_at"] = Carbon::now();
            DB::table("nomer_surat_migrasi")->insert($input);
        }
    }
}
