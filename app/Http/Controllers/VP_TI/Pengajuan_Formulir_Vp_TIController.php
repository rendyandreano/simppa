<?php

namespace App\Http\Controllers\VP_TI;

use App\DataTables\VP_TI\Dalam_ProsesDataTable;
use App\DataTables\VP_TI\Lolos_PengajuanDataTable;
use App\DataTables\VP_TI\Pengajuan_MigrasiDataTable;
use App\DataTables\VP_TI\Pengajuan_MobileDataTable;
use App\DataTables\VP_TI\Pengajuan_WebsiteDataTable;
use App\DataTables\VP_TI\Status_PengajuanDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bast_Migrasi;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use ZipArchive;

class Pengajuan_Formulir_Vp_TIController extends Controller
{

    //  Dashboard
    public function dashboard(){
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Review VP TI' then 1 end) as waiting"),
//                DB::raw("sum(case when bast_migrasi.status = 'Review VP Unit Kerja' then 1 end) as bast"),
                DB::raw("sum(case when formulir_pengajuan.a_vp_ti::integer = 1 and formulir_pengajuan.a_svp_ti::integer = 1 then 1 end) as lolos"),
                DB::raw("count(*) as pengajuan")
            )

            ->first();
//        dd($data);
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
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "bast_migrasi.status as status_bast_migrasi", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status"=> "Review VP TI",
                "formulir_pengajuan.keterangan" => "Vice President TI",
            ])->count();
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
                    ->where("formulir_pengajuan.status", "!=", "Review VP TI")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })->orWhere(function ($query1) use ($data_approval){
                $query1->where("formulir_pengajuan.status", "!=", "Review VP TI")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.unit_id", "data_pegawai.nama", "ba_status","remed_status")
            ->get()
            ->count();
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

    //  Migrasi
    public function index_migrasi(Request $request, Pengajuan_MigrasiDataTable $pengajuan_MigrasiDataTable, Dalam_ProsesDataTable $dalam_ProsesDataTable, Lolos_PengajuanDataTable $lolos_PengajuanDataTable){
        $tap = $request->data;
        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $data_sedang_dikerjakan = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "bast_migrasi.status as status_bast_migrasi", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status"=> "Review VP TI",
                "formulir_pengajuan.keterangan" => "Vice President TI",
            ])->count();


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
                    ->where("formulir_pengajuan.status", "!=", "Review VP TI")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
            })->orWhere(function ($query1) use ($data_approval){
                $query1->where("formulir_pengajuan.status", "!=", "Review VP TI")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.unit_id", "data_pegawai.nama", "ba_status","remed_status")
            ->get()
            ->count();

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])->count();

        if ($data_sedang_dikerjakan == 0){
            $data_sedang_dikerjakan = null;
        }

        if ($data_on_going == 0){
            $data_on_going = null;
        }

        if ($data_selesai == 0){
            $data_selesai = null;
        }


        if ($request->data == "sedang_dikerjakan"){
            return $pengajuan_MigrasiDataTable->render('vp_ti.status_pengajuan.migrasi.index');
        }elseif ($request->data == "on_proses"){
            return $dalam_ProsesDataTable->render('vp_ti.status_pengajuan.migrasi.index');
        }elseif ($request->data == "selesai"){
            return $lolos_PengajuanDataTable->render('vp_ti.status_pengajuan.migrasi.index');
        }
        return view("vp_ti.status_pengajuan.migrasi.index", compact("data_sedang_dikerjakan","data_on_going", "data_selesai", "tap"));
    }


    //  TABLE WEBSITE
    public function index_web(Pengajuan_WebsiteDataTable $dataTable){
        return $dataTable->render("vp_ti.status_pengajuan.website.index");
    }

    public function detail_web($kode){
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
                "formulir_pengajuan.keterangan" => "Vice President TI",
            ])->first();

        $nomer_bast = DB::table("nomer_surat_migrasi")
            ->where([
                "kode_unik" => $kode,
                "type_permintaan" => "BA"
            ])
            ->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view('vp_ti.status_pengajuan.website.detail', compact('data_pengajuan', 'nomer_bast'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }


    }

    //  TABLE MOBILE
    public function index_mobile(Pengajuan_MobileDataTable $dataTable){
        return $dataTable->render("vp_ti.status_pengajuan.mobile.index");
    }

    public function detail_mobile($kode){
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName")
            ->where("kode_unik", $kode)->first();
//        dd($data_pengajuan);
        return view('vp_ti.status_pengajuan.mobile.detail', compact('data_pengajuan'));
    }

    public function aproval_mobile($kode){
        $input["status"] = "Disetujui VP TI";
        $input["a_vp_ti"] = "1";
        $input["keterangan"] = "Supervisor Vice President Teknologi Informasi";
        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));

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
        $input["status"] = "Revisi";
        $call_log = new Log_AktivitasController();


        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            $call_log->create("Melakukan penolakan pada formulir dengan kode : $kode");
            return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));

        }catch (\Exception $exception){
            return redirect()->back();
        }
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
//        $input_bast["status"] = "Review BPO";
//        $input_bast["keterangan"] = "BPO";

        $call_log = new Log_AktivitasController();

        try {
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            Approval::create($input_aproval);
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            $call_log->create("Melakukan Aproval pada formulir dengan kode : $kode");
            $call_log->create("Melakukan Aproval pada BAST dengan kode : $kode");
            if ($data_type->type == "Website"){
                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
            }else{
                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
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

//        $user_id = auth()->user()->nik;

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
            if ($data_type->type == "Website"){
                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
            }else{
                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
                return redirect(route("sp-vp-ti-migrasi", ["data" => "default"]));
            }
//            return redirect(route("sp-vp-ti-web"));

        }catch (\Exception $exception){
            return $exception;
        }
    }

    // STATUS PENGAJUAN
    public function index_status(Status_PengajuanDataTable $dataTable){
        return $dataTable->render("vp_ti.status_pengajuan.history.index");
    }

    public function detail_status($kode){
        $data_approval = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->where("approval.kode_unik", $kode)
            ->latest()
            ->paginate(5);

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();
//        dd($data_pengajuan);
        return view("vp_ti.status_pengajuan.history.detail", compact("data_pengajuan", "data_approval"));
    }

    public function detail_done(Request $request, $kode){
        $data_pengajuan = DB::table("formulir_pengajuan")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG"
            ])->first();

        $data_bast = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.nama_aplikasi", "data_pegawai.unit_id", "data_pegawai.nama", "data_pegawai.nik", "unit_kerja.unitName", "bast_migrasi.*", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "BA"
            ])->first();

        if ($request->ajax()){
            $data = DataTables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
                ->select("approval.*", "data_pegawai.nama")
                ->where("approval.kode_unik", $kode)->latest())
                ->addColumn("status", function ($data){
                    if ($data -> status == "1"){
                        $span = "<span class='badge bg-info'>"."Disetujui"."</span>";
                    }elseif ($data -> status == "2"){
                        $span = "<span class='badge bg-secondary'>"."Disposisi"."</span>";
                    }elseif ($data -> status == "0"){
                        $span = "<span class='badge bg-warning'>"."Ditolak"."</span>";
                    }elseif ($data -> status == "3"){
                        $span = "<span class='badge bg-danger'>"."Remedial Test"."</span>";
                    }elseif ($data -> status == "4"){
                        $span = "<span class='badge bg-dark'>"."Revisi Khusus"."</span>";
                    }
                    return $span;
                })
                ->addColumn("update", function ($data){
                    $date = "<p>".date_format($data->updated_at, "D, d F Y h:i A")."</p>";
                    return $date;
                })
                ->rawColumns(["status", "update"])
                ->make(true);
            return $data;
        }
        return view("vp_ti.halaman_utama.lolos_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
    }

    //PRINT AND VIEW
    public function show_formulir($kode){
        $data_pengajuan = Pengajuan_formulir::
        leftjoin("data_pegawai", "data_pegawai.nik","=", "formulir_pengajuan.user_id")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)
            ->first();
