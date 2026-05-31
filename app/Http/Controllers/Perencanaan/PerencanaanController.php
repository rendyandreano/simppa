<?php

namespace App\Http\Controllers\Perencanaan;

use File;
use Image;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Perencanaanmodel;
use Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\DaftarManager;
use App\Models\Pegawai;
use App\Models\PerencanaanApprovalmodel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PerencanaanController extends Controller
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
    public function index(Request $req)
    {
        $auth            = auth()->user();
        // dd(cek_vp($auth->grade));
        $data['periode'] = DB::table('ref.periode')
            ->whereNull('deleted_at')
            ->where('status', 1)
            ->latest()
            ->first();
        //    dd($data);
        $data['periode_array'] = DB::table('ref.periode')
            ->whereNull('deleted_at')->get();
        $data['itmp_array'] = DB::table('ref.itmp')
            ->whereNull('deleted_at')->orderBy('nama', 'asc')->get();
        // dd($data['itmp_array']);
        $data['now']     = tgl_full(now(), 9);
        // dd(tgl_full(now(),9));
        $data['now_strtotime'] = strtotime(date('Y-m-d'));

        $state = 1;
        $states = array(1, 3);
        if (isset($req["state"]) && is_numeric($req["state"]) && in_array(intval($req["state"]), $states)) {
            $state = intval($req["state"]);
        }
        $data['state'] = $state;
        $data['auth']  = $auth;
        $data['title'] = 'Perencanaan Pembuatan aplikasi';

        // dd($data);
        return view("perencanaan.index_v3", $data);
    }

    public function get_table(Request $request)
    {
        // dd($request->all());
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
        // dd($auth->nik);
        $sNumber             = $request["columns.2.search.value"];
        $namaAplikasi        = $request["columns.3.search.value"];
        $status_search       = $request["columns.4.search.value"];
        $periode             = $request["columns.5.search.value"];
        $namaPemohon         = $request["columns.6.search.value"];
        $unitKerja           = $request["columns.7.search.value"];
        $kompartemen         = $request["columns.8.search.value"];
        $jenis_aplikasi      = $request["columns.9.search.value"];
        $kriteria           = $request["columns.10.search.value"];
        $kategori_itmp       = $request["columns.11.search.value"];
        $tgl_pengajuan       = $request["columns.12.search.value"];
        $jenisajuan_search   = $request["columns.13.search.value"];
        $prioritas           = $request["columns.16.search.value"];
        // dd($request['columns'][2]);
        // dd($request["columns.5.search.value"]);
        // dd($kriteria);
        // dd($request["columns.4.search.value"]);
        $cekVPManager = DaftarManager::where('nik', auth()->user()->nik)->where('status', 'VP')->first();
        $cekSVPManager = DaftarManager::where('nik', auth()->user()->nik)->where('status', 'SVP')->first();
        $query = new Perencanaanmodel();
        $query = $query->whereNull('deleted_at');
        $query = $query->when($sNumber, function ($query) use ($sNumber) {
            $s = $sNumber;
            // $s = strtolower(trim($sNumber));
            return $query->where(DB::raw("nomor"), "ilike", "%" . $s . "%");
        })
            ->when($namaAplikasi, function ($query) use ($namaAplikasi) {
                $s = strtolower(trim($namaAplikasi));
                return $query->where(DB::raw("lower(trim(nama_aplikasi))"), "ilike", "%" . $s . "%");
            })
            ->when($periode, function ($query) use ($periode) {
                $s = strtolower(trim($periode));
                return $query->where('periode', $s);
            })
            ->when($namaPemohon, function ($query) use ($namaPemohon) {
                $s = strtolower(trim($namaPemohon));
                return $query->where(DB::raw("lower(trim(nama_pic))"), "ilike", "%" . $s . "%");
                // return $query->whereHas('pegawai',function($q) use ($s){
                //     return $q->where('nik', 'ilike','%'.$s.'%')->orWhere('nama', 'ilike','%'.$s.'%');
                // });
            })
            ->when($kompartemen, function ($query) use ($kompartemen) {
                $s = strtolower(trim($kompartemen));
                // return $query->where(DB::raw("lower(trim(nama_pic))"), "ilike", "%". $s ."%");
                return $query->whereHas('pegawai', function ($q) use ($s) {
                    return $q->where('namaKomp', 'ilike', '%' . $s . '%');
                });
            })
            ->when($unitKerja, function ($query) use ($unitKerja) {
                $s = strtolower(trim($unitKerja));
                return $query->whereHas('UnitModel', function ($q) use ($s) {

                    return $q->where('unitName', 'ilike', '%' . $s . '%');
                });
            })
            ->when($jenis_aplikasi, function ($query) use ($jenis_aplikasi) {
                $s = strtolower(trim($jenis_aplikasi));
                return $query->where('type_aplikasi', $s);
            })
            ->when($kriteria, function ($query) use ($kriteria) {
                $s = strtolower(trim($kriteria));
                return $query->where('kriteria', 'ilike', '%' . $s . '%');
            })
            ->when($kategori_itmp, function ($query) use ($kategori_itmp) {
                $s = strtolower(trim($kategori_itmp));
                return $query->whereHas('itmp', function ($q) use ($s) {
                    return  $q->where('id', '=', $s);
                });
                // return $query->where('type_aplikasi',$s);
            })
            ->when($tgl_pengajuan, function ($query) use ($tgl_pengajuan) {
                $s = $tgl_pengajuan;
                // dd(tgl_full($s,2));
                return $query->whereDate('tgl_pengajuan', tgl_full($s, 2));
                // return $query->where('type_aplikasi',$s);
            })
            ->when($status_search, function ($query) use ($status_search) {
                $s = strtolower(trim($status_search));
                // dd($s);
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
        $query = $query->when($id_kode, function ($query) use ($id_kode, $auth, $cekVPManager, $cekSVPManager) {
            // dd($id_kode);
            if ($id_kode == "1") {
                // dd($auth->grade);
                if (roleWhatNew($auth->roles_id) == 'user' || $cekVPManager || $cekSVPManager) {
                    if (cek_vp($auth->grade) == 'USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->whereIn('status', array('1', '3'));
                        });
                    } else if (cek_vp($auth->grade) == 'VP USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->whereIn('status', array('5', '2'));
                        });
                    } else if (cek_vp($auth->grade) == 'SVP USER') {
                        // TODO : PROBLEM DISINI
                        return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->whereIn('status', array('4'))
                                ->whereHas('pegawai', function ($q) use ($auth) {
                                    return $q->where(function ($qo) use ($auth) {
                                        $qo->where('superiorNik', $auth->nik)
                                            ->orwhere('idKomp', $auth->pegawai->idKomp);
                                    })->where('grade', gradeManager());
                                })->orWhere('ditujukan_kepada', $auth->nik);
                        });
                    }
                } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                    return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('6'));
                    });
                } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                    return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('1', '3', '5', '2', '4', '6', '7'));
                    });
                }
            } else if ($id_kode == "2") {
                if (roleWhatNew($auth->roles_id) == 'user') {
                    if (cek_vp($auth->grade) == 'USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->whereIn('status', array('2', '4', '5', '6'));
                        });
                    } else if (cek_vp($auth->grade) == 'VP USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)
                            ->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                                return $q->whereIn('status', array('4', '5', '6'));
                            });
                    } else if (cek_vp($auth->grade) == 'SVP USER') {
                        return $query->WhereHas('perencanaan_approval', function ($q) use ($auth) {
                            return $q->whereIn('status', array('5', '6'))->whereRaw('created_by = ?', array($auth->nik));
                        });
                    }
                } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                    return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('0'));
                    });
                } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                    return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->whereIn('status', array('2', '4', '5', '6'));
                    });
                }
            } else if ($id_kode == "3") {
                if (roleWhatNew($auth->roles_id) == 'user') {
                    if (cek_vp($auth->grade) == 'USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->where('is_done', 1);
                        });
                    } else if (cek_vp($auth->grade) == 'VP USER') {
                        return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                            return $q->where('is_done', 1);
                        });
                    } else if (cek_vp($auth->grade) == 'SVP USER') {
                        return $query->WhereHas('perencanaan_approval', function ($q) use ($auth) {
                            return $q->where('is_done', 1)->whereRaw('created_by = ?', array($auth->nik));
                        });
                    }
                } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
                    return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->where('is_done', 1);
                    });
                } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                    return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
                        return $q->where('is_done', 1);
                    });
                }
            }
        });
        $query = $query->orderBy('created_at', 'desc');
        // $query = $query->get();
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
        $query = $query->offset($offset);
        // $query = $query->with(['user', 'role']);
        $query = $query->with(array('perencanaan_approval_max', 'pegawai', 'periodemodel', 'perencanaan_approval_max.pegawai', 'perencanaan_approval', 'UnitModel', 'itmp'));
        $query = $query->get();
        $action = '';
        foreach ($query as $key => $value) {
            $id = encrypt($value->id);
            $status = encrypt($value->perencanaan_approval_max->status);
            $no++;
            $proses_bisnis = $value->proses_bisnis;
            $penjelasan_ruanglingkup = $value->penjelasan_ruanglingkup;
            $itmp_nama = (($value->itmp == '')) ? '-' : $value->itmp->nama;
            $itmp_id = (($value->itmp == '')) ? '' : $value->itmp->id_itmp;
            $itmp_id_parent = (($value->itmp == '')) ? '' : $value->itmp->id_parent_itmp;
            $file = '';
            // dd($value->itmp);

            $lihat = "<a href='" . route('perencanaan.detail', $id) . "' class='btn  btn-outline-primary btn-sm btn-detail tooltips' data-bs-toggle='tooltip' data-bs-placement='top' title='lihat data ' ><i class='fas fa-eye'></i></a>";

            $kirim = "<a class='btn  btn-outline-success btn-sm btn-kirim tooltips' data-id='" . $id . "' data-unitid='" . $value->unit_id . "' data-nomor='" . $value->nomor . "' data-status='" . $status . "'  data-bs-toggle='tooltip' data-bs-placement='top' title='Kirim Pengajuan Approval ' data-delay='{'show':'5000', 'hide':'3000'}'><i class='fas fa-paper-plane'></i></a>";

            $ditolak = "<a class='btn  btn-outline-danger btn-sm btn-ditolak tooltips' data-id='" . $id . "' data-nomor='" . $value->nomor . "' data-status='" . $status . "' data-bs-toggle='tooltip' data-bs-placement='top' title='Tolak Pengajuan'><i class='fas fa-times'></i></a>";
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


            $edit = "<button class='btn  btn-outline-warning btn-sm btn-edit tooltips' data-id='" . $id . "' data-nomor='" . $value->nomor . "' data-uraian_permintaan='" . $value->uraian_permintaan . "' data-kriteria='" . $value->kriteria . "' data-nilai_kriteria='" . $value->nilai_kriteria . "' data-penjelasan_kriteria='" . $value->penjelasan_kriteria . "' data-latar_belakang='" . $value->latar_belakang . "' data-manfaat='" . $value->manfaat . "' data-tgl_pengajuan='" . $value->tgl_pengajuan . "' data-no_ext='" . $value->no_ext . "' data-nama_aplikasi='" . $value->nama_aplikasi . "' data-type_aplikasi='" . $value->type_aplikasi . "' data-id_itmp='" . $value->id_itmp . "'  data-nama_itmp='" . $itmp_nama . "' data-itmp_id='" . $itmp_id . "' data-itmp_id_parent='" . $itmp_id_parent . "' data-jenis_ajuan='" . $value->jenis_ajuan . "' data-no_pic='" . $value->no_pic . "' data-nama_pic='" . $value->nama_pic . "' data-proses_bisnis='" . $proses_bisnis . "' data-ruanglingkup='" . $value->ruanglingkup . "' data-penjelasan_ruanglingkup='" . $penjelasan_ruanglingkup . "' data-penjelasan='" . $value->penjelasan . "' data-bs-toggle='tooltip' data-bs-placement='top' data-scope_ruanglingkup='" . $value->scope_ruanglingkup . "' data-url='" . $value->url . "' title='Edit Pengajuan' ><i class='fas fa-pencil-alt'></i></button>";

            $hapus = "<button onClick='deletefunction(this);'  class='btn  btn-outline-danger btn-sm btn-hapus tooltips' data-id='" . $id . "'><i class='fas fa-trash' data-bs-toggle='tooltip' data-bs-placement='top' title='Hapus Pengajuan'></i></button>";
            if (roleWhatNew($auth->roles_id) == 'user' || $cekVPManager) {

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
                        $file = $btn_file . $ba;
                    }
                } else if ($id_kode == "2") {
                    $action = $lihat;
                    $file = $ba;
                } else if ($id_kode == "3") {
                    $action = $lihat;
                    $file = $ba;
                }
            } else if (roleWhatNew($auth->roles_id) == 'bpo') {
                if ($id_kode == "1") {
                    if ($value->perencanaan_approval_max->status == 1 || $value->perencanaan_approval_max->status == 3) {
                        $action = $lihat . ' ' . $kirim . ' ' . $edit . ' ' . $hapus;
                    } else {
                        $action = $lihat;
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
                'kriteria' => $value->kriteria,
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
        // dd($data);

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    public function updateAllDocumentBA(Request $request)
    {

        DB::beginTransaction();
        $data_file                  = array();
        // dd($request->all());

        try {
            if (!empty($_FILES['file_ba']['name'])) {

                $file = $request->file('file_ba');
                // dd($file->getClientOriginalExtension());
                $na = md5($_FILES['file_ba']['name'] . date('H:i:s'));
                $name = 'fileba-' . $na . '.' . $file->getClientOriginalExtension();
                // dd($name);
                $destinationPath = public_path('uploads/file_ba/');;
                $file->move($destinationPath, $name);

                $data_file = array(
                    'file_ba' => $name
                );
            }
            $cekIfFormIsNull = DB::table("formulir_perencanaan")->where('file_ba', null)->get();
            $simpan = array_merge($data_file);

            foreach ($cekIfFormIsNull as $key => $value) {
                $id_perencanaan = DB::table("formulir_perencanaan")->where('id', $value->id)
                    ->update(array_merge($simpan));
            }

            $return["status"] = 1;

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }

    public function updaterow(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        $id                         = try_decrypt($request->id);
        $id_periode                 = $request->id_periode;
        $itmp                       = $request->itmp;
        $prioritas                  = $request->prioritas;
        $auth                       = auth()->user();
        $data_url                   = array();
        $periode                    = array();
        $data_itmp                  = array();
        $data_prioritas             = array();
        $data_file                  = array();

        // dd($_FILES['file_ba']['name']);
        // $file = $request->file('file_ba');
        // dd($file->getClientOriginalExtension());
        try {
            if (!empty($_FILES['file_ba']['name'])) {

                $file = $request->file('file_ba');
                // dd($file->getClientOriginalExtension());
                $na = md5($_FILES['file_ba']['name'] . date('H:i:s'));
                $name = 'fileba-' . $na . '.' . $file->getClientOriginalExtension();
                // dd($name);
                $destinationPath = public_path('uploads/file_ba/');;
                $file->move($destinationPath, $name);

                $data_file = array(
                    'file_ba' => $name
                );
            }
            if ($id_periode) {
                $periode = array(
                    'periode' => $id_periode,
                );
            }
            if ($itmp) {
                $data_itmp = array(
                    'id_itmp' => $itmp,
                );
            }
            if ($prioritas) {
                $data_prioritas = array(
                    'prioritas' => $prioritas,
                );
            }
            $simpan = array_merge($periode, $data_itmp, $data_prioritas, $data_file);
            $id_perencanaan = DB::table("formulir_perencanaan")->where('id', $id)
                ->update(array_merge($simpan));

            $return["status"] = 1;

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }




    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function datatable_approval(Request $request)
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
        $id_kode         = try_decrypt($request->id);
        $no                 = ($start == 0) ? 0 : $start;
        $auth            = auth()->user();
        // dd($id_kode);
        $query = new PerencanaanApprovalmodel();
        $query = $query->whereNull('deleted_at');
        $query = $query->where('id_formulir_perencanaan', $id_kode);
        $query = $query->orderBy('created_at', 'desc');
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
        $query = $query->offset($offset);
        $query = $query->get();

        foreach ($query as $key => $value) {
            $no++;
            $row = array(
                'no' => $no,
                'nama' => $value->pegawai->nama . ' ( ' . $value->pegawai->nik . ' )',
                'jabatan' => $value->pegawai->gradeName,
                'status' => arr_status_perencanaan($value->status),
                'catatan' => $value->keterangan,
                'tanggal' => tgl_full($value->created_at, 9),
            );
            array_push($data, $row);
        }

        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        $url                        = $request->url;
        $inputNomorext              = $request->inputNomorext;
//        $inputNama                  = $request->inputNama;
        $jenis_aplikasi             = $request->jenis_aplikasi;
        $uraian_permintaan          = $request->uraian_permintaan;
        $latar_belakang             = $request->latar_belakang;
        $kriteria             = $request->kriteria;
        $nilaiKriteria             = $request->nilaiKriteria;
        $penjelasan_kriteria             = $request->penjelasan_kriteria;
        $manfaat                    = $request->manfaat;
        $tgl_pengajuan              = Carbon::now()->format('Y-m-d');
        $id_periode                 = $request->id_periode;
        $penjelasan                 = $request->penjelasan;
        $jenis_ajuan                = $request->jenis_ajuan;
        $itmp                       = $request->itmp;
        $no_pic                     = $request->no_pic;
        $nama_pic                   = $request->nama_pic_add;
        $proses_bisnis              = $request->proses_bisnis;
        $ruang_lingkup              = $request->ruang_lingkup;
        $penjelasan_ruang_lingkup   = $request->penjelasan_ruang_lingkup;
        $scope_ruanglingkup         = $request->scope_ruanglingkup;
        $auth                       = auth()->user();
        // dd($request->all());
        if ($request->jenis_ajuan == 2) {
            $regex = '/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/';
            $validation = Validator::make($request->all(), [
                'url' =>  'required|regex:' . $regex,
            ]);

            if ($validation->fails()) {
                return response()->json(array("status" => 2, "message" => "Url tidak valid"));
            }
            $url = $request->url;
        } else {
            $url = '';
        }
        if ($request->hasFile('file_brd')) {
            $request->validate([
                'file_brd' => 'mimes:pdf,ppt,pptx, max:10000'
            ]);
            $file = $request->file('file_brd');
            $na = md5($_FILES['file_brd']['name'] . date('H:i:s'));
            $destinationPath = public_path('storage/uploads/file_brd_perencanaan/');
            $brd = 'filebrd-' . $na . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $brd);
        } else {
            $brd = '';
        }

        try {
            $simpan = array(
                'scope_ruanglingkup' => $scope_ruanglingkup,
                'penjelasan_ruanglingkup' => $penjelasan_ruang_lingkup,
                'ruanglingkup' => $ruang_lingkup,
                'proses_bisnis' => $proses_bisnis,
                'nama_pic' => $nama_pic,
                'no_pic' => $no_pic,
                'url' => $url,
                'penjelasan' => $penjelasan,
                'periode' => $id_periode,
                'file_brd' => $brd,
//                'nama_aplikasi' => $inputNama,
                'uraian_permintaan' => $uraian_permintaan,
                'kriteria' => $kriteria,
                'nilai_kriteria' => $nilaiKriteria,
                'penjelasan_kriteria' => $penjelasan_kriteria,
                'latar_belakang' => $latar_belakang,
                'manfaat' => $manfaat,
                'tgl_pengajuan' => $tgl_pengajuan,
                'no_ext' => $inputNomorext,
                'type_aplikasi' => $jenis_aplikasi,
                'jenis_ajuan' => $jenis_ajuan,
                'id_itmp' => $itmp,
                'created_by' => $auth->nik,
                'unit_id' => $auth->pegawai->unit_id,
            );
            // dd($simpan);
            $id_perencanaan = DB::table("formulir_perencanaan")
                ->insertGetId($simpan);
            //TODO : insert approval


            $simpan_approval = array(
                'status' => 1,
                'ditujukan_kepada' => isset(get_nik_vp()->nik) ? get_nik_vp()->nik : '',
                'created_by' => $auth->nik,
                'id_formulir_perencanaan' => $id_perencanaan,
            );
            DB::table('formulir_perencanaan_approval')->insert($simpan_approval);
            // dd($simpan);
            $return["status"] = 1;

            DB::commit();
        } catch (\Throwable $th) {
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }

    public function send_approval(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        // dd($request);
        $id            = try_decrypt($request->id);
        $status        = try_decrypt($request->status);
        $catatan       = $request->catatan;
        $id_tolak      = $request->id_tolak;
        $unitid        = $request->unitid;
        $auth          = auth()->user();
        $data_nomor    = array();
        $is_done    = array();
        if ($catatan == '') {
            $return["status"] = 2;
            return response()->json(array("status" => $return["status"], "msg" => ""));
        }
        $cekVPManager = DaftarManager::where('nik',  $auth->nik)->where('status', 'VP')->first();
        $perencanaan = DB::table('formulir_perencanaan')->where('id', $id)
            ->first();
        if (roleWhatNew($auth->roles_id) == 'admin-ti') {
            if (!$perencanaan->file_ba) {
                $return["status"] = 3;
                return response()->json(array("status" => $return["status"], "msg" => ""));
            }
        }
        if (roleWhatNew($auth->roles_id) == 'user' || $cekVPManager != null) {
            if (cek_vp($auth->grade) == 'USER') {
                if ($status == 1) {
                    $send_status = 2;
                } else {
                    $send_status = 2;
                }
                $ditujukan_kepada = get_nik_vp()->nik;
            } else if (cek_vp($auth->grade) == 'VP USER') {

                if ($id_tolak == '1') {
                    $send_status = 3;
                    $ditujukan_kepada = $perencanaan->created_by;
                } else {
                    $send_status = 4;
                    //TODO : PROBLEM DISINI
                    $ditujukan_kepada = get_nik_svp()->nik;
                }
            } else if (cek_vp($auth->grade) == 'SVP USER') {
                if ($id_tolak == '1') {
                    $send_status = 5;
                } else {
                    $send_status = 6;
                    if (!isset($perencanaan->nomor)) {
                        $nomor = generate_nomor($unitid, $id);
                        $data_nomor = array('nomor' => $nomor);
                    }
                }

                $ditujukan_kepada = get_nik_lba();
            }
        } else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
            if ($id_tolak == '1') {
                $send_status = 7;
            } else {
                $send_status = 8;
            }
            $is_done = array(
                'is_done' => '1'
            );
            $ditujukan_kepada = $auth->pegawai->superiorNik;
        } else if (roleWhatNew($auth->roles_id) == 'bpo') {
            $send_status = 2;
            $ditujukan_kepada = get_nik_vp()->nik;
        }
        try {
            $simpan = array(
                'status' => $send_status,
                'id_formulir_perencanaan' => $id,
                'keterangan' => $catatan,
                'ditujukan_kepada' => $ditujukan_kepada,
                'created_by' => $auth->nik,
            );
            DB::table('formulir_perencanaan_approval')->insert($simpan);
            if ($data_nomor) {
                DB::table('formulir_perencanaan')->where('id', $id)->update($data_nomor);
            }
            if ($is_done) {
                DB::table('formulir_perencanaan')->where('id', $id)->update($is_done);
            }

            DB::commit();
            $return["status"] = 1;
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollback();
            $return["status"] = 2;
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Perencanaanmodel  $perencanaanmodel
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        // dd($request->id);
        $id              = try_decrypt($request->id);
        $auth            = auth()->user();
        $data['id']      = $request->id;
        $data['title']   = 'Perencanaan Pembuatan aplikasi';
        // $data['perencanaan'] = DB::table('formulir_perencanaan')
        //                        ->where('id',$id)->first();
        $Perencanaanmodel = new Perencanaanmodel();
        $Perencanaanmodel = $Perencanaanmodel->where('id', $id);
        $Perencanaanmodel = $Perencanaanmodel->first();
        if (!$Perencanaanmodel) {
            return view("error_handler.404.index");
        }
        $data['perencanaan'] = $Perencanaanmodel;
        return view("perencanaan.detail", $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Perencanaanmodel  $perencanaanmodel
     * @return \Illuminate\Http\Response
     */
    public function edit(Perencanaanmodel $perencanaanmodel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Perencanaanmodel  $perencanaanmodel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Perencanaanmodel $perencanaanmodel)
    {
        DB::beginTransaction();
        $id                         = try_decrypt($request->id);
        $inputNomorext              = $request->inputNomorext;
//        $inputNama                  = $request->inputNama;
        $jenis_aplikasi             = $request->jenis_aplikasi;
        $uraian_permintaan          = $request->uraian_permintaan;
        $kriteria             = $request->kriteria;
        $nilaiKriteria             = $request->nilaiKriteria;
        $penjelasan_kriteria             = $request->penjelasan_kriteria;
        $latar_belakang             = $request->latar_belakang;
        $manfaat                    = $request->manfaat;
        $tgl_pengajuan              = $request->tgl_pengajuan;
        $jenis_ajuan                = $request->jenis_ajuan;
        $id_periode                 = $request->id_periode;
        $penjelasan                 = $request->penjelasan;
        $itmp                       = $request->itmp;
        $url                        = $request->url;
        $no_pic                     = $request->no_pic;
        $nama_pic                   = $request->nama_pic;
        $proses_bisnis              = $request->proses_bisnis;
        $ruang_lingkup              = $request->ruang_lingkup;
        $penjelasan_ruang_lingkup   = $request->penjelasan_ruang_lingkup;
        $scope_ruanglingkup         = $request->scope_ruanglingkup;
        $auth                       = auth()->user();
        $data_url                   = array();


        if ($request->hasFile('file_brd')) {
            $request->validate([
                'file_brd' => 'mimes:pdf,ppt,pptx, max:10000'
            ]);
            $file = $request->file('file_brd');
            $na = md5($_FILES['file_brd']['name'] . date('H:i:s'));
            $destinationPath = public_path('storage/uploads/file_brd_perencanaan/');
            $brd = 'filebrd-' . $na . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $brd);
        } else {
            $brd = DB::table('formulir_perencanaan')->where('id', $id)->first()->file_brd;
        }
        // dd($request->all());
        // dd($request);
        try {
            if ($jenis_ajuan == 2) {
                $data_url = array(
                    'url' => $url
                );
            }
            $simpan = array(
                'penjelasan_ruanglingkup' => $penjelasan_ruang_lingkup,
                'scope_ruanglingkup' => $scope_ruanglingkup,
                'ruanglingkup' => $ruang_lingkup,
                'proses_bisnis' => $proses_bisnis,
                'nama_pic' => $nama_pic,
                'no_pic' => $no_pic,
                'no_ext' => $inputNomorext,
                'uraian_permintaan' => $uraian_permintaan,
//                'nama_aplikasi' => $inputNama,
                'periode' => $id_periode,
                'file_brd' => $brd,
                'type_aplikasi' => $jenis_aplikasi,
                'kriteria' => $kriteria,
                'nilai_kriteria' => $nilaiKriteria,
                'penjelasan_kriteria' => $penjelasan_kriteria,
                'latar_belakang' => $latar_belakang,
                'manfaat' => $manfaat,
                'tgl_pengajuan' => $tgl_pengajuan,
                'penjelasan' => $penjelasan,
                'jenis_ajuan' => $jenis_ajuan,
                'id_itmp' => $itmp,
            );
            $id_perencanaan = DB::table("formulir_perencanaan")->where('id', $id)
                ->update(array_merge($simpan, $data_url));

            $return["status"] = 1;

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Perencanaanmodel  $perencanaanmodel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id = try_decrypt($request->id);
        DB::beginTransaction();
        try {
            DB::table('formulir_perencanaan')
                ->where('id', $id)
                ->update(array('deleted_at' => now()));
            DB::table('formulir_perencanaan_approval')
                ->where('id_formulir_perencanaan', $id)
                ->update(array('deleted_at' => now()));
            $return["status"] = 1;
            DB::commit();
        } catch (\Throwable $th) {
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));

        // dd($id);

    }
    public function getItmp(Request $request)
    {
        $s = empty($request->search) ? null : trim(strtolower($request->search));
        $data = array();

        $res = DB::table("ref.itmp")
            ->when($s, function ($query) use ($s) {
                return $query->whereRaw("lower(nama) ilike ?", array("%" . $s . "%"));
            })
            ->orderBy("nama", "asc")
            ->get();

        foreach ($res as $v) {
            if ($v->id_parent_itmp == '') {
                $cek = $v->id_itmp;
            } else {
                $cek = $v->id_parent_itmp . '.' . $v->id_itmp;
            }
            array_push($data, array("id" => $v->id, "nama" => $v->nama, 'id_parent' => $cek));
        }
        // dd($data);
        $status = is_null($data) ? false : (count($data) > 0);

        return response()->json(compact("data"));
    }

    public function getnik(Request $request)
    {
        $s = empty($request->search) ? null : trim(strtolower($request->search));
        $data = array();
        if (!isset($s)) {
            return response()->json(compact("data"));
        }

        $res = DB::table("data_pegawai")
            ->when($s, function ($query) use ($s) {
                return $query->whereRaw("lower(nama) ilike ?", array("%" . $s . "%"))
                    ->orwhere(function ($qo) use ($s) {
                        $qo->whereRaw("lower(nik) ilike ?", array("%" . $s . "%"));
                    });
            })
            ->get();

        foreach ($res as $v) {
            if ($v->nik == '') {
                $cek = $v->nik;
            } else {
                $cek = $v->nik . '.' . $v->nik;
            }
            array_push($data, array("id" => $v->nik, "nama" => $v->nama, 'id_parent' => $cek));
        }
        $status = is_null($data) ? false : (count($data) > 0);

        return response()->json(compact("data"));
    }

    public function tab()
    {
        $data_sd = countPerencanaan('1');
        $data_s = countPerencanaan('3');
        return response()->json(['sedang_dikerjakan' => $data_sd, 'selesai' => $data_s]);
    }
}
