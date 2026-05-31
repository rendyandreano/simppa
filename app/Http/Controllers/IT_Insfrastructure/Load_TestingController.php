<?php

namespace App\Http\Controllers\IT_Insfrastructure;

use App\DataTables\IT_Insfra\Dalam_Proses_LoadTestDataTable;
use App\DataTables\IT_Insfra\Load_TestDataTable;
use App\DataTables\IT_Insfra\Lolos_PengajuanDataTable;
use App\DataTables\IT_Insfra\Pengajuan_Migrasi_LoadTestDataTable;
use App\DataTables\IT_Insfra\Remedial_Load_TestDataTable;
use App\DataTables\IT_Insfra\Revisi_Load_TestDataTable;
use App\DataTables\IT_Insfra\Status_Pengajuan_IT_LoadtestDataTable;
use App\Http\Controllers\All\Nomer_SuratController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Http\Controllers\Super_Admin\Log_Aktivitas_AdminController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Hasil_Pengujian;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Models\Remedial_Migrasi;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\DataTables;
use ZipArchive;

class Load_TestingController extends Controller
{

    //  Dashboard
    public function dashboard(){
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Penetration Test' or formulir_pengajuan.status = 'Review IT Insfrastructure' then 1 end) as prod"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Review IT Insfrastructure' then 1 end) as bast"),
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
        $data = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where ([
                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1
            ])
            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status ='0')")
            ->orderBy("formulir_pengajuan.updated_at", "ASC")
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
                    ->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"]);
            })->orWhere(function ($query1) use ($data_approval){
                $query1->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })->orWhere(function ($query2) use ($data_approval){
                $query2->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"])
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })
            ->orWhere(function ($query3) use ($data_approval){
                $query3->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->whereRaw("formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0')");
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
            ])
            ->count();

        return $data_selesai;
    }


    //  Production
    public function index_production(Request $request, Pengajuan_Migrasi_LoadTestDataTable $pengajuan_Migrasi_LoadTestDataTable, Dalam_Proses_LoadTestDataTable $dalam_Proses_LoadTestDataTable, Lolos_PengajuanDataTable $lolos_PengajuanDataTable){

        $tap = $request->data;

        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $data_sedang_dikerjakan = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where ([
                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1
            ])
            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status ='0')")
            ->orderBy("formulir_pengajuan.updated_at", "ASC")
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
                    ->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"]);
            })->orWhere(function ($query1) use ($data_approval){
                $query1->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })->orWhere(function ($query2) use ($data_approval){
                $query2->whereNotIn("formulir_pengajuan.status", ["Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"])
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })
            ->orWhere(function ($query3) use ($data_approval){
                $query3->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->whereRaw("formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0')");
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
            ])
            ->count();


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
            return $pengajuan_Migrasi_LoadTestDataTable->render("it_insfrastructure.load_testing.production.index");
        }elseif ($request -> data == "on_proses"){
            return $dalam_Proses_LoadTestDataTable->render("it_insfrastructure.load_testing.production.index");
        }elseif ($request -> data == "selesai"){
            return $lolos_PengajuanDataTable->render("it_insfrastructure.load_testing.production.index");
        }
        return view("it_insfrastructure.load_testing.production.index", compact("data_sedang_dikerjakan", "data_on_going", "data_selesai", "tap"));
    }

    public function detail_prod($kode){

        $check = DB::table("remedial_test")->where([
            "kode_unik" => $kode,
            "status" => "0"
        ])->first();



        $existing = DB::table("bast_migrasi")
            ->where("kode_unik", $kode)
            ->get();

        $data_pengujian = DB::table("hasil_pengujian")
            ->where([
                "kode_unik" => $kode,
                "status" => "0"
            ])->first();

//        dd($data_pengujian);

//        dd($existing->isEmpty());

        if (is_null($check)){
            if ($existing->isNotEmpty()){
                $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                    ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
                    ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
                    ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
                    ->when(is_null($data_pengujian), function ($query) use ($kode){
                        $query->where([
                            "formulir_pengajuan.kode_unik" => $kode,
                            "hasil_pengujian.status" => "1"
                        ]);
                    })
                    ->when(!is_null($data_pengujian), function ($query) use ($kode){
                        $query->where([
                            "formulir_pengajuan.kode_unik" => $kode,
                            "hasil_pengujian.status" => "0"
                        ]);
                    })
//                    ->where(function ($query) use ($kode){
//                        $query->where([
//                            "formulir_pengajuan.kode_unik" => $kode,
//                            "hasil_pengujian.status" => "1"
//                        ]);
//                    })
//                    ->orwhere(function ($query1)use ($kode){
//                        $query1->where([
//                            "formulir_pengajuan.kode_unik" => $kode,
//                            "hasil_pengujian.status" => "0"
//                        ]);
//                    })
                    ->first();
//                dd($data_pengajuan);
                return view('it_insfrastructure.load_testing.production.edit_bast', compact('data_pengajuan'));
            }else{

                $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                    ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
                    ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
                    ->where("formulir_pengajuan.kode_unik", $kode)->first();
                return view('it_insfrastructure.load_testing.production.create', compact('data_pengajuan'));
            }
        }else{
            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
                ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
                ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
                ->where([
                    "formulir_pengajuan.kode_unik" => $kode,
                    "remedial_test.status" => "0"
                ])
                ->first();
//
            return view('it_insfrastructure.load_testing.production.detail_remedial', compact('data_pengajuan'));
        }
    }

    public function detail_revisi_khusus($kode){
        $existing = DB::table("bast_migrasi")
            ->where("kode_unik", $kode)
            ->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
//        dd($data_pengajuan);
        return view('it_insfrastructure.load_testing.production.edit_bast', compact('data_pengajuan'));

//        if (!is_null($existing)){
//            dd("Edit");
//            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
//                ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
//                ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
//                ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
//                ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
//                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
//                ->where("formulir_pengajuan.kode_unik", $kode)->first();
//            return view('it_insfrastructure.load_testing.production.edit_bast', compact('data_pengajuan'));
//        }else{
//            dd("Detail Revisi");
//            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
//                ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
//                ->leftJoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
//                ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
//                ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
//                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
//                ->where([
//                    "formulir_pengajuan.kode_unik" => $kode,
//                ])
//                ->first();
//            return view('it_insfrastructure.load_testing.production.detail_revisi', compact('data_pengajuan'));
//        }
    }

    public function create_bast_migrasi(Request $request, $kode){
        $request->validate([
            "uraian" => "required",
            "tgl_migrasi" => "required",
            "tgl_serah_terima" => "required",
            "catatan" => "required",
            "hasil_pengujian" => "required|file|mimes:pdf|max:4000"
        ]);

        $lii = User::where("role", "Lead IT Infrastructure")->first();
        $hasil_pengujian = Hasil_Pengujian::where("kode_unik", $kode)->first();

        $input["kode_unik"] = $kode;
        $input["deskripsi_pekerjaan"] = $request -> uraian;
        $input["date_migrasi"] = $request->tgl_migrasi;
        $input["date_serah_terima"] = $request->tgl_serah_terima;
        $input["note"] = $request->catatan;
//        $input["a_staff_ti"] = "1-".auth()->user()->nik;
//        $input["status"] = "Review VP TI";
//        $input["keterangan"] = "Vice President TI";
        $input["status"] = "Review Lead IT Infrastructure";
        $input["keterangan"] = "Lead IT Infrastructure";


        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Load Testing Development";

//        $input_pengajuan["status"] = "Review VP TI";
//        $input_pengajuan["keterangan"] = "Vice President TI";

        $input_pengajuan["status"] = "Review Lead IT Infrastructure";
        $input_pengajuan["keterangan"] = "Lead IT Infrastructure";
        $input_pengajuan["pic_id"] = $lii->nik."-".$lii->nama;


        $Type_hasil_pengujian = $request->file('hasil_pengujian')->extension();
        $name_hasil_pengujian = Uuid::uuid1()->toString() . '.' . $Type_hasil_pengujian;
        $input_penttest["status"] = "1";
        $input_penttest["name_file"] = $name_hasil_pengujian;

        $nomer_surat = new Nomer_SuratController();
        $call_log = new Log_AktivitasController();

        try {
            $data = Bast_Migrasi::create($input);
            $nomer_surat->create_surat($kode, "BA");
            Pengajuan_formulir::where("kode_unik", $kode)->update($input_pengajuan);
            Hasil_Pengujian::where("kode_unik", $kode)->update($input_penttest);
            Approval::create($input_aproval);
            Storage::delete('public/file/hasil_pengujian/'.$hasil_pengujian->name_file);
            Storage::putFileAs('public/file/hasil_pengujian', $request->file('hasil_pengujian'), $name_hasil_pengujian);
            $call_log->create("Melakukan pengajuan Bast Migrasi dengan kode: $data->kode_unik");
            Toastr::success('Formulir BAST Berhasil Dibuat', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-production", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back()->withInput();
        }
    }

    public function edit_bast_migrasi(Request $request, $kode){
        $request->validate([
            "uraian" => "required",
            "tgl_migrasi" => "required",
            "tgl_serah_terima" => "required",
            "catatan" => "required",
            "hasil_pengujian" => "required|file|mimes:pdf|max:4000"
        ]);

        $lii = User::where("role", "Lead IT Infrastructure")->first();
        $hasil_pengujian = Hasil_Pengujian::where("kode_unik", $kode)->first();

        $input["kode_unik"] = $kode;
        $input["deskripsi_pekerjaan"] = $request -> uraian;
        $input["date_migrasi"] = $request->tgl_migrasi;
        $input["date_serah_terima"] = $request->tgl_serah_terima;
        $input["note"] = $request->catatan;
//        $input["a_staff_ti"] = "1-".auth()->user()->nik;
//        $input["status"] = "Review VP TI";
//        $input["keterangan"] = "Vice President TI";
        $input["status"] = "Review Lead IT Infrastructure";
        $input["keterangan"] = "Lead IT Infrastructure";


        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Load Testing Development";

//        $input_pengajuan["status"] = "Review VP TI";
//        $input_pengajuan["keterangan"] = "Vice President TI";

        $input_pengajuan["status"] = "Review Lead IT Infrastructure";
        $input_pengajuan["keterangan"] = "Lead IT Infrastructure";
        $input_pengajuan["pic_id"] = $lii->nik."-".$lii->nama;


//        $nomer_surat = new Nomer_SuratController();
        $call_log = new Log_AktivitasController();

        try {
            $data = Bast_Migrasi::where("kode_unik", $kode)->update($input);
//            $nomer_surat->create_surat($kode, "BA");
            Pengajuan_formulir::where("kode_unik", $kode)->update($input_pengajuan);
            $Type_hasil_pengujian = $request->file('hasil_pengujian')->extension();
            $name_hasil_pengujian = Uuid::uuid1()->toString() . '.' . $Type_hasil_pengujian;
            $input_penttest["status"] = "1";
            $input_penttest["name_file"] = $name_hasil_pengujian;

            Hasil_Pengujian::where("kode_unik", $kode)->update($input_penttest);

            Storage::delete('public/file/hasil_pengujian/'.$hasil_pengujian->name_file);
            Storage::putFileAs('public/file/hasil_pengujian', $request->file('hasil_pengujian'), $name_hasil_pengujian);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Pembaruan Bast Migrasi dengan kode: $kode");
            Toastr::success('Formulir BAST Berhasil Diperbarui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-production", ["data" => "default"]));
        }catch (\Exception $exception){
//            return $exception;
            return redirect()->back()->withInput();
        }
    }

    public function revisi_load_testing_prod(Request $request, $kode){
        $request->validate([
            "pesan" => "required",
            "file_remedial" => "required"
        ]);

        $formulir = Pengajuan_formulir::where("kode_unik", $kode)->first();


        try {
            $Type_file_remedial = $request->file('file_remedial')->extension();
            $name_file_remedial = Uuid::uuid1()->toString() . '.' . $Type_file_remedial;

            $input_aproval["kode_unik"] = $kode;
            $input_aproval["user_id"] = auth()->user()->nik;
            $input_aproval["pesan"] = $request->pesan;
            $input_aproval["status"] = "3";
            $input_aproval["proses"] = "Load Testing Production";

//        $input["status"] = "Revisi";
//        $input["a_vp_unit"] = null;
//        $input["a_svp_unit"] = null;

            $input_remedial["kode_unik"] = $kode;
            $input_remedial["keterangan"] = $request->pesan;
            $input_remedial["status"] = "0";
            $input_remedial["file_remedial"] = $name_file_remedial;

            if ($formulir->user_ba == null){
                $lba = User::where("role", "Lead Business Analyst")->first();
                $input["pic_id"] = $lba->nik."-".$lba->nama;
            }else{
                $ba = User::where("nik", $formulir->user_ba)->first();
                $input["pic_id"] = $ba->nik."-".$ba->nama;
            }
            $call_log = new Log_AktivitasController();

            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Remedial_Migrasi::create($input_remedial);
            Storage::putFileAs('public/file/file_remedial', $request->file('file_remedial'), $name_file_remedial);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Penolakan Load Test Production pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-production", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()-back();
        }
    }

    //  Status Pengajuan
    public function index_dalam_perbaikan(Status_Pengajuan_IT_LoadtestDataTable $dataTable){
        return $dataTable->render("it_insfrastructure.status_pengajuan.dalam_revisi_load_user.index");
    }

    public function detail_status($kode){
        $data_approval = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->where("approval.kode_unik", $kode)
            ->latest()
            ->paginate(5);


        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "data_pegawai.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
        return view("it_insfrastructure.status_pengajuan.dalam_revisi_load_user.detail", compact("data_pengajuan", "data_approval"));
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
