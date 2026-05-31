<?php

namespace App\Http\Controllers\IT_Insfrastructure;

use App\DataTables\IT_Insfra\Dalam_Proses_PentestDataTable;
use App\DataTables\IT_Insfra\Lolos_PengajuanDataTable;
use App\DataTables\IT_Insfra\Penetration_TestDataTable;
use App\DataTables\IT_Insfra\Pengajuan_Migrasi_PenstestDataTable;
use App\DataTables\IT_Insfra\Remedia_Penetration_TestDataTable;
use App\DataTables\IT_Insfra\Revisi_Penetration_TestDataTable;
use App\DataTables\IT_Insfra\Status_Pengajuan_IT_PenttestDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Hasil_Pengujian;
use App\Models\Pengajuan_formulir;
use App\Models\Remedial_Migrasi;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Exception;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\DataTables;

class Dokumen_BAST_ITIController extends Controller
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
                "formulir_pengajuan.a_svp_unit" => 1,
            ])
            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status ='0')")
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
                    ->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"]);
            })->orWhere(function ($query1) use ($data_approval){
                $query1->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })->orWhere(function ($query2) use ($data_approval){
                $query2->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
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
            ])->count();

        return $data_selesai;
    }

    public function index_bast_migrasi(Request $request, Pengajuan_Migrasi_PenstestDataTable $pengajuan_Migrasi_PenstestDataTable, Dalam_Proses_PentestDataTable $dalam_Proses_PentestDataTable, Lolos_PengajuanDataTable $lolos_PengajuanDataTable){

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
                "formulir_pengajuan.a_svp_unit" => 1,
            ])
            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status ='0')")
            ->count();


        $data_on_going= DB::table("formulir_pengajuan")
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
                    ->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"]);
            })->orWhere(function ($query1) use ($data_approval){
                $query1->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })->orWhere(function ($query2) use ($data_approval){
                $query2->whereNotIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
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
            return $pengajuan_Migrasi_PenstestDataTable->render("it_insfrastructure.dokumen_bast.index");
        }elseif ($request -> data == "on_proses"){
            return $dalam_Proses_PentestDataTable->render("it_insfrastructure.dokumen_bast.index");
        }elseif ($request -> data == "selesai"){
            return $lolos_PengajuanDataTable->render("it_insfrastructure.dokumen_bast.index");
        }
        return view("it_insfrastructure.dokumen_bast.index", compact("data_sedang_dikerjakan", "data_on_going", "data_selesai", "tap"));
    }

    public function detail_bast_migrasi($kode){
        $check = DB::table("remedial_test")->where([
            "kode_unik" => $kode,
            "status" => "0"
        ])->first();

        if (is_null($check)){
            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
                ->where ([
                    "formulir_pengajuan.status"=> "Review IT Insfrastructure",
                    "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                    "formulir_pengajuan.kode_unik" => $kode
                ])
                ->first();
            if (!is_null($data_pengajuan)){
                return view("it_insfrastructure.dokumen_bast.detail", compact("data_pengajuan"));
            }else{
                Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
        }else{
            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
                ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
                ->where([
                    "formulir_pengajuan.kode_unik" => $kode,
                    "remedial_test.status" => "0",
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                    "formulir_pengajuan.keterangan" => "IT Insfrastructure",
                ])
                ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
                ->first();

            if (!is_null($data_pengajuan)){
                return view("it_insfrastructure.dokumen_bast.detail_remedial", compact("data_pengajuan"));
            }else{
                Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
        }

    }

    public function detail_revisi_khusus($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "formulir_pengajuan.status"=> "Revisi khusus Penetration Test",
            ])
            ->first();

        if (!is_null($data_pengajuan)){
            return view("it_insfrastructure.dokumen_bast.detail_revisi", compact("data_pengajuan"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

    }

    public function aproval_penttest(Request $request, $kode){
        $request->validate([
            "file_penttest" => "required"
        ]);

        $load_tester = User::where("role", "IT Load Tester")->first();

        $input["status"] = "Lolos Penetration Test";
        $input["keterangan"] = "IT Insfrastructure";
        $input["pic_id"] = $load_tester->nik."-".$load_tester->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Penetration Test";

        $Type_hasil_pengujian = $request->file('file_penttest')->extension();
        $name_hasil_pengujian = Uuid::uuid1()->toString() . '.' . $Type_hasil_pengujian;
        $input_penttest["kode_unik"] = $kode;
        $input_penttest["status"] = "0";
        $input_penttest["name_file"] = $name_hasil_pengujian;

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Hasil_Pengujian::create($input_penttest);
            Storage::putFileAs('public/file/hasil_pengujian', $request->file('file_penttest'), $name_hasil_pengujian);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Functional Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-bast-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function edit_penttest(Request $request, $kode){
        $request->validate([
            "file_penttest" => "required"
        ]);

        $load_tester = User::where("role", "IT Load Tester")->first();
        $hasil_pengujian = Hasil_Pengujian::where("kode_unik", $kode)->first();

        $input["status"] = "Lolos Penetration Test";
        $input["keterangan"] = "IT Insfrastructure";
        $input["pic_id"] = $load_tester->nik."-".$load_tester->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Penetration Test";

        $Type_hasil_pengujian = $request->file('file_penttest')->extension();
        $name_hasil_pengujian = Uuid::uuid1()->toString() . '.' . $Type_hasil_pengujian;
        $input_penttest["kode_unik"] = $kode;
        $input_penttest["status"] = "0";
        $input_penttest["name_file"] = $name_hasil_pengujian;

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Hasil_Pengujian::where("kode_unik", $kode)->update($input_penttest);
//            Storage::delete('public/file/hasil_pengujian/'.$hasil_pengujian->name_file);
            Storage::putFileAs('public/file/hasil_pengujian', $request->file('file_penttest'), $name_hasil_pengujian);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Functional Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-bast-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi_penttest(Request $request, $kode){
        $request->validate([
            "pesan" => "required",
            "file_remedial" => "required"
        ]);

        $formulir = Pengajuan_formulir::where("kode_unik", $kode)->first();
        $lba = User::where("role", "Lead Business Analyst")->first();

        try {
            $Type_file_remedial = $request->file('file_remedial')->extension();
            $name_file_remedial = Uuid::uuid1()->toString() . '.' . $Type_file_remedial;

            $input_aproval["kode_unik"] = $kode;
            $input_aproval["user_id"] = auth()->user()->nik;
            $input_aproval["pesan"] = $request->pesan;
            $input_aproval["status"] = "3";
            $input_aproval["proses"] = "Penetration Test";

            $input_remedial["kode_unik"] = $kode;
            $input_remedial["keterangan"] = $request->pesan;
            $input_remedial["status"] = "0";
            $input_remedial["file_remedial"] = $name_file_remedial;

            if ($formulir->user_ba == null){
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
            $call_log->create("Melakukan penolakan Remedial Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-bast-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function approval_revisi_khusus(Request $request, $kode){
        $request->validate([
            "file_penttest" => "required"
        ]);

        $load_tester = User::where("role", "IT Load Tester")->first();

        $input["status"] = "Lolos Penetration Test";
        $input["keterangan"] = "IT Insfrastructure";
        $input["pic_id"] = $load_tester->nik."-".$load_tester->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Penetration Test";

        $Type_hasil_pengujian = $request->file('file_penttest')->extension();
        $name_hasil_pengujian = Uuid::uuid1()->toString() . '.' . $Type_hasil_pengujian;
        $input_penttest["kode_unik"] = $kode;
        $input_penttest["status"] = "0";
        $input_penttest["name_file"] = $name_hasil_pengujian;

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Hasil_Pengujian::create($input_penttest);
            Storage::putFileAs('public/file/hasil_pengujian', $request->file('file_penttest'), $name_hasil_pengujian);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Functional Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-iti-bast-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    //  Status Pengajuan
    public function index_dalam_perbaikan(Status_Pengajuan_IT_PenttestDataTable $dataTable){
        return $dataTable->render("it_insfrastructure.status_pengajuan.dalam_revisi_user.index");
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
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view("it_insfrastructure.status_pengajuan.dalam_revisi_user.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
