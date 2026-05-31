<?php

namespace App\Http\Controllers\All;

use App\Http\Controllers\Controller;
use App\Models\Approval;
use App\Models\Pengajuan_formulir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPUnit\Util\Exception;
use Yajra\DataTables\DataTables;
use ZipArchive;
use Illuminate\Support\Facades\File;

class CekFormulirController extends Controller
{
    public function index($kode){
        try {
            $data_pengajuan= Pengajuan_formulir::
            leftJoin("data_pegawai", "data_pegawai.nik", "=", "formulir_pengajuan.user_id" )
                ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
                ->select("formulir_pengajuan.*", "data_pegawai.nama", "unit_kerja.unitName")
                ->where("formulir_pengajuan.kode_unik", $kode)->first();
            return view("PDF.surat_cek", compact("data_pengajuan"));
        }catch (Exception $exception){
            return $exception;
        }
    }

    public function download(){
        $kode="44357e4a-2ff5-11ec-97ae-b06ebf5034f0";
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
        return response()->download($filename);
    }

    // SEARCHING
    public function index_search(Request $request){

        if (request()->ajax()){
            if (!empty($request->nama_aplikasi)){
                if (auth()->user()->grade >= "10" and auth()->user()->grade < "11" or auth()->user()->grade >= "20" and auth()->user()->grade < "21" and auth()->user()->pegawai->unit_id != 'PBD200'){
                    $data_approval = Approval::select("kode_unik")
                        ->where("user_id", auth()->user()->nik)
                        ->groupBy("kode_unik")
                        ->get("kode_unik");

                    $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                        ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                        ->where(function ($query) use($request, $data_approval) {
                            $query -> where("formulir_pengajuan.nama_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
                                ->whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray());
                        })
                        ->orwhere(function ($query1) use($request, $data_approval){
                            $query1->where("formulir_pengajuan.deskripsi_aplikasi", "ilike", "%".$request->nama_aplikasi."%")
                                ->whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray());
                        })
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
                            $date = "<p>".date_format($data->updated_at, "D, d F Y h:i A")."</p>";
                            return $date;
                        })
                        ->addColumn("action", function ($data){
                            $action = "<a href='".route("detail_searching", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                            return $action;
                        })
                        ->addColumn("pic", function ($data){
                            $a = explode("-", $data->pic_id);
                            $pic = "<span>".end($a)."</span>";
                            return $pic;
                        })
                        ->rawColumns(["type","status", "update", "action", "pic"])
                        ->make(true);

                    return $data;
                }else{
                    $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                        ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
//                        ->where ("formulir_pengajuan.unit_id", auth()->user()->pegawai->unit_id)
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
                            $date = "<p>".date_format($data->updated_at, "D, d F Y h:i A")."</p>";
                            return $date;
                        })
                        ->addColumn("action", function ($data){
                            $action = "<a href='".route("detail_searching", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                            return $action;
                        })
                        ->addColumn("pic", function ($data){
                            $a = explode("-", $data->pic_id);
                            $pic = "<span>".end($a)."</span>";
                            return $pic;
                        })
                        ->rawColumns(["type","status", "update", "action", "pic"])
                        ->make(true);

                    return $data;
                }
            }
        }

        return view("searching.index");
    }

    public function detail_search(Request $request, $kode){
        $data_pengajuan = DB::table("formulir_pengajuan")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where([
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "formulir_pengajuan.kode_unik" => $kode
            ])
            ->first();

        if (!is_null($data_pengajuan)){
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
            return view("bpo.status_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
        }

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
        return view("searching.detail");
    }
}
