<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use DateTime;
use Exception;
use DatePeriod;
use ZipArchive;
use DateInterval;
use Carbon\Carbon;
use App\Models\Template;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Perencanaanmodel;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use App\Exports\PascaPerencanaan\TimelineExport;
use App\Exports\PascaPerencanaan\FOlderFileExport;
use App\Exports\PascaPerencanaan\uploadFileExport;
use App\Exports\PascaPerencanaan\ProgresMingguanExport;
use App\Exports\PascaPerencanaan\PascaPerencanaanExport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PascaPerencanaanController extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");
    }

    private function is_done($id)
    {
        /**
         * @var $is_done
         * $is_done = 0 -> belum selesai
         * $is_done = 1 -> progres telah selesai, belum di validasi (dokumen belum lengkap)
         * $is_done = 2 -> progres telah selesai dan telah di validasi
         */

        try {
            $is_done = 0;
            // cek progres if 100
            $count_act = DB::table('kategori')->where('id_pasca_perencanaan', $id)->count();
            $sum_progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->sum('progress');
            $sum = round($sum_progress / $count_act, 2);
            if ($sum == 100) {
                $is_done = 1;
                // cek dokumen
                $template = Template::select('id')->get();
                $cek = array();
                foreach ($template as $key => $value) {
                    $jumlah_file = DB::table('file')->where('id_template', $value->id)->where('id_pasca_perencanaan', $id)->count();
                    $cek[$key] = $jumlah_file;
                }
                if (in_array(0, $cek)) {
                    $is_done = 1;
                } else {
                    $is_done = 2;
                }
            }
            DB::table('pasca_perencanaan')->where('id', $id)->update(['is_done' => $is_done]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Menampilkan halaman index pasca perencanaan
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $auth = auth()->user();
        $data['periode'] = DB::table('ref.periode')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->latest()
            ->first();
        //    dd($data);
        $data['periode_array'] = DB::table('ref.periode')
            ->whereNull('deleted_at')->get();
        $data['itmp_array'] = DB::table('ref.itmp')
            ->whereNull('deleted_at')->get();
        $data['now'] = tgl_full(now(), 9);
        // dd(tgl_full(now(),9));
        $data['now_strtotime'] = strtotime(date('Y-m-d'));

        $state = 1;
        $states = array(1, 3);
        if (isset($req["state"]) && is_numeric($req["state"]) && in_array(intval($req["state"]), $states)) {
            $state = intval($req["state"]);
        }
        $data['state'] = $state;
        $data['auth'] = $auth;
        $data['title'] = 'Pasca Perencanaan Pembuatan aplikasi';
        return view("pasca_perencanaan.index", $data);
    }


    /**
     * Menampilkan table pasca perencanaan
     *
     * @return \Illuminate\Http\Response
     */

    public function get_table(Request $request)
    {
        $data = array();
        $draw = $request["draw"];
        $start = $request->get('start');
        $filter = $request->get('search');
        $search = isset($filter['value']) ? strtolower($filter['value']) : false;
        $limit = is_null($request["length"]) ? 25 : $request["length"];
        $offset = is_null($request["start"]) ? 0 : $request["start"];
        $id_kode = $request->id;
        $no = ($start == 0) ? 0 : $start;
        $auth = auth()->user();
        $nik = $auth->nik;

        $sNumber = $request["columns.2.search.value"];
        $namaAplikasi = $request["columns.3.search.value"];
        $tanggalMulai = $request["columns.4.search.value"];
        $tanggalSelesai = $request["columns.5.search.value"];
        $status = $request["columns.7.search.value"];

        $query = Perencanaanmodel::with('pascaPerencanaan:id,id_formulir_perencanaan,tanggal_mulai,tanggal_selesai,is_done')
            ->select('formulir_perencanaan.id as id_formulir_perencanaan', 'formulir_perencanaan.nomor', 'formulir_perencanaan.nama_aplikasi')
            ->leftJoin('pasca_perencanaan', 'formulir_perencanaan.id', '=', 'pasca_perencanaan.id_formulir_perencanaan')
            ->whereNull('formulir_perencanaan.deleted_at')
            ->where('formulir_perencanaan.is_done', 1)
            ->orderBy('formulir_perencanaan.created_at', 'desc')
            ->when($sNumber, function ($query) use ($sNumber) {
                return $query->where('formulir_perencanaan.nomor', 'like', '%' . $sNumber . '%');
            })
            ->when($namaAplikasi, function ($query) use ($namaAplikasi) {
                return $query->where('formulir_perencanaan.nama_aplikasi', 'like', '%' . $namaAplikasi . '%');
            })
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                return $query->whereDate('pasca_perencanaan.tanggal_mulai', date('Y-m-d', strtotime($tanggalMulai)));
            })
            ->when($tanggalSelesai, function ($query) use ($tanggalSelesai) {
                return $query->whereDate('pasca_perencanaan.tanggal_selesai', date('Y-m-d', strtotime($tanggalSelesai)));
            })
            ->when($status, function ($query) use ($status) {
                return $query->where('pasca_perencanaan.is_done', $status);
            });

        $query = $query->when($auth, function ($query) use ($auth) {
            if (roleWhatNew($auth->roles_id) == 'bpo') {
                return $query->where('formulir_perencanaan.unit_id', $auth->pegawai->unit_id)->where('formulir_perencanaan.created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                    return $q->where('formulir_perencanaan.is_done', 1);
                });
            } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                    return $q->where('formulir_perencanaan.is_done', 1)->where('status', '!=', 7);;
                });
            }
        });

        $totalFiltered = $query->count();
        $query = $query->limit($limit)->offset($offset)->get();

        $data = $query->map(function ($value, $key) use (&$no) {
            $id = encrypt($value->id_formulir_perencanaan);
            $no++;

            $lihat = "<a href='" . route('pasca-perencanaan.detail', $id) . "' class='btn  btn-outline-info btn-sm btn-detail tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='lihat data ' ><i class='fas fa-eye'></i></a>";
            $create = "<a href='" . route('pasca-perencanaan.create', $id) . "' class='btn  btn-outline-primary btn-sm btn-detail tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='create data ' ><i class='fas fa-pencil-alt'></i></a>";

            $action = '';
            $tgl_mulai = '';
            $tgl_selesai = '';
            $progres = '';

            if ($value->pascaPerencanaan) {
                $action = $lihat;
                $tgl_mulai = $value->pascaPerencanaan->tanggal_mulai ? date('j F Y', strtotime($value->pascaPerencanaan->tanggal_mulai)) : '<span class="badge bg-danger">Not Set</span>';
                $tgl_selesai = $value->pascaPerencanaan->tanggal_selesai ? date('j F Y', strtotime($value->pascaPerencanaan->tanggal_selesai)) : '<span class="badge bg-danger">Not Set</span>';
                $count_act = DB::table('kategori')->where('id_pasca_perencanaan', $value->pascaPerencanaan->id)->count();
                $sum_progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $value->pascaPerencanaan->id)->sum('progress');
                if ($count_act == 0 || $sum_progress == 0) {
                    $sum = 0;
                } else {
                    $sum = round($sum_progress / $count_act, 2);
                }

                $progres = '<div class="progress mb-2">
                    <div class="progress-bar" role="progressbar" aria-valuenow="' . $sum . '" aria-valuemin="0" aria-valuemax="100" style="max-width: ' . $sum . '%"></div>
                </div>
                <span class="title">' . $sum . '%</span>';

                if ($value->pascaPerencanaan->is_done == 0) {
                    $status = '<h5><span class="badge bg-warning">On Progres</span></h5>';
                } else if ($value->pascaPerencanaan->is_done == 1) {
                    $status = '<h5><span class="badge bg-primary">Done (File not completed)</span></h5>';
                } else {
                    $status = '<h5><span class="badge bg-success">Done</span></h5>';
                }
            } else {
                if (roleWhatNew(auth()->user()->roles_id) == 'bpo') {
                    $action = '';
                } else if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti') {
                    $action = $create;
                }
                $tgl_mulai = '<div class="text-center"><h5><span class="badge bg-danger">Not Set</span></h5></div>';
                $tgl_selesai = '<div class="text-center"><h5><span class="badge bg-danger">Not Set</span></h5></div>';
                $progres = '<h5><span class="badge bg-danger">Not Set</span></h5>';
                $status = '<h5><span class="badge bg-danger">Not Set</span></h5>';
            }

            //TODO : VALIDATE HERE.....


            return [
                'no' => $no,
                'id' => $id,
                'nomor' => $value->nomor,
                'nama' => $value->nama_aplikasi,
                'tgl_mulai' => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
                'progres' => $progres,
                'status' => $status,
                'aksi' => $action,
            ];
        })->toArray();
        return response()->json([
            'data' => $data,
            'draw' => $draw,
            'recordsTotal' => $totalFiltered,
            'recordsFiltered' => $totalFiltered,
        ]);
    }


    /**
     * menampilkan detail pasca perencanaan
     *
     * @param  \App\Models\Perencanaanmodel  $perencanaanmodel
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $id = try_decrypt($request->id);
        $auth = auth()->user();
        $data['id'] = $request->id;
        $data['title'] = 'Pasca Perencanaan Pembuatan aplikasi';
        $data['template'] = Template::all();
        $data['file'] = DB::table('file')->get();

        $Perencanaanmodel = Perencanaanmodel::where('id', $id)->firstOrFail();

        $data['pasca_perencanaan'] = DB::table('pasca_perencanaan')
            ->join('unit_kerja', 'pasca_perencanaan.stackholder', '=', 'unit_kerja.unitId')
            ->join('bussines_analys', 'pasca_perencanaan.ba', '=', 'bussines_analys.id')
            ->join('projectmanager', 'pasca_perencanaan.pm', '=', 'projectmanager.id')
            ->join('quality_assurance', 'pasca_perencanaan.qa', '=', 'quality_assurance.id')
            ->when($id, function ($query, $id) {
                return $query->where('id_formulir_perencanaan', $id);
            });

        $pasca_perencanaan = $data['pasca_perencanaan']->first();
        if ($pasca_perencanaan->vendor_id != null) {
            $data['pasca_perencanaan'] = $data['pasca_perencanaan']
                ->join('vendor', 'pasca_perencanaan.vendor_id', '=', 'vendor.id')
                ->select('pasca_perencanaan.*', 'unit_kerja.unitName', 'bussines_analys.nama_ba as nama_ba', 'projectmanager.nama_pm as nama_pm', 'quality_assurance.nama_qa as nama_qa', 'bussines_analys.id as nik_ba', 'projectmanager.id as nik_pm', 'quality_assurance.id as nik_qa', 'vendor.nama_vendor as nama_vendor')
                ->first();
        } else {
            $data['pasca_perencanaan'] = $data['pasca_perencanaan']
                ->select('pasca_perencanaan.*', 'unit_kerja.unitName', 'bussines_analys.nama_ba as nama_ba', 'projectmanager.nama_pm as nama_pm', 'quality_assurance.nama_qa as nama_qa', 'bussines_analys.id as nik_ba', 'projectmanager.id as nik_pm', 'quality_assurance.id as nik_qa')
                ->first();
            $internal = explode(',', $data['pasca_perencanaan']->internal_id);
            $data['internal'] = DB::table('internal')->whereIn('id', $internal)->get();
            $data['pasca_perencanaan']->nama_vendor = null;
        }

        $id = DB::table('pasca_perencanaan')->where('id_formulir_perencanaan', $id)->first();
        $data['bpo'] = DB::table('unit_kerja')
            ->where('unitName', 'like', 'Dep%')
            ->get();

        $data['ba_ti'] = DB::table('bussines_analys')
            ->select('id as nik', 'nama_ba as nama')
            ->get();

        $data['pm'] = DB::table('projectmanager')
            ->select('id as nik', 'nama_pm as nama')
            ->get();

        $data['qa'] = DB::table('quality_assurance')
            ->select('id as nik', 'nama_qa as nama')
            ->get();

        $data['all_vendor'] = DB::table('vendor')->get();
        $data['all_internal'] = DB::table('internal')->get();

        $data['kategori'] = DB::table('kategori')->where('id_pasca_perencanaan', $id->id)->orderBy('id', 'asc')->get();
        $data['nama_aplikasi'] = DB::table('formulir_perencanaan')->where('id', $id->id_formulir_perencanaan)->value('nama_aplikasi');
        $data['id_pasca'] = encrypt($id);

        $start = new DateTime($data['pasca_perencanaan']->tanggal_mulai);
        $end = new DateTime($data['pasca_perencanaan']->tanggal_selesai);
        $interval = $start->diff($end);
        $data['month_count'] = $interval->format('%y') * 12 + $interval->format('%m');

        $data['cek_bobot'] = DB::table('kategori')->where('id_pasca_perencanaan', $id->id)->sum('bobot');

        $count_act = DB::table('kategori')->where('id_pasca_perencanaan', $id->id)->count();
        $sum_progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id->id)->sum('progress');
        if ($count_act == 0 || $sum_progress == 0) {
            $data['progress'] = 0;
        } else {
            $data['progress'] = round($sum_progress / $count_act, 2);
        }

        if (!$Perencanaanmodel) {
            return view("error_handler.404.index");
        }

        $data['perencanaan'] = $Perencanaanmodel;
        return view("pasca_perencanaan.detail", $data);
    }



    /**
     * Menampilkan halaman create pasca perencanaan
     *
     * @return \Illuminate\Http\Response
     * @param  int  $id
     */

    public function showCreate($id)
    {
        $id = try_decrypt($id);
        $perencanaanmodel = Perencanaanmodel::where('id', $id)->first();

        if (!$perencanaanmodel) {
            return view("error_handler.404.index");
        }

        $data['id'] = encrypt($id);
        $data['bpo'] = DB::table('unit_kerja')
            ->where('unitName', 'like', 'Dep%')
            ->get();

        $data['ba_ti'] = DB::table('bussines_analys')
            ->select('id as nik', 'nama_ba as nama')
            ->get();

        $data['pm'] = DB::table('projectmanager')
            ->select('id as nik', 'nama_pm as nama')
            ->get();

        $data['qa'] = DB::table('quality_assurance')
            ->select('id as nik', 'nama_qa as nama')
            ->get();

        $data['vendor'] = DB::table('vendor')->get();
        $data['internal'] = DB::table('internal')->get();
        $data['perencanaan'] = $perencanaanmodel;

        return view("pasca_perencanaan.create", $data);
    }



    /**
     * Menyimpan data pasca perencanaan
     * 
     * @param \Illuminate\Http\Request $request
     */

    public function store(Request $request)
    {
        // dd($request->all());
        $validationRules = [
            'status1' => 'required',
            'bpo' => 'required',
            'pm' => 'required',
            'qa' => 'required',
            'ba' => 'required',
            'vendor' => 'required',
            'anggota_tim' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
            'vendor_id' => 'required_if:vendor,Vendor',
            'internal_id' => 'required_if:vendor,Internal',
        ];

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()], 422);
        }

        $sanitizedData = $validator->validated();

        $sanitizedData['status'] = strip_tags($sanitizedData['status1']);
        $sanitizedData['bpo'] = strip_tags($sanitizedData['bpo']);
        $sanitizedData['pm'] = strip_tags($sanitizedData['pm']);
        $sanitizedData['qa'] = strip_tags($sanitizedData['qa']);
        $sanitizedData['ba'] = strip_tags($sanitizedData['ba']);
        $sanitizedData['vendor'] = strip_tags($sanitizedData['vendor']);
        $sanitizedData['anggota_tim'] = strip_tags($sanitizedData['anggota_tim']);
        $sanitizedData['tanggal_mulai'] = strip_tags($sanitizedData['tanggal_mulai']);
        $sanitizedData['tanggal_selesai'] = strip_tags($sanitizedData['tanggal_selesai']);
        // $sanitizedData['vendor_id'] = strip_tags($sanitizedData['vendor_id']);
        // foreach ($sanitizedData['internal_id'] as $key => $value) {
        //     $sanitizedData['internal_id'][$key] = strip_tags($value);
        // }
        $tanggal_mulai = DateTime::createFromFormat('d M, Y', $sanitizedData['tanggal_mulai'])->format('Y-m-d');
        $tanggal_selesai = DateTime::createFromFormat('d M, Y', $sanitizedData['tanggal_selesai'])->format('Y-m-d');

        $id = try_decrypt($request->id);
        $auth = auth()->user();

        DB::beginTransaction();
        try {
            if ($sanitizedData['vendor'] == 'Internal') {
                $vendor_id = null;
                $internal_id = implode(",", $sanitizedData['internal_id']);
            } else {
                $vendor_id = $sanitizedData['vendor_id'];
                $internal_id = null;
            }

            $pasca_perencanaan = DB::table('pasca_perencanaan')->insert([
                'id_formulir_perencanaan' => $id,
                'status' => $sanitizedData['status1'],
                'stackholder' => $sanitizedData['bpo'],
                'ba' => $sanitizedData['ba'],
                'vendor' => $sanitizedData['vendor'],
                'pm' => $sanitizedData['pm'],
                'qa' => $sanitizedData['qa'],
                'anggota_tim' => $sanitizedData['anggota_tim'],
                'vendor_id' => $vendor_id,
                'internal_id' => $internal_id,
                'tanggal_mulai' => $tanggal_mulai,
                'tanggal_selesai' => $tanggal_selesai,
                'created_by' => $auth->nik,
                'updated_by' => $auth->nik,
                'is_done' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $lastinsertedid = DB::getPdo()->lastInsertId();

            $array = DB::table('detail_kategori')
                ->select('id')
                ->whereIn('jenis_pengadaan', $sanitizedData['vendor'] == 'Internal' ? ['Internal', 'All'] : ['Vendor', 'All'])
                ->orderBy('id')
                ->get()
                ->pluck('id');

            foreach ($array as $item) {
                $activity = DB::table('detail_kategori')->where('id', $item)->first();
                DB::table('kategori')->insert([
                    'id_pasca_perencanaan' => $lastinsertedid,
                    'nama_activity' => $activity->nama_activity,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_mulai,
                    'deliverable' => $activity->deliverable,
                    'convident_level' => $activity->confident_level,
                    'bobot' => $activity->bobot,
                    'prioritas' => $activity->prioritas,
                    'created_by' => $auth->nik,
                    'updated_by' => $auth->nik,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Data berhasil disimpan']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Mengupdate data pasca perencanaan
     *
     * @param  \App\Models\PascaPerencanaan  $pascaPerencanaan
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request)
    {
        $validationRules = [
            'status' => 'required',
            'bpo' => 'required',
            'pm' => 'required',
            'qa' => 'required',
            'ba' => 'required',
            'vendor' => 'required',
            'anggota_tim' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
            'vendor_id' => 'required_if:vendor,Vendor',
            'internal_id' => 'required_if:vendor,Internal',
        ];

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()], 422);
        }

        $sanitizedData = $validator->validated();

        $sanitizedData['status'] = strip_tags($sanitizedData['status']);
        $sanitizedData['bpo'] = strip_tags($sanitizedData['bpo']);
        $sanitizedData['pm'] = strip_tags($sanitizedData['pm']);
        $sanitizedData['qa'] = strip_tags($sanitizedData['qa']);
        $sanitizedData['ba'] = strip_tags($sanitizedData['ba']);
        $sanitizedData['vendor'] = strip_tags($sanitizedData['vendor']);
        $sanitizedData['anggota_tim'] = strip_tags($sanitizedData['anggota_tim']);
        $sanitizedData['tanggal_mulai'] = strip_tags($sanitizedData['tanggal_mulai']);
        $sanitizedData['tanggal_selesai'] = strip_tags($sanitizedData['tanggal_selesai']);
        $sanitizedData['vendor_id'] = strip_tags($sanitizedData['vendor_id']);
        foreach ($sanitizedData['internal_id'] as $key => $value) {
            $sanitizedData['internal_id'][$key] = strip_tags($value);
        }
        $tanggal_mulai = date('Y-m-d', strtotime($sanitizedData['tanggal_mulai']));
        $tanggal_selesai = date('Y-m-d', strtotime($sanitizedData['tanggal_selesai']));

        $pasca_perencanaan = try_decrypt($request->id_pasca);
        $auth = auth()->user();

        DB::beginTransaction();
        try {
            // cek apakah vendor atau internal
            if ($sanitizedData['vendor'] == 'Internal') {
                $sanitizedData['vendor_id'] = null;
                $sanitizedData['internal_id'] = implode(",", $sanitizedData['internal_id']);
            } else {
                $sanitizedData['vendor_id'] = $sanitizedData['vendor_id'];
                $sanitizedData['internal_id'] = null;
            }

            // cek apakah ada perubahan vendor
            if ($pasca_perencanaan->vendor == $sanitizedData['vendor']) {
                $query = DB::table('pasca_perencanaan')->where('id', $pasca_perencanaan->id)->update([
                    'status' => $sanitizedData['status'],
                    'stackholder' => $sanitizedData['bpo'],
                    'ba' => $sanitizedData['ba'],
                    'vendor' => $sanitizedData['vendor'],
                    'pm' => $sanitizedData['pm'],
                    'qa' => $sanitizedData['qa'],
                    'anggota_tim' => $sanitizedData['anggota_tim'],
                    'vendor_id' => $sanitizedData['vendor_id'],
                    'internal_id' => $sanitizedData['internal_id'],
                    'tanggal_mulai' => $tanggal_mulai,
                    'tanggal_selesai' => $tanggal_selesai,
                    'updated_by' => $auth->nik,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                // cek apakah vendor atau internal
                if ($sanitizedData['vendor'] == 'Internal') {
                    $detail_kategori = DB::table('detail_kategori')->where('jenis_pengadaan', 'vendor')->select('nama_activity')->get();
                    foreach ($detail_kategori as $item) {
                        $kategori = DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->get();
                        foreach ($kategori as $item2) {
                            DB::table('progress_mingguan')->where('id_kategori', $item2->id)->delete();
                        }
                        DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->delete();
                    }
                    $kategori_new = DB::table('detail_kategori')->where('jenis_pengadaan', 'internal')->get();
                    // if not exist insert
                    foreach ($kategori_new as $item) {
                        $kategori = DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->get();
                        if (count($kategori) == 0) {
                            DB::table('kategori')->insert([
                                'id_pasca_perencanaan' => $pasca_perencanaan->id,
                                'nama_activity' => $item->nama_activity,
                                'tanggal_mulai' => $tanggal_mulai,
                                'tanggal_selesai' => $tanggal_mulai,
                                'deliverable' => $item->deliverable,
                                'convident_level' => $item->confident_level,
                                'bobot' => $item->bobot,
                                'prioritas' => $item->prioritas,
                                'created_by' => $auth->nik,
                                'updated_by' => $auth->nik,
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }
                } else {
                    $detail_kategori = DB::table('detail_kategori')->where('jenis_pengadaan', 'internal')->select('nama_activity')->get();
                    foreach ($detail_kategori as $item) {
                        $kategori = DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->get();
                        foreach ($kategori as $item2) {
                            DB::table('progress_mingguan')->where('id_kategori', $item2->id)->delete();
                        }
                        DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->delete();
                    }
                    $kategori_new = DB::table('detail_kategori')->where('jenis_pengadaan', 'vendor')->get();
                    // if not exist insert
                    foreach ($kategori_new as $item) {
                        $kategori = DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id)->where('nama_activity', $item->nama_activity)->get();
                        if (count($kategori) == 0) {
                            DB::table('kategori')->insert([
                                'id_pasca_perencanaan' => $pasca_perencanaan->id,
                                'nama_activity' => $item->nama_activity,
                                'tanggal_mulai' => $tanggal_mulai,
                                'tanggal_selesai' => $tanggal_mulai,
                                'deliverable' => $item->deliverable,
                                'convident_level' => $item->confident_level,
                                'bobot' => $item->bobot,
                                'prioritas' => $item->prioritas,
                                'created_by' => $auth->nik,
                                'updated_by' => $auth->nik,
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }
                }

                $query = DB::table('pasca_perencanaan')->where('id', $pasca_perencanaan->id)->update([
                    'status' => $sanitizedData['status'],
                    'stackholder' => $sanitizedData['bpo'],
                    'ba' => $sanitizedData['ba'],
                    'vendor' => $sanitizedData['vendor'],
                    'pm' => $sanitizedData['pm'],
                    'qa' => $sanitizedData['qa'],
                    'anggota_tim' => $sanitizedData['anggota_tim'],
                    'vendor_id' => $sanitizedData['vendor_id'],
                    'internal_id' => $sanitizedData['internal_id'],
                    'tanggal_mulai' => $tanggal_mulai,
                    'tanggal_selesai' => $tanggal_selesai,
                    'updated_by' => $auth->nik,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Data berhasil disimpan']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * ==============================================================
     *                             TIMELINE
     * ==============================================================
     */


    /**
     * Tabel detail activity
     * 
     * @return \Illuminate\Http\Response
     */

    public function datatable_activity(Request $request)
    {
        $data = [];
        $draw = $request->input('draw');
        $start = $request->input('start', 0);
        $limit = $request->input('length', 25);
        $id_kode = try_decrypt($request->id)->id;
        $no = $start;

        $columns = $request->input('columns');
        $nama_activity = $columns[1]['search']['value'];
        $tanggal_mulai = $columns[3]['search']['value'];
        $tanggal_selesai = $columns[4]['search']['value'];
        $deliverable = $columns[5]['search']['value'];
        $confident_level = $columns[6]['search']['value'];
        $bobot = $columns[7]['search']['value'];

        $query = DB::table('kategori')
            ->whereNull('deleted_at')
            ->orderBy('prioritas', 'asc')
            ->where('id_pasca_perencanaan', $id_kode);

        if ($query != null) {
            if ($nama_activity) {
                $query->where('id', $nama_activity);
            }
            if ($tanggal_mulai) {
                $query->whereDate('tanggal_mulai', date('Y-m-d', strtotime($tanggal_mulai)));
            }
            if ($tanggal_selesai) {
                $query->whereDate('tanggal_selesai', date('Y-m-d', strtotime($tanggal_selesai)));
            }
            if ($deliverable) {
                $query->where(DB::raw('lower(trim(deliverable))'), 'like', '%' . $deliverable . '%');
            }
            if ($confident_level) {
                $query->where('convident_level', 'like', '%' . $confident_level . '%');
            }
            if ($bobot) {
                $query->where('bobot', 'like', '%' . $bobot . '%');
            }

            $totalFiltered = $query->count();
            $query = $query->skip($start)->take($limit)->get();

            foreach ($query as $key => $value) {
                $no++;
                $new_start_date = date_create($value->tanggal_mulai);
                $formatted_start_date = date_format($new_start_date, "j F Y");
                $new_end_date = date_create($value->tanggal_selesai);
                $formatted_end_date = date_format($new_end_date, "j F Y");
                $networkdays = $this->networkDays($value->tanggal_mulai, $value->tanggal_selesai);
                $convident_level = '';

                if ($value->convident_level == 'high') {
                    $convident_level = '<h5><span class="badge bg-success">High</span></h5>';
                } elseif ($value->convident_level == 'medium') {
                    $convident_level = '<h5><span class="badge bg-warning">Medium</span></h5>';
                } elseif ($value->convident_level == 'low') {
                    $convident_level = '<h5><span class="badge bg-danger">Low</span></h5>';
                }
                if (roleWhatNew(auth()->user()->roles_id) == 'bpo') {
                    $aksi = '';
                } else if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti') {
                    $aksi = '<button class="btn btn-outline-warning btn-sm btn-edit tooltips" id="btn-edit-activity" data-bs-toggle="tooltip" data-bs-placement="top" title="edit data" data-id="' . encrypt($value->id) . '"><i class="fa fa-edit"></i></button>';
                }

                $row = [
                    'no' => $no,
                    'aktivitas' => $value->nama_activity,
                    'networkdays' => $networkdays . ' hari',
                    'tanggal_mulai' => $formatted_start_date,
                    'tanggal_selesai' => $formatted_end_date,
                    'deliverable' => $value->deliverable,
                    'convident_level' => $convident_level,
                    'bobot' => $value->bobot,
                    'aksi' => $aksi,
                ];
                $data[] = $row;
            }
        }


        $recordsTotal = $totalFiltered ?: 0;
        $recordsFiltered = $totalFiltered ?: 0;

        return response()->json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }


    /**
     * function menghitung network days
     * 
     */

    private function networkDays($startDate, $endDate)
    {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $networkDays = 0;
        $currentDate = clone $start;
        $holiday = DB::table('hari_libur')->whereBetween('tanggal_hari_libur', [$startDate, $endDate])->get();
        // hitung selisih hari dari start date ke end date kecuali hari sabtu dan hari minggu
        while ($currentDate <= $end) {
            if ($currentDate->format('N') < 6) {
                $networkDays++;
            }
            $currentDate->modify('+1 day');
        }
        // kurangi selisih hari dengan hari libur
        foreach ($holiday as $key => $value) {
            $networkDays--;
        }

        return $networkDays;
    }



    /**
     * Mendapatkan data activity
     * 
     * @return \Illuminate\Http\Response
     */

    public function showActivity(Request $request)
    {
        $id = try_decrypt($request->id);
        $data['kategori'] = DB::table('kategori')
            ->where('id', $id)
            ->first();
        $id_pasca_perencanaan = $data['kategori']->id_pasca_perencanaan;
        $data['all_activity'] = DB::table('kategori')->where('id_pasca_perencanaan', $id_pasca_perencanaan)->get();
        // make $data['kategori']->tanggal_mulai 2021-01-01 to 01 Jan, 2021
        $tanggal_mulai_obj = DateTime::createFromFormat('Y-m-d', $data['kategori']->tanggal_mulai);
        $data['kategori']->tanggal_mulai = $tanggal_mulai_obj->format('d M, Y');
        // make $data['kategori']->tanggal_selesai 2021-01-01 to 01 Jan, 2021
        $tanggal_selesai_obj = DateTime::createFromFormat('Y-m-d', $data['kategori']->tanggal_selesai);
        $data['kategori']->tanggal_selesai = $tanggal_selesai_obj->format('d M, Y');

        $data['kategori']->id = encrypt($data['kategori']->id);
        return response()->json($data);
    }


    /**
     * mendapatkan data bobot
     * 
     * @return \Illuminate\Http\Response
     */

    public function showbobot(Request $request)
    {
        $id = try_decrypt($request->id);
        $id = $id->id;
        $count = DB::table('kategori')->where('id_pasca_perencanaan', $id)->count();
        $sum = DB::table('kategori')->where('id_pasca_perencanaan', $id)->sum('bobot');
        $data = DB::table('kategori')->where('id_pasca_perencanaan', $id)->orderBy('id', 'asc')->get();
        foreach ($data as $key => $value) {
            $value->id = encrypt($value->id);
            $value->count = $count;
            $value->sum = $sum;
        }
        return response()->json($data);
    }


    /**
     * Mengupdate data activity
     * 
     * @return \Illuminate\Http\Response
     */

    public function updateActivity(Request $request)
    {
        $id = try_decrypt($request->id);
        $auth = auth()->user();
        $tanggal_mulai = DateTime::createFromFormat('d M, Y', $request->tanggal_mulai);
        $tanggal_selesai = DateTime::createFromFormat('d M, Y', $request->tanggal_selesai);
        $tanggal_mulai = $tanggal_mulai->format('Y-m-d');
        $tanggal_selesai = $tanggal_selesai->format('Y-m-d');

        $validationRules = [
            'deliverable' => 'required',
            'convident_level' => 'required',
            'bobot' => 'numeric|min:0|max:100',
        ];

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'messages' => $validator->errors()], 422);
        }

        $sanitizedData = $validator->validated();

        // Sanitize input values
        $sanitizedData['deliverable'] = strip_tags($sanitizedData['deliverable']);
        $sanitizedData['convident_level'] = strip_tags($sanitizedData['convident_level']);
        $sanitizedData['bobot'] = strip_tags($sanitizedData['bobot']);

        $data = array(
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'deliverable' => $sanitizedData['deliverable'],
            'convident_level' => $sanitizedData['convident_level'],
            'bobot' => $sanitizedData['bobot'],
            'updated_by' => $auth->nik,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $bobot_activity = $request->bobot_activity;
        // variabel untuk menghitung bobot, sebagai penanda apakah bobot sudah dihitung atau belum
        $flag = 'false';

        DB::beginTransaction();
        try {
            $query = DB::table('kategori')->where('id', $id)->update($data);

            if ($bobot_activity != null || $bobot_activity != '' || $bobot_activity != []) {
                foreach ($bobot_activity as $key => $value) {
                    $id = try_decrypt($value['id']);

                    $data = array(
                        'bobot' => $value['value'],
                        'updated_by' => $auth->nik,
                        'updated_at' => date('Y-m-d H:i:s'),
                    );

                    $query = DB::table('kategori')->where('id', $id)->update($data);
                }
                $sum = DB::table('kategori')->where('id_pasca_perencanaan', $id)->sum('bobot');
            }

            DB::commit();

            $pasca_perencanaan = DB::table('kategori')->select('id_pasca_perencanaan')->where('id', $id)->first();
            $cek_bobot = DB::table('kategori')->where('id_pasca_perencanaan', $pasca_perencanaan->id_pasca_perencanaan)->sum('bobot');

            if ($cek_bobot == 100) {
                $flag = 'true';
            }

            return response()->json(['status' => 'success', 'messages' => 'Data berhasil disimpan!', 'flag' => $flag]);
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }
    }


    /**
     * Tabel timeline sebelah kiri
     * berisi no, aktivitas, dan jumlah progres
     * @return \Illuminate\Http\Response
     */

    public function datatable_timeline(Request $request)
    {
        $data = array();
        $draw = $request["draw"];
        $start = $request->get('start');
        $recordsTotal = 0;
        $recordsFiltered = 0;
        $filter = $request->get('search');
        $search = (isset($filter['value'])) ? strtolower($filter['value']) : false;
        $offset = is_null($request["start"]) ? 0 : $request["start"];
        $dirs = array("asc", "desc");
        $id_kode = try_decrypt($request->id);
        $id_kode = $id_kode->id;
        // $id_kode         = 14;
        $no = ($start == 0) ? 0 : $start;
        $auth = auth()->user();
        // dd($id_kode);
        $query = DB::table('kategori')->whereNull('deleted_at')->where('id_pasca_perencanaan', $id_kode)->orderBy('prioritas', 'asc')->offset($offset)->get();
        $totalFiltered = DB::table('kategori')->whereNull('deleted_at')->where('id_pasca_perencanaan', $id_kode)->count();
        if ($totalFiltered == 0) {
            $totalFiltered = 0;
        }
        if ($query == null) {
            $row = [];
            array_push($data, $row);
        } else {
            foreach ($query as $key => $value) {
                $no++;
                if ($value->progres_rencana == null || $value->progres_rencana == '' || $value->progres_rencana == 0) {
                    $value->progres_rencana = 0;
                }
                if ($value->progres_rencana == 0) {
                    $value->progres_rencana = "<h5><span class='badge bg-danger'>" . $value->progres_rencana . "%</span></h5>";
                } else if ($value->progres_rencana > 0 && $value->progres_rencana < 100) {
                    $value->progres_rencana = "<h5><span class='badge bg-warning'>" . $value->progres_rencana . "%</span></h5>";
                } else if ($value->progres_rencana == 100) {
                    $value->progres_rencana = "<h5><span class='badge bg-success'>" . $value->progres_rencana . "%</span></h5>";
                }

                $row = array(
                    'no' => $no,
                    'aktivitas' => $value->nama_activity,
                    'progress' => $value->progres_rencana,
                );
                array_push($data, $row);
            }
        }

        // make copy of data and merge it and give condition if have same aktivitas add it in the next column
        $data_copy = $data;
        $data = array_merge($data, $data_copy);
        //sort it by no
        usort($data, function ($a, $b) {
            return $a['no'] <=> $b['no'];
        });
        // dd($data_merge);

        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }


    /**
     * Tabel timeline sebelah kanan
     * menambah secara dinamis kolom bulan dan minggu (isi)
     * 
     */

    public function add_time_column(Request $request)
    {
        $id = try_decrypt($request->id);
        // dd($request->all());
        $id = $id->id;
        $data['pasca_perencanaan'] = DB::table('pasca_perencanaan')->where('id', $id)->select('tanggal_mulai', 'tanggal_selesai')->first();
        // take last progress in table progress_mingguan
        $progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->orderBy('tanggal', 'desc')->first();
        // cek tanggal selesai > progress
        if ($progress == null) {
            $progress = new \stdClass();
            $progress->tanggal = $data['pasca_perencanaan']->tanggal_mulai;
        }
        if ($data['pasca_perencanaan']->tanggal_selesai < $progress->tanggal) {
            $data['pasca_perencanaan']->tanggal_selesai = date('Y-m-d', strtotime($progress->tanggal . "+1 month"));
        }
        $data['count'] = DB::table('kategori')->where('id_pasca_perencanaan', $id)->count();
        $data['count'] = $data['count'] * 2;

        return response()->Json($data);
    }


    /**
     * Tabel timeline sebelah kanan
     * menambahkan header bulan dan minggu
     */

    private function count_week($start, $end)
    {
        $new_end_date = date_create($end);
        $month_later = clone $new_end_date;
        $month_later->add(new DateInterval("P1M"));

        $start = new DateTime($start);
        $end = new DateTime($month_later->format("Y-m-d"));

        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);

        $months = array();
        foreach ($period as $dt) {
            $months[] = array('month' => $dt->format("F Y"));
        }

        $weeks = array();

        // make return array like jan week 1, jan week 2, feb week 1, feb week 2
        foreach ($months as $month) {
            for ($i = 1; $i <= 4; $i++) {
                $weeks[] = $month['month'] . ' week ' . $i;
            }
        }

        return $weeks;
    }


    /**
     * Tabel timeline isi
     * membuat isi untuk tabel timeline(data per bulan dan minggu)
     */

    public function test(Request $request)
    {
        $id = try_decrypt($request->id)->id;
        $activity = DB::table('kategori')->where('id_pasca_perencanaan', $id)->orderBy('prioritas', 'asc')->get();
        $month_count = DB::table('pasca_perencanaan')->where('id', $id)->select('tanggal_mulai', 'tanggal_selesai')->first();
        $progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->orderBy('tanggal', 'desc')->first();

        if ($progress === null) {
            $progress = new \stdClass();
            $progress->tanggal = $month_count->tanggal_mulai;
        }

        if ($month_count->tanggal_selesai < $progress->tanggal) {
            $month_count->tanggal_selesai = date('Y-m-d', strtotime($progress->tanggal . "+1 month"));
        }

        $month_count = $this->count_week($month_count->tanggal_mulai, $month_count->tanggal_selesai);
        $data1 = [];
        $data2 = [];

        foreach ($activity as $key => $value) {
            $tanggal_mulai = date('d', strtotime($value->tanggal_mulai));
            $minggu_mulai = ceil($tanggal_mulai / 7);
            $minggu_mulai = ($minggu_mulai == 5) ? 4 : $minggu_mulai;
            $bulan_mulai = date('F Y', strtotime($value->tanggal_mulai));

            $tanggal_selesai = date('d', strtotime($value->tanggal_selesai));
            $minggu_selesai = ceil($tanggal_selesai / 7);
            $minggu_selesai = ($minggu_selesai == 5) ? 4 : $minggu_selesai;
            $bulan_selesai = date('F Y', strtotime($value->tanggal_selesai));

            $bulan_minggu_mulai = $bulan_mulai . ' week ' . $minggu_mulai;
            $bulan_minggu_selesai = $bulan_selesai . ' week ' . $minggu_selesai;
            $flag = 0;
            $data_month = 0;

            foreach ($month_count as $key => $value2) {
                if ($bulan_minggu_mulai == $value2) {
                    $flag = 1;
                }

                if ($flag == 1) {
                    $data1[$value->nama_activity][$data_month] = 'true';
                } else {
                    $data1[$value->nama_activity][$data_month] = 'false';
                }

                if ($bulan_minggu_selesai == $value2) {
                    $flag = 0;
                }

                $data_month++;
            }

            $progress = DB::table('progress_mingguan')->where('id_kategori', $value->id)->orderBy('tanggal', 'asc')->get();

            if (count($progress) > 0) {
                $tanggal_mulai = date('d', strtotime($progress[0]->tanggal));
                $minggu_mulai = ceil($tanggal_mulai / 7);
                $minggu_mulai = ($minggu_mulai == 5) ? 4 : $minggu_mulai;
                $bulan_mulai = date('F Y', strtotime($progress[0]->tanggal));

                $tanggal_selesai = date('d', strtotime($progress[count($progress) - 1]->tanggal));
                $minggu_selesai = ceil($tanggal_selesai / 7);
                $minggu_selesai = ($minggu_selesai == 5) ? 4 : $minggu_selesai;
                $bulan_selesai = date('F Y', strtotime($progress[count($progress) - 1]->tanggal));
                $bulan_minggu_mulai = $bulan_mulai . ' week ' . $minggu_mulai;
                $bulan_minggu_selesai = $bulan_selesai . ' week ' . $minggu_selesai;
                $flag = 0;
                $data_month = 0;

                foreach ($month_count as $key => $value2) {
                    if ($bulan_minggu_mulai == $value2) {
                        $flag = 1;
                    }

                    if ($flag == 1) {
                        $data2[$value->nama_activity][$data_month] = 'true';
                    } else {
                        $data2[$value->nama_activity][$data_month] = 'false';
                    }

                    if ($bulan_minggu_selesai == $value2) {
                        $flag = 0;
                    }

                    $data_month++;
                }
            } else {
                $flag = 0;
                $data_month = 0;

                foreach ($month_count as $key => $value2) {
                    $data2[$value->nama_activity][$data_month] = 'false';
                    $data_month++;
                }
            }
        }

        $counter = 0;
        foreach ($data1 as $key => $value) {
            $newKey = 'row_' . ($counter) . "|rencana";
            $data1[$newKey] = $value;
            unset($data1[$key]);
            $counter += 2;
        }

        $counter2 = 1;
        foreach ($data2 as $key => $value) {
            $newKey = 'row_' . ($counter2) . "|realisasi";
            $data2[$newKey] = $value;
            unset($data2[$key]);
            $counter2 += 2;
        }

        $data = array_merge($data1, $data2);
        ksort($data);

        return response()->json($data);
    }

    /**
     * ==============================================================
     *                         UPLOAD FILE
     * ==============================================================
     */


    /**
     * tabel template dokumen (folder)
     *
     */

    public function uploadDokumen(Request $request)
    {
        $data = array();
        $draw = $request["draw"];
        $start = $request->get('start');
        $recordsTotal = 0;
        $recordsFiltered = 0;
        $filter = $request->get('search');
        $limit = is_null($request["length"]) ? 25 : $request["length"];
        $search = (isset($filter['value'])) ? strtolower($filter['value']) : false;
        $offset = is_null($request["start"]) ? 0 : $request["start"];
        $dirs = array("asc", "desc");
        $id_kode = try_decrypt($request->id);
        $id_kode = $id_kode->id;
        // $id_kode         = 14;
        $no = ($start == 0) ? 0 : $start;
        $auth = auth()->user();
        // dd($id_kode);

        $nama_template = $request['columns'][1]['search']['value'];

        $query = DB::table('template')->whereNull('deleted_at')->orderBy('id', 'asc');
        if ($nama_template != '') {
            $query->where(DB::raw('lower(trim(nama_template))'), 'like', '%' . strtolower(trim($nama_template)) . '%');
        }
        $totalFiltered = $query->count();
        $query = $query->offset($offset);
        $query = $query->limit($limit);
        $query = $query->get();

        foreach ($query as $key => $value) {
            $id = $id_kode . '|' . $value->id;
            $id = encrypt($id);
            $count = DB::table('file')
                ->where('id_template', $value->id)->where('id_pasca_perencanaan', $id_kode)->count();
            $no++;
            $row = array(
                'no' => $no,
                'jenis_dokumen' => $value->nama_template,
                'jumlah_file' => '<h5><span class="badge bg-primary">' . $count . ' Files</span></h5>',
                'aksi' =>
                "<a class='btn  btn-outline-primary btn-sm tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='liat' href ='/pasca-perencanaan/viewDokumen/" . $id . "'  ><i class='fas fa-eye'></i></a> ",

            );
            array_push($data, $row);
        }

        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    /**
     * menampilkan file didalam template dokumen (folder)
     * 
     */

    public function viewDokumen($id)
    {
        $data['id_gabungan'] = $id;
        $id = try_decrypt($id);
        // dd($id);
        $id = explode('|', $id);
        $data['id_template'] = encrypt($id[1]);
        $data['id_pasca_perencanaan'] = encrypt($id[0]);
        $template = Template::find(try_decrypt($data['id_template']));
        $nama_template = $template->nama_template;
        $data['title'] = " " . $nama_template;
        // dd($id);

        return view("pasca_perencanaan.viewDokumen", $data);
    }


    /**
     * Tabel file dokumen per template (isi folder)
     * 
     */

    public function tabelDokumen(Request $request)
    {

        $data = array();
        $draw = $request["draw"];
        $start = $request->get('start');
        $recordsTotal = 0;
        $recordsFiltered = 0;
        $filter = $request->get('search');
        $limit = is_null($request["length"]) ? 25 : $request["length"];
        $search = (isset($filter['value'])) ? strtolower($filter['value']) : false;
        $offset = is_null($request["start"]) ? 0 : $request["start"];
        $dirs = array("asc", "desc");
        $id_template = try_decrypt($request->id_template);
        $id_pasca_perencanaan = try_decrypt($request->id_pasca_perencanaan);
        // dd($id_pasca_perencanaan);
        // $id_kode         = $id_kode->id;
        // $id_kode         = 14;
        $no = ($start == 0) ? 0 : $start;
        $auth = auth()->user();

        $original_name = $request['columns'][1]['search']['value'];
        $created_at = $request['columns'][2]['search']['value'];
        $updated_by = $request['columns'][3]['search']['value'];

        // dd($id_kode);
        $query = DB::table('file')
            ->join('users', 'users.nik', '=', 'file.created_by')
            ->whereNull('file.deleted_at')
            ->where('file.id_pasca_perencanaan', $id_pasca_perencanaan)
            ->where('file.id_template', $id_template)
            ->orderBy('file.id', 'asc');

        $query = $query->select('file.*', 'users.nama as nama_user');

        if ($original_name) {
            $query = $query->where(DB::raw('lower(trim(file.original_name))'), 'like', '%' . $original_name . '%');
        }

        if ($created_at) {
            $query = $query->whereDate('file.created_at', date('Y-m-d', strtotime($created_at)));
        }

        if ($updated_by) {
            $query = $query->where(function ($subquery) use ($updated_by) {
                $subquery->where(DB::raw('lower(trim(users.nama))'), 'like', '%' . $updated_by . '%');
            });
        }

        $totalFiltered = $query->count();
        $query = $query->limit($limit);
        $query = $query->offset($offset);
        $query = $query->get();

        foreach ($query as $key => $value) {
            $id = encrypt($value->id);
            $nama = $value->nama_user;
            // make $value->created_at like 1 Januari 2021
            $value->created_at = date('d F Y', strtotime($value->created_at));
            $no++;
            $btn_download = "<a class='btn  btn-outline-success btn-sm tooltips btn-download-file' data-bs-toggle='tooltip' data-bs-placement='top' title='download' href='/pasca-perencanaan/download/" . $id . "'><i class='fa fa-download'></i></a>";
            $btn_delete = "<a class='btn  btn-outline-danger btn-outline tooltips mx-1 btn-sm btn-delete-file tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='hapus' data-id='" . $id . "' ><i class='fas fa-trash'></i></a> ";
            if (roleWhatNew(auth()->user()->roles_id) == 'bpo') {
                $aksi = $btn_download;
            } else if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti') {
                $aksi = $btn_download . $btn_delete;
            }
            $row = array(
                'no' => $no,
                'nama_file' => $value->nama_file,
                'original_name' => $value->original_name,
                'created_at' => $value->created_at,
                'updated_by' => $nama,
                'aksi' => $aksi,
            );
            array_push($data, $row);
        }

        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }



    /**
     * function upload multiple file
     * 
     */

    public function uploadFile(Request $request)
    {
        $messages = [
            'file.required' => 'Please select file to upload',
            'file.*.mimes' => 'Invalid file format. Only CSV, XLS, XLSX, PDF, DOCX, PPTX files are allowed.',
        ];

        $validator = Validator::make($request->all(), [
            'file' => 'required|array',
            'file.*' => 'mimes:csv,xls,xlsx,pdf,docx,pptx',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $auth = auth()->user();
        $id_template = try_decrypt($request->id_template);
        $id_pasca_perencanaan = try_decrypt($request->id_pasca_perencanaan);

        $nama_template = Template::find($id_template)->nama_template;

        DB::beginTransaction();
        try {
            $files = $request->file('file');
            foreach ($files as $file) {
                $original_name = $file->getClientOriginalName();
                $nama_file = 'file-aplikasi-' . Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/upload/dokumen/';
                $file->move($destinationPath, $nama_file);
                $query = DB::table('file')->insert([
                    'id_template' => $id_template,
                    'id_pasca_perencanaan' => $id_pasca_perencanaan,
                    'original_name' => $original_name,
                    'nama_file' => $nama_file,
                    'created_by' => $auth->nik,
                    'updated_by' => $auth->nik,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $is_done = $this->is_done($id_pasca_perencanaan);
            }
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'File berhasil diupload',
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'File upload failed',
                'errors' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * function download file
     * 
     */

    public function downloadFile($id): BinaryFileResponse
    {
        $idfile = try_decrypt($id);
        $data = DB::table('file')->where('id', $idfile)->first();
        $original_name = $data->original_name;

        // dd($nama_template);
        $id_pasca_perencanaan = $data->id_pasca_perencanaan;
        $pasca_perencanaan = DB::table('pasca_perencanaan')->where('id', $id_pasca_perencanaan)->first();
        $id_formulirperencanaan = $pasca_perencanaan->id_formulir_perencanaan;
        // dd($id_formulirperencanaan);

        $namafile = $data->nama_file;
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $id_formulirperencanaan)->first();
        $nama_aplikasi = $nama_aplikasi->nama_aplikasi;

        $id_template = $data->id_template;
        $id_template = DB::table('template')->where('id', $id_template)->first();
        $nama_template = $id_template->nama_template;

        // remove /, \, :, *, ?, ", <, >, | from filename
        $nama_aplikasi = preg_replace('/[\/:*?\"<>|]/', '-', $nama_aplikasi);
        $nama_template = preg_replace('/[\/:*?\"<>|]/', '-', $nama_template);
        $original_name = preg_replace('/[\/:*?\"<>|]/', '-', $original_name);

        $newname = $nama_aplikasi . '-' . $nama_template . '-' . $original_name;
        // dd($newname);
        // if file not found in folder public/upload/dokumen
        if (!File::exists(public_path('upload/dokumen/' . $namafile . ''))) {
            abort(404);
        }

        return response()->download(public_path('upload/dokumen/' . $namafile . ''), $newname);
    }



    /**
     * function hapus file
     * 
     */

    public function hapusFile(Request $request)
    {
        $idfile = try_decrypt($request->id);
        $return["status"] = 0;
        // dd($idfile);
        DB::beginTransaction();
        try {
            $data = DB::table('file')->where('id', $idfile)->first();
            // dd($data);
            $path = public_path('upload/dokumen/' . $data->nama_file);
            // unlink file
            unlink($path);

            DB::table('file')
                ->where('id', $idfile)
                ->delete();

            $is_done = $this->is_done($data->id_pasca_perencanaan);
            $return["status"] = 1;
            DB::commit();
        } catch (Exception $e) {
            return $e->getMessage();
            $return["status"] = 2;
            DB::rollback();
        }

        return response()->json(array("status" => $return["status"], "msg" => ""));
    }


    /**
     * function download zip per template
     * 
     */

    public function downloadZIP($id)
    {

        $id = try_decrypt($id);
        // dd($id);
        $id = explode('|', $id);
        $id_template = $id[1];
        $id_pasca_perencanaan = $id[0];
        $nama_aplikasi = DB::table('pasca_perencanaan')->where('id', $id_pasca_perencanaan)->first();
        $nama_aplikasi = $nama_aplikasi->id_formulir_perencanaan;
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $nama_aplikasi)->first();
        $nama_aplikasi = $nama_aplikasi->nama_aplikasi;
        $nama_template = DB::table('template')->where('id', $id_template)->first();
        $nama_template = $nama_template->nama_template;
        $data = DB::table('file')->where('id_template', $id_template)->where('id_pasca_perencanaan', $id_pasca_perencanaan)->get();
        $ziparr = [];
        // dd(extension_loaded('zip'));
        foreach ($data as $item) {
            if (File::exists(public_path('upload/dokumen/' . $item->nama_file))) {
                $array = [];
                $path = public_path('upload/dokumen/' . $item->nama_file);
                $nama_file = $item->original_name;
                $array = [$path, $nama_file];
                array_push($ziparr, $array);
            }
        }

        $zip = new \ZipArchive();

        // remove /, \, :, *, ?, ", <, >, | from filename
        $nama_aplikasi = preg_replace('/[\/:*?\"<>|]/', '-', $nama_aplikasi);
        $nama_template = preg_replace('/[\/:*?\"<>|]/', '-', $nama_template);

        $fileName = $nama_aplikasi . '-' . $nama_template . '.zip';
        // dd($zip->open($fileName, \ZipArchive::CREATE)== TRUE);
        if ($zip->open($fileName, \ZipArchive::CREATE) == true) {

            foreach ($ziparr as $value) {
                $relativeNameInZipFile = $value[1];
                $zip->addFile($value[0], $relativeNameInZipFile);
            }

            // dd($zip);
            $zip->close();
        }

        File::move(public_path($fileName), public_path('zip/' . $fileName));

        $headers = array(
            'Content-Type' => 'application/octet-stream',
        );

        ob_end_clean();
        return response()->download(public_path('zip/' . $fileName), $fileName, ["Content-Type" => "application/zip"]);
    }


    /**
     * ==============================================================
     *                       PROGRES MINGGUAN
     * ==============================================================
     */


    /**
     * function untuk mengambil nama acronym dari pic
     * 
     */

    private function acronym($str)
    {
        // Split the string by space and get the first two parts
        $parts = array_slice(explode(' ', $str), 0, 2);

        // Extract the first character from each part and concatenate them
        $acronym = '';
        foreach ($parts as $part) {
            $acronym .= strtoupper($part[0]);
        }
        return $acronym;
    }


    /**
     * function untuk mengubah text menjadi angka
     * 
     */

    private function changeTextToNumber($str)
    {
        // loop through string and change text to number
        $sum = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            $sum += ord($str[$i]);
        }
        return $sum % 6;
    }


    /**
     * function untuk menampilkan tabel progres mingguan
     * 
     * @param Request $request
     */

    public function tabelProgress(Request $request)
    {
        $data = [];
        $draw = $request->input('draw');
        $start = $request->input('start');
        $limit = $request->input('length', 25);
        $offset = $start ?? 0;

        $id_pasca_perencanaan = try_decrypt($request->input('id'))->id;
        $no = ($start == 0) ? 0 : $start;
        $colors = ['bg-primary', 'bg-secondary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info'];

        $query = DB::table('progress_mingguan')
            ->join('kategori', 'kategori.id', '=', 'progress_mingguan.id_kategori')
            ->whereNull('progress_mingguan.deleted_at')
            ->where('progress_mingguan.id_pasca_perencanaan', $id_pasca_perencanaan)
            ->orderBy('progress_mingguan.bulan', 'desc')
            ->orderBy('progress_mingguan.minggu', 'desc')
            ->select(
                'progress_mingguan.*',
                'kategori.id as id_kategori',
                'kategori.nama_activity as nama_activity',
            );

        $search = $request->input('search.value');
        $filters = $request->input('columns');

        foreach ($filters as $filter) {
            $columnValue = $filter['search']['value'];
            $columnName = strtolower(trim($filter['data']));

            if ($columnValue != '') {
                switch ($columnName) {
                    case 'kategori':
                        $query->whereIn('id_kategori', explode(',', $columnValue));
                        break;
                    case 'bulan':
                        $query->where(DB::raw('lower(trim(progress_mingguan.bulan))'), 'like', '%' . strtolower(trim($columnValue)) . '%');
                        break;
                    case 'minggu':
                        $query->where(DB::raw('lower(trim(progress_mingguan.minggu))'), 'like', '%' . strtolower(trim($columnValue)) . '%');
                        break;
                    case 'tanggal':
                        $query->whereDate('progress_mingguan.tanggal', date('Y-m-d', strtotime($columnValue)));
                        break;
                    case 'keterangan_progres':
                        $query->where(DB::raw("lower(trim(progress_mingguan.keterangan_progress))"), "ilike", "%" . strtolower(trim($columnValue)) . "%");
                        break;
                    case 'rencana_progres':
                        $query->where(DB::raw('lower(trim(progress_mingguan.rencana_progress_selanjutnya))'), 'like', '%' . strtolower(trim($columnValue)) . '%');
                        break;
                    case 'status':
                        $query->where(DB::raw('lower(trim(progress_mingguan.status))'), 'like', '%' . strtolower(trim($columnValue)) . '%');
                        break;
                    case 'progress':
                        $query->where('progress_mingguan.progress', 'like', '%' . $columnValue . '%');
                        break;
                }
            }
        }

        $totalFiltered = $query->count();
        $query = $query->offset($offset)->limit($limit)->get();

        $pic_proyek = DB::table('pasca_perencanaan')
            ->join('bussines_analys as ba', 'ba.id', '=', 'pasca_perencanaan.ba')
            ->join('projectmanager as pm', 'pm.id', '=', 'pasca_perencanaan.pm')
            ->join('quality_assurance as qa', 'qa.id', '=', 'pasca_perencanaan.qa')
            ->join('unit_kerja as stakeholder', 'stakeholder.unitId', '=', 'pasca_perencanaan.stackholder')
            ->where('pasca_perencanaan.id', $id_pasca_perencanaan)
            ->select(
                'ba.nama_ba as ba',
                'pm.nama_pm as pm',
                'qa.nama_qa as qa',
                'stakeholder.unitName as stakeholder',
                'pasca_perencanaan.ba as ba_nik',
                'pasca_perencanaan.pm as pm_nik',
                'pasca_perencanaan.qa as qa_nik',
                'pasca_perencanaan.stackholder as stakeholder_id',
                'pasca_perencanaan.internal_id as internal_id',
                'pasca_perencanaan.vendor_id as vendor_id'
            )
            ->first();

        // mapping pic proyek ba and ba_nik, pm and pm_nik, qa and qa_nik, stakeholder and stakeholder_id
        $pic_proyek->ba = [$pic_proyek->ba, $pic_proyek->ba_nik];
        $pic_proyek->pm = [$pic_proyek->pm, $pic_proyek->pm_nik];
        $pic_proyek->qa = [$pic_proyek->qa, $pic_proyek->qa_nik];
        $pic_proyek->stakeholder = [$pic_proyek->stakeholder, $pic_proyek->stakeholder_id];

        if ($pic_proyek->vendor_id != null) {
            $pic_proyek->vendor = DB::table('vendor')->where('id', $pic_proyek->vendor_id)->select('id', 'nama_vendor')->first();
        } else {
            $pic_proyek->internal_id = explode(',', $pic_proyek->internal_id);
            $pic_proyek->internal = DB::table('internal')->whereIn('id', $pic_proyek->internal_id)->select('id', 'nama_internal')->get();
        }

        foreach ($query as $key => $value) {
            $id = encrypt($value->id);
            $no++;

            $pic = [];
            $picData = json_decode($value->pic, true);
            foreach ($picData as $value_pic) {
                $name = '';
                if (in_array($value_pic[1], ['pm', 'ba', 'qa'])) {
                    if ($value_pic[1] == 'pm') {
                        if ($value_pic[0] == $pic_proyek->pm_nik) {
                            $name = $pic_proyek->pm[0];
                        } else {
                            $name = DB::table('projectmanager')->where('id', $value_pic[0])->pluck('nama_pm')->first();
                        }
                    } else if ($value_pic[1] == 'ba') {
                        if ($value_pic[0] == $pic_proyek->ba_nik) {
                            $name = $pic_proyek->ba[0];
                        } else {
                            $name = DB::table('bussines_analys')->where('id', $value_pic[0])->pluck('nama_ba')->first();
                        }
                    } else if ($value_pic[1] == 'qa') {
                        if ($value_pic[0] == $pic_proyek->qa_nik) {
                            $name = $pic_proyek->qa[0];
                        } else {
                            $name = DB::table('quality_assurance')->where('id', $value_pic[0])->pluck('nama_qa')->first();
                        }
                    }
                } else if ($value_pic[1] == 'internal') {
                    // if value pic internal is equal with internal_id in pasca_perencanaan
                    if (in_array($value_pic[0], $pic_proyek->internal_id)) {
                        foreach ($pic_proyek->internal as $value_internal) {
                            if ($value_internal->id == $value_pic[0]) {
                                $name = $value_internal->nama_internal;
                            }
                        }
                    } else {
                        $name = DB::table('internal')->where('id', $value_pic[0])->pluck('nama_internal')->first();
                    }
                } else if ($value_pic[1] == 'vendor') {
                    if ($value_pic[0] == $pic_proyek->vendor_id) {
                        $name = $pic_proyek->vendor->nama_vendor;
                    } else {
                        $name = DB::table('vendor')->where('id', $value_pic[0])->pluck('nama_vendor')->first();
                    }
                } else {
                    $name = $value_pic[0];
                }

                if (!empty($name)) {
                    $color = $colors[$this->changeTextToNumber($this->acronym($name))];
                    $pic[] = '<div class="avatar-group-item"><a href="javascript: void(0);" class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="' . $name . '"><div class="avatar-xs"><span class="avatar-title rounded-circle ' . $color . ' text-white font-size-10">' . $this->acronym($name) . '</span></div></a></div>';
                }
            }

            $str = '<div class="container d-flex justify-content-center" style="width: 100%; ">';
            $str .= '<div class="avatar-group">';
            $str .= implode('', $pic);
            $str .= '</div>';
            $str .= '</div>';

            $value->tanggal = date('d F Y', strtotime($value->tanggal));
            if (roleWhatNew(auth()->user()->roles_id) == 'bpo') {
                $aksi = '';
            } else if (roleWhatNew(auth()->user()->roles_id) == 'admin-ti') {
                $aksi = "<a class='btn  btn-outline-warning btn-sm btn-edit-progress tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='edit' data-id='" . $id . "'  ><i class='fas fa-pencil-alt'></i></a>
                <a class='btn  btn-outline-danger btn-outline tooltips mx-1 btn-sm btn-delete-progress tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='hapus' data-id='" . $id . "' ><i class='fas fa-trash'></i></a>";
            }
            $row = [
                'no' => $no,
                'kategori' => $value->nama_activity,
                'bulan' => $value->bulan,
                'minggu' => $value->minggu,
                'tanggal' => $value->tanggal,
                'keterangan_progress' => $value->keterangan_progress,
                'rencana_progress_selanjutnya' => $value->rencana_progress_selanjutnya,
                'pic' => $str,
                'status' => $value->status,
                'progress' => $value->progress,
                'aksi' => $aksi,
            ];

            $data[] = $row;
        }

        $response = [
            'draw' => intval($draw),
            'recordsTotal' => $totalFiltered,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ];

        return response()->json($response);
    }


    /**
     * get sum progres kategori
     * 
     * @param Request $request
     */

    public function getProgress(Request $request)
    {
        $sum = 0;
        $progress = DB::table('progress_mingguan')->where('id_kategori', $request->id)->whereNull('deleted_at')->get();
        if ($request->id_progress == '' || $request->id_progress == null) {
            foreach ($progress as $key => $value) {
                // cast to float
                $sum += (float) $value->progress;
            }
        } else {
            foreach ($progress as $key => $value) {
                // cast to float
                $sum += (float) $value->progress;
            }
            $progress_now = DB::table('progress_mingguan')->where('id', try_decrypt($request->id_progress))->whereNull('deleted_at')->first();
            $sum -= (float) $progress_now->progress;
        }
        return response()->json($sum);
    }

    public function getDetailProgress(Request $request)
    {
        $id_pasca = try_decrypt($request->id_pasca);
        $id_pasca = $id_pasca->id;
        $progress = DB::table('kategori')->where('id_pasca_perencanaan', $id_pasca)->get();
        // get progress from table progress_mingguan where id_kategori = id_kategori in table kategori if progress_mingguan is null then progress = 0 if have same id_kategori in table progress_mingguan then sum progress
        foreach ($progress as $key => $value) {
            $progress_mingguan = DB::table('progress_mingguan')->where('id_kategori', $value->id)->get();
            $sum = 0;
            foreach ($progress_mingguan as $key => $value) {
                $sum += (float) $value->progress;
            }
            $value->progress = $sum;
        }
        dd($progress);
        return response()->json($progress);
    }


    /**
     * get rencana progres selanjutnya
     * 
     * @param Request $request
     */

    public function getRencanaProgress(Request $request)
    {
        $id_pasca = try_decrypt($request->id_pasca);
        $id_pasca = $id_pasca->id;

        // take rencaan progress from table progress_mingguan where column tanggal is last insert
        $rencana = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id_pasca)->orderBy('tanggal', 'desc')->first();
        if ($rencana == null) {
            $rencana = '';
        } else {
            $rencana = $rencana->rencana_progress_selanjutnya;
        }
        return response()->json($rencana);
    }


    /**
     * menyimpan progress mingguan
     * 
     * @param Request $request
     */

    public function storeProgress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kategori' => 'required',
            'progres' => 'required',
            'keterangan' => 'required',
            'rencana' => 'required',
            'week' => 'required',
            'pic' => 'required|array',
            'status' => 'required',
            'tanggal' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json('validation_failed');
        }

        $kategori = $request->kategori;
        $progress = $request->progres;
        $keterangan = strip_tags($request->keterangan);
        $rencana = strip_tags($request->rencana);
        $tgl_week = $request->week;
        $date_parts = explode(' - ', $tgl_week);
        $date_str = $date_parts[0];
        $date = DateTime::createFromFormat('d M, Y', $date_str);

        if ($date === false) {
            return response()->json('failed');
        }

        $formatted_date = $date->format('F Y');
        $week_number = explode(' ', $date_parts[1])[1];

        $id_pasca_perencanaan = try_decrypt($request->id_pasca);
        $id_pasca_perencanaan = $id_pasca_perencanaan->id;
        $pic = $request->pic;

        foreach ($pic as $key => $value) {
            $value = explode('_', $value);
            if ($value[1] == 'pm' || $value[1] == 'ba' || $value[1] == 'qa') {
                // $value[0] = try_decrypt($value[0]);
            }
            $pic[$key] = [$value[0], $value[1]];
        }
        $pic = json_encode($pic);
        $status = $request->status;
        $response_status = 'failed';

        $sum_progress = DB::table('progress_mingguan')
            ->where('id_pasca_perencanaan', $id_pasca_perencanaan)
            ->where('id_kategori', $kategori)
            ->sum('progress');
        $sum_progress += $progress;

        if ($sum_progress > 100) {
            $response_status = 'over';
        }

        $tanggal = DateTime::createFromFormat('d M, Y', $request->tanggal)->format('Y-m-d');

        $data = [
            'id_pasca_perencanaan' => $id_pasca_perencanaan,
            'id_kategori' => $kategori,
            'keterangan_progress' => $keterangan,
            'rencana_progress_selanjutnya' => $rencana,
            'status' => $status,
            'pic' => $pic,
            'progress' => $progress,
            'tanggal' => $tanggal,
            'bulan' => $formatted_date,
            'minggu' => $week_number,
            'created_by' => auth()->user()->nik,
            'updated_by' => auth()->user()->nik,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'deleted_at' => null,
        ];

        DB::beginTransaction();
        try {
            $query = DB::table('progress_mingguan')->insert($data);
            $query = DB::table('kategori')
                ->where('id', $kategori)
                ->select('progres_rencana')
                ->first();
            $query = $query->progres_rencana;
            $sum = (float) $query + (float) $progress;
            $query = DB::table('kategori')
                ->where('id', $kategori)
                ->update([
                    'progres_rencana' => $sum,
                    'updated_by' => auth()->user()->nik,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            $is_done = $this->is_done($id_pasca_perencanaan);
            $response_status = 'success';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            $response_status = 'failed';
        }

        return response()->json($response_status);
    }

    /**
     * function untuk menampilkan progres mingguan (edit)
     * 
     *@param Request $request
     */

    public function editProgress(Request $request)
    {
        $id_progressmingguan = try_decrypt($request->id_progressmingguan);
        $data['status'] = 'success';
        try {
            $data['data'] = DB::table('progress_mingguan')->where('id', $id_progressmingguan)->first();
            // dd($data['data']);
            $data['data']->id = encrypt($data['data']->id);
            $data['data']->pic = json_decode($data['data']->pic);
            $newArr = array_map(function ($elem) {
                return $elem[0] . '_' . $elem[1];
            }, $data['data']->pic);
            $data['data']->pic = $newArr;
            $tanggal = DateTime::createFromFormat('Y-m-d', $data['data']->tanggal);
            $data['data']->tanggal = $tanggal->format('d M, Y');
            $data['sum'] = DB::table('progress_mingguan')->where('id_kategori', $data['data']->id_kategori)->wherenull('deleted_at')->sum('progress');
        } catch (\Throwable $th) {
            $data['status'] = 'error';
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    /**
     * function untuk mengupdate progres mingguan
     * 
     * @param Request $request
     */

    public function updateProgress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'progres' => 'required',
            'keterangan' => 'required',
            'rencana' => 'required',
            'week' => 'required',
            'pic' => 'required|array',
            'status' => 'required',
            'tanggal' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json('validation_failed');
        }

        $progress = $request->progres;
        $keterangan = strip_tags($request->keterangan);
        $rencana = strip_tags($request->rencana);
        $tgl_week = $request->week;
        $date_parts = explode(' - ', $tgl_week);
        $date_str = $date_parts[0];
        $date = DateTime::createFromFormat('d M, Y', $date_str);

        if ($date === false) {
            return response()->json('failed');
        }

        $formatted_date = $date->format('F Y');
        $week_number = explode(' ', $date_parts[1])[1];

        $id = try_decrypt($request->id);
        $id_pasca = try_decrypt($request->id_pasca);
        $pic = $request->pic;

        foreach ($pic as $key => $value) {
            $value = explode('_', $value);
            $pic[$key] = [$value[0], $value[1]];
        }
        $pic = json_encode($pic);
        $status = $request->status;
        $response_status = 'failed';

        $sum_progress = DB::table('progress_mingguan')
            ->where('id_pasca_perencanaan', $id_pasca->id)
            ->where('id_kategori', $request->kategori)
            ->whereNull('deleted_at')
            ->sum('progress');

        $sum_progress += $progress;

        if ($sum_progress > 100) {
            $response_status = 'over';
        }

        $data = [
            'id_pasca_perencanaan' => $id_pasca->id,
            'id_kategori' => $request->kategori,
            'keterangan_progress' => $keterangan,
            'rencana_progress_selanjutnya' => $rencana,
            'status' => $status,
            'pic' => $pic,
            'progress' => $progress,
            'tanggal' => date('Y-m-d', strtotime($request->tanggal)),
            'bulan' => $formatted_date,
            'minggu' => $week_number,
            'created_by' => auth()->user()->nik,
            'updated_by' => auth()->user()->nik,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'deleted_at' => null,
        ];

        DB::beginTransaction();
        try {
            $query = DB::table('progress_mingguan')->where('id', $id)->update($data);
            $progress = DB::table('progress_mingguan')->where('id_kategori', $request->kategori)->whereNull('deleted_at')->sum('progress');
            $query = DB::table('kategori')->where('id', $request->kategori)->update([
                'progres_rencana' => $progress,
                'updated_by' => auth()->user()->nik,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $is_done = $this->is_done($id_pasca->id);
            $response_status = 'success';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            $response_status = 'failed';
        }

        return response()->json($response_status);
    }

    /**
     * function untuk menghapus progres mingguan
     * 
     * @param Request $request
     */

    public function hapusProgress(Request $request)
    {
        $idprogress = try_decrypt($request->id);
        $status = 0;
        // dd($idfile);
        DB::beginTransaction();
        try {
            $progres = DB::table('progress_mingguan')->where('id', $idprogress)->first();

            // min column progress in table kategori
            $kategori = DB::table('kategori')->where('id', $progres->id_kategori)->first();
            $progress = $kategori->progres_rencana - $progres->progress;
            $query = DB::table('kategori')->where('id', $progres->id_kategori)->update([
                'progres_rencana' => $progress,
                'updated_by' => auth()->user()->nik,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $query = DB::table('progress_mingguan')->where('id', $idprogress)->delete();
            $status = 1;
            $is_done = $this->is_done($progres->id_pasca_perencanaan);
            DB::commit();
        } catch (Exception $e) {
            $status = 2;
            DB::rollback();
            return $e;
        }

        return response()->json($status);
    }

    /**
     * function untuk menampilkan progres dari aplikasi
     * 
     * @param Request $request
     */
    public function getProgressAplikasi(Request $request)
    {
        $id = try_decrypt($request->id)->id;
        $count_act = DB::table('kategori')->where('id_pasca_perencanaan', $id)->count();
        $sum_progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->sum('progress');
        $sum = round($sum_progress / $count_act, 2);
        return response()->json($sum);
    }


    /**
     * ==============================================================
     *                       SCURVE DIAGRAM
     * ==============================================================
     */


    /**
     * function untuk menghitung sumproduct
     * 
     * @param array $array1
     * @param array $array2
     */

    private function sumproduct($array1, $array2)
    {
        $sum = 0;
        for ($i = 0; $i < count($array1); $i++) {
            $sum += $array1[$i] * $array2[$i];
        }
        $sum = round($sum / 100, 2);
        return $sum;
    }


    /**
     * function untuk menghitung jumlah minggu
     * 
     * @param array $array
     */

    private function get_weeks($week_strings)
    {
        // Initialize array to hold the weeks
        $weeks = array();

        // Loop through the weeks
        foreach ($week_strings as $week_string) {
            // Extract the year and month from the week string
            $matches = array();
            preg_match('/^([A-Za-z]+) (\d{4}) week (\d+)$/', $week_string, $matches);
            $month = $matches[1];
            $year = $matches[2];
            $week_number = $matches[3];

            // Determine the start and end dates for the week
            switch ($week_number) {
                case 1:
                    $start = date('Y-m-01', strtotime("$year-$month-01"));
                    $end = date('Y-m-07', strtotime("$year-$month-01"));
                    break;
                case 2:
                    $start = date('Y-m-08', strtotime("$year-$month-01"));
                    $end = date('Y-m-14', strtotime("$year-$month-01"));
                    break;
                case 3:
                    $start = date('Y-m-15', strtotime("$year-$month-01"));
                    $end = date('Y-m-21', strtotime("$year-$month-01"));
                    break;
                case 4:
                    $start = date('Y-m-22', strtotime("$year-$month-01"));
                    $end = date('Y-m-t', strtotime("$year-$month-01"));
                    break;
            }

            // Add the start and end dates to the weeks array
            $weeks[] = array($start, $end);
        }

        // Return the weeks array
        return $weeks;
    }

    /**
     * function untuk menghitung cumulative array
     * 
     * @param array $array
     */

    private function cumulative($array)
    {
        $cumulative = array();
        $sum = 0;
        foreach ($array as $value) {
            $sum += $value;
            $cumulative[] = $sum;
        }
        return $cumulative;
    }


    /**
     * function untuk menggabungkan array
     * 
     * @param array $array
     */

    private function mergeArrays($arr)
    {
        $result = array();

        foreach ($arr as $subarr) {
            $key = $subarr[0];
            $value = $subarr[1];

            if (isset($result[$key])) {
                $result[$key] += $value;
            } else {
                $result[$key] = $value;
            }
        }

        return array_values($result);
    }

    /**
     * function untuk menghitung s curve
     * 
     * @param Request $request
     */

    public function getSCurve(Request $request)
    {
        $id = try_decrypt($request->id_pasca_perencanaan)->id;
        // $id = 52;
        $month_count = DB::table('pasca_perencanaan')->where('id', $id)->select('tanggal_mulai', 'tanggal_selesai')->first();
        // take last progress in table progress_mingguan
        $progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->orderBy('tanggal', 'desc')->first();
        // cek tanggal selesai > progress
        if ($progress == null) {
            $progress = new \stdClass();
            $progress->tanggal = $month_count->tanggal_mulai;
        }
        if ($month_count->tanggal_selesai < $progress->tanggal) {
            $month_count->tanggal_selesai = date('Y-m-d', strtotime($progress->tanggal . "+1 month"));
        }
        $bobot = DB::table('kategori')->where('id_pasca_perencanaan', $id)->select('bobot')->orderBy('id', 'asc')->get()->pluck('bobot');
        $month_count = $this->count_week($month_count->tanggal_mulai, $month_count->tanggal_selesai);
        $month_count = $this->get_weeks($month_count);
        $data['rencana'] = array();
        $data['rencana_cumulative'] = array();
        $data['realisasi'] = array();
        $data['realisasi_cumulative'] = array();
        $data['deviasi'] = array();
        $data['deviasi_cumulative'] = array();
        $sum_bobot = DB::table('kategori')->where('id_pasca_perencanaan', $id)->whereNull('deleted_at')->select('bobot', 'tanggal_selesai')->orderBy('id', 'asc')->get();
        $progres = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $id)->whereNull('deleted_at')->orderBy('id', 'asc')->get();

        foreach ($month_count as $key => $value) {
            $month_count[$key] = array($value[0], $value[1]);
            // Rencana
            $rencana = [];
            foreach ($sum_bobot as $key2 => $value2) {
                if ($value2->tanggal_selesai >= $value[0] && $value2->tanggal_selesai <= $value[1]) {
                    $rencana[$key2] = 100;
                } else {
                    $rencana[$key2] = 0;
                }
            }

            $array_rencana = $this->sumproduct($rencana, $bobot);
            $data['rencana'][$key] = $array_rencana;

            // // Realisasi
            $realisasi = clone $progres;
            foreach ($realisasi as $key2 => $value2) {
                if ($value2->tanggal >= $value[0] && $value2->tanggal <= $value[1]) {
                    $realisasi[$key2] = array($value2->id_kategori, $value2->progress);
                } else {
                    $realisasi[$key2] = array($value2->id_kategori, 0);
                }
            }
            $realisasi = $this->mergeArrays($realisasi);
            $array_realisasi = $this->sumproduct($realisasi, $bobot);
            $data['realisasi'][$key] = $array_realisasi;
        }

        // Deviasi
        foreach ($data['rencana'] as $key => $value) {
            $data['deviasi'][$key] = round($data['realisasi'][$key] - $data['rencana'][$key], 2);
        }
        $data['rencana_cumulative'] = $this->cumulative($data['rencana']);
        $data['realisasi_cumulative'] = $this->cumulative($data['realisasi']);
        $data['deviasi_cumulative'] = $this->cumulative($data['deviasi']);
        $data['categories'] = $month_count;
        // change $data['categories'] to number 1,2,3,4,5,6,7,8,9,10,11,12
        foreach ($data['categories'] as $key => $value) {
            $data['categories'][$key] = $key + 1;
        }

        return response()->json($data);
    }



    /**
     * ==============================================================
     *                       EXPORT EXCEL
     * ==============================================================
     */

    /**
     * function untuk export excel pasca perencanaan
     * 
     * @param Request $request
     */

    public function exportPasca()
    {
        return Excel::download(new PascaPerencanaanExport, 'Pasca Perencanaan.xlsx');
    }

    /**
     * function untuk export excel detail timeline
     * 
     * @param Request $request
     */

    public function exportTimeline($id)
    {
        $id = try_decrypt($id)->id;
        $pasca_perencanaan = DB::table('pasca_perencanaan')->where('id', $id)->select('id_formulir_perencanaan')->first();
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $pasca_perencanaan->id_formulir_perencanaan)->select('nama_aplikasi')->first();
        return Excel::download(new TimelineExport($id), 'timeline aplikasi ' . $nama_aplikasi->nama_aplikasi . '.xlsx');
    }

    /**
     * function untuk export excel folder file
     * 
     * @param Request $request
     */

    public function exportFolderFile($id)
    {
        $id = try_decrypt($id)->id;
        $pasca_perencanaan = DB::table('pasca_perencanaan')->where('id', $id)->select('id_formulir_perencanaan')->first();
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $pasca_perencanaan->id_formulir_perencanaan)->select('nama_aplikasi')->first();
        return Excel::download(new FolderFileExport($id), 'folder file aplikasi ' . $nama_aplikasi->nama_aplikasi . '.xlsx');
    }


    /**
     * function untuk export excel upload file
     * 
     * @param Request $request
     */

    public function exportUploadFile($id, $id_template)
    {
        $id = try_decrypt($id);
        $id_template = try_decrypt($id_template);
        $pasca_perencanaan = DB::table('pasca_perencanaan')->where('id', $id)->select('id_formulir_perencanaan')->first();
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $pasca_perencanaan->id_formulir_perencanaan)->select('nama_aplikasi')->first();
        $nama_template = DB::table('template')->where('id', $id_template)->select('nama_template')->first();
        $cleaned_nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "-", $nama_template->nama_template);
        $cleaned_nama_aplikasi = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "-", $nama_aplikasi->nama_aplikasi);
        return Excel::download(new UploadFileExport($id, $id_template), $cleaned_nama_template . ' aplikasi ' . $cleaned_nama_aplikasi . '.xlsx');
    }


    /**
     * function untuk export excel progres mingguan
     * 
     * @param Request $request
     */
    public function exportProgresMingguan($id)
    {
        $id = try_decrypt($id);
        $nama_aplikasi = DB::table('formulir_perencanaan')->where('id', $id->id_formulir_perencanaan)->select('nama_aplikasi')->first();
        return Excel::download(new ProgresMingguanExport($id->id), 'progres mingguan aplikasi ' . $nama_aplikasi->nama_aplikasi . '.xlsx');
    }
}
