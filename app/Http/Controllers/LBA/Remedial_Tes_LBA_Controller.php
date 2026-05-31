<?php

namespace App\Http\Controllers\LBA;

use App\DataTables\LBA\Remedial_TestDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pengajuan_formulir;
use App\Models\Remedial_Migrasi;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class Remedial_Tes_LBA_Controller extends Controller
{
    public function index_remedial_test(Remedial_TestDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.remedial_test.index");
    }

    public function detail_remedial_test($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial","nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik"=> $kode,
                "remedial_test.status" => 0,
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1,
                "formulir_pengajuan.user_ba" => null,
            ])
            ->whereIn("formulir_pengajuan.keterangan",["Lead Business Analyst", "IT Insfrastructure"])
            ->whereIn("formulir_pengajuan.status",["Dokumentasi Lengkap", "Lolos Load Testing Development", "Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->first();

        if (!is_null($data_pengajuan)){
            return view("lead_business_analyst.remedial_test.detail", compact("data_pengajuan"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function update_remedial($kode){

        $formulir = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Perbaikan Remedial Test";

        $input_remedial["status"] = "1";

        $call_log = new Log_AktivitasController();

        try {
            Remedial_Migrasi::where([
                "kode_unik" => $kode,
                "status" => 0
            ])->update($input_remedial);
            if ($formulir->status == "Review IT Insfrastructure" or $formulir->status == "Revisi khusus Penetration Test"){
                $it = User::where("role", "IT Pentester")->first();
                $input_pengajuan["pic_id"] = $it->nik."-".$it->nama;
                Pengajuan_formulir::where("kode_unik", $kode)->update($input_pengajuan);
            }elseif ($formulir->status == "Lolos Penetration Test" or $formulir->status == "Revisi khusus Load Test"){
                $it = User::where("role", "IT Load Tester")->first();
                $input_pengajuan["pic_id"] = $it->nik."-".$it->nama;
                Pengajuan_formulir::where("kode_unik", $kode)->update($input_pengajuan);
            }


            Approval::create($input_aproval);
            $call_log->create("Melakukan Perbaikan Remedial pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Diperbaiki', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-lba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
//            return $exception;
            return redirect()->back();
        }
    }
}
