<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PascaPerencanaan\Master\VendorExport;

class VendorController extends Controller
{
   public function __construct()
   {
      $this->middleware("auth");
   } 

   public function index()
   {
       $vendor= Vendor::all();
       return view("pasca_perencanaan.vendor.vendor", $vendor);
       
   }

   public function getvendor(Request $request)
   {
       $draw = $request->input('draw');
       $start = $request->input('start');
       $limit = $request->input('length') ?: 25;
       $offset = $request->input('start') ?: 0;
   
       $nama_vendor = $request->input('columns.1.search.value');
       $perusahaan = $request->input('columns.2.search.value');
       $jabatan = $request->input('columns.3.search.value');
       $no_tlp = $request->input('columns.4.search.value');
   
       $query = Vendor::whereNull('deleted_at')
           ->orderBy('created_at', 'desc')
           ->when($nama_vendor, function ($q) use ($nama_vendor) {
               return $q->where(DB::raw('lower(trim(nama_vendor))'), 'like', '%' . strtolower(trim($nama_vendor)) . '%');
           })
           ->when($perusahaan, function ($q) use ($perusahaan) {
               return $q->where(DB::raw('lower(trim(perusahaan))'), 'like', '%' . strtolower(trim($perusahaan)) . '%');
           })
           ->when($jabatan, function ($q) use ($jabatan) {
               return $q->where(DB::raw('lower(trim(jabatan))'), 'like', '%' . strtolower(trim($jabatan)) . '%');
           })
           ->when($no_tlp, function ($q) use ($no_tlp) {
               return $q->where(DB::raw('lower(trim(no_tlp))'), 'like', '%' . strtolower(trim($no_tlp)) . '%');
           });
   
       $totalFiltered = $query->count();
       $query = $query->limit($limit)->offset($offset)->get();
   
       $no = ($start == 0) ? 0 : $start;
   
       $data = $query->map(function ($value) use (&$no) {
           $no++;
   
           $id = encrypt($value->id);
           $edit = "<button class='btn btn-outline-warning btn-sm btn-edit' id='edit-developer' data-id='".$id."' data-nama='".$value->nama."' data-tgl_awal='".$value->tgl_awal."' data-tgl_akhir='".$value->tgl_akhir."' data-aktif='".$value->status."'><i class='fas fa-pencil-alt'></i></button>";
           $hapus = "<button onClick='deletefunction(this);' class='btn btn-outline-danger btn-sm btn-hapus' data-id='".$id."'><i class='fas fa-trash'></i></button>";
           $action = $edit.' '.$hapus;
   
           return [
               'no' => $no,
               'nama_vendor' => $value->nama_vendor,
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
           'nama_vendor' => 'required|string|max:255',
           'perusahaan' => 'required|string|max:255',
           'jabatan' => 'required|string|max:255',
           'no_tlp' => 'required|string|max:255',
           'aktif' => 'required',
       ]);
   
       DB::beginTransaction();
       try {
           $vendor = new Vendor();
           $vendor->nama_vendor = strip_tags($request->nama_vendor);
           $vendor->perusahaan = strip_tags($request->perusahaan);
           $vendor->jabatan = strip_tags($request->jabatan);
           $vendor->no_tlp = strip_tags($request->no_tlp);
           $vendor->aktif = $request->aktif;
           $vendor->created_at = date('Y-m-d H:i:s');
           $vendor->updated_at = date('Y-m-d H:i:s');
           $vendor->created_by = auth()->user()->nik;
            $vendor->updated_by = auth()->user()->nik;
           $vendor->save();
   
           DB::commit();
   
           return response()->json([
               'status' => 'success',
               'msg' => 'Data Berhasil Disimpan'
           ]);
       } catch (Exception $e) {
           DB::rollBack();
   
           return response()->json([
               'status' => 'error',
               'msg' => $e->getMessage()
           ]);
       }
   }
      

   public function edit(Request $request)
   {
       $validatedData = $request->validate([
           'id' => 'required',
       ]);
   
       $id = decrypt($request->id);
       $data['status'] = 1;
   
       try {
           $data['data'] = Vendor::find($id);
   
           if (!$data['data']) {
               throw new Exception("Data not found");
           }
   
           return response()->json($data);
       } catch (Exception $e) {
           return response()->json([
               'status' => 2,
               'message' => $e->getMessage()
           ]);
       }
   }
   

   public function update(Request $request)
   {
       $validatedData = $request->validate([
           'id' => 'required',
           'nama_vendor' => 'required|string',
           'perusahaan' => 'required|string',
           'jabatan' => 'required|string',
           'no_tlp' => 'required|string',
           'aktif' => 'required',
       ]);
   
       $id = $request->id;
       $nama_vendor = strip_tags($request->nama_vendor);
       $perusahaan = strip_tags($request->perusahaan);
       $jabatan = strip_tags($request->jabatan);
       $no_tlp = strip_tags($request->no_tlp);
       $aktif = $request->aktif;
       $updated_at = date('Y-m-d H:i:s');
   
       $query = Vendor::where('id', $id)->update([
           'nama_vendor' => $nama_vendor,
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
        $query = vendor::where('id', $id)->update([
            'deleted_at' => date('Y-m-d H:i:s')
        ]);
        if($query){
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        }else{
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal dihapus'
            ]);
        }
    }

    public function exportVendor(){
        return Excel::download(new VendorExport, 'Vendor.xlsx');
    }
}

