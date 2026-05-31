<?php

namespace App\Http\Controllers\LBA;

use App\DataTables\LBA\Pengajuan_MobileDataTable;
use App\DataTables\LBA\Pengajuan_WebsiteDataTable;
use App\DataTables\LBA\Status_PengajuanDataTable;
use App\DataTables\LBA\Dalam_ProsesDataTable;
use App\DataTables\LBA\Lolos_PengajuanDataTable;
use App\DataTables\LBA\Pengajuan_MigrasiDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use ZipArchive;

class Pengajuan_Formulir_LBAController extends Controller
{
    //  Dashboard
    public function dashboard(){
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Review Business Analyst' then 1 end) as waiting"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Dokumentasi Lengkap' and formulir_pengajuan.type_development::integer = 0 then 1 end) as code"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Dokumentasi Lengkap' and formulir_pengajuan.type_development::integer = 1 then 1 end) as functional"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi' then 1 end) as lolos"),
                DB::raw("count(*) as pengajuan")
            )
            ->where("formulir_pengajuan.user_ba", null)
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
            ->selectRaw(
                "formulir_pengajuan.*,
                        data_pegawai.nama,
                        data_pegawai.unit_id,
                        CASE
                        WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '1'
                        WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '0'
                        END as remed_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query){
                $query->where([
//                "formulir_pengajuan.keterangan" => "Lead Business Analyst",
                    "formulir_pengajuan.user_ba" => null,
                ])->whereIn("formulir_pengajuan.status", ["Review Business Analyst", "Dokumentasi Lengkap"]);
            })
            ->orWhere(function ($query1){
                $query1->where([
                    "remedial_test.status" => 0,
                    "formulir_pengajuan.user_ba" => null
                ]);
            })
            ->groupBy("formulir_pengajuan.id","data_pegawai.nama", "data_pegawai.unit_id", "remed_status")->get()->count();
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
                    ->whereNotIn("formulir_pengajuan.status", ['Review Business Analyst', 'Dokumentasi Lengkap'])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                    ->where("formulir_pengajuan.user_ba", null);
