<?php

namespace App\Http\Controllers\SVP;

use App\DataTables\SVP\Final_Mobile_PengajuanDataTable;
use App\DataTables\SVP\Final_Web_PengajuanDataTable;
use App\Http\Controllers\All\Nomer_SuratController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class Final_PengajuanController extends Controller
{
    public function index_web(Final_Web_PengajuanDataTable $final_Web_PengajuanDataTable){
        return $final_Web_PengajuanDataTable->render("svp.final_pengajuan.website.index");
    }

    public function index_mobile(Final_Mobile_PengajuanDataTable $final_Mobile_PengajuanDataTable){
        return $final_Mobile_PengajuanDataTable->render("svp.final_pengajuan.mobile.index");
    }

    public function detail($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "bast_migrasi.coment", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
//        dd($data_pengajuan);

        $nomer_bast = DB::table("nomer_surat_migrasi")
            ->where([
                "kode_unik" => $kode,
                "type_permintaan" => "BA"
            ])
            ->first();
//        dd($nomer_bast);

        return view('svp.final_pengajuan.website.detail', compact('data_pengajuan', 'nomer_bast'));
    }

    public function aproval($kode){
//        $request->validate([
//            "komentar" => "required"
//        ]);

        $data_type = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $input["status"] = "Lolos Pengajuan Migrasi";
        $input["a_svp_ti"] = "1";
//        $input["keterangan"] = "Supervisor Vice President Teknologi Informasi";
        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = "LOLOS MIGRASI TI";
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan SVP TI";


        $input_bast["status"] = "Review BPO";
        $input_bast["keterangan"] = "BPO";


//        $input_bast["coment"] = $request->komentar;
//        $input_bast["A_vp_ti"] = "1-".auth()->user()->nik;
//        $input_bast["status"] = "Review VP Unit Kerja";
//        $input_bast["keterangan"] = "Vice President Unit Kerja";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            Approval::create($input_aproval);
//            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);

            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            $call_log->create("Melakukan Aproval pada BAST dengan kode : $kode");
            if ($data_type->type == "Website"){
                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-svp-migrasi", ["data" => "default"]));
            }else{
                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-svp-migrasi", ["data" => "default"]));
            }
//            return redirect(route("sp-vp-ti-web"));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $data_type = Pengajuan_formulir::where("kode_unik", $kode)->first();


        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input_aproval["proses"] = "Persetujuan SVP TI";

        $input["a_vp_unit" ] = null;
        $input["a_vp_ti" ] = null;
        $input["a_svp_unit" ] = null;
        $input["status"] = "Revisi";
        $input["pic_id"] = "Pemohon";

        $input_bast["a_staff_ti"] = null;
        $input_bast["a_vp_ti"] = null;
        $input_bast["status"] = "Review Lead IT Infrastructure";
        $input_bast["keterangan"] = "Lead IT Infrastructure";

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            $call_log->create("Menghapus Dokumen BAST dengan kode : $kode");
            if ($data_type->type == "Website"){
                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-svp-migrasi", ["data" => "default"]));
            }else{
                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-svp-migrasi", ["data" => "default"]));
            }
//            return redirect(route("sp-vp-ti-web"));

        }catch (\Exception $exception){
            return $exception;
        }
    }
}
