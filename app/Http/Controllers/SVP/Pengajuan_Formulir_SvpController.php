<?php

namespace App\Http\Controllers\SVP;

use App\DataTables\SVP\Pengajuan_MobileDataTable;
use App\DataTables\SVP\Pengajuan_WebsiteDataTable;
use App\DataTables\SVP\Status_PengajuanDataTable;
use App\DataTables\SVP\Dalam_ProsesDataTable;
use App\DataTables\SVP\Lolos_PengajuanDataTable;
use App\DataTables\SVP\Pengajuan_MigrasiDataTable;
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
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use ZipArchive;

class Pengajuan_Formulir_SvpController extends Controller
{

    //  Dashboard
    public function dashboard(){
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")
            ->get("kode_unik");

        if (auth()->user()->nik == "2944769"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select
                (
                    DB::raw("sum(case when status = 'Review SVP Unit Kerja' then 1 end) as waiting"),
                    DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi' then 1 end) as lolos"),
                    DB::raw("count(*) as pengajuan")
                )
//                ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp)
//                ->orwhere(function ($query) use ($vp){
//                    $query->whereIn("formulir_pengajuan.unit_id", $vp);
//                })
                ->first();
        }else{
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select
                (
                    DB::raw("sum(case when status = 'Review SVP Unit Kerja' then 1 end) as waiting"),
                    DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi' then 1 end) as lolos"),
                    DB::raw("count(*) as pengajuan")
                )
                ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp)
                ->orwhere(function ($query) use ($vp){
                    $query->whereIn("formulir_pengajuan.unit_id", $vp);
                })
                ->first();
        }

//        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
//            ->select
//            (
//                DB::raw("sum(case when status = 'Review SVP Unit Kerja' then 1 end) as waiting"),
//                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi' then 1 end) as lolos"),
//                DB::raw("count(*) as pengajuan")
//            )
//            ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp)
//            ->orwhere(function ($query) use ($vp){
//                $query->whereIn("formulir_pengajuan.unit_id", $vp);
//            })
//            ->first();
//        dd($data);
        return $data;
    }

    public function dashboard_revisi(){
        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")
            ->get("kode_unik");

        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select
            (
                DB::raw("sum(case when formulir_pengajuan.status = 'Revisi' then 1 end) as revisi")
            )
            ->whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())

            ->first();

        return $data;

    }

    public function dashboard_sedang_dikerjakan(){
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        if (auth()->user()->nik == "2944769"){
            $data = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($query){
                    $query
                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja")
                        ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp);
                })
                ->orwhere(function ($query1) use ($vp){
                    $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja");
                })->orWhere(function ($query2){
                    $query2->where("formulir_pengajuan.status", "Review SVP TI");
                })->count();
        }else{
            $data = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($data) use ($vp){
                    $data->where(function ($query){
                        $query->where ([
                            "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                            "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp
                        ]);
                    })
                        ->orwhere(function ($query1) use ($vp){
                            $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                ->where([
                                    "formulir_pengajuan.status"=> "Review SVP Unit Kerja"
                                ]);
                        });
                })->count();
        }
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
            ->leftJoin("remedial_test","remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) use ($data_approval){
                $query->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.status", "!=", "Review SVP Unit Kerja");
            })
            ->orWhere(function ($query1)use ($data_approval){
                $query1->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi)")
                    ->where("formulir_pengajuan.status", "!=", "Review SVP Unit Kerja")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.nama", "data_pegawai.unit_id", "remed_status", "ba_status")
            ->get()->count();
        return $data_on_going;
    }

    public function dashboard_data_selesai(){
        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->whereIn("formulir_pengajuan.kode_unik", $data_approval)
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])->count();

        return $data_selesai;
    }

    public function crm(Request $request){
        if ($request->has("data_push")){
            $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
            $vp = [];
            foreach ($data_vp as $items){
                $vp[]=$items->unit_id;
            }

            $data_approval = Approval::select("kode_unik")
                ->where("user_id", auth()->user()->nik)
                ->groupBy("kode_unik")
                ->get("kode_unik");

            $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select([
                    DB::raw("count(*) as jumlah"),
                    DB::raw("EXTRACT(MONTH FROM formulir_pengajuan.created_at) as mont"),
                ])
                ->whereYear("formulir_pengajuan.created_at", "=", $request->data_push)
                ->where("data_pegawai.idKomp", auth()->user()->pegawai->idKomp)
                ->orwhere(function ($query) use ($vp, $request){
                    $query->whereIn("formulir_pengajuan.unit_id", $vp)
                        ->whereYear("formulir_pengajuan.created_at", "=", $request->data_push);
                })
                ->groupBy("mont")
                ->orderBy("mont", "ASC")
                ->get();

            $data_pengajuan_aproval = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select([
                    DB::raw("count(*) as jumlah"),
                    DB::raw("EXTRACT(MONTH FROM formulir_pengajuan.updated_at) as mont"),
                ])
                ->whereYear("formulir_pengajuan.updated_at", "=", $request->data_push)
                ->where([
                    "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                    "data_pegawai.idKomp" => auth()->user()->pegawai->idKomp
                ])
                ->orwhere(function ($query) use ($vp, $request){
                    $query->whereIn("formulir_pengajuan.unit_id", $vp)
                    ->where("formulir_pengajuan.status", "Lolos Pengajuan Migrasi")
                        ->whereYear("formulir_pengajuan.updated_at", "=", $request->data_push);
                })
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

    //  Migrasi
    public function index_migrasi(Request $request, Pengajuan_MigrasiDataTable $pengajuan_MigrasiDataTable, Dalam_ProsesDataTable $dalam_ProsesDataTable, Lolos_PengajuanDataTable $lolos_PengajuanDataTable){

        $tap = $request->data;

        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();


        if (auth()->user()->nik == "2944769"){
            $data_sedang_dikerjakan = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($query){
                    $query
                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja")
                        ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp);
                })
                ->orwhere(function ($query1) use ($vp){
                    $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja");
                })->orWhere(function ($query2){
                    $query2->where("formulir_pengajuan.status", "Review SVP TI");
                })->count();
        }else{
            $data_sedang_dikerjakan = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($data) use ($vp){
                    $data->where(function ($query){
                        $query->where ([
                            "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                            "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp
                        ]);
                    })
                        ->orwhere(function ($query1) use ($vp){
                            $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                ->where([
                                    "formulir_pengajuan.status"=> "Review SVP Unit Kerja"
                                ]);
                        });
                })->count();
        }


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
            ->leftJoin("remedial_test","remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) use ($data_approval){
                $query->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                    ->where("formulir_pengajuan.status", "!=", "Review SVP Unit Kerja");
            })
            ->orWhere(function ($query1)use ($data_approval){
                $query1->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi)")
                    ->where("formulir_pengajuan.status", "!=", "Review SVP Unit Kerja")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.nama", "data_pegawai.unit_id", "remed_status", "ba_status")->get()->count();

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->whereIn("formulir_pengajuan.kode_unik", $data_approval)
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
            return $pengajuan_MigrasiDataTable->render('svp.status_pengajuan.migrasi.index');
        }elseif ($request->data == "on_proses"){
            return $dalam_ProsesDataTable->render('svp.status_pengajuan.migrasi.index');
        }elseif ($request->data == "selesai"){
            return $lolos_PengajuanDataTable->render('svp.status_pengajuan.migrasi.index');
        }
        return view("svp.status_pengajuan.migrasi.index", compact("data_sedang_dikerjakan","data_on_going", "data_selesai", "tap"));
    }

    // TABLE WEBSITE
    public function index_web(Pengajuan_WebsiteDataTable $dataTable){
        return $dataTable->render("svp.status_pengajuan.website.index");
    }

    public function detail_web($kode){
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where (["formulir_pengajuan.type"=> "Website",
                "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp,
                "formulir_pengajuan.kode_unik"=> $kode
            ])
            ->orwhere(function ($query) use ($vp, $kode){
                $query->whereIn("formulir_pengajuan.unit_id", $vp)
                    ->where([
                        "formulir_pengajuan.type"=> "Website",
                        "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                        "formulir_pengajuan.kode_unik"=> $kode
                    ]);
            })
            ->first();
//        dd($data_pengajuan);
        if (!is_null($data_pengajuan)){
            return view('svp.status_pengajuan.website.detail', compact('data_pengajuan'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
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
            $nama_ba = DB::table("data_pegawai")
                ->where("nik", $data_pengajuan->user_ba)
                ->first();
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

    // TABLE MOBILE
    public function index_mobile(Pengajuan_MobileDataTable $dataTable){
        return $dataTable->render("svp.status_pengajuan.mobile.index");
    }

    public function detail_mobile($kode){
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where (["formulir_pengajuan.type"=> "Mobile",
                "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                "data_pegawai.idKomp" => auth()->user()->pegawai->idKomp,
                "formulir_pengajuan.kode_unik"=> $kode
            ])
            ->orwhere(function ($query) use ($vp, $kode){
                $query->whereIn("formulir_pengajuan.unit_id", $vp)
                    ->where([
                        "formulir_pengajuan.type"=> "Mobile",
                        "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                        "formulir_pengajuan.kode_unik"=> $kode
                    ]);
            })
            ->first();
//        dd($data_pengajuan);
        if (!is_null($data_pengajuan)){
            return view('svp.status_pengajuan.mobile.detail', compact('data_pengajuan'));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

    }

    public function aproval_mobile($kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();
        $data_nomer = DB::table("nomer_surat_migrasi")
            ->where("kode_unik", $kode)->first();

        $lba = User::where("role", "Lead Business Analyst")->first();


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
            $nama_ba = DB::table("data_pegawai")
                ->where("nik", $data_pengajuan->user_ba)
                ->first();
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

    // STATUS PENGAJUAN
    public function index_status(Status_PengajuanDataTable $dataTable){

        return $dataTable->render("svp.status_pengajuan.history.index");
    }

    public function detail_status($kode){

        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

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
            ->where ([
                "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp,
                "formulir_pengajuan.kode_unik"=> $kode
            ])
            ->whereIn("formulir_pengajuan.kode_unik", $data_cek->toArray())
            ->orwhere(function ($query) use ($vp, $kode, $data_cek){
                $query->whereIn("formulir_pengajuan.unit_id", $vp)
                    ->where([
                        "formulir_pengajuan.kode_unik"=> $kode
                    ])
                    ->whereIn("formulir_pengajuan.kode_unik", $data_cek->toArray());
            })
            ->first();




//        dd($data_pengajuan);
        if (!is_null($data_pengajuan)){
            return view("bpo.status_pengajuan.detail", compact("data_pengajuan", "data_approval"));
        }else{
            if (auth()->user()->nik == '2944769' and $data_pengajuan->status == "Lolos Pengajuan Migrasi"){

                return view("svp.status_pengajuan.history.detail", compact("data_pengajuan", "data_approval"));
            }else{
                Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }

        }
    }

    public function detail_done(Request $request, $kode){

        $data_cek = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")
            ->get("kode_unik");

        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "nomer_surat_migrasi.type_permintaan" => "MG"
            ])
            ->whereIn("formulir_pengajuan.kode_unik", $data_cek->toArray())
            ->first();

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
            return view("svp.halaman_utama.lolos_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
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