//        dd($data_pengajuan);

        return view("PDF.surat_migrasi_1", compact("data_pengajuan"));
    }

    public function download_dokumen($kode){
        try {
            $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();
//            dd($data_pengajuan);
            $test= [];
            $zip = new ZipArchive();
            $filename = $data_pengajuan->nama_aplikasi."_".$data_pengajuan->kode_unik.".zip";

            if ($zip->open(public_path($filename),ZipArchive::CREATE) === TRUE){
                $folder = ["brd", "eut", "uat", "bast", "user_manual", "hasil_pengujian"];
                foreach ($folder as $key => $items_folder){
//                    dd($items_folder);
                    $files = File::files(public_path("storage/file/$items_folder"));

//                    dd(count($files));
                    foreach ($files as $value){
                        array_push($test, $value);
//                        dd($data_pengajuan->$folder[$key]);
//                        dd($value->getFilename());
                        if ($value->getFilename() == $data_pengajuan->$items_folder){
                            array_push($test, $data_pengajuan->$items_folder);
//                            var_dump(basename($value));
                            $relativeNameInZipFile = $data_pengajuan->nama_aplikasi."_".$items_folder.".pdf";
//                            dd($relativeNameInZipFile);
                            $zip->addFile($value,$relativeNameInZipFile);
                        }
                    }
                }
//                dd($test);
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
