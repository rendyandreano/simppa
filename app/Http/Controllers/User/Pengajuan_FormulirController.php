<?php

namespace App\Http\Controllers\User;

use App\DataTables\BA\Status_PengajuanDataTable;
use App\DataTables\User\Draft_PengajuanDataTable;
use App\DataTables\User\Sedang_DikerjakanDataTable;
use App\DataTables\User\Status_DoneDataTable;
use App\DataTables\User\Status_FinalBastDataTable;
use App\DataTables\User\Status_OnProsesDataTable;
use App\DataTables\User\Status_RemedialTestDataTable;
use App\DataTables\User\Status_RevisiKhususDataTable;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Log_AktivitasController;
use App\Models\Approval;
use App\Models\Bahasa_Pemrograman;
use App\Models\Bast_Migrasi;
use App\Models\Database_Management_System;
use App\Models\Draf_Formulir;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Notifications\SendEmailNotifications;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use mysql_xdevapi\Exception;
use Ramsey\Uuid\Uuid;
use Yajra\Datatables\Datatables;
use ZipArchive;

class Pengajuan_FormulirController extends Controller
{

    public function dashboard()
    {
        $data = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select(
                //                DB::raw("sum(case when formulir_pengajuan.status != 'Revisi' and formulir_pengajuan.status != 'Lolos Pengajuan Migrasi' then 1 end) as waiting"),
                DB::raw("sum(case when formulir_pengajuan.status = 'Revisi' or bast_migrasi.status = 'Review BPO' then 1 end) as revisi"),
                //                DB::raw("sum(case when formulir_pengajuan.status = 'Lolos Pengajuan Migrasi' and bast_migrasi.status = 'Disetujui' or bast_migrasi.status = 'Review VP Unit Kerja' then 1 end) as lolos"),
                DB::raw("count(*) as pengajuan")
            )
            ->where("formulir_pengajuan.user_id", auth()->user()->nik)
            ->first();
        //        dd($data);
        return $data;
    }

    public function dashboard_sedang_dikerjakan()
    {
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where([
                "bast_migrasi.status" => "Review BPO",
                "bast_migrasi.keterangan" => "BPO",
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])
            ->orWhere(function ($query) {
                $query->where([
                    'formulir_pengajuan.status' => 'Revisi',
                    "formulir_pengajuan.user_id" => auth()->user()->nik,
                ]);
            })->count();
        return $data;
    }

