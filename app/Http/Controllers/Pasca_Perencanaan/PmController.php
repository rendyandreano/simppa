<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use App\Exports\PascaPerencanaan\Master\ProjectManagerExport;
use App\Models\PM;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Maatwebsite\Excel\Facades\Excel;

class PmController extends Controller
{
    public function __construct()
    {
       $this->middleware("auth");
    } 

    public function index()
    {
        $pm= PM::all();
        return view("pasca_perencanaan.project_manager.pm", $pm);
        
    }
    
    public function getPM(Request $request)
    {
        $data = array();
        $draw = $request["draw"];
        $start = $request->get('start');
        $recordsTotal = 0;
        $recordsFiltered = 0;
        $filter = $request->get('search');
        $search = isset($filter['value']) ? strtolower($filter['value']) : false;
        $limit = is_null($request["length"]) ? 25 : $request["length"];
        $offset = is_null($request["start"]) ? 0 : $request["start"];
        $dirs = array("asc", "desc");
        $id_kode = $request->id;
        $no = ($start == 0) ? 0 : $start;
        $auth = auth()->user();
    
        $nama_pm = $request['columns'][1]['search']['value'];
        $perusahaan = $request['columns'][2]['search']['value'];
        $jabatan = $request['columns'][3]['search']['value'];
        $no_tlp = $request['columns'][4]['search']['value'];
    
        $query = PM::whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->when($nama_pm, function ($q) use ($nama_pm) {
                return $q->where(DB::raw("lower(trim(nama_pm))"), 'like', '%' . strtolower(trim($nama_pm)) . '%');
            })
            ->when($perusahaan, function ($q) use ($perusahaan) {
                return $q->where(DB::raw("lower(trim(perusahaan))"), 'like', '%' . strtolower(trim($perusahaan)) . '%');
            })
            ->when($jabatan, function ($q) use ($jabatan) {
                return $q->where(DB::raw("lower(trim(jabatan))"), 'like', '%' . strtolower(trim($jabatan)) . '%');
            })
            ->when($no_tlp, function ($q) use ($no_tlp) {
                return $q->where(DB::raw("lower(trim(no_tlp))"), 'like', '%' . strtolower(trim($no_tlp)) . '%');
            });
    
        $totalFiltered = $query->count();
        $query = $query->limit($limit)
            ->offset($offset)
            ->get();
    
        $data = $query->map(function ($value) use (&$no) {
            $no++;
            $id = encrypt($value->id);
            $edit = "<button class='btn  btn-outline-warning btn-sm btn-edit'id='edit-developer' data-id='" . $id . "' data-nama='" . $value->nama . "' data-tgl_awal='" . $value->tgl_awal . "' data-tgl_akhir='" . $value->tgl_akhir . "' data-aktif='" . $value->status . "' ><i class='fas fa-pencil-alt'></i></button>";
            $hapus = "<button onClick='deletefunction(this);'  class='btn  btn-outline-danger btn-sm btn-hapus' data-id='" . $id . "'><i class='fas fa-trash'></i></button>";
            $action = $edit . ' ' . $hapus;
    
            return [
                'no' => $no,
                'nama_pm' => $value->nama_pm,
                'perusahaan' => $value->perusahaan,
                'jabatan' => $value->jabatan,
                'no_tlp' => $value->no_tlp,
                'aksi' => $action
            ];
        });
    
        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;
    
        return response()->json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_pm' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_tlp' => 'required|string|max:255',
            'aktif' => 'required|boolean',
        ]);
    
        DB::beginTransaction();
    
        try {
            $pm = new PM();
            $pm->nama_pm = strip_tags($request->nama_pm);
            $pm->perusahaan = strip_tags($request->perusahaan);
            $pm->jabatan = strip_tags($request->jabatan);
            $pm->no_tlp = strip_tags($request->no_tlp);
            $pm->aktif = $request->aktif;
            $pm->created_at = date('Y-m-d H:i:s');
            $pm->save();
    
            $return["status"] = 'success';
            DB::commit();
        } catch (Exception $e) {
            return $e->getMessage();
            $return["status"] = 2;
            DB::rollback();
        }
    
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }
    
    public function edit(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
    
        $id = decrypt($request->id);
        $data['status'] = 1;
    
        try {
            $data['data'] = PM::find($id);
    
            if (!$data['data']) {
                throw new Exception('Data not found');
            }
        } catch (Exception $e) {
            $data['status'] = 2;
            $data['message'] = $e->getMessage();
        }
    
        return response()->json($data);
    }
    

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'nama_pm' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);
    
        $id = $request->id;
        $nama_pm = strip_tags($request->nama_pm);
        $perusahaan = strip_tags($request->perusahaan);
        $jabatan = strip_tags($request->jabatan);
        $no_tlp = strip_tags($request->no_tlp);
        $aktif = $request->aktif;
        $updated_at = date('Y-m-d H:i:s');
    
        $query = PM::where('id', $id)->update([
            'nama_pm' => $nama_pm,
            'perusahaan' => $perusahaan,
            'jabatan' => $jabatan,
            'no_tlp' => $no_tlp,
            'aktif' => $aktif,
            'updated_at' => $updated_at
        ]);
    
        if ($query) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal diupdate'
            ]);
        }
    }
    

    public function delete(Request $request)
    {
        $id = decrypt($request->id);
    
        $query = PM::where('id', $id)->update([
            'deleted_at' => date('Y-m-d H:i:s')
        ]);
    
        $status = $query ? 'success' : 'error';
        $message = $query ? 'Data berhasil dihapus' : 'Data gagal dihapus';
    
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }

    public function exportProjectManager(){
        return Excel::download(new ProjectManagerExport, 'Project Manager.xlsx');
    }
    
}
