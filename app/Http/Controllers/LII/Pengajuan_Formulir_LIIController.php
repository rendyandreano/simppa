<?php

namespace App\Http\Controllers\LII;

use App\DataTables\LII\Dalam_ProsesDataTable;
use App\DataTables\LII\Lolos_PengajuanDataTable;
use App\DataTables\LII\Menunggu_PersetujuanDataTable;
use App\DataTables\LII\Pengajuan_MigrasiDataTable;
use App\DataTables\LII\Revisi_KhususDataTable;
use App\DataTables\LII\Status_PengajuanDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Models\Remedial_Migrasi;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use ZipArchive;

class Pengajuan_Formulir_LIIController extends Controller
{
    //  Dashboard
    public function dashboard(){
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Review Lead IT Infrastructure' then 1 end) as waiting "),
//                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Load Testing Development' then 1 end) as prod"),
//                DB::raw("sum(case when formulir_pengajuan.status = 'Review IT Insfrastructure' then 1 end) as bast"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi'  then 1 end) as lolos"),
                DB::raw("count(*) as pengajuan")
            )
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->first();
        return $data;
    }

    public function crm(Request $request){
        if ($request->has("data_push")){
            $data_pengajuan = Pengajuan_formulir::select([
                DB::raw("count(*) as jumlah"),
                DB::raw("EXTRACT(MONTH FROM created_at) as mont"),
            ])
                ->whereYear("created_at", "=", $request->data_push)
                ->groupBy("mont")
                ->orderBy("mont", "ASC")
                ->get();

            $data_pengajuan_aproval = Pengajuan_formulir::select([
                DB::raw("count(*) as jumlah"),
                DB::raw("EXTRACT(MONTH FROM updated_at) as mont"),
            ])
                ->whereYear("updated_at", "=", $request->data_push)
                ->where("status", "Lolos Pengajuan Migrasi")
                ->groupBy("mont")
                ->orderBy("mont", "ASC")
                ->get();

//            dd(count($data_pengajuan));
            $variable = [$data_pengajuan, $data_pengajuan_aproval];
            $array = [];
            foreach ($variable as $items){
                $result = [0,0,0,0,0,0,0,0,0,0,0,0];
//                dd();
                for ($i = 0; $i < count($items) ; $i++){
                    $result[$items[$i]->mont -1] = $items[$i]->jumlah;
                }
                array_push($array, $result);
            }

//            dd($array);

            return $array;
        }
    }

    public function dashboard_sedang_dikerjakan(){
        $data = DB::table('formulir_pengajuan')
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status" => "Review Lead IT Infrastructure",
                "formulir_pengajuan.keterangan" => "Lead IT Infrastructure",
            ])
            ->count();
        return $data;
    }

    public function dashboard_dalam_proses(){
        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $data_on_going = DB::table("formulir_pengajuan")
            ->selectRaw(
                "	formulir_pengajuan.*,
                            data_pegawai.nama,
                            data_pegawai.unit_id,
                            CASE
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' ) THEN  '1'
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' ) THEN  '0'
                            END as remed_status,
                            CASE
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from bast_migrasi) THEN bast_migrasi.status
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi) THEN 'DATA TIDAK DITEMUKAN'
                            END as ba_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) use ($data_approval){
                $query->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.status", "!=", "Review Lead IT Infrastructure")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })->orWhere(function ($query1) use ($data_approval){
                $query1->where("formulir_pengajuan.status", "!=", "Review Lead IT Infrastructure")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.unit_id", "data_pegawai.nama", "ba_status","remed_status")
            ->get()->count();
        return $data_on_going;
    }

    public function dashboard_data_selesai(){

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])->count();

        return $data_selesai;
    }

    public function pengajuan_formulir(Request $request, Pengajuan_MigrasiDataTable $pengajuan_MigrasiDataTable, Dalam_ProsesDataTable $dalam_ProsesDataTable, Lolos_PengajuanDataTable $lolos_PengajuanDataTable){

        $tap = $request->data;

        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $data_sedang_dikerjakan = DB::table('formulir_pengajuan')
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status" => "Review Lead IT Infrastructure",
                "formulir_pengajuan.keterangan" => "Lead IT Infrastructure",
            ])
            ->count();

        $data_on_going = DB::table("formulir_pengajuan")
            ->selectRaw(
                "	formulir_pengajuan.*,
                            data_pegawai.nama,
                            data_pegawai.unit_id,
                            CASE
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' ) THEN  '1'
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' ) THEN  '0'
                            END as remed_status,
                            CASE
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from bast_migrasi) THEN bast_migrasi.status
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi) THEN 'DATA TIDAK DITEMUKAN'
                            END as ba_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) use ($data_approval){
                $query->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.status", "!=", "Review Lead IT Infrastructure")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })->orWhere(function ($query1) use ($data_approval){
                $query1->where("formulir_pengajuan.status", "!=", "Review Lead IT Infrastructure")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.unit_id", "data_pegawai.nama", "ba_status","remed_status")
            ->get()->count();

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])->count();

        if ($data_sedang_dikerjakan == 0){
            $data_sedang_dikerjakan = null;
        }
        if ($data_on_going == 0){
            $data_on_going = null;
        }
        if ($data_selesai == 0){
            $data_selesai = null;
        }


        if ($request -> data == "sedang_dikerjakan"){
            return $pengajuan_MigrasiDataTable->render('lead_it_infrastructure.pengajuan_formulir.index');
        }elseif ($request -> data == "on_proses"){
            return $dalam_ProsesDataTable->render('lead_it_infrastructure.pengajuan_formulir.index');
        }elseif ($request -> data == "selesai"){
            return $lolos_PengajuanDataTable->render("lead_it_infrastructure.pengajuan_formulir.index");
        }

        return view("lead_it_infrastructure.pengajuan_formulir.index", compact("data_sedang_dikerjakan", "data_on_going", "data_selesai", "tap"));
    }

    public function detail_status($kode){
        $data_cek = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")
            ->get("kode_unik");

        $data_approval = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->where("approval.kode_unik", $kode)
            ->latest()
            ->paginate(5);

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->whereIn("formulir_pengajuan.kode_unik", $data_cek->toArray())
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
//                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])->first();


        if (!is_null($data_pengajuan)){
            return view("Lead_it_infrastructure.status_pengajuan.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function detail_formulir($kode){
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

        $nomer_bast = DB::table("nomer_surat_migrasi")
            ->where([
                "kode_unik" => $kode,
                "type_permintaan" => "BA"
            ])
            ->first();

        if ($data_pengajuan->status == "Revisi khusus Penetration Test" or $data_pengajuan->status == "Revisi khusus Load Test"){
            return view('lead_it_infrastructure.pengajuan_formulir.detail_revisi', compact('data_pengajuan', "nomer_bast"));
        }elseif ($data_pengajuan->status == "Review Lead IT Infrastructure"){
            return view('lead_it_infrastructure.pengajuan_formulir.detail', compact('data_pengajuan', "nomer_bast"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function aproval(Request $request, $kode){

        $atasan = Pegawai::where("unit_id", "PBD200")
            ->whereBetween("grade", ["20", "21"])
            ->first();

        if ($request->check == "on"){
            $request->validate([
                "uraian" => "required",
                "tgl_serah_terima" => "required",
                "tgl_migrasi" => "required",
                "catatan" => "required"
            ]);

            $input_bast["deskripsi_pekerjaan"] = $request -> uraian;
            $input_bast["date_migrasi"] = $request->tgl_migrasi;
            $input_bast["date_serah_terima"] = $request->tgl_serah_terima;
            $input_bast["note"] = $request->catatan;
        }

        $input["status"] = "Review VP TI";
        $input["keterangan"] = "Vice President TI";
        $input["pic_id"] = $atasan->nik."-".$atasan->nama;

        $input_bast["a_staff_ti"] = "1-".auth()->user()->nik;
        $input_bast["status"] = "Review VP TI";
        $input_bast["keterangan"] = "Vice President TI";

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan AVP IT INFRASTRUCTURE";

        $call_log = new Log_AktivitasController();


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-lii-pengajuan", ["data" => "default"]));
        }catch (\Exception $exception){
//            return $exception;
            return redirect()->back();
        }
    }

    public function revisi(Request $request, $kode){
        $request->validate([
            "reback" => "required",
            "pesan" => "required"
        ]);

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "4";
        $input_aproval["proses"] = "Persetujuan AVP IT INFRASTRUCTURE";

        if ($request->reback == "0"){
            $it = User::where("role", "IT Pentester")->first();
            $input_pengajuan["status"] = "Revisi khusus Penetration Test";
            $input_pengajuan["keterangan"] = "IT Insfrastructure";
            $input_pengajuan["pic_id"] = $it->nik."-".$it->nama;
        }elseif ($request->reback == "1"){
            $it = User::where("role", "IT Load Tester")->first();
            $input_pengajuan["status"] = "Revisi khusus Load Test";
            $input_pengajuan["keterangan"] = "IT Insfrastructure";
            $input_pengajuan["pic_id"] = $it->nik."-".$it->nama;
        }

        $call_log = new Log_AktivitasController();

        try {
            Approval::create($input_aproval);
//            Remedial_Migrasi::create($input_remedial);
            Pengajuan_formulir::where("kode_unik", $kode)->update($input_pengajuan);
            $call_log->create("Melakukan Revisi Khusus pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-lii-pengajuan", ["data" => "default"]));
        }catch (\Exception $exception){
//            return $exception;
            return redirect()->back();

        }
    }

    // MainPage
    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("lead_it_infrastructure.pengajuan_formulir.index_lolos");
    }

    //  Status
    public function index_status(Status_PengajuanDataTable $dataTable){
        return $dataTable->render("lead_it_infrastructure.status_pengajuan.index");
    }

    public function detail_done(Request $request, $kode){

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG",
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi"
            ])->first();

        $data_bast = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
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
                ->where("approval.kode_unik", $kode)->latest())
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

        return view("lead_it_infrastructure.pengajuan_formulir.final_detail", compact("data_pengajuan", "data_bast"));
    }

    //  SEARCHING
    public function index_search_lii(Request $request){
        if (request()->ajax()){
            if (!empty($request->nama_aplikasi)){

                $data_status = ["Lead Business Analyst", "Business Analyst"];
                $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
//                    ->whereIn("formulir_pengajuan.keterangan", $data_status)
                    ->where("formulir_pengajuan.nama_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
                    ->orwhere("formulir_pengajuan.deskripsi_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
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
                        $date = date_format($data->updated_at, "D, d F Y");
                        return $date;
                    })
                    ->addColumn("action", function ($data){
                        $action = "<a href='".route("sp-lii-detail-searching", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                        return $action;
                    })
                    ->rawColumns(["type","status", "update", "action"])
                    ->make(true);

                return $data;
            }
        }

        return view("lead_it_infrastructure.searching.index");
    }

    //PRINT AND VIEW
    public function show_formulir($kode){
        $data_pengajuan = Pengajuan_formulir::
        leftjoin("data_pegawai", "data_pegawai.nik","=", "formulir_pengajuan.user_id")
            ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)
            ->first();
//        dd($data_pengajuan);

        return view("PDF.surat_migrasi_1", compact("data_pengajuan"));
    }

    public function download_dokumen($kode){
        try {
            $data = Pengajuan_formulir::where("kode_unik", $kode)->first();
            $zip = new ZipArchive();
            $filename = $data->nama_aplikasi."_".$data->kode_unik.".zip";

            if ($zip->open(public_path($filename),ZipArchive::CREATE) === TRUE){
                $folder = ["brd", "eut", "uat", "bast", "user_manual"];
                foreach ($folder as $items){
                    $files = File::files(public_path("storage/file/$items"));
                    foreach ($files as $value){
                        if (basename($value) == $data->$items){
                            $relativeNameInZipFile = $data->nama_aplikasi."_".$items.".pdf";
                            $zip->addFile($value,$relativeNameInZipFile);
                        }
                    }
                }
                $zip->close();
            }
            $call_log = new Log_AktivitasController();
            $call_log->create("Melakukan download data dokumen pada formulir dengan kode : $kode");
            return response()->download($filename);
        }catch (\Exception $exception){
            Toastr::warning('Maaf Fitur Dalam Perbaikan', 'Warning', ["positionClass" => "toast-top-right"]);
            Toastr::info('Silakan Hubungi IT Service', 'Information', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