    public function dashboard_dalam_proses()
    {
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
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) {
                $query->where("formulir_pengajuan.user_id", auth()->user()->nik)
                    ->where("formulir_pengajuan.status", "!=", "Revisi")
                    ->whereNotIn("bast_migrasi.status", ["Review BPO", "Disetujui"]);
            })
            ->orWhere(function ($query1) {
                $query1->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi)")
                    ->where("formulir_pengajuan.status", "!=", "Revisi")
                    ->where("formulir_pengajuan.user_id", auth()->user()->nik);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.nama", "data_pegawai.unit_id", "remed_status", "ba_status")->get()
            ->count();
        return $data_on_going;
    }

    public function dashboard_data_selesai()
    {
        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.user_id" => auth()->user()->nik,
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])
            ->whereIn("bast_migrasi.status", ["Disetujui", "Review VP Unit Kerja"])
            ->count();

        return $data_selesai;
    }


    public function dashboard2()
    {
        $data_log = Approval::leftJoin("formulir_pengajuan", "approval.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
            ->select("approval.*", "formulir_pengajuan.nama_aplikasi", "data_pegawai.nama", "formulir_pengajuan.kode_unik as kode_formulir")
            ->where("formulir_pengajuan.user_id", auth()->user()->nik)
            ->latest()
            ->paginate(10);
        //        dd($data_log);
        //        dd($data_log);
        return $data_log;
    }

    // FORMULIR WEBSITE
    public function index_web()
    {
        $data_web = Bahasa_Pemrograman::where([
            "type" => "Website",
            "status" => "1"
        ])->get();

        $data_dbms = Database_Management_System::where([
            "status" => "1"
        ])->get();
        //        dd($data_mobile);
        return view("bpo.pengajuan_formulir.website.index", compact("data_web", "data_dbms"));
    }

    public function create_web(Request $request)
    {
        dd($request->all());
        $request->validate([
            "nama_aplikasi" => "required",
            "deskripsi_aplikasi" => "required",
            "alamat_subdomain" => "required",
            "bahasa_pemrograman" => "required",
            //            "bahasa_pemrograman_lainnya" => "required",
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
            "type_development" => "required",
            "brd" => 'required|file|mimes:pdf|max:4000',
            "uat" => 'required|file|mimes:pdf|max:4000',
            "eut" => 'required|file|mimes:pdf|max:4000',
            "user_manual" => 'required|file|mimes:pdf|max:4000',
            "bast" => 'required|file|mimes:pdf|max:4000',
            //            "web_server" => "required",
            //            "pertumbuhan_data" => "required",
            //            "versi_database" => "required",
        ]);

        $atasan = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)
            ->whereBetween("grade", ["20", "21"])
            ->first();

        try {

            //  TYPE
            $Type_brd = $request->file('brd')->extension();
            $Type_uat = $request->file('uat')->extension();
            $Type_eut = $request->file('eut')->extension();
            $Type_user_manual = $request->file('user_manual')->extension();
            $Type_bast = $request->file('bast')->extension();

            //  Name
            $name_brd = Uuid::uuid1()->toString() . '.' . $Type_brd;
            $name_uat = Uuid::uuid1()->toString() . '.' . $Type_uat;
            $name_eut = Uuid::uuid1()->toString() . '.' . $Type_eut;
            $name_user_manual = Uuid::uuid1()->toString() . '.' . $Type_user_manual;
            $name_bast = Uuid::uuid1()->toString() . '.' . $Type_bast;


            //        Storage::putFileAs('public/file/brd', $request->file('data'), $name_brd);

            $input["kode_unik"] = Uuid::uuid1()->toString();
            $input["nama_aplikasi"] = $request["nama_aplikasi"];
            $input["deskripsi_aplikasi"] = $request["deskripsi_aplikasi"];
            $input["alamat_subdomain"] = $request["alamat_subdomain"];
            $input["bahasa_pemrograman"] = $request["bahasa_pemrograman"];
            $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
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
            $input["user_id"] = auth()->user()->nik;
            $input["unit_id"] = auth()->user()->pegawai->unit_id;
            $input["idKomp"] = auth()->user()->pegawai->idKomp;
            $input["pic_id"] = $atasan->nik . "-" . $atasan->nama;

            //        $input["unit_kerja"] = $user_unit_kerja;
            $input["brd"] = $name_brd;
            $input["uat"] = $name_uat;
            $input["eut"] = $name_eut;
            $input["user_manual"] = $name_user_manual;
            $input["bast"] = $name_bast;
            $input["status"] = "Review VP Unit Kerja";
            $input["type"] = "Website";
            $input["type_development"] = $request->type_development;
            $input["keterangan"] = "Vice President Unit Kerja";

            $call_log = new Log_AktivitasController();


            //        dd($input);
            $data = Pengajuan_formulir::create($input);

            $call_log->create("Melakukan pengajuan formulir dengan kode: $data->kode_unik");
            Storage::putFileAs('public/file/brd', $request->file('brd'), $name_brd);
            Storage::putFileAs('public/file/uat', $request->file('uat'), $name_uat);
            Storage::putFileAs('public/file/eut', $request->file('eut'), $name_eut);
            Storage::putFileAs('public/file/user_manual', $request->file('user_manual'), $name_user_manual);
            Storage::putFileAs('public/file/bast', $request->file('bast'), $name_bast);
            Toastr::success('Formulir Berhasil Diajukan', 'Success', ["positionClass" => "toast-top-right"]);


            //  Send Email
            $vp = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)->whereBetween("grade", ["20", "21"])->first();
            $send_mail = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select(
                    DB::raw("sum(case when formulir_pengajuan.status = 'Review VP Unit Kerja' then 1 end) as waiting")
                )
                ->where("data_pegawai.unit_id", $vp->unit_id)
                ->first();

            $data_email = [
                'greeting' => 'SISTEM MIGRASI APLIKASI',
                'body' => 'Terdapat ' . $send_mail->waiting . ' pengajuan formulir yang harus di kerjakan, silakan klik tombol dibawah untuk memulai!',
                'actiontext' => 'klik disini',
                'actionurl' => 'http://migrasi.petrokimia-gresik.com/',
                'lasttext' => 'Terima Kasih'

            ];
            Notification::send($vp, new SendEmailNotifications($data_email));
            //  End Send Email


            return redirect(route("home"));
        } catch (\Exception $exception) {
            //            dd($exception);
            Toastr::error('Formulir Gagal Diajukan', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back()->withInput();
        }
    }

    // FORMULIR MOBILE
    public function index_mobile()
    {
        $data_web = Bahasa_Pemrograman::where([
            "type" => "Website",
            "status" => "1"
        ])->get();

        $data_mobile = Bahasa_Pemrograman::where([
            "type" => "Mobile",
            "status" => "1"
        ])->get();

        $data_dbms = Database_Management_System::where([
            "status" => "1"
        ])->get();

        return view("bpo.pengajuan_formulir.mobile.index", compact("data_web", "data_mobile", "data_dbms"));
    }

    public function create_mobile(Request $request)
    {
        $request->validate([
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
            "type_development" => "required",
            "brd" => 'required|file|mimes:pdf|max:4000',
            "uat" => 'required|file|mimes:pdf|max:4000',
            "eut" => 'required|file|mimes:pdf|max:4000',
            "user_manual" => 'required|file|mimes:pdf|max:4000',
            "bast" => 'required|file|mimes:pdf|max:4000',
            //            "web_server" => "required",
            //            "pertumbuhan_data" => "required",
            //            "versi_database" => "required",
            //            "bahasa_pemrograman_lainnya" => "required",
        ]);

        $atasan = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)
            ->whereBetween("grade", ["20", "21"])
            ->first();


        try {
            //  TYPE
            $Type_brd = $request->file('brd')->extension();
            $Type_uat = $request->file('uat')->extension();
            $Type_eut = $request->file('eut')->extension();
            $Type_user_manual = $request->file('user_manual')->extension();
            $Type_bast = $request->file('bast')->extension();

            //  Name
            $name_brd = Uuid::uuid1()->toString() . '.' . $Type_brd;
            $name_uat = Uuid::uuid1()->toString() . '.' . $Type_uat;
            $name_eut = Uuid::uuid1()->toString() . '.' . $Type_eut;
            $name_user_manual = Uuid::uuid1()->toString() . '.' . $Type_user_manual;
            $name_bast = Uuid::uuid1()->toString() . '.' . $Type_bast;

            $input["nama_aplikasi"] = $request["nama_aplikasi"];
            $input["kode_unik"] = Uuid::uuid1()->toString();
            $input["deskripsi_aplikasi"] = $request["deskripsi_aplikasi"];
            $input["alamat_subdomain"] = $request["alamat_subdomain"];
            $input["versi_mobile"] = $request["versi_mobile"];
            $input["keterangan_versi_mobile"] = $request["keterangan_versi_mobile"];
            $input["bahasa_pemrograman"] = $request["bahasa_pemrograman"];
            $input["bahasa_pemrograman_mobile"] = $request["bahasa_pemrograman_mobile"];
            $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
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
            $input["user_id"] = auth()->user()->nik;
            $input["unit_id"] = auth()->user()->pegawai->unit_id;
            $input["idKomp"] = auth()->user()->pegawai->idKomp;
            $input["pic_id"] = $atasan->nik . "-" . $atasan->nama;
            $input["type_development"] = $request->type_development;
            //        $input["unit_kerja"] = auth()->user()->unit_kerja;
            $input["brd"] = $name_brd;
            $input["uat"] = $name_uat;
            $input["eut"] = $name_eut;
            $input["user_manual"] = $name_user_manual;
            $input["bast"] = $name_bast;
            $input["status"] = "Review VP Unit Kerja";
            $input["type"] = "Mobile";
            $input["keterangan"] = "Vice President Unit Kerja";

            $call_log = new Log_AktivitasController();
            //        dd($input);

            $data = Pengajuan_formulir::create($input);
            $call_log->create("Melakukan pengajuan formulir dengan kode: $data->kode_unik");
            Storage::putFileAs('public/file/brd', $request->file('brd'), $name_brd);
            Storage::putFileAs('public/file/uat', $request->file('uat'), $name_uat);
            Storage::putFileAs('public/file/eut', $request->file('eut'), $name_eut);
            Storage::putFileAs('public/file/user_manual', $request->file('user_manual'), $name_user_manual);
            Storage::putFileAs('public/file/bast', $request->file('bast'), $name_bast);
            Toastr::success('Formulir Berhasil Diajukan', 'Success', ["positionClass" => "toast-top-right"]);


            //  Send Email
            $vp = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)->whereBetween("grade", ["20", "21"])->first();
            $send_mail = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select(
                    DB::raw("sum(case when formulir_pengajuan.status = 'Review VP Unit Kerja' then 1 end) as waiting")
                )
                ->where("data_pegawai.unit_id", $vp->unit_id)
                ->first();

            $data_email = [
                'greeting' => 'SISTEM MIGRASI APLIKASI',
                'body' => 'Terdapat ' . $send_mail->waiting . ' pengajuan formulir yang harus di kerjakan, silakan klik tombol dibawah untuk memulai!',
                'actiontext' => 'klik disini',
                'actionurl' => 'http://migrasi.petrokimia-gresik.com/',
                'lasttext' => 'Terima Kasih'

            ];
            Notification::send($vp, new SendEmailNotifications($data_email));
            //  End Send Email


            return redirect(route("home"));
        } catch (\Exception $exception) {
            Toastr::error('Formulir Gagal Diajukan', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back()->withInput();
        }
    }

    // FORMULIR DRAFTER
    public function index_draft(Draft_PengajuanDataTable $dataTable)
    {
        return $dataTable->render("bpo.draft_formulir.index");
    }

    public function create_drafter_web(Request $request)
    {
        $folder = ["brd", "uat", "eut", "user_manual",  "bast"];
        $request->validate([
            "nama_aplikasi" => "required",
            "deskripsi_aplikasi" => "required",
            "alamat_subdomain" => "required",
            "bahasa_pemrograman" => "required",
            //            "bahasa_pemrograman_lainnya" => "required",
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
            "type_development" => "required",
            //            "brd" => 'required|file|mimes:pdf|max:4000',
            //            "uat" => 'required|file|mimes:pdf|max:4000',
            //            "eut" => 'required|file|mimes:pdf|max:4000',
            //            "user_manual" => 'required|file|mimes:pdf|max:4000',
            //            "past" => 'required|file|mimes:pdf|max:4000',
            //            "web_server" => "required",
            //            "pertumbuhan_data" => "required",
            //            "versi_database" => "required",
        ]);



        try {

            //            //  TYPE
            //            $Type_brd = $request->file('brd')->extension();
            //            $Type_uit= $request->file('uat')->extension();
            //            $Type_eut = $request->file('eut')->extension();
            //            $Type_user_manual = $request->file('user_manual')->extension();
            //            $Type_past = $request->file('past')->extension();
            //
            //            //  Name
            //            $name_brd = Str::random(8) . '.' . $Type_brd;
            //            $name_uit = Str::random(8) . '.' . $Type_uit;
            //            $name_eut = Str::random(8) . '.' . $Type_eut;
            //            $name_user_manual = Str::random(8) . '.' . $Type_user_manual;
            //            $name_past = Str::random(8) . '.' . $Type_past;


            //        Storage::putFileAs('public/file/brd', $request->file('data'), $name_brd);

            $input["kode_unik"] = Uuid::uuid1()->toString();
            $input["nama_aplikasi"] = $request["nama_aplikasi"];
            $input["deskripsi_aplikasi"] = $request["deskripsi_aplikasi"];
            $input["alamat_subdomain"] = $request["alamat_subdomain"];
            $input["bahasa_pemrograman"] = $request["bahasa_pemrograman"];
            $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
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
            $input["user_id"] = auth()->user()->nik;
            //        $input["unit_kerja"] = $user_unit_kerja;
            //            $input["brd"] = $name_brd;
            //            $input["uat"] = $name_uit;
            //            $input["eut"] = $name_eut;
            //            $input["user_manual"] = $name_user_manual;
            //            $input["past"] = $name_past;
            $input["status"] = "Draft";
            $input["type"] = "Website";
            $input["type_development"] = $request->type_development;
            $input["keterangan"] = "Draft";

            $call_log = new Log_AktivitasController();


            //        dd($input);

            foreach ($folder as $items) {
                if (!is_null($request->$items)) {
                    $Type = $request->file($items)->extension();
                    $name = Uuid::uuid1()->toString() . '.' . $Type;
                    $input[$items] = $name;
                    Storage::putFileAs('public/file/' . $items, $request->file($items), $name);
                }
            }

            $data = Draf_Formulir::create($input);

            $call_log->create("Melakukan Draft formulir dengan kode: $data->kode_unik");
            //            Storage::putFileAs('public/file/brd', $request->file('brd'), $name_brd);
            //            Storage::putFileAs('public/file/uat', $request->file('uat'), $name_uit);
            //            Storage::putFileAs('public/file/eut', $request->file('eut'), $name_eut);
            //            Storage::putFileAs('public/file/user_manual', $request->file('user_manual'), $name_user_manual);
            //            Storage::putFileAs('public/file/past', $request->file('past'), $name_past);
            Toastr::success('Formulir Berhasil Disimpan', 'Success', ["positionClass" => "toast-top-right"]);
            Toastr::info('Jangan Lupa Untuk Mengirimkan Formulir', 'Information', ["positionClass" => "toast-top-right"]);
            return redirect(route("home"));
        } catch (\Exception $exception) {
            return $exception;
            Toastr::error('Formulir Gagal Diajukan', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back()->withInput();
        }
    }

    public function create_drafter_mobile(Request $request)
    {
        $folder = ["brd", "uat", "eut", "user_manual",  "bast"];
        $request->validate([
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
            "type_development" => "required",
            //            "brd" => 'required|file|mimes:pdf|max:4000',
            //            "uat" => 'required|file|mimes:pdf|max:4000',
            //            "eut" => 'required|file|mimes:pdf|max:4000',
            //            "user_manual" => 'required|file|mimes:pdf|max:4000',
            //            "past" => 'required|file|mimes:pdf|max:4000',
            //            "web_server" => "required",
            //            "pertumbuhan_data" => "required",
            //            "versi_database" => "required",
            //            "bahasa_pemrograman_lainnya" => "required",
        ]);

        try {
            //            //  TYPE
            //            $Type_brd = $request->file('brd')->extension();
            //            $Type_uit= $request->file('uat')->extension();
            //            $Type_eut = $request->file('eut')->extension();
            //            $Type_user_manual = $request->file('user_manual')->extension();
            //            $Type_past = $request->file('past')->extension();
            //
            //            //  Name
            //            $name_brd = Str::random(8) . '.' . $Type_brd;
            //            $name_uit = Str::random(8) . '.' . $Type_uit;
            //            $name_eut = Str::random(8) . '.' . $Type_eut;
            //            $name_user_manual = Str::random(8) . '.' . $Type_user_manual;
            //            $name_past = Str::random(8) . '.' . $Type_past;

            $input["nama_aplikasi"] = $request["nama_aplikasi"];
            $input["kode_unik"] = Uuid::uuid1()->toString();
            $input["deskripsi_aplikasi"] = $request["deskripsi_aplikasi"];
            $input["alamat_subdomain"] = $request["alamat_subdomain"];
            $input["versi_mobile"] = $request["versi_mobile"];
            $input["keterangan_versi_mobile"] = $request["keterangan_versi_mobile"];
            $input["bahasa_pemrograman"] = $request["bahasa_pemrograman"];
            $input["bahasa_pemrograman_mobile"] = $request["bahasa_pemrograman_mobile"];
            $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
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
            $input["user_id"] = auth()->user()->nik;
            $input["type_development"] = $request->type_development;
            //        $input["unit_kerja"] = auth()->user()->unit_kerja;
            //            $input["brd"] = $name_brd;
            //            $input["uat"] = $name_uit;
            //            $input["eut"] = $name_eut;
            //            $input["user_manual"] = $name_user_manual;
            //            $input["past"] = $name_past;
            $input["status"] = "Draft";
            $input["type"] = "Mobile";
            $input["keterangan"] = "Draft";

            $call_log = new Log_AktivitasController();
            //        dd($input);
            foreach ($folder as $items) {
                if (!is_null($request->$items)) {
                    $Type = $request->file($items)->extension();
                    $name = Uuid::uuid1()->toString() . '.' . $Type;
                    $input[$items] = $name;
                    Storage::putFileAs('public/file/' . $items, $request->file($items), $name);
                }
            }

            $data = Draf_Formulir::create($input);
            $call_log->create("Melakukan Draft formulir dengan kode: $data->kode_unik");
            //            Storage::putFileAs('public/file/brd', $request->file('brd'), $name_brd);
            //            Storage::putFileAs('public/file/uat', $request->file('uat'), $name_uit);
            //            Storage::putFileAs('public/file/eut', $request->file('eut'), $name_eut);
            //            Storage::putFileAs('public/file/user_manual', $request->file('user_manual'), $name_user_manual);
            //            Storage::putFileAs('public/file/past', $request->file('past'), $name_past);
            Toastr::success('Formulir Berhasil Disimpan', 'Success', ["positionClass" => "toast-top-right"]);
            Toastr::info('Jangan Lupa Untuk Mengirimkan Formulir', 'Information', ["positionClass" => "toast-top-right"]);
            return redirect(route("home"));
        } catch (\Exception $exception) {
            Toastr::error('Formulir Gagal Diajukan', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back()->withInput();
        }
    }

    public function detail_draft($kode)
    {
        $data_draft = Draf_Formulir::where("kode_unik", $kode)
            ->first();
        if (!is_null($data_draft)) {
            $data_web = Bahasa_Pemrograman::where([
                "type" => "Website",
                "status" => "1"
            ])->get();

            $data_dbms = Database_Management_System::where([
                "status" => "1"
            ])->get();

            //        dd($data_draft);

            if ($data_draft->type == "Website") {
                return view("bpo.draft_formulir.detail", compact("data_draft", "data_web", "data_dbms"));
            } else {
                $data_mobile = Bahasa_Pemrograman::where([
                    "type" => "Mobile",
                    "status" => "1"
                ])->get();

                return view("bpo.draft_formulir.detail", compact("data_draft", "data_web", "data_mobile", "data_dbms"));
            }
        } else {
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function send_draft(Request $request, $kode)
    {
        DB::transaction(function () use ($request, $kode) {
            $data_draft = Draf_Formulir::where("kode_unik", $kode)->first();
            $folder = ["brd", "uat", "eut", "user_manual",  "bast"];
            //        dd($input);
            if ($data_draft->type == "Website") {
                $request->validate([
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


                foreach ($folder as $item) {
                    if (is_null($data_draft->$item)) {
                        $request->validate([
                            $item => 'required|file|mimes:pdf|max:4000'
                        ]);
                    }
                }

                $input["type"] = "Website";
            } else {
                $request->validate([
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

                foreach ($folder as $item) {
                    if (is_null($data_draft->$item)) {
                        $request->validate([
                            $item => 'required|file|mimes:pdf|max:4000'
                        ]);
                    }
                }

                $input["versi_mobile"] = $request["versi_mobile"];
                $input["keterangan_versi_mobile"] = $request["keterangan_versi_mobile"];
                $input["bahasa_pemrograman_mobile"] = $request["bahasa_pemrograman_mobile"];
                $input["bahasa_pemrograman_lainnya"] = $request["bahasa_pemrograman_lainnya"];
                $input["type"] = "Mobile";
            }

            $atasan = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)
                ->whereBetween("grade", ["20", "21"])
                ->first();

            $input["kode_unik"] = $data_draft->kode_unik;
            $input["user_id"] = $data_draft->user_id;
            $input["type_development"] = $data_draft->type_development;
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
            $input["unit_id"] = auth()->user()->pegawai->unit_id;
            $input["idKomp"] = auth()->user()->pegawai->idKomp;
            $input["pic_id"] = $atasan->nik . "-" . $atasan->nama;
            $input["status"] = "Review VP Unit Kerja";
            $input["keterangan"] = "Vice President Unit Kerja";
            //        $input["type_development"] = $request->type_development;


            try {
                foreach ($folder as $items) {
                    if (is_null($data_draft->$items)) {
                        $Type = $request->file($items)->extension();
                        $name = Uuid::uuid1()->toString() . '.' . $Type;
                        $input[$items] = $name;
                        Storage::delete('public/file/' . $items . '/' . $data_draft->$items);
                        Storage::putFileAs('public/file/' . $items, $request->file($items), $name);
                    } else {
                        if (is_null($request->$items)) {
                            $input[$items] = $data_draft->$items;
                        } else {
                            $Type = $request->file($items)->extension();
                            $name = Uuid::uuid1()->toString() . '.' . $Type;
                            $input[$items] = $name;
                            Storage::delete('public/file/' . $items . '/' . $data_draft->$items);
                            Storage::putFileAs('public/file/' . $items, $request->file($items), $name);
                        }
                    }
                    //                if (!is_null($request->$items)){
                    ////                    var_dump("ada");
                    //                    $Type = $request->file($items)->extension();
                    //                    $name = Str::random(8) . '.' . $Type;
                    //                    $input[$items] = $name;
                    //
                    //                }
                }
                Pengajuan_formulir::create($input);
                //  Send Email
                $vp = Pegawai::where("unit_id", auth()->user()->pegawai->unit_id)->whereBetween("grade", ["20", "21"])->first();
                $send_mail = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select(
                        DB::raw("sum(case when formulir_pengajuan.status = 'Review VP Unit Kerja' then 1 end) as waiting")
                    )
                    ->where("data_pegawai.unit_id", $vp->unit_id)
                    ->first();

                $data_email = [
                    'greeting' => 'SISTEM MIGRASI APLIKASI',
                    'body' => 'Terdapat ' . $send_mail->waiting . ' pengajuan formulir yang harus di kerjakan, silakan klik tombol dibawah untuk memulai!',
                    'actiontext' => 'klik disini',
                    'actionurl' => 'http://migrasi.petrokimia-gresik.com/',
                    'lasttext' => 'Terima Kasih'

                ];
                Notification::send($vp, new SendEmailNotifications($data_email));
                //  End Send Email

            } catch (\Exception $exception) {
                //            return $exception;
                return redirect()->back();
            }
        });

        $call_log = new Log_AktivitasController();
        Draf_Formulir::where("kode_unik", $kode)->delete();
        $call_log->create("Melakukan perbaikan pada drafter formulir dengan kode : $kode");
        Toastr::success('Formulir Berhasil Diajukan', 'Success', ["positionClass" => "toast-top-right"]);
        Toastr::info('Formulir Draft Berhasil di Hapus', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect(route("sp-bpo", ["data" => "default"]));
    }

    public function update_draft(Request $request, $kode)
    {
        $data_draft = Draf_Formulir::where("kode_unik", $kode)->first();
        $folder = ["brd", "uat", "eut", "user_manual",  "bast"];
        //        dd($input);
        if ($data_draft->type == "Website") {
            $request->validate([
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


            foreach ($folder as $item) {
                if (is_null($data_draft->$item)) {
                    $request->validate([
                        $item => 'file|mimes:pdf|max:4000'
                    ]);
                }
            }

            $input["type"] = "Website";
        } else {
            $request->validate([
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

            foreach ($folder as $item) {
                if (is_null($data_draft->$item)) {
                    $request->validate([
                        $item => 'file|mimes:pdf|max:4000'
                    ]);
                }
            }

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
        $input["status"] = "Draft";
        $input["keterangan"] = "Draft";
        //        $input["type_development"] = $request->type_development;

        $call_log = new Log_AktivitasController();


        try {
            foreach ($folder as $items) {
                if (!is_null($request->$items)) {
                    //                    var_dump("ada");
                    $Type = $request->file($items)->extension();
                    $name = Uuid::uuid1()->toString() . '.' . $Type;
                    $input[$items] = $name;
                    Storage::delete('public/file/' . $items . '/' . $data_draft->$items);
                    Storage::putFileAs('public/file/' . $items, $request->file($items), $name);
                }
            }
            //            dd($input);
            Draf_Formulir::where("kode_unik", $kode)->update($input);
            $call_log->create("Melakukan perbaikan pada drafter formulir dengan kode : $kode");
            Toastr::success('Formulir Berhasil Diupdate', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect(route("dr-bpo"));
        } catch (\Exception $exception) {
            return redirect()->back()->withInput();
        }
    }

    // STATUS PENGAJUAN
    public function index_status(Request $request, Sedang_DikerjakanDataTable $sedang_DikerjakanDataTable, Status_OnProsesDataTable $dataTable, Status_DoneDataTable $doneDataTable, Draft_PengajuanDataTable $draft_PengajuanDataTable, Status_RevisiKhususDataTable $khususDataTable, Status_FinalBastDataTable $bastDataTable)
    {

        $tap = $request->data;

        $data_sedang_dikerjakan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where([
                "bast_migrasi.status" => "Review BPO",
                "bast_migrasi.keterangan" => "BPO",
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])
            ->orWhere(function ($query) {
                $query->where([
                    'formulir_pengajuan.status' => 'Revisi',
                    "formulir_pengajuan.user_id" => auth()->user()->nik,
                ]);
            })
            ->count();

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
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($query) {
                $query->where("formulir_pengajuan.user_id", auth()->user()->nik)
                    ->where("formulir_pengajuan.status", "!=", "Revisi")
                    ->whereNotIn("bast_migrasi.status", ["Review BPO", "Disetujui"]);
            })
            ->orWhere(function ($query1) {
                $query1->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi)")
                    ->where("formulir_pengajuan.status", "!=", "Revisi")
                    ->where("formulir_pengajuan.user_id", auth()->user()->nik);
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.nama", "data_pegawai.unit_id", "remed_status", "ba_status")->get()
            ->count();

        //        dd($data_on_going);

        $data_draf = DB::table("draf_formulir")
            ->where("user_id", auth()->user()->nik)
            ->count();

        $data_selesai = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where([
                "formulir_pengajuan.user_id" => auth()->user()->nik,
                "formulir_pengajuan.status" => "Lolos Pengajuan Migrasi",
                "bast_migrasi.status" => "Disetujui"
            ])
            ->whereIn("bast_migrasi.status", ["Disetujui", "Review VP Unit Kerja"])
            ->count();

        if ($data_sedang_dikerjakan == 0) {
            $data_sedang_dikerjakan = null;
        }

        if ($data_on_going == 0) {
            $data_on_going = null;
        }
        if ($data_draf == 0) {
            $data_draf = null;
        }

        if ($data_selesai == 0) {
            $data_selesai = null;
        }

        if ($request->data == 'sedang_dikerjakan') {
            return $sedang_DikerjakanDataTable->render("bpo.status_pengajuan.index");
        } elseif ($request->data == 'on_proses') {
            return $dataTable->render("bpo.status_pengajuan.index");
        } elseif ($request->data == 'draf') {
            return $draft_PengajuanDataTable->render("bpo.status_pengajuan.index");
        } elseif ($request->data == 'selesai') {
            return $doneDataTable->render("bpo.status_pengajuan.index");
        }
        return view("bpo.status_pengajuan.index", compact("data_on_going", "data_draf", "data_sedang_dikerjakan", "data_selesai", "tap"));
    }

    public function detail_status($kode)
    {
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


        if (!is_null($data_pengajuan)) {
            return view("bpo.status_pengajuan.detail", compact("data_pengajuan", "data_approval"));
        } else {
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function detail_status_done(Request $request, $kode)
    {
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "nomer_surat_migrasi.type_permintaan" => "MG",
                "formulir_pengajuan.user_id" => auth()->user()->nik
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

        if ($request->ajax()) {
            $data = DataTables::of(Approval::leftJoin("data_pegawai", "data_pegawai.nik", "=", "approval.user_id")
                ->select("approval.*", "data_pegawai.nama")
                ->where("approval.kode_unik", $kode)->latest())
                ->addColumn("status", function ($data) {
                    if ($data->status == "1") {
                        $span = "<span class='badge bg-info'>" . "Disetujui" . "</span>";
                    } elseif ($data->status == "2") {
                        $span = "<span class='badge bg-secondary'>" . "Disposisi" . "</span>";
                    } elseif ($data->status == "0") {
                        $span = "<span class='badge bg-warning'>" . "Ditolak" . "</span>";
                    } elseif ($data->status == "3") {
                        $span = "<span class='badge bg-danger'>" . "Remedial Test" . "</span>";
                    } elseif ($data->status == "4") {
                        $span = "<span class='badge bg-dark'>" . "Revisi Khusus" . "</span>";
                    }
                    return $span;
                })
                ->addColumn("update", function ($data) {
                    $date = "<p>" . date_format($data->updated_at, "D, d F Y h:i A") . "</p>";
                    return $date;
                })
                ->rawColumns(["status", "update"])
                ->make(true);
            return $data;
        }
        //        dd($data_pengajuan);
        return view("bpo.status_pengajuan.final_detail", compact("data_pengajuan", "data_bast"));
    }

    //  BAST
    public function detail_bast($kode)
    {
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "formulir_pengajuan.kode_unik")
            ->leftjoin("hasil_pengujian", "formulir_pengajuan.kode_unik", "=", "hasil_pengujian.kode_unik")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "bast_migrasi.note", "bast_migrasi.date_migrasi", "bast_migrasi.date_serah_terima", "bast_migrasi.deskripsi_pekerjaan", "bast_migrasi.coment", "hasil_pengujian.name_file", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])->first();

        //        dd($data_pengajuan);
        $nomer_bast = DB::table("nomer_surat_migrasi")
            ->where([
                "kode_unik" => $kode,
                "type_permintaan" => "BA"
            ])
            ->first();
        if (!is_null($data_pengajuan)) {
            return view("bpo.status_pengajuan.detail_bast", compact('data_pengajuan', 'nomer_bast'));
        } else {
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function aproval($kode)
    {
        $input_bast["a_bpo"] = "1-" . auth()->user()->nik;
        $input_bast["status"] = "Review VP Unit Kerja";
        $input_bast["keterangan"] = "Vice President Unit Kerja";

        $call_log = new Log_AktivitasController();

        try {
            Bast_Migrasi::where("kode_unik", $kode)->update($input_bast);
            Toastr::success('Formulir Berhasil Disetujui', 'Success', ["positionClass" => "toast-top-right"]);
            $call_log->create("Melakukan Aproval pada BAST dengan kode : $kode");
            return redirect(route("sp-bpo", ["data" => "default"]));
        } catch (\Exception $exception) {
            return redirect()->back();
        }
    }

    public function index_remedial_test(Request $request)
    {
        if ($request->ajax()) {
            $data = DataTables::of(Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where("user_id", auth()->user()->nik)
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->get())
                ->addColumn("user", function ($data) {
                    $date = $data->nama . " / " . $data->user_id;
                    return $date;
                })
                ->addColumn("type", function ($data) {
                    if ($data->type == "Website") {
                        $span = "<span class='badge badge-soft-success'>" . "Website" . "</span>";
                    } else {
                        $span = "<span class='badge badge-soft-danger'>" . "Mobile" . "</span>";
                    }
                    return $span;
                })
                ->addColumn("status", function ($data) {
                    if ($data->status == "Dokumentasi Lengkap") {
                        if ($data->type_development == "0") {
                            $span = "<span class='badge bg-danger'>Remedial Code Screening Test</span>";
                        } elseif ($data->type_development == "1") {
                            $span = "<span class='badge bg-danger'>Remedial Functional Test</span>";
                        }
                    } elseif ($data->status == "Lolos Penetration Test") {
                        $span = "<span class='badge bg-danger'>Remedial Load Test Development</span>";
                    } elseif ($data->status == "Lolos Load Testing Development") {
                        $span = "<span class='badge bg-danger'>Remedial Load Test Production</span>";
                    } elseif ($data->status == "Review IT Insfrastructure") {
                        $span = "<span class='badge bg-danger'>Remedial Penetration Test</span>";
                    }
                    return $span;
                })
                ->addColumn("pic", function ($data) {
                    $a = explode("-", $data->pic_id);
                    $pic = "<span>" . end($a) . "</span>";
                    return $pic;
                })->addColumn("update", function ($data) {
                    $date = date_format($data->updated_at, "D, d F Y");
                    return $date;
                })
                ->addColumn("action", function ($data) {
                    $action = "<a href='" . route("sp-bpo-detail-remedial_test", $data->kode_unik) . "' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    return $action;
                })
                ->rawColumns(["type", "status", "update", "action", "pic"])
                ->make(true);

            return $data;
        }
        return view("bpo.remedial_test.index");
    }

    public function detail_remedial_test($kode)
    {
        $data_pengajuan = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama", "unit_kerja.unitName", "remedial_test.keterangan as ket_remedial", "remedial_test.file_remedial", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where([
                "formulir_pengajuan.kode_unik" => $kode,
                "remedial_test.status" => 0,
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])
            ->first();

        if (!is_null($data_pengajuan)) {
            return view("bpo.remedial_test.detail", compact("data_pengajuan"));
        } else {
            Toastr::error('Formulir Tidak Mendapat Izin', 'Failed', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    //PRINT AND VIEW
    public function show_formulir($kode)
    {
        $data_pengajuan = Pengajuan_formulir::leftjoin("data_pegawai", "data_pegawai.nik", "=", "formulir_pengajuan.user_id")
            ->leftJoin("unit_kerja", "formulir_pengajuan.unit_id", "=", "unit_kerja.unitId")
            ->leftjoin("nomer_surat_migrasi", "formulir_pengajuan.kode_unik", "=", "nomer_surat_migrasi.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.nama", "unit_kerja.unitName", "nomer_surat_migrasi.nomer_surat", "nomer_surat_migrasi.type_surat", "nomer_surat_migrasi.kode_unit", "nomer_surat_migrasi.type_permintaan", "nomer_surat_migrasi.created_at as tahun_nomer")
            ->where("formulir_pengajuan.kode_unik", $kode)
            ->first();
        //        dd($data_pengajuan);

        return view("PDF.surat_migrasi_1", compact("data_pengajuan"));
    }

    public function download_dokumen($kode)
    {
        try {
            $data = Pengajuan_formulir::where("kode_unik", $kode)->first();
            $zip = new ZipArchive();
            $filename = $data->nama_aplikasi . "_" . $data->kode_unik . ".zip";


            if ($zip->open(public_path($filename), ZipArchive::CREATE) === TRUE) {
                $folder = ["brd", "eut", "uat", "bast", "user_manual"];
                foreach ($folder as $items) {
                    $files = File::files(public_path("storage/file/$items"));
                    foreach ($files as $value) {
                        if (basename($value) == $data->$items) {
                            $relativeNameInZipFile = $data->nama_aplikasi . "_" . $items . ".pdf";
                            $zip->addFile($value, $relativeNameInZipFile);
                        }
                    }
                }
                $zip->close();
            }
            $call_log = new Log_AktivitasController();
            $call_log->create("Melakukan download data dokumen pada formulir dengan kode : $kode");
            return response()->download($filename);
        } catch (\Exception $exception) {
            Toastr::warning('Maaf Fitur Dalam Perbaikan', 'Warning', ["positionClass" => "toast-top-right"]);
            Toastr::info('Silakan Hubungi IT Service', 'Information', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }
}
