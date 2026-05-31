<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Business_Analyst\Pengajuan_Formulir_BAController;
use App\Http\Controllers\Business_Analyst\Status_Pengajuan_BAController;
use App\Http\Controllers\IT_Insfrastructure\Dokumen_BAST_ITIController;
use App\Http\Controllers\IT_Insfrastructure\Load_TestingController;
use App\Http\Controllers\LBA\Pengajuan_Formulir_LBAController;
use App\Http\Controllers\LII\Pengajuan_Formulir_LIIController;
use App\Http\Controllers\SVP\Pengajuan_Formulir_SvpController;
use App\Http\Controllers\User\Pengajuan_FormulirController;
use App\Http\Controllers\VP\Pengajuan_Formulir_VpController;
use App\Http\Controllers\VP_TI\Pengajuan_Formulir_Vp_TIController;
use App\Models\Approval;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use App\Models\Perencanaanmodel;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Exception;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        // dd(auth()->user()->pegawai);
        if (auth()->check()) {
            $a = Pengajuan_formulir::selectRaw("EXTRACT(YEAR FROM created_at) as year");
            $tahun = Pengajuan_formulir::selectRaw("EXTRACT(YEAR FROM updated_at) as year")
                ->union($a)
                ->groupBy("year")
                ->get();

            $periode  = DB::table('ref.periode')->whereNull('deleted_at')->get();


            if (auth()->user()->pegawai->unit_id != "PBD200") {
                if (auth()->user()->grade > "20F") {
                    $call_user = new Pengajuan_FormulirController();

                    $data = $call_user->dashboard();
                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();
                    $data_log = $call_user->dashboard2();


                    return view("dashboard.dashboard_tes", compact("data", "data_log", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->grade >= "20" and auth()->user()->grade <= "21") {
                    $call_vp = new Pengajuan_Formulir_VpController();

                    $data = $call_vp->dashboard();
                    $data_sedang_dikerjakan = $call_vp->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_vp->dashboard_dalam_proses();
                    $data_selesai = $call_vp->dashboard_data_selesai();

                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->grade >= "10" and auth()->user()->grade < "11") {
                    $call_user = new Pengajuan_Formulir_SvpController();

                    $data = $call_user->dashboard();
                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    //                    dd($data_sedang_dikerjakan);
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();
                    $data_dashboard_revisi = $call_user->dashboard_revisi();
                    return view("dashboard.dashboard_tes", compact("data", "data_dashboard_revisi", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                }
            } else {
                if (auth()->user()->role == "Super Admin") {
                    $call_user = new Pengajuan_FormulirController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();

                    return view("dashboard.dashboard_tes", compact("data", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "Admin TI") {

                    //                    $cek = DB::table("ref.periode")->latest()->first();
                    //                    dd($cek);
                    //                    $simpan = array(
                    //                        'nama' =>"Test",
                    //                        'tgl_awal' =>"2022-06-07 11:46:25.974842",
                    //                        'tgl_akhir' =>"2022-06-07 11:46:25.974842",
                    //                        'status' =>"1",
                    //                    );
                    //                    $submit = DB::table('ref.periode')->insert($simpan);
                    //                    dd($submit->status);

                    //                    $data = DB::table('ref.periode')->whereRaw("id = (select id from ref.periode where id != 6 order by created_at DESC limit 1)")->update([
                    //                        "status" => '0'
                    //                    ]);
                    //                    dd($data);

                    //                    $test = "PDB2304";
                    //
                    //                    $n = filter_var($test, FILTER_SANITIZE_NUMBER_INT);
                    //                    dd($n);
                    //
                    //                    $json = File::get("../database/json/Unit_Kerja.json");
                    //                    $Unit_Kerja = json_decode($json);
                    //
                    //                    dd($Unit_Kerja);

                    $call_user = new Pengajuan_Formulir_LBAController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();

                    //                    dd($periode);
                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->grade >= "20" and auth()->user()->grade < "21") {


                    $call_user = new Pengajuan_Formulir_Vp_TIController();

                    $data = $call_user->dashboard();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "Lead Business Analyst") {


                    $call_user = new Pengajuan_Formulir_LBAController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();
                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "Business Analyst") {
                    $call_user = new Pengajuan_Formulir_BAController();

                    $data = $call_user->dashboard();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "Developer") {
                    $call_user = new Pengajuan_FormulirController();

                    $data = $call_user->dashboard();
                    return view("dashboard.dashboard_tes", compact("data"));
                } elseif (auth()->user()->role == "IT Pentester") {
                    $call_user = new Dokumen_BAST_ITIController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();
                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "IT Load Tester") {
                    $call_user = new Load_TestingController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();
                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                } elseif (auth()->user()->role == "Lead IT Infrastructure") {
                    $call_user = new Pengajuan_Formulir_LIIController();

                    $data_sedang_dikerjakan = $call_user->dashboard_sedang_dikerjakan();
                    $data_dalam_proses = $call_user->dashboard_dalam_proses();
                    $data_selesai = $call_user->dashboard_data_selesai();

                    $data = $call_user->dashboard();
                    return view("dashboard.dashboard_tes", compact("data", "tahun", "data_sedang_dikerjakan", "data_dalam_proses", "data_selesai", "periode"));
                }
            }
        } else {
            return view("auth.login");
        }
        return view('home');
    }

    public function change_password(Request $request, $nik)
    {
        try {
            $request->validate([
                "n_pass" => "min:8|required",
                "c_n_pass" => "min:8|required|same:n_pass"
            ]);

            $input['password'] = bcrypt($request->c_n_pass);
            DB::table("users")->where('nik', $nik)->update($input);

            $respon["data"] = true;
        } catch (\Exception $exception) {
            $respon["data"] = $exception;
        }

        return response()->json(array("data" => $respon["data"], "msg" => ""));
    }
    public function getdashboarditmp(Request $request)
    {
        // dd($request->tahun);
        $tahun = $request->tahun;
        $perencanaan = new Perencanaanmodel();
        $perencanaan = $perencanaan->whereNull('deleted_at');
        if ($tahun) {
            $perencanaan = $perencanaan->where('periode', $tahun);
        }
        $perencanaan = $perencanaan->select('id_itmp', DB::raw('count(id) as total'));
        $perencanaan = $perencanaan->groupBy('id_itmp');
        $perencanaan = $perencanaan->get();

        $data = array();
        foreach ($perencanaan as $key => $value) {
            $data[] = array(
                'name' => $value->itmp->nama,
                'y' => $value->total
            );
        }

        return response()->json($data);
        // dd($data);

    }
    public function getdashboardtype_aplikasi(Request $request)
    {
        // dd($request->tahun);
        $tahun = $request->tahun;
        $perencanaan = new Perencanaanmodel();
        $perencanaan = $perencanaan->whereNull('deleted_at');
        if ($tahun) {
            $perencanaan = $perencanaan->where('periode', $tahun);
        }
        $perencanaan = $perencanaan->select('type_aplikasi', DB::raw('count(id) as total'));
        $perencanaan = $perencanaan->groupBy('type_aplikasi');
        $perencanaan = $perencanaan->get();

        $data = array();
        foreach ($perencanaan as $key => $value) {
            $data[] = array(
                'name' => typeaplikasi($value->type_aplikasi),
                'y' => $value->total
            );
        }

        return response()->json($data);
        // dd($data);

    }
    public function getdashboardjenis(Request $request)
    {
        // dd($request->tahun);
        $tahun = $request->tahun;
        $perencanaan = new Perencanaanmodel();
        $perencanaan = $perencanaan->whereNull('deleted_at');
        if ($tahun) {
            $perencanaan = $perencanaan->where('periode', $tahun);
        }
        $perencanaan = $perencanaan->select('jenis_ajuan', DB::raw('count(id) as total'));
        $perencanaan = $perencanaan->groupBy('jenis_ajuan');
        $perencanaan = $perencanaan->get();

        $data = array();
        foreach ($perencanaan as $key => $value) {
            $data[] = array(
                'name' => jenisajuan($value->jenis_ajuan),
                'y' => $value->total
            );
        }

        return response()->json($data);
        // dd($data);

    }

    public function get_rekap_dept(Request $request)
    {
        if ($request->tahun == '0') {
            $data = DB::table('formulir_perencanaan')
                ->select([
                    DB::raw("count(*) as jumlah"),
                    'unit_id',
                    'unit_kerja.unitName'
                ])
                ->leftJoin('unit_kerja', 'unit_kerja.unitId', '=', 'formulir_perencanaan.unit_id')
                ->groupBy('unit_id', 'unit_kerja.unitName')
                ->distinct()
                ->get();
        } else {
            $data = DB::table('formulir_perencanaan')
                ->select([
                    DB::raw("count(*) as jumlah"),
                    'unit_id',
                    'unit_kerja.unitName'
                ])
                ->leftJoin('unit_kerja', 'unit_kerja.unitId', '=', 'formulir_perencanaan.unit_id')
                ->where('formulir_perencanaan.periode', '=', $request->tahun)
                ->groupBy('unit_id', 'unit_kerja.unitName')
                ->distinct()
                ->get();
        }
        return response()->json($data);
    }
}