//
            })->orWhere(function ($query1) use ($data_approval){
                $query1
//                    ->whereNotIn("formulir_pengajuan.status", ['Review Business Analyst', 'Dokumentasi Lengkap'])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.user_ba", "!=", null);
            })
            ->orWhere(function ($query2) use ($data_approval){
                $query2->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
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
            ->selectRaw(
                "formulir_pengajuan.*,
                        data_pegawai.nama,
                        data_pegawai.unit_id,
                        CASE
                        WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '1'
                        WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '0'
                        END as remed_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query){
                $query->where([
//                "formulir_pengajuan.keterangan" => "Lead Business Analyst",
                    "formulir_pengajuan.user_ba" => null,
                ])->whereIn("formulir_pengajuan.status", ["Review Business Analyst", "Dokumentasi Lengkap"]);
            })
            ->orWhere(function ($query1){
                $query1->where([
                    "remedial_test.status" => 0,
                    "formulir_pengajuan.user_ba" => null
                ]);
            })
            ->groupBy("formulir_pengajuan.id","data_pegawai.nama", "data_pegawai.unit_id", "remed_status")->get()->count();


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
                    ->whereNotIn("formulir_pengajuan.status", ['Review Business Analyst', 'Dokumentasi Lengkap'])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                    ->where("formulir_pengajuan.user_ba", null);
            })->orWhere(function ($query1) use ($data_approval){
                $query1
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.user_ba", "!=", null);
            })
            ->orWhere(function ($query2) use ($data_approval){
                $query2->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                    ->where("bast_migrasi.status", "!=", "Disetujui");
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
            return $pengajuan_MigrasiDataTable->render('lead_business_analyst.pengajuan_formulir.migrasi.index');
        }elseif ($request->data == "on_proses"){
            return $dalam_ProsesDataTable->render('lead_business_analyst.pengajuan_formulir.migrasi.index');
        }elseif ($request->data == "selesai"){
            return $lolos_PengajuanDataTable->render('lead_business_analyst.pengajuan_formulir.migrasi.index');
        }
        return view("lead_business_analyst.pengajuan_formulir.migrasi.index", compact("data_sedang_dikerjakan","data_on_going", "data_selesai", "tap"));
    }


    // TABLE WEBSITE
    public function index_web(Pengajuan_WebsiteDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.pengajuan_formulir.website.index");
    }

    public function detail_web($kode){
        $data_ba = User::where("role", "Business Analyst")->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.type" => "Website",
                "formulir_pengajuan.status" => "Review Business Analyst",
                "formulir_pengajuan.keterangan" => "Lead Business Analyst",
                "formulir_pengajuan.user_ba" => null,
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view('lead_business_analyst.pengajuan_formulir.website.detail', compact('data_pengajuan', "data_ba"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    // TABLE MOBILE
    public function index_mobile(Pengajuan_MobileDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.pengajuan_formulir.mobile.index");
    }

    public function detail_mobile($kode){
        $data_ba = User::where("role", "Business Analyst")->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.type" => "Mobile",
                "formulir_pengajuan.status" => "Review Business Analyst",
                "formulir_pengajuan.keterangan" => "Lead Business Analyst",
                "formulir_pengajuan.user_ba" => null,
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view('lead_business_analyst.pengajuan_formulir.mobile.detail', compact('data_pengajuan', "data_ba"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    // ALL
    public function disposisi(Request $request, $kode){
        $request->validate([
            "nama_ba" => "required",
            "pesan_ba" => "required"
        ]);

        $data = Pengajuan_formulir::where("kode_unik", $kode)->first();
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
//            if ($data -> type == "Website"){
//                Toastr::success('Formulir Berhasil Didisposisikan', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-migrasi"));
//            }else{
//                Toastr::success('Formulir Berhasil Didisposisikan', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-migrasi"));
//            }
            return redirect(route("sp-lba-migrasi", ["data" => "default"]));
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
//            if ($data_pengajuan -> type =="Website"){
//                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-web"));
//            }else{
//                Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-mobile"));
//            }
            return redirect(route("sp-lba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function revisi(Request $request,$kode){
        $request->validate([
            "pesan" => "required"
        ]);

        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $user_id = auth()->user()->nik;

        $input_aproval["kode_unik"] = $kode;
        $input_aproval["user_id"] = $user_id;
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
//            if ($data_pengajuan -> type == "Website"){
//                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-web"));
//            }else{
//                Toastr::success('Formulir Berhasil Direvisi', 'Success', ["positionClass" => "toast-top-right"]);
//                return redirect(route("sp-lba-mobile"));
//            }
            return redirect(route("sp-lba-migrasi", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    //  Status
    public function index_dalam_perbaikan(Status_PengajuanDataTable $dataTable){
        return $dataTable->render("lead_business_analyst.status_pengajuan.dalam_revisi_user.index");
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
//                "formulir_pengajuan.user_ba" => null
            ])->first();
//        dd($data_pengajuan);

        if (!is_null($data_pengajuan)){
            return view("lead_business_analyst.status_pengajuan.dalam_revisi_user.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function detail_done(Request $request, $kode){

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG",
                "formulir_pengajuan.user_ba" => null,
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi"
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
        if (!is_null($data_pengajuan)){
            return view("lead_business_analyst.halaman_utama.lolos_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    //  SEARCHING
    public function index_search_lab(Request $request){
        if (request()->ajax()){
            if (!empty($request->nama_aplikasi)){

                $data_status = ["Lead Business Analyst", "Business Analyst"];
                $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->whereIn("formulir_pengajuan.keterangan", $data_status)
                    ->where("formulir_pengajuan.nama_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
                    ->orwhere("formulir_pengajuan.deskripsi_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
                    ->get())
                    ->addColumn("type", function ($data){
                        if ($data->type == "Website"){
                            $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                        }else{
                            $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                        }
                        return $span;
                    })
                    ->addColumn("status", function ($data){
                        if ($data->status != "Revisi"){
                            $span = "<span class='badge bg-info'>"."$data->status"."</span>";
                        }else{
                            $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
                        }
                        return $span;
                    })
                    ->addColumn("update", function ($data){
                        $date = date_format($data->updated_at, "D, d F Y");
                        return $date;
                    })
                    ->addColumn("action", function ($data){
                        $action = "<a href='".route("sp-lba-detail-searching", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                        return $action;
                    })
                    ->rawColumns(["type","status", "update", "action"])
                    ->make(true);

                return $data;
            }
        }

        return view("lead_business_analyst.searching.index");
    }

    public function detail_searching_lba($kode){
        $data_ba = User::where("role", "Business Analyst")->get();

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("penetretion_test", "formulir_pengajuan.kode_unik", "=", "penetretion_test.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "penetretion_test.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
//            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName")
            ->where("formulir_pengajuan.kode_unik", $kode)->first();

//        dd($data_pengajuan);
        return view("lead_business_analyst.searching.detail", compact("data_pengajuan", "data_ba"));
    }

    //PRINT AND VIEW
    public function show_formulir($kode){
        $data_pengajuan = Pengajuan_formulir::
        leftjoin("data_pegawai", "data_pegawai.nik","=", "formulir_pengajuan.user_id")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.nama", "unit_kerja.unitName","nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)
            ->first();
//        dd($data_pengajuan);

        return view("PDF.surat_migrasi_1", compact("data_pengajuan"));
    }

    public function download_dokumen($kode){
        try {
            $data = Pengajuan_formulir::where("kode_unik", $kode)->first();
            $zip = new ZipArchive();
            $filename = $data->nama_aplikasi."_".$data->kode_unik.".zip";

            if ($zip->open(public_path($filename),ZipArchive::CREATE) === TRUE){
                $folder = ["brd", "eut", "uat", "bast", "user_manual"];
                foreach ($folder as $items){
                    $files = File::files(public_path("storage/file/$items"));
                    foreach ($files as $value){
                        if (basename($value) == $data->$items){
                            $relativeNameInZipFile = $data->nama_aplikasi."_".$items.".pdf";
                            $zip->addFile($value,$relativeNameInZipFile);
                        }
                    }
                }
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
