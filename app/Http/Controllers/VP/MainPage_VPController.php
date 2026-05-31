<?php

namespace App\Http\Controllers\VP;

use App\DataTables\VP\Lolos_PengajuanDataTable;
use App\DataTables\VP\Menunggu_persetujuanDataTable;
use App\DataTables\VP\Pengajuan_DepartemenDataTable;
use App\DataTables\VP\Pengajuan_MigrasiDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class MainPage_VPController extends Controller
{
//    public function waiting(Menunggu_persetujuanDataTable $dataTable){
//        return $dataTable->render("vp.halaman_utama.waiting.index");
//    }

    public function waiting(Pengajuan_MigrasiDataTable $dataTable){
        return $dataTable->render("vp.halaman_utama.waiting.index");
    }

    public function aproval_web($kode){

        $atasan = Pegawai::where(function ($query){
            if (auth()->user()->pegawai->superiorNik == null){
                $query->where("superiorNik", auth()->user()->pegawai->superiorNik);
            }elseif (auth()->user()->pegawai->idKomp != null){
                $query->where("idKomp", auth()->user()->pegawai->idKomp);
            }
        })->whereBetween("grade", array("10", "11"))->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan VP Unit Kerja";

        $input["status"] = "Review SVP Unit Kerja";
        $input["a_vp_unit"] = "1";
        $input["keterangan"] = "Supervisor Vice President Unit Kerja";
        $input["pic_id"] = $atasan->nik."-".$atasan->nama;
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-waiting"));

        }catch (\Exception $exception){
            return $exception;
//            return redirect()->back();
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
        $input_aproval["proses"] = "Persetujuan VP Unit Kerja";

        $input["status"] = "Revisi";
        $input["pic_id"] = "Pemohon";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-waiting"));

        }catch (\Exception $exception){
            return redirect()->back();
//            return $exception;
        }
    }

    public function aproval_mobile($kode){

        $atasan = Pegawai::where(function ($query){
            if (auth()->user()->pegawai->superiorNik == null){
                $query->where("superiorNik", auth()->user()->pegawai->superiorNik);
            }elseif (auth()->user()->pegawai->idKomp != null){
                $query->where("idKomp", auth()->user()->pegawai->idKomp);
            }
        })->whereBetween("grade", array("10", "11"))->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan VP Unit Kerja";
//        $input_aproval["pesan"] = $request->pesan;

        $input["status"] = "Review SVP Unit Kerja";
        $input["a_vp_unit"] = "1";
        $input["keterangan"] = "Supervisor Vice President Unit Kerja";
        $input["pic_id"] = $atasan->nik."-".$atasan->nama;
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-waiting"));

        }catch (\Exception $exception){
            return $exception;
//            return redirect()->back();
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
        $input_aproval["proses"] = "Persetujuan VP Unit Kerja";

        $input["status"] = "Revisi";
        $input["pic_id"] = "Pemohon";
        $call_log = new Log_AktivitasController();


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-waiting"));

        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("vp.halaman_utama.lolos_pengajuan.index");
    }

    public function pengajuan_departemen_sementra(Pengajuan_DepartemenDataTable $dataTable){
        return $dataTable->render("vp.halaman_utama.pengajuan_departemen.index_sementara");
    }

    public function detail_main_page($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "status"=> "Review VP Unit Kerja",
                "formulir_pengajuan.unit_id" => auth()->user()->pegawai->unit_id,
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();
        if (!is_null($data_pengajuan)){
            return view('vp.halaman_utama.waiting.detail', compact('data_pengajuan'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

    }
}
