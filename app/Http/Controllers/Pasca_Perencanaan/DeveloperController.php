<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use Exception;
use App\Models\developer;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\PascaPerencanaan\Master\DeveloperExport;

class DeveloperController extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");
    }


    public function index()
    {
        $developer = Developer::all();
        return view("pasca_perencanaan.developer.developer", $developer);
    }

    public function getdeveloper(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $limit = $request->input('length') ?? 25;
        $searchValue = strtolower($request->input('search.value'));
        $id_kode = $request->input('id');

        $no = $start == 0 ? 0 : $start;
        $auth = auth()->user();

        $nama_internal = $request->input('columns.1.search.value');
        $perusahaan = $request->input('columns.2.search.value');
        $jabatan = $request->input('columns.3.search.value');
        $no_tlp = $request->input('columns.4.search.value');

        $query = Developer::whereNull('deleted_at')
            ->when($nama_internal, function ($q) use ($nama_internal) {
                return $q->where(DB::raw('lower(trim(nama_internal))'), 'like', '%' . strtolower(trim($nama_internal)) . '%');
            })
            ->when($perusahaan, function ($q) use ($perusahaan) {
                return $q->where(DB::raw('lower(trim(perusahaan))'), 'like', '%' . strtolower(trim($perusahaan)) . '%');
            })
            ->when($jabatan, function ($q) use ($jabatan) {
                return $q->where(DB::raw('lower(trim(jabatan))'), 'like', '%' . strtolower(trim($jabatan)) . '%');
            })
            ->when($no_tlp, function ($q) use ($no_tlp) {
                return $q->where(DB::raw('lower(trim(no_tlp))'), 'like', '%' . strtolower(trim($no_tlp)) . '%');
            })
            ->orderBy('created_at', 'desc')
            ->offset($start)
            ->limit($limit);

        $data = $query->get()->map(function ($value) use (&$no) {
            $no++;
            $id = encrypt($value->id);
            $edit = "<button class='btn  btn-outline-warning btn-sm btn-edit-developer'id='edit-developer' data-id='" . $id . "'><i class='fas fa-pencil-alt'></i></button>";
            $hapus = "<button onClick='deletefunction(this);'  class='btn  btn-outline-danger btn-sm btn-hapus-developer' data-id='" . $id . "'><i class='fas fa-trash'></i></button>";
            $action = $edit . ' ' . $hapus;

            return [
                'no' => $no,
                'nama_internal' => $value->nama_internal,
                'perusahaan' => $value->perusahaan,
                'jabatan' => $value->jabatan,
                'no_tlp' => $value->no_tlp,
                'aksi' => $action
            ];
        });

        $recordsTotal = $query->count();
        $recordsFiltered = $recordsTotal;

        return response()->json(compact('data', 'draw', 'recordsTotal', 'recordsFiltered'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_internal' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);

        try {
            $developer = new Developer();
            $developer->nama_internal = strip_tags($request->nama_internal);
            $developer->perusahaan = strip_tags($request->perusahaan);
            $developer->jabatan = strip_tags($request->jabatan);
            $developer->no_tlp = strip_tags($request->no_tlp);
            $developer->aktif = strip_tags($request->aktif);
            $developer->created_at = now();
            $developer->save();

            DB::commit();
            $status = 'success';
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'msg' => $e->getMessage()]);
        }

        return response()->json(['status' => $status, 'msg' => '']);
    }


    //edit developer
    public function edit(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required',
        ]);

        try {
            $id = decrypt($request->id);
            $developer = Developer::find($id);

            if (!$developer) {
                throw new Exception("Developer not found");
            }

            $data['status'] = 1;
            $data['data'] = $developer;
        } catch (Exception $e) {
            $data['status'] = 2;
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }


    //update developer
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required',
            'nama_internal' => 'required',
            'perusahaan' => 'required',
            'jabatan' => 'required',
            'no_tlp' => 'required',
            'aktif' => 'required',
        ]);

        $id = $request->id;

        try {
            $query = Developer::where('id', $id)->update([
                'nama_internal' => strip_tags($request->nama_internal),
                'perusahaan' => strip_tags($request->perusahaan),
                'jabatan' => strip_tags($request->jabatan),
                'no_tlp' => strip_tags($request->no_tlp),
                'aktif' => $request->aktif,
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


    //delete developer
    public function delete(Request $request)
    {
        $id = decrypt($request->id);
        $query = developer::where('id', $id)->update([
            'deleted_at' => date('Y-m-d H:i:s'),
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

    public function exportDeveloper()
    {
        return Excel::download(new DeveloperExport, 'Developer.xlsx');
    }
}
