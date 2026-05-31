<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bahasa_Pemrograman;
use App\Models\Database_Management_System;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Notifications\SendEmailNotifications;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class Edit_Pengajuan_FormulirController extends Controller
{
    public function index($kode){
        $data_pengajuan = Pengajuan_formulir::where([
            "kode_unik" => $kode,
            "status" => "Revisi"
        ])
            ->first();

        $data_pesan = Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "data_pegawai.nama")
            ->where("approval.kode_unik", $kode)
            ->latest()
            ->first();

        $data_web = Bahasa_Pemrograman::where([
            "type" => "Website",
            "status" => "1"
        ])->get();

        $data_dbms = Database_Management_System::where([
            "status" => "1"
        ])->get();

        if (!is_null($data_pengajuan)){
            if ($data_pengajuan->type == "Website"){
                return view("bpo.pengajuan_formulir.website.edit", compact("data_pengajuan", "data_web", "data_dbms", "data_pesan"));
            }else{
                $data_mobile = Bahasa_Pemrograman::where([
                    "type" => "Mobile",
                    "status" => "1"
                ])->get();

                return view("bpo.pengajuan_formulir.Mobile.edit", compact("data_pengajuan", "data_web", "data_mobile", "data_dbms", "data_pesan"));
            }
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function update_mobile(Request $request, $kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

        $atasan = Pegawai::where("unit_id", $data_pengajuan->unit_id)
            ->whereBetween("grade", ["20", "21"])
            ->first();

//        dd($input);
        if ($data_pengajuan->type == "Website"){
            $request -> validate([
                "nama_aplikasi" => "required",
                "deskripsi_aplikasi" => "required",
                "alamat_subdomain" => "required",
//                "versi_mobile" => "required",
//                "keterangan_versi_mobile" => "required",
                "bahasa_pemrograman" => "required",
//                "bahasa_pemrograman_mobile" => "required",
                "dbms" => "required",
                "operating_system" => "required",
                "memory" => "required",
                "storage" => "required",
                "prosessor" => "required",
                "versi_bahasa_pemrograman" => "required",
                "add_on_khusus" => "required",
                "internet" => "required",
                "jam_traffic" => "required",
                "jam_operasional" => "required",
//                "type_development" => "required",
            ]);

            $input["type"] = "Website";
        }else{
            $request -> validate([
                "nama_aplikasi" => "required",
                "deskripsi_aplikasi" => "required",
                "alamat_subdomain" => "required",
                "versi_mobile" => "required",
                "keterangan_versi_mobile" => "required",
                "bahasa_pemrograman" => "required",
                "bahasa_pemrograman_mobile" => "required",
                "dbms" => "required",
                "operating_system" => "required",
                "memory" => "required",
                "storage" => "required",
                "prosessor" => "required",
                "versi_bahasa_pemrograman" => "required",
                "add_on_khusus" => "required",
                "internet" => "required",
                "jam_traffic" => "required",
                "jam_operasional" => "required",
//                "type_development" => "required",
            ]);

            $input["versi_mobile"] = $request["versi_mobile"];
            $input["keterangan_versi_mobile"] = $request["keterangan_versi_mobile"];
            $input["bahasa_pemrograman_mobile"] = $request["bahasa_pemrograman_mobile"];
            $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
            $input["type"] = "Mobile";
        }


        $input["nama_aplikasi"] = $request["nama_aplikasi"];
        $input["deskripsi_aplikasi"] = $request["deskripsi_aplikasi"];
        $input["alamat_subdomain"] = $request["alamat_subdomain"];
        $input["bahasa_pemrograman"] = $request["bahasa_pemrograman"];
        $input["dbms"] = $request["dbms"];
        $input["operating_system"] = $request["operating_system"];
        $input["memory"] = $request["memory"];
        $input["storage"] = $request["storage"];
        $input["prosessor"] = $request["prosessor"];
        $input["versi_bahasa_pemrograman"] = $request["versi_bahasa_pemrograman"];
        $input["add_on_khusus"] = $request["add_on_khusus"];
        $input["internet"] = $request["internet"];
        $input["jam_traffic"] = $request["jam_traffic"];
        $input["jam_operasional"] = $request["jam_operasional"];
        $input["web_server"] = $request["web_server"];
        $input["pertumbuhan_data"] = $request["pertumbuhan_data"];
        $input["versi_database"] = $request["versi_database"];
//        $input["user_id"] = auth()->user()->nik;
//        $input["unit_kerja"] = auth()->user()->unit_kerja;
        $input["pic_id"] = $atasan->nik."-".$atasan->nama;
        $input["status"] = "Review VP Unit Kerja";
        $input["keterangan"] = "Vice President Unit Kerja";
//        $input["type_development"] = $request->type_development;

        $call_log = new Log_AktivitasController();


        try {
            $folder = ["brd", "eut", "uat", "bast", "user_manual"];
            foreach ($folder as $items){
                if (!is_null($request->$items)){
//                    var_dump("ada");
                    $Type = $request->file($items)->extension();
                    $name = Uuid::uuid1()->toString() . '.' . $Type;
                    $input[$items] = $name;
                    Storage::delete('public/file/'.$items.'/'.$data_pengajuan->$items);
                    Storage::putFileAs('public/file/'.$items, $request->file($items), $name);
                }
            }
//            dd($input);
            Pengajuan_formulir::where("kode_unik", $kode)->update($input);
            $call_log->create("Melakukan perbaikan pada formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Diupdate', 'Success', ["positionClass" => "toast-top-right"]);

            //  Send Email
            $vp = Pegawai::where("unit_id", $data_pengajuan->unit_id)->whereBetween("grade", ["20", "21"])->first();
            $send_mail = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select
                (
                    DB::raw("sum(case when formulir_pengajuan.status = 'Review VP Unit Kerja' then 1 end) as waiting")
                )
                ->where("data_pegawai.unit_id", $vp->unit_id)
                ->first();

            $data_email = [
                'greeting' => 'SISTEM MIGRASI APLIKASI',
                'body'=> 'Terdapat '.$send_mail->waiting.' pengajuan formulir yang harus di kerjakan, silakan klik tombol dibawah untuk memulai!',
                'actiontext'=>'klik disini',
                'actionurl' => 'http://migrasi.petrokimia-gresik.com/',
                'lasttext' => 'Terima Kasih'

            ];
            Notification::send($vp, new SendEmailNotifications($data_email));
            //  End Send Email

            return redirect(route("sp-bpo", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }
}















