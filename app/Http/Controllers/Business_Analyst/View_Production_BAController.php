<?php

namespace App\Http\Controllers\Business_Analyst;

use App\DataTables\BA\Code_Screening_TestDataTable;
use App\DataTables\BA\Functional_TestDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pengajuan_formulir;
use App\Models\Remedial_Migrasi;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\DataTables;

class View_Production_BAController extends Controller
{
    //  Code Screening
    public function index_code_screening(Code_Screening_TestDataTable $dataTable){
        return $dataTable->render("business_analyst.lingkungan_production.code_screening.index");

    }

    public function detail_code_screening($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG",
                "formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                "formulir_pengajuan.keterangan"=> "Business Analyst",
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1,
                "formulir_pengajuan.user_ba" => auth()->user()->nik,
                "formulir_pengajuan.type_development" => 0
            ])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->first();

        if (!is_null($data_pengajuan)){
            return view("business_analyst.lingkungan_production.code_screening.detail", compact("data_pengajuan"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function approval_code_screening($kode){

        $data_pentest = User::where("role", "IT Pentester")->first();

        $input["status"] = "Review IT Insfrastructure";
        $input["keterangan"] = "IT Insfrastructure";
        $input["pic_id"] = $data_pentest->nik."-".$data_pentest->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Code Screening Test";

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Functional Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-ba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi_code_screening(Request $request, $kode){
        $request->validate([
            "pesan" => "required",
            "file_remedial" => "required"
        ]);

        try {
            $Type_file_remedial = $request->file('file_remedial')->extension();
            $name_file_remedial = Uuid::uuid1()->toString() . '.' . $Type_file_remedial;

            $input_aproval["kode_unik"] = $kode;
            $input_aproval["user_id"] = auth()->user()->nik;
            $input_aproval["pesan"] = $request->pesan;
            $input_aproval["status"] = "3";
            $input_aproval["proses"] = "Code Screening Test";


//        $input["status"] = "Revisi";
//        $input["a_vp_unit"] = null;
//        $input["a_svp_unit"] = null;

            $input_remedial["kode_unik"] = $kode;
            $input_remedial["keterangan"] = $request->pesan;
            $input_remedial["status"] = "0";
            $input_remedial["file_remedial"] = $name_file_remedial;
//        dd($input_remedial);
            $call_log = new Log_AktivitasController();

//            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Remedial_Migrasi::create($input_remedial);
            Storage::putFileAs('public/file/file_remedial', $request->file('file_remedial'), $name_file_remedial);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan code screening pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-ba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
//            dd($exception);
            return redirect()->back();
        }
    }

    //  Functional Test
    public function index_functional_test(Functional_TestDataTable $dataTable){
        return $dataTable->render("business_analyst.lingkungan_production.functional_test.index");
    }

    public function detail_functional_test($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where ([
                "formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                "formulir_pengajuan.keterangan"=> "Business Analyst",
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1,
                "formulir_pengajuan.user_ba" => auth()->user()->nik,
                "formulir_pengajuan.type_development" => 1,
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->first();

        if (!is_null($data_pengajuan)){
            return view("business_analyst.lingkungan_production.functional_test.detail", compact("data_pengajuan"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function approval_functional_test($kode){

        $data_pentest = User::where("role", "IT Pentester")->first();

        $input["status"] = "Review IT Insfrastructure";
        $input["keterangan"] = "IT Insfrastructure";
        $input["pic_id"] = $data_pentest->nik."-".$data_pentest->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Functional Test";

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Functional Test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-ba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi_functional_test(Request $request, $kode){
        $request->validate([
            "pesan" => "required",
            "file_remedial" => "required"
        ]);

        try {
            $Type_file_remedial = $request->file('file_remedial')->extension();
            $name_file_remedial = Uuid::uuid1()->toString() . '.' . $Type_file_remedial;

            $input_aproval["kode_unik"] = $kode;
            $input_aproval["user_id"] = auth()->user()->nik;
            $input_aproval["pesan"] = $request->pesan;
            $input_aproval["status"] = "3";
            $input_aproval["proses"] = "Functional Test";

//        $input["status"] = "Revisi";
//        $input["a_vp_unit"] = null;
//        $input["a_svp_unit"] = null;

            $input_remedial["kode_unik"] = $kode;
            $input_remedial["keterangan"] = $request->pesan;
            $input_remedial["status"] = "0";
            $input_remedial["file_remedial"] = $name_file_remedial;
            $call_log = new Log_AktivitasController();

//            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Remedial_Migrasi::create($input_remedial);
            Storage::putFileAs('public/file/file_remedial', $request->file('file_remedial'), $name_file_remedial);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan functional test pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-ba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()-back();
        }
    }

}
