<?php

namespace App\Http\Controllers\Informasi;

use App\Http\Controllers\Controller;
use App\Models\Perencanaanmodel;
use App\Models\PerencanaanApprovalmodel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Session;
use File;
use Image;

class InformasiProgressControler extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $auth            = auth()->user();
        $data['now']     = tgl_full(now(), 9);
        // dd(tgl_full(now(),9));
        $data['now_strtotime'] = strtotime(date('Y-m-d'));
        $data['periode'] = DB::table('ref.periode')
            ->whereNull('deleted_at')->get();
        $data['auth']  = $auth;
        $data['title'] = 'Informasi Progres';

        // dd($data);
        return view("informasi.index", $data);
    }
    public function get_table(Request $request)
    {
        $data            = array();
        $draw            = $request["draw"];
        $start           = $request->get('start');
        $recordsTotal    = 0;
        $recordsFiltered = 0;
        $filter          = $request->get('search');
        $search          = (isset($filter['value'])) ? strtolower($filter['value']) : false;
        $limit           = is_null($request["length"]) ? 25 : $request["length"];
        $offset          = is_null($request["start"]) ? 0 : $request["start"];
        $dirs            = array("asc", "desc");
        $id_kode         = $request->id;
        $no                 = ($start == 0) ? 0 : $start;
        $auth            = auth()->user();
        $nik             = $auth->nik;
        // dd(auth()->user()->pegawai);
        // dd($request->status);
        $sNumber             = $request->nomor;
        $periode             = $request->periode;
        $status_search       = $request->status;
        $jenis_aplikasi      = $request->jenis;
        $jenisajuan_search   = $request->ajuan;
        $prioritas           = $request->prioritas;
        // dd($request['columns'][2]);
        // dd($request);

        $query = new Perencanaanmodel();
        $query = $query->whereNull('deleted_at');
        $query = $query->when($sNumber, function ($query) use ($sNumber) {
            $s = $sNumber;
            return $query->where(DB::raw("nomor"), "ilike", "%" . $s . "%");
        })
            ->when($periode, function ($query) use ($periode) {
                $s = strtolower(trim($periode));
                return $query->where('periode', $s);
            })
            ->when($jenis_aplikasi, function ($query) use ($jenis_aplikasi) {
                $s = strtolower(trim($jenis_aplikasi));
                return $query->where('type_aplikasi', $s);
            })
            ->when($status_search, function ($query) use ($status_search) {
                $s = strtolower(trim($status_search));
                return $query->whereHas('perencanaan_approval_max', function ($q) use ($s) {
                    return $q->whereRaw("status = ?", array($s));
                });
            })
            ->when($jenisajuan_search, function ($query) use ($jenisajuan_search) {
                $s = strtolower(trim($jenisajuan_search));
                return $query->whereRaw("jenis_ajuan = ?", array($s));
            })
            ->when($prioritas, function ($query) use ($prioritas) {
                $s = strtolower(trim($prioritas));
                return $query->whereRaw("prioritas = ?", array($s));
            });
        $query = $query->when($id_kode, function ($query) use ($id_kode, $auth) {
            if (roleWhatNew($auth->roles_id) == 'user') {
                if (cek_vp($auth->grade) == 'USER') {
                    return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('1', '2', '3', '4', '5', '6', '7', '8'));
                    });
                } else if (cek_vp($auth->grade) == 'VP USER') {
                    return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('1', '2', '3', '4', '5', '6', '7', '8'));
                    });
                } else if (cek_vp($auth->grade) == 'SVP USER') {
                    return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('4'))
                            ->whereHas('pegawai', function ($q) use ($auth) {
                                return $q->where('superiorNik', $auth->nik)->where('grade', gradeManager());
                            });
                        // ->whereRaw('ditujukan_kepada = ?',array($auth->nik));
                    });
                }
            } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                    return $q->whereIn('status', array('1', '2', '3', '4', '5', '6', '7', '8'));
                });
            } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                    return $q->whereIn('status', array('1', '2', '3', '4', '5', '6', '7', '8'));
                });
            }
        });
        $query = $query->orderBy('created_at', 'desc');
        // $query = $query->get();
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
        $query = $query->offset($offset);
        // $query = $query->with(['user', 'role']);
        $query = $query->with(array('perencanaan_approval_max', 'periodemodel', 'UnitModel', 'perencanaan_approval_max.pegawai', 'perencanaan_approval'));
        $query = $query->get();
        $action = '';

        //        dd($query);
        foreach ($query as $key => $value) {
            $id = encrypt($value->id);
            $status = encrypt($value->perencanaan_approval_max->status);
            //            dd($status);
            $no++;
            $proses_bisnis = $value->proses_bisnis;
            $penjelasan_ruanglingkup = $value->penjelasan_ruanglingkup;
            $itmp_nama = (($value->itmp == '')) ? '-' : $value->itmp->nama;
            $itmp_id = (($value->itmp == '')) ? '' : $value->itmp->id_itmp;
            $itmp_id_parent = (($value->itmp == '')) ? '' : $value->itmp->id_parent_itmp;
            $file = '';
            // dd($itmp_nama);

            $lihat = "<a href='" . route('perencanaan.detail', $id) . "' class='btn  btn-outline-primary btn-sm btn-detail tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='lihat data ' ><i class='fas fa-eye'></i></a>";

            $kirim = "<a class='btn  btn-outline-success btn-sm btn-kirim tooltips' data-id='" . $id . "' data-unitid='" . $value->unit_id . "' data-nomor='" . $value->nomor . "' data-status='" . $status . "'  data-bs-toggle='tooltip' data-bs-placement='top' title='Kirim Pengajuan Approval ' data-delay='{'show':'5000', 'hide':'3000'}'><i class='fas fa-paper-plane'></i></a>";

            $ditolak = "<a class='btn  btn-outline-danger btn-sm btn-ditolak tooltips' data-id='" . $id . "' data-nomor='" . $value->nomor . "' data-status='" . $status . "' data-bs-toggle='tooltip' data-bs-placement='top' title='Ditolak'><i class='fas fa-times'></i></a>";
            if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                $btn_file = "<button data-id='" . $id . "' class='btn  btn-outline-success btn-sm btn-file'>upload</button><br>";
            } else {
                $btn_file = '';
            }
            if ($value->file_ba) {
                if (lokasi() == 'local') {
                    $ba = "<button type='button' style='margin-top: 5px;'  data-isi='" . $value->file_ba . "' data-url='" . asset('pdf/web/viewer.html?file=' . urlencode(asset("uploads/file_ba/" . $value->file_ba))) . "' class='btn btn-outline-secondary btn-sm btn-view'>Lihat file</button>";
                } else {
                    $ba = "<button type='button' style='margin-top: 5px;'  data-isi='" . $value->file_ba . "' data-url='" . asset('public/pdf/web/viewer.html?file=' . urlencode(asset("public/uploads/file_ba/" . $value->file_ba))) . "' class='btn btn-outline-secondary btn-sm btn-view'>Lihat file</button>";
                }
            } else {
                $ba = '';
            }


            $edit = "<button class='btn  btn-outline-warning btn-sm btn-edit tooltips' data-id='" . $id . "' data-nomor='" . $value->nomor . "' data-uraian_permintaan='" . $value->uraian_permintaan . "' data-latar_belakang='" . $value->latar_belakang . "' data-manfaat='" . $value->manfaat . "' data-tgl_pengajuan='" . $value->tgl_pengajuan . "' data-no_ext='" . $value->no_ext . "' data-nama_aplikasi='" . $value->nama_aplikasi . "' data-type_aplikasi='" . $value->type_aplikasi . "' data-id_itmp='" . $value->id_itmp . "'  data-nama_itmp='" . $itmp_nama . "' data-itmp_id='" . $itmp_id . "' data-itmp_id_parent='" . $itmp_id_parent . "' data-jenis_ajuan='" . $value->jenis_ajuan . "' data-no_pic='" . $value->no_pic . "' data-nama_pic='" . $value->nama_pic . "' data-proses_bisnis='" . $proses_bisnis . "' data-ruanglingkup='" . $value->ruanglingkup . "' data-penjelasan_ruanglingkup='" . $penjelasan_ruanglingkup . "' data-penjelasan='" . $value->penjelasan . "' data-bs-toggle='tooltip' data-bs-placement='top' data-scope_ruanglingkup='" . $value->scope_ruanglingkup . "' title='Edit Pengajuan' ><i class='fas fa-pencil-alt'></i></button>";

            $hapus = "<button onClick='deletefunction(this);'  class='btn  btn-outline-danger btn-sm btn-hapus tooltips' data-id='" . $id . "'><i class='fas fa-trash' data-bs-toggle='tooltip' data-bs-placement='top' title='Hapus Pengajuan'></i></button>";
            if (roleWhatNew($auth->roles_id) == 'user') {
                if (cek_vp($auth->grade) == 'USER') {
                    if ($id_kode == "1") {
                        if ($value->perencanaan_approval_max->status == 1 || $value->perencanaan_approval_max->status == 3) {
                            $action = $lihat . ' ' . $kirim . ' ' . $edit . ' ' . $hapus;
                        }
                    } else if ($id_kode == "2") {
                        $action = $lihat;
                    } else if ($id_kode == "3") {
                        $action = $lihat;
                    }
                } else if (cek_vp($auth->grade) == 'VP USER') {
                    if ($id_kode == "1") {
                        if ($value->perencanaan_approval_max->status == 2 || $value->perencanaan_approval_max->status == 5) {
                            $action = $lihat . ' ' . $kirim . ' ' . $ditolak;
                        }
                    } else if ($id_kode == "2") {
                        $action = $lihat;
                    } else if ($id_kode == "3") {
                        $action = $lihat;
                    }
                } else if (cek_vp($auth->grade) == 'SVP USER') {
                    if ($id_kode == "1") {
                        if ($value->perencanaan_approval_max->status == 4 || $value->perencanaan_approval_max->status == 7) {
                            $action = $lihat . ' ' . $kirim . ' ' . $ditolak;
                        }
                    } else if ($id_kode == "2") {
                        $action = $lihat;
                    } else if ($id_kode == "3") {
                        $action = $lihat;
                    }
                }
            } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                if ($id_kode == "1") {
                    if ($value->perencanaan_approval_max->status == 6) {
                        $action = $lihat . ' ' . $kirim . ' ' . $ditolak;
                        $file = $ba;
                    }
                } else if ($id_kode == "2") {
                    $action = $lihat;
                    $file = $ba;
                } else if ($id_kode == "3") {
                    $action = $lihat;
                    $file = $ba;
                }
                $action = $lihat;
            } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                if ($id_kode == "1") {
                    if ($value->perencanaan_approval_max->status == 1 || $value->perencanaan_approval_max->status == 3) {
                        $action = $lihat . ' ' . $kirim . ' ' . $edit . ' ' . $hapus;
                    }
                } else if ($id_kode == "2") {
                    $action = $lihat;
                } else if ($id_kode == "3") {
                    $action = $lihat;
                }
            }

            $periode = isset($value->periodemodel->nama) ? $value->periodemodel->nama : '-';
            $unit = isset($value->UnitModel->unitName) ? $value->UnitModel->unitName : '-';
            $nama = ($value->pegawai) ? $value->pegawai->nama . ' (' . $value->pegawai->nik . ')' : '-';
            $namaKomp = ($value->pegawai) ? $value->pegawai->namaKomp : '-';
            // dd($unit);
            $row = array(
                'no' => $no,
                'id' => $id,
                'nomor' => $value->nomor,
                'nama' => $value->nama_aplikasi,
                'periode' => $periode,
                'created_by' => $nama,
                'prioritas' => ($value->prioritas) ? prioritas_array($value->prioritas) : '-',
                'pemohon' => $value->nama_pic,
                'unit_kerja' => $unit,
                'kompartemen' => $namaKomp,
                'jenis_aplikasi' => typeaplikasi($value->type_aplikasi),
                'tgl_pengajuan' => tgl_full($value->tgl_pengajuan, 1),
                'kategori_itmp' => $itmp_nama,
                'status' => arr_status_perencanaan($value->perencanaan_approval_max->status),
                'jenis_ajuan' => ($value->jenis_ajuan) ? jenisajuan($value->jenis_ajuan) : '-',
                'file' => $file,
                'catatan' => $value->perencanaan_approval_max->keterangan,
                'aksi' => $action
            );
            array_push($data, $row);
        }

        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
