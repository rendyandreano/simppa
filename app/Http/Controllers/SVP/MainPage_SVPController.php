<?php

namespace App\Http\Controllers\SVP;

use App\DataTables\SVP\Lolos_PengajuanDataTable;
use App\DataTables\SVP\MainPage_SVPDataTable;
use App\DataTables\SVP\Menunggu_persetujuanDataTable;
use App\DataTables\SVP\Revisi_PengajuanDataTable;
use App\Http\Controllers\All\Nomer_SuratController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class MainPage_SVPController extends Controller
{
    public function waiting(Menunggu_persetujuanDataTable $dataTable){
        return $dataTable->render("svp.halaman_utama.waiting.index");
    }

    public function aproval_web($kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $lba = User::where("role", "Lead Business Analyst")->first();

        $data_nomer = DB::table("nomer_surat_migrasi")
            ->where("kode_unik", $kode)->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan SVP Unit Kerja";

        $input["status"] = "Review Business Analyst";
        $input["a_svp_unit"] = "1";
        if (is_null($data_pengajuan->user_ba)){
            $input["keterangan"] = "Lead Business Analyst";
            $input["pic_id"] = $lba->nik."-".$lba->nama;
        }else{
            $input["keterangan"] = "Business Analyst";
            $nama_ba = $data_pengajuan->select("data_pegawai.nama", "data_pegawai.nik")->leftjoin("data_pegawai", "data_pegawai.nik", "=", "formulir_pengajuan.user_ba")->first();
            $input["pic_id"] = $nama_ba->nik."-".$nama_ba->nama;
        }

        $nomer_surat = new Nomer_SuratController();
        $call_log = new Log_AktivitasController();


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            if (is_null($data_nomer)){
                $nomer_surat->create_surat($kode, "MG");
            }
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-svp-migrasi", ["data" => "default"]));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi_web(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $user_id = auth()->user()->nik;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = $user_id;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input_aproval["proses"] = "Persetujuan SVP Unit Kerja";

        $input["status"] = "Revisi";
        $input["a_vp_unit"] = null;
        $input["pic_id"] = "Pemohon";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-svp-migrasi", ["data" => "default"]));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function aproval_mobile($kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $lba = User::where("role", "Lead Business Analyst")->first();

        $data_nomer = DB::table("nomer_surat_migrasi")
            ->where("kode_unik", $kode)->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan SVP Unit Kerja";

        $input["status"] = "Review Business Analyst";
        $input["a_svp_unit"] = "1";
        $input["keterangan"] = "Lead Business Analyst";

        $nomer_surat = new Nomer_SuratController();
        $call_log = new Log_AktivitasController();

        if (is_null($data_pengajuan->user_ba)){
            $input["keterangan"] = "Lead Business Analyst";
            $input["pic_id"] = $lba->nik."-".$lba->nama;
        }else{
            $input["keterangan"] = "Business Analyst";
            $nama_ba = $data_pengajuan->select("data_pegawai.nama", "data_pegawai.nik")->leftjoin("data_pegawai", "data_pegawai.nik", "=", "formulir_pengajuan.user_ba")->first();
            $input["pic_id"] = $nama_ba->nik."-".$nama_ba->nama;
        }


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            if (is_null($data_nomer)){
                $nomer_surat->create_surat($kode, "MG");
            }
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-svp-migrasi", ["data" => "default"]));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi_mobile(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $user_id = auth()->user()->nik;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = $user_id;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input_aproval["proses"] = "Persetujuan SVP Unit Kerja";

        $input["status"] = "Revisi";
        $input["a_vp_unit"] = null;
        $input["pic_id"] = "Pemohon";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-svp-migrasi", ["data" => "default"]));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("svp.halaman_utama.lolos_pengajuan.index");
    }

    public function revisi_list(Revisi_PengajuanDataTable $dataTable){
        return $dataTable->render("svp.halaman_utama.revisi_pengajuan.index");
    }

    public function pengajuan_kompartemen(MainPage_SVPDataTable  $dataTable){
        return $dataTable->render("svp.halaman_utama.pengajuan_kompartemen.index");
    }

    public function detail_main_page($kode){
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where ([
                "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp,
                "formulir_pengajuan.kode_unik" => $kode,
            ])
            ->orwhere(function ($query) use ($vp, $kode){
                $query->whereIn("formulir_pengajuan.unit_id", $vp)
                    ->where([
//                        "formulir_pengajuan.type"=> "Mobile",
                        "formulir_pengajuan.kode_unik" => $kode,
                        "formulir_pengajuan.status"=> "Review SVP Unit Kerja"
                    ]);
            })
            ->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view('svp.halaman_utama.waiting.detail', compact('data_pengajuan'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }


    }
}
