<?php

namespace App\Http\Controllers\LBA;

use App\DataTables\LBA\Lolos_PengajuanDataTable;
use App\DataTables\LBA\Menunggu_persetujuanDataTable;
use App\DataTables\LBA\Total_PengajuanDataTable;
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

class MainPage_LBAController extends Controller
{
    public function waiting(Menunggu_persetujuanDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.halaman_utama.waiting.index");
    }

    public function disposisi(Request $request, $kode){
        $request->validate([
            "nama_ba" => "required",
            "pesan_ba" => "required"
        ]);
        $nama_user_ba = DB::table("data_pegawai")->where("nik", $request->nama_ba)->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = $request->pesan_ba;
        $input_aproval["status"] = "2";
        $input_aproval["proses"] = "Disposisi Kepada ".$nama_user_ba->nama;

//        dd($input_aproval);
        $input["user_ba"] = $request->nama_ba;
        $input["catatan_ba"] = $request->pesan_ba;
        $input["keterangan"] = "Business Analyst";
        $input["pic_id"] = $nama_user_ba->nik."-".$nama_user_ba->nama;
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan disposisi kepada; ".$request -> nama_ba." pada formulir dengan kode : $kode");
            return redirect(route("sp-lba-waiting"));
        }catch (\Exception $exception){
            return redirect()->back();
        }

    }

    public function aproval($kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

//        $input["keterangan"] = "Vice President Teknologi Informasi";
        $input["status"] = "Dokumentasi Lengkap";
        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["status"] = "1";
        $input_aproval["proses"] = "Persetujuan Lead BA";

        $call_log = new Log_AktivitasController();


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan Aproval Dokumentasi pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-lba-waiting"));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = auth()->user()->nik;
        $input_aproval["pesan"] = $request->pesan;
        $input_aproval["status"] = "0";
        $input_aproval["proses"] = "Persetujuan Lead BA";


        $input["status"] = "Revisi";
        $input["a_vp_unit"] = null;
        $input["a_svp_unit"] = null;
        $input["pic_id"] = "Pemohon";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("sp-lba-waiting"));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.halaman_utama.lolos_pengajuan.index");
    }

    public function list_pengajuan(Total_PengajuanDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.halaman_utama.semua_pengajuan.index");
    }

    public function detail_pengajuan($kode){

        $data_approval = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->where("approval.kode_unik", $kode)
            ->latest()
            ->paginate(5);

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "formulir_pengajuan.user_ba" => null
            ])->first();

        if (!is_null($data_pengajuan)){
            return view("bpo.status_pengajuan.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function detail_main_page($kode){
        $data_ba = User::where("role", "Business Analyst")->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.status" => "Review Business Analyst",
                "formulir_pengajuan.keterangan" => "Lead Business Analyst",
                "formulir_pengajuan.user_ba" => null,
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();

        if (!is_null($data_pengajuan)){
            return view('lead_business_analyst.halaman_utama.waiting.detail', compact('data_pengajuan', 'data_ba'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
