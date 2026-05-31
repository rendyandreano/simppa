<?php

namespace App\Http\Controllers\VP_TI;

use App\DataTables\VP_TI\Lolos_PengajuanDataTable;
use App\DataTables\VP_TI\Menunggu_persetujuanDataTable;
use App\DataTables\VP_TI\Total_PengajuanDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class MainPage_VP_TIController extends Controller
{
    public function waiting(Menunggu_persetujuanDataTable $dataTable){
        return $dataTable->render("vp_ti.halaman_utama.waiting.index");
    }

    public function aproval(Request $request, $kode){
        $request->validate([
            "komentar" => "required"
        ]);

        $atasan = Pegawai::where("nik", "2944769")->first();

        $data_type = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $input["status"] = "Review SVP TI";
        $input["a_vp_ti"] = "1";
        $input["keterangan"] = "Supervisor Vice President Teknologi Informasi";
        $input["pic_id"] = $atasan->nik."-".$atasan->nama;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan VP TI";

        $input_bast["coment"] = $request->komentar;
        $input_bast["a_vp_ti"] = "1-".auth()->user()->nik;
        $input_bast["status"] = "Review BPO";
        $input_bast["keterangan"] = "BPO";


        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            $call_log->create("Melakukan Aproval pada BAST dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
//            return redirect(route("sp-vp-ti-web"));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);


        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input_aproval["proses"] = "Persetujuan VP TI";

        $input["a_vp_unit" ] = null;
        $input["a_svp_unit" ] = null;
        $input["status"] = "Revisi";
        $input["pic_id"] = "Pemohon";

        $input_bast["a_staff_ti"] = null;
        $input_bast["status"] = "Review Lead IT Infrastructure";
        $input_bast["keterangan"] = "Lead IT Infrastructure";

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            $call_log->create("Menghapus Dokumen BAST dengan kode : $kode");
            Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
//            return redirect(route("sp-vp-ti-web"));

        }catch (\Exception $exception){
            return $exception;
        }
    }

    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("vp_ti.halaman_utama.lolos_pengajuan.index");
    }

    public function list_pengajuan(Total_PengajuanDataTable $dataTable){
        return $dataTable->render("vp_ti.halaman_utama.semua_pengajuan.index");
    }

    public function detail_main_page($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG",
                "formulir_pengajuan.status"=> "Review VP TI",
                "formulir_pengajuan.keterangan" => "Vice President TI"
            ])->first();

        $nomer_bast = DB::table("nomer_surat_migrasi")
            ->where([
                "kode_unik" => $kode,
                "type_permintaan" => "BA"
            ])
            ->first();

//        dd($nomer_bast);
//        dd($data_pengajuan);
        if (!is_null($data_pengajuan)){
            return view('vp_ti.halaman_utama.waiting.detail', compact('data_pengajuan', 'nomer_bast'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
