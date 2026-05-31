<?php

namespace App\Http\Controllers\Tes;

use App\DataTables\LogAktifitasDataTable;
use App\DataTables\TestDataTable;
use App\DataTables\User\Status_OnProsesDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\Pengajuan_FormulirController;
use App\Models\Approval;
use App\Models\Log_Aktivitas;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Notifications\SendEmailNotifications;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Html\Builder;
use Yajra\Datatables\Datatables;

class TesController extends Controller
{

    public function index_status(Request $request, Status_OnProsesDataTable $dataTable){

        $data_on_going = Pengajuan_formulir::leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->whereNotIn("formulir_pengajuan.status", ["Lolos Pengajuan Migrasi", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
//            ->where("bast_migrasi.status", "!=", "Review BPO")
//            ->where("bast_migrasi.keterangan", "!=", "BPO")
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->select("formulir_pengajuan.*")
            ->count();

//        dd($data_on_going);

        $data_remedial = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where("user_id", auth()->user()->nik)
            ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->count();

        $data_revsisi_khusus = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->where("user_id", auth()->user()->nik)
            ->whereIn("formulir_pengajuan.status", ["Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->count();

        $data_final_bast = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where ([
                "bast_migrasi.status"=> "Review BPO",
                "bast_migrasi.keterangan"=> "BPO",
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])
            ->count();

        $data_selesai = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where ([
                "formulir_pengajuan.user_id" => auth()->user()->nik,
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi"

            ])
            ->whereIn("bast_migrasi.status", ["Disetujui", "Review VP Unit Kerja"])
            ->count();


        if ($data_on_going == 0){
            $data_on_going = null;
        }
        if ($data_remedial == 0){
            $data_remedial = null;
        }
        if ($data_revsisi_khusus == 0){
            $data_revsisi_khusus = null;
        }
        if ($data_final_bast == 0){
            $data_final_bast = null;
        }
        if ($data_selesai == 0){
            $data_selesai = null;
        }

        if ($request-> data == 'on_proses'){
//            $data = Datatables::of(Pengajuan_formulir::leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
//                ->where("user_id", auth()->user()->nik)
//                ->whereNotIn("formulir_pengajuan.status", ["Lolos Pengajuan Migrasi", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
////                ->where("bast_migrasi.status", "!=", "Review BPO")
////                ->where("bast_migrasi.keterangan", "!=", "BPO")
//                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
//                ->select("formulir_pengajuan.*")
//                ->latest())
//                ->addColumn("type", function ($data){
//                    if ($data->type == "Website"){
//                        $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
//                    }else{
//                        $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
//                    }
//                    return $span;
//                })
//                ->addColumn("status", function ($data){
//                    if ($data->status != "Revisi"){
//                        $span = "<span class='badge bg-info'>"."$data->status"."</span>";
//                    }else{
//                        $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
//                    }
//                    return $span;
//                })
//                ->addColumn("pic", function ($data){
//                    $a = explode("-", $data->pic_id);
//                    $pic = "<span>".end($a)."</span>";
//                    return $pic;
//                })
//                ->addColumn("update", function ($data){
//                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
//                    return $date;
//                })
//                ->addColumn("action", function ($data){
//                    $action = "<a href='".route("detail-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
//                    if ($data->status =="Revisi"){
//                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
//                    }
//                    return $action;
//                })
//                ->rawColumns(["type","status", "update", "action", "pic"])
//                ->make(true);
            return $dataTable->render("bpo.status_pengajuan.index_test");
        }elseif ($request-> data == 'remedial_test'){
            $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where("user_id", auth()->user()->nik)
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->get())
                ->addColumn("user", function ($data){
                    $date = $data->nama." / ".$data->user_id;
                    return $date;
                })
                ->addColumn("type", function ($data){
                    if ($data->type == "Website"){
                        $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                    }else{
                        $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                    }
                    return $span;
                })
                ->addColumn("status", function ($data){
                    if ($data->status == "Dokumentasi Lengkap"){
                        if ($data->type_development == "0"){
                            $span = "<span class='badge bg-danger'>Remedial Code Screening Test</span>";
                        }elseif($data->type_development == "1"){
                            $span = "<span class='badge bg-danger'>Remedial Functional Test</span>";
                        }
                    }elseif ($data->status == "Lolos Penetration Test" or $data->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-danger'>Remedial Load Test Production</span>";
                    }
                    elseif ($data->status == "Review IT Insfrastructure" or $data->status == "Revisi khusus Penetration Test"){
                        $span = "<span class='badge bg-danger'>Remedial Penetration Test</span>";
                    }
                    return $span;
                })
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })->addColumn("update", function ($data){
                    $date = date_format($data->updated_at, "D, d F Y");
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("sp-bpo-detail-remedial_test", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);

            return $data;
        }elseif ($request-> data == 'revisi_khusus'){
            $data = Datatables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->where("user_id", auth()->user()->nik)
                ->whereIn("formulir_pengajuan.status", ["Revisi khusus Penetration Test", "Revisi khusus Load Test"])
                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->select("formulir_pengajuan.*")
                ->latest())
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
                        $span = "<span class='badge bg-dark'>"."$data->status"."</span>";
                    }else{
                        $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
                    }
                    return $span;
                })
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })
                ->addColumn("update", function ($data){
                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("detail-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    if ($data->status =="Revisi"){
                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                    }
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);
            return $data;
        }elseif ($request-> data == 'final_bast'){
            $data = Datatables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
                ->where ([
                    "bast_migrasi.status"=> "Review BPO",
                    "bast_migrasi.keterangan"=> "BPO",
                    "formulir_pengajuan.user_id" => auth()->user()->nik
                ])
                ->latest())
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
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })
                ->addColumn("update", function ($data){
                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("sp-bpo-detail-bast", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
//                    if ($data->status =="Revisi"){
//                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
//                    }
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);
            return $data;
        }elseif ($request-> data == 'selesai'){
            $data = Datatables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
                ->where ([
                    "formulir_pengajuan.user_id" => auth()->user()->nik,
                    "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi"

                ])
                ->whereIn("bast_migrasi.status", ["Disetujui", "Review VP Unit Kerja"])
                ->latest())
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
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })
                ->addColumn("update", function ($data){
                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("detail-done-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    if ($data->status =="Revisi"){
                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                    }
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);
            return $data;
        }
        return view("bpo.status_pengajuan.index_test", compact("data_on_going", "data_remedial", "data_revsisi_khusus", "data_final_bast", "data_selesai"));
    }

    public function index(){
        $data_aktivitas = Log_Aktivitas::leftJoin("data_pegawai","data_pegawai.nik", "=", "log_aktifitas.user_id")
            ->select("log_aktifitas.*", "data_pegawai.nama")
            ->latest()->paginate(10);

//        dd($data_aktivitas);
        return view("tes.server_side.index", compact("data_aktivitas"));
    }

    // public function search(Request $request, Builder $builder){
