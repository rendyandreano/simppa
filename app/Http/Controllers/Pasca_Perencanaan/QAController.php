<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use App\Exports\PascaPerencanaan\Master\QualityAssuranceExport;
use App\Models\QA;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Maatwebsite\Excel\Facades\Excel;

class QAController extends Controller
{
    public function __construct()
    {
       $this->middleware("auth");
    } 

    public function index()
    {
        $qa= QA::all();
        return view("pasca_perencanaan.quality_assurance.qa", $qa);
        
    }

    public function getQA(Request $request)
    {
        $data = [];
        $draw = $request->input("draw");
        $start = $request->input('start');
        $filter = $request->input('search');
        $search = isset($filter['value']) ? strtolower($filter['value']) : false;
        $limit = $request->input("length", 25);
        $offset = $request->input("start", 0);
        $no = ($start == 0) ? 0 : $start;
    
        $nama_qa = $request->input('columns.1.search.value');
        $perusahaan = $request->input('columns.2.search.value');
        $jabatan = $request->input('columns.3.search.value');
        $no_tlp = $request->input('columns.4.search.value');
    
        $query = QA::whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->when($nama_qa, function ($q) use ($nama_qa) {
                return $q->where(DB::raw("lower(trim(nama_qa))"), 'like', '%' . strtolower(trim($nama_qa)) . '%');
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
                'nama_qa' => $value->nama_qa,
                'perusahaan' => $value->perusahaan,
                'jabatan' => $value->jabatan,
                'no_tlp' => $value->no_tlp,
                'aksi' => $action
            ];
        });
    
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;
    
        return response()->json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_qa' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_tlp' => 'required|string|max:255',
            'aktif' => 'required',
        ]);
    
        try {
            $qa = new QA();
            $qa->nama_qa = strip_tags($request->nama_qa);
            $qa->perusahaan = strip_tags($request->perusahaan);
            $qa->jabatan = strip_tags($request->jabatan);
            $qa->no_tlp = strip_tags($request->no_tlp);
            $qa->aktif = $request->aktif;
            $qa->created_at = date('Y-m-d H:i:s');
            $qa->save();
    
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
    
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    

    public function edit(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
    
        try {
            $id = decrypt($request->id);
            $data = [
                'status' => 1,
                'data' => QA::findOrFail($id),
            ];
    
            return response()->json($data);
    
        } catch (Exception $e) {
            return response()->json([
                'status' => 2,
                'message' => $e->getMessage(),
            ]);
        }
    }
    

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'nama_qa' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);
    
        $id = $request->id;
        $nama_qa = strip_tags($request->nama_qa);
        $perusahaan = strip_tags($request->perusahaan);
        $jabatan = strip_tags($request->jabatan);
        $no_tlp = strip_tags($request->no_tlp);
        $aktif = strip_tags($request->aktif);
    
        try {
            $query = QA::where('id', $id)->update([
                'nama_qa' => $nama_qa,
                'perusahaan' => $perusahaan,
                'jabatan' => $jabatan,
                'no_tlp' => $no_tlp,
                'aktif' => $aktif,
                'updated_at' => date('Y-m-d H:i:s')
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
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
    
        $id = decrypt($request->id);
    
        try {
            $query = QA::where('id', $id)->update([
                'deleted_at' => date('Y-m-d H:i:s')
            ]);
    
            if ($query) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil dihapus'
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data gagal dihapus'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }    

    public function exportQualityAssurance(){
        return Excel::download(new QualityAssuranceExport, 'Quality Assurance.xlsx');
    }
    
}
