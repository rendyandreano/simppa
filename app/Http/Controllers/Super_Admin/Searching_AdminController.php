<?php

namespace App\Http\Controllers\Super_Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Pengajuan_formulir;
use App\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class Searching_AdminController extends Controller
{
    //  SEARCHING
    public function index_search_admin(Request $request){
        if (request()->ajax()){
            if (!empty($request->nama_aplikasi)){

                $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->where("formulir_pengajuan.nama_aplikasi", "like", $request->nama_aplikasi."%")
                    ->orwhere("formulir_pengajuan.deskripsi_aplikasi", "like", $request->nama_aplikasi."%")
                    ->get())
                    ->addColumn("type", function ($data){
                        if ($data->type == "Website"){
                            $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                        }else{
                            $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                        }
                        return $span;
                    })
                    ->addColumn("status", function ($data){
                        if ($data->status != "Revisi"){
                            $span = "<span class='badge bg-info'>"."$data->status"."</span>";
                        }else{
                            $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
                        }
                        return $span;
                    })
                    ->addColumn("update", function ($data){
                        $date = "<p>".date_format($data->updated_at, "D, d F Y")."</p>";
                        return $date;
                    })
                    ->addColumn("action", function ($data){
                        $action = "<a href='".route("sp-admin-detail-searching", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                        return $action;
                    })
                    ->rawColumns(["type","status", "update", "action"])
                    ->make(true);

                return $data;
            }
        }

        return view("super_admin.searching.index");
    }

    public function detail_searching_admin($kode){
        $data_ba = User::where("role", "Business Analyst")->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName")
            ->where("kode_unik", $kode)->first();

        return view("super_admin.searching.detail", compact("data_pengajuan", "data_ba"));
    }

    // ALL
    public function cancel($kode){
        $data_type = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $input["keterangan"] = "Lead Business Analyst";
        $input["user_ba"] = null;
//        $input["status"] = "Dokumentasi Lengkap";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            $call_log->create("Melakukan Pengembalian formulir kepada LBA dengan kode : $kode");
            return redirect(route("sp_search_admin"));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }
}