//        $data = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
//            ->select("approval.*", "data_pegawai.nama")
//            ->get();

//        $data = $data_approval->toJson();
////        dd($data);
//
//        $html = $builder->columns([
//            ['data' => 'id', 'name' => 'id', 'title' => 'Id'],
//            ['data' => 'name', 'name' => 'name', 'title' => 'Name'],
//            ['data' => 'email', 'name' => 'email', 'title' => 'Email'],
//            ['data' => 'created_at', 'name' => 'created_at', 'title' => 'Created At'],
//            ['data' => 'updated_at', 'name' => 'updated_at', 'title' => 'Updated At'],
//        ]);
//        $data= Approval::paginate(5);

//        if ($request -> has('q')){
//            $data_approval = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
//                ->select("approval.*", "data_pegawai.nama")
//                ->get();
////            dd($data_approval);
//
//            return response()->json(["data" => $data_approval]);
//        }else{
//            $data= Approval::paginate(1);
//            return view("tes.search.index", compact("data"));
//        }
        // return view("tes.search.index");

//        dd($data);
//        return view("tes.search.index");
    // }

    public function data(Request $request){
        $data = Datatables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->get())->make(true);

//        dd($data);

        return $data;
        if ($request->has("q")){

        }else{
            $data = [];
            return $data;
        }


    }

    public function data2(Request $request, Builder $builder){
//        dd($request);
        if (request()->ajax()){
            if (!empty($request->nama_aplikasi)){
                $data = Datatables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
                    ->select("approval.*", "data_pegawai.nama")
                    ->where("approval.user_id", $request->nama_aplikasi)
                    ->get())
                    ->addColumn("update", function ($data){
                        $btn = "<p>".date_format(date_create($data->created_at), "D, d F Y")."</p>";
                        return $btn;
                    })
                    ->addColumn("action", function ($data){
                        $btn = "<a class='btn btn-outline-primary btn-sm detail' title='Detail' href='".route("tes_detail", $data->id)."'><i class='fas fa-eye'></i></a>";
                        return $btn;
                    })
                    ->rawColumns(["update", "action"])
                    ->make(true);

                return $data;
            }
        }

        return view("tes.search.index");
    }

    public function detail_tes(Request $request,$id){
        if ($request->ajax()){
            $data = Datatables::of(Approval::where("id", $id)->get())
                ->make(true);
            return $data;
//            dd($id);
        }

//        dd($id);
        return view("tes.search.detail");
    }

    public function data_tes(Request $request){
        if ($request->ajax()){
            $data = Datatables::of(Approval::get())
                ->make(true);
            return $data;
//            dd($id);
        }
        return view("tes.search.detail");

    }

    public function tes_load_yajra(Request $request){

        $log = Log_Aktivitas::get();
        // dd($log);

        return view("tes.server_side.tes_load_yajra", [
            "log" => $log
        ]);

    }

    public function me(LogAktifitasDataTable $dataTable){
         return $dataTable->render('tes.server_side.me_tes');
    }

    public function me_ajax(TestDataTable $dataTable){
        return $dataTable->render('tes.server_side.me_tes_ajax');
    }


    public function view_pdf($type, $file){
        return response()->file(storage_path("app/public/file/".$type."/".$file));
    }

    public function view_bast(){
        return view("PDF.surat_bast_");
    }

    public function dashboard2(){
        $call_user = new Pengajuan_FormulirController();
        $data = $call_user->dashboard();
        return view("dashboard.dashboard_tes", compact("data"));
    }

    public function mont(){
        $data = Log_Aktivitas::select([
            DB::raw("count(*) as jumlah"),
            DB::raw("MONTH(created_at) as tanggal")
        ])
            ->groupBy("tanggal")
            ->orderBy("tanggal", "ASC")
            ->get()
            ->toArray();
        // dd($data);
    }

    public function search(){
        $data =Log_Aktivitas::get();

        if(request()->ajax()){
            return datatables()->of($data)->make(true);


        }
        dd($data);
        return view('tes.server_side.tes_load_yajra', [
            "data" => $data
        ]);
    }

    public function sendemail(){
        $cek = Pegawai::where("nik", "2054808")->first();
        $vp = Pegawai::where("unit_id", "E34000")->whereBetween("grade", ["20", "21"])->first();
//        dd($cek->unit_id);
        $test = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Review VP Unit Kerja' then 1 end) as waiting")
            )
            ->where("formulir_pengajuan.unit_id", $vp->unit_id)
            ->first();
