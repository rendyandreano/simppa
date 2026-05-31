<?php

namespace App\Http\Controllers\User;

use App\DataTables\User\Lolos_PengajuanDataTable;
use App\DataTables\User\Menunggu_persetujuanDataTable;
use App\DataTables\User\Revisi_PengajuanDataTable;
use App\DataTables\User\Sedang_DikerjakanDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bahasa_Pemrograman;
use App\Models\Database_Management_System;
use App\Models\Pengajuan_formulir;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Yajra\DataTables\DataTables;

class MainPageController extends Controller
{
    public function waiting(Menunggu_persetujuanDataTable $dataTable){
        return $dataTable->render("bpo.halaman_utama.waiting.index");

    }

    public function lolos(Lolos_PengajuanDataTable $dataTable){
        return $dataTable->render("bpo.halaman_utama.lolos_pengajuan.index");
    }

    public function to_do(Sedang_DikerjakanDataTable $sedang_DikerjakanDataTable){
        return $sedang_DikerjakanDataTable->render("bpo.halaman_utama.sedang_dikerjakan.index");
    }

    public function detail_revisi($kode){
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

                return view("bpo.pengajuan_formulir.mobile.edit", compact("data_pengajuan", "data_web", "data_mobile", "data_dbms", "data_pesan"));
            }
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function update_revisi(Request $request, $kode){
        $data_pengajuan = Pengajuan_formulir::where("kode_unik", $kode)->first();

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
            return redirect(route("sp-bpo", ["data" => "default"]));
        }catch (\Exception $exception){
            return redirect()->back();
        }
    }

    public function detail_main_page($kode){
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
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])->first();

        if (!is_null($data_pengajuan)){
            return view("bpo.halaman_utama.waiting.detail", compact("data_pengajuan", "data_approval"));
        }else{
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
