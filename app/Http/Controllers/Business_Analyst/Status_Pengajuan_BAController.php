<?php

namespace App\Http\Controllers\Business_Analyst;

use App\DataTables\BA\Status_PengajuanDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pengajuan_formulir;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class Status_Pengajuan_BAController extends Controller
{
    //  Dalam Perbaikan
    public function index_dalam_perbaikan(Status_PengajuanDataTable $dataTable){
        return $dataTable->render("business_analyst.status_pengajuan.dalam_revisi_user.index");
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
                "formulir_pengajuan.user_ba" => auth()->user()->nik
            ])->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view("business_analyst.status_pengajuan.dalam_revisi_user.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    //  Code Screening
    public function index_code_screening(){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
            ->where([
                "formulir_pengajuan.status" => "Dokumentasi Lengkap",
                "formulir_pengajuan.keterangan" => "Vice President Teknologi Informasi"
            ])
            ->paginate(10);
        return view("business_analyst.status_pengajuan.code_screening_test.index", compact("data_pengajuan"));
    }

    public function detail($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
//        dd($data_pengajuan);
        return view('business_analyst.status_pengajuan.code_screening_test.detail', compact('data_pengajuan'));
    }

    public function aproval($kode){
        $input["status"] = "Lolos Code Screening Test";
//        $input["keterangan"] = "Vice President Teknologi Informasi";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            $call_log->create("Melakukan Aproval Code Screening pada formulir dengan kode : $kode");
            return redirect(route("sp-ba-code-screening"));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $user_id = auth()->user()->nik;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = $user_id;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input["status"] = "Revisi";
        $input["a_vp_unit"] = null;
        $input["a_svp_unit"] = null;
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan Code Screening pada formulir dengan kode : $kode");
            return redirect(route("sp-ba-code-screening"));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    // Approval
    public function index_approval(){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
            ->where([
                "formulir_pengajuan.status" => "Lolos Code Screening Test",
                "formulir_pengajuan.keterangan" => "Business Analyst"
            ])
            ->paginate(10);
        return view("business_analyst.status_pengajuan.terkirim.index", compact("data_pengajuan"));
    }
}