//        dd($data);



//        $vp = Pegawai::where("unit_id", "D75000")->whereBetween("grade", ["20", "21"])->first();
//        dd($vp->email);

        $user = \App\User::where("nik", "2054808")->get();
//        $test = 6;

        $data = [
            'greeting' => 'SISTEM MIGRASI APLIKASI',
            'body'=> 'Terdapat '.$test->waiting.' pengajuan formulir yang harus di kerjakan, silakan klik tombol dibawah untuk memulai!',
            'actiontext'=>'klik disini',
            'actionurl' => 'http://migrasi.petrokimia-gresik.com/',
            'lasttext' => 'Terima Kasih'

        ];
        try {

            Notification::send($vp, new SendEmailNotifications($data));
            dd("succes");
        }catch (\Exception $exception){
            dd($exception);
        }


//        Notification::send($user, new SendEmailNotifications($data));

    }

    public function logo_pg(){
        return response()->file("assets\images\logo\pg_logo_header.png");
    }

    public function test_view(){
        $data = DB::table("remedial_test_view")
            ->where("user_ba", auth()->user()->nik)
            ->get();
        $data1 = DB::select("Select * from formulir_pengajuan");
        dd($data1);
    }

    public function create_nomer(){
        $permintaan = "MG";
        $permintaan1 = "BA";

        $last_nomer = DB::table("nomer_surat_migrasi")
            ->where("type_permintaan", $permintaan)
            ->latest()->first();


        if ($last_nomer == null){
            $input["nomer_surat"] = 1;
            $input["type_surat"] = "TI.01.01";
            $input["kode_unit"] = "83";
            $input["type_permintaan"] = $permintaan;
            $input["created_at"] = Carbon::now();
            $input["updated_at"] = Carbon::now();
            DB::table("nomer_surat_migrasi")->insert($input);
        }else{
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
//        dd($last_nomer);
    }

    public function tap(Request $request){
        if ($request-> data == "all"){
            $data = Datatables::of(Pengajuan_formulir::where("user_id", auth()->user()->nik)
                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->latest())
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
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })
                ->addColumn("update", function ($data){
                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("detail-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    if ($data->status =="Revisi"){
                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                    }
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);
            return $data;
        }elseif ($request-> data == "web"){
            $data = Datatables::of(Pengajuan_formulir::where("user_id", auth()->user()->nik)
                ->where("formulir_pengajuan.type", "Website")
                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->latest())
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
                ->addColumn("pic", function ($data){
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>".end($a)."</span>";
                    return $pic;
                })
                ->addColumn("update", function ($data){
                    $date = "<span>".date_format($data->updated_at, "D, d F Y h:i A")."</span>";
                    return $date;
                })
                ->addColumn("action", function ($data){
                    $action = "<a href='".route("detail-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    if ($data->status =="Revisi"){
                        $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                    }
                    return $action;
                })
                ->rawColumns(["type","status", "update", "action", "pic"])
                ->make(true);
            return $data;
        }
        return view("tes.Tes_tap.index");
    }

    public function detail_status(Request $request){
        $kode = "70d5a3f2-b930-11ec-9793-b06ebf5034f0";

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG"
            ])->first();

        $data_bast = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.nama_aplikasi", "data_pegawai.unit_id", "data_pegawai.nama", "data_pegawai.nik", "unit_kerja.unitName", "bast_migrasi.*", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "BA"
            ])->first();

        if ($request->ajax()){
            $data = DataTables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
                ->select("approval.*", "data_pegawai.nama")
                ->where("approval.kode_unik", $request->data)->latest())
                ->addColumn("status", function ($data){
                    if ($data -> status == "1"){
                        $span = "<span class='badge bg-info'>"."Disetujui"."</span>";
                    }elseif ($data -> status == "2"){
                        $span = "<span class='badge bg-secondary'>"."Disposisi"."</span>";
                    }elseif ($data -> status == "0"){
                        $span = "<span class='badge bg-warning'>"."Ditolak"."</span>";
                    }elseif ($data -> status == "3"){
                        $span = "<span class='badge bg-danger'>"."Remedial Test"."</span>";
                    }elseif ($data -> status == "4"){
                        $span = "<span class='badge bg-dark'>"."Revisi Khusus"."</span>";
                    }
                    return $span;
                })
                ->addColumn("update", function ($data){
                    $date = "<p>".date_format($data->updated_at, "D, d F Y h:i A")."</p>";
                    return $date;
                })
                ->rawColumns(["status", "update"])
                ->make(true);
            return $data;
        }
//        dd($data_bast);
        return view("bpo.status_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
    }

    public function data_log(Request $request){
        if ($request->ajax()){
            $data = DataTables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
                ->select("approval.*", "data_pegawai.nama")
                ->where("approval.kode_unik", $request->data)->latest())
                ->addColumn("status", function ($data){
                    if ($data -> status == "1"){
                        $span = "<span class='badge bg-info'>"."Disetujui"."</span>";
                    }elseif ($data -> status == "2"){
                        $span = "<span class='badge bg-secondary'>"."Disposisi"."</span>";
                    }elseif ($data -> status == "0"){
                        $span = "<span class='badge bg-warning'>"."Ditolak"."</span>";
                    }elseif ($data -> status == "3"){
                        $span = "<span class='badge bg-danger'>"."Remedial Test"."</span>";
                    }elseif ($data -> status == "4"){
                        $span = "<span class='badge bg-dark'>"."Revisi Khusus"."</span>";
                    }
                    return $span;
                })
                ->addColumn("update", function ($data){
                    $date = "<p>".date_format($data->updated_at, "D, d F Y h:i A")."</p>";
                    return $date;
                })
                ->rawColumns(["status", "update"])
                ->make(true);
            return $data;
        }
    }
}
