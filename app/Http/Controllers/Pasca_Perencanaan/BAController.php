<?php

namespace App\Http\Controllers\pasca_perencanaan;

use App\Exports\PascaPerencanaan\Master\BussinesAnalysExport;
use App\Models\BA;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Maatwebsite\Excel\Facades\Excel;

class BAController extends Controller
{
    public function __construct()
    {
       $this->middleware("auth");
    }

    public function index()
    {
        $ba= BA::all();
        return view("pasca_perencanaan.bussines_analys.ba", $ba);
        
    }

    public function getBA(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start', 0);
        $filter = $request->input('search.value');
        $search = $filter ? strtolower($filter) : false;
        $limit = $request->input('length', 25);
        $offset = $start;
        $id_kode = $request->input('id');
        $no = $start == 0 ? 0 : $start;
        $auth = auth()->user();
    
        $columns = $request->input('columns');
        $nama_ba = $columns[1]['search']['value'];
        $perusahaan = $columns[2]['search']['value'];
        $jabatan = $columns[3]['search']['value'];
        $no_tlp = $columns[4]['search']['value'];
    
        $query = BA::whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->when($nama_ba, function ($query, $nama_ba) {
                return $query->whereRaw("lower(trim(nama_ba)) like ?", ['%' . strtolower(trim($nama_ba)) . '%']);
            })
            ->when($perusahaan, function ($query, $perusahaan) {
                return $query->whereRaw("lower(trim(perusahaan)) like ?", ['%' . strtolower(trim($perusahaan)) . '%']);
            })
            ->when($jabatan, function ($query, $jabatan) {
                return $query->whereRaw("lower(trim(jabatan)) like ?", ['%' . strtolower(trim($jabatan)) . '%']);
            })
            ->when($no_tlp, function ($query, $no_tlp) {
                return $query->whereRaw("lower(trim(no_tlp)) like ?", ['%' . strtolower(trim($no_tlp)) . '%']);
            });
    
        $totalFiltered = $query->count();
        $query = $query->limit($limit)->offset($offset)->get();
        
        $data = $query->map(function ($value) use (&$no) {
            $no++;
            $id = encrypt($value->id);
            $edit = "<button class='btn btn-outline-warning btn-sm btn-edit' id='edit-developer' data-id='".$id."' data-nama='".$value->nama."' data-tgl_awal='".$value->tgl_awal."' data-tgl_akhir='".$value->tgl_akhir."' data-aktif='".$value->status."'><i class='fas fa-pencil-alt'></i></button>";
            $hapus = "<button onClick='deletefunction(this);' class='btn btn-outline-danger btn-sm btn-hapus' data-id='".$id."'><i class='fas fa-trash'></i></button>";
            $action = $edit.' '.$hapus;
            return [
                'no' => $no,
                'nama_ba' => $value->nama_ba,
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
        $validatedData = $request->validate([
            'nama_ba' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);
    
        DB::beginTransaction();
    
        try {
            $ba = new BA();
            $ba->nama_ba = strip_tags($validatedData['nama_ba']);
            $ba->perusahaan = strip_tags($validatedData['perusahaan']);
            $ba->jabatan = strip_tags($validatedData['jabatan']);
            $ba->no_tlp = strip_tags($validatedData['no_tlp']);
            $ba->aktif = strip_tags($validatedData['aktif']);
            $ba->created_at = date('Y-m-d H:i:s');
            $ba->save();
    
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
        $id = decrypt($request->id);
        $data['status'] = 1;
        try{
            $data['data'] = ba::all()->where('id',$id)->first();
            // $data['data']->id = encrypt($data['data']->id);

        } catch (Exception $e) {
            $data['status'] = 2;
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required',
            'nama_ba' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);
    
        $query = BA::where('id', $validatedData['id'])->update([
            'nama_ba' => strip_tags($validatedData['nama_ba']),
            'perusahaan' => strip_tags($validatedData['perusahaan']),
            'jabatan' => strip_tags($validatedData['jabatan']),
            'no_tlp' => strip_tags($validatedData['no_tlp']),
            'aktif' => strip_tags($validatedData['aktif']),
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
    }
    
    public function delete(Request $request)
    {
        $id = decrypt($request->id);
    
        $query = BA::where('id', $id)->update([
            'deleted_at' => now()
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
    }
    
   
    public function exportBussinesAnalys(){
        return Excel::download(new BussinesAnalysExport, 'Bussines Analys.xlsx');
    }
}
