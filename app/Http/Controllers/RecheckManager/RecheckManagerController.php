<?php

namespace App\Http\Controllers\RecheckManager;

use App\DataTables\Pegawai\PegawaiDataTable;
use App\Http\Controllers\Controller;
use App\Models\DaftarManager;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecheckManagerController extends Controller
{
    public function index()
    {
        $data = DaftarManager::with(['unit'])->orderBy('updated_at', 'desc')->paginate(10);
        return view('recheck-manager.manager_v2', compact('data'));
    }

    public function getPtsList(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start');
        $limit = $request->input('length') ?: 25;
        $offset = $request->input('start') ?: 0;

        $unit = $request->input('columns.1.search.value');
        $nama = $request->input('columns.2.search.value');
        $status = $request->input('columns.3.search.value');
        $query = DaftarManager::with(['unit'])
            ->orderBy('updated_at', 'desc')
            ->when($unit, function ($q) use ($unit) {
                $unit = UnitKerja::where('unitName', 'like', '%' . $unit . '%')->get();
                return $q->whereIn('unit_id', $unit->pluck('unitId')->toArray());
            })
            ->when($nama, function ($q) use ($nama) {
                return $q->where(DB::raw('lower(trim(nama))'), 'like', '%' . strtolower(trim($nama)) . '%');
            })
            ->when($status, function ($q) use ($status) {
                return $q->where(DB::raw('lower(trim(status))'), 'like', '%' . strtolower(trim($status)) . '%');
            });


        $totalFiltered = $query->count();
        $query = $query->limit($limit)->offset($offset)->get();

        $no = ($start == 0) ? 0 : $start;

        $data = $query->map(function ($value) use (&$no) {
            $no++;

            $id = encrypt($value->id);
            $edit = "<button class='btn btn-outline-warning btn-sm btn-edit' id='edit-pts' data-nama_departemen='" . $value->unit->unitName . "' data-id='" . $value->unit_id . "'><i class='fas fa-pencil-alt'></i></button>";
            $action = $edit;

            return [
                'no' => $no,
                'unit' => $value->unit->unitName,
                'nama' => $value->nama . ' - ' . $value->nik,
                'status' => $value->status,
                'aksi' => $action
            ];
        });

        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }
    public function vpCheck()
    {

        // TODO : QUERY DARI MAS DIMAS
        // $unitKerjaRecords = UnitKerja::whereNotIn('unitId', function ($query) {
        //     $query->select('idBag as unitId')
        //         ->from('data_pegawai')
        //         ->whereColumn('idDep', 'idBag')
        //         ->where('gradeName', '!=', 'xx')
        //         ->where('grade', 'like', '20%');
        // })->get();

        $unitAll = UnitKerja::all();
        $pegawai = Pegawai::where('grade', 'like', '20F')->get();

        $unitPegawai = $pegawai->pluck('unit_id')->toArray();

        $unitTidakDitemukan = [];
        foreach ($unitAll as $unit) {
            if (!in_array($unit->unitId, $unitPegawai)) {
                $unitTidakDitemukan[] = $unit->unitId;
            }
        }

        $arr = [];
        foreach ($unitTidakDitemukan as $unitKerja) {
            $firstThreeDigits = substr($unitKerja, 0, 3);
            if (strpos($firstThreeDigits, '0') !== false) {
            } else {
                $arr[] = $unitKerja;
            }
        }
        DaftarManager::truncate();
        foreach ($arr as $vp) {
            DaftarManager::create([
                'unit_id' => $vp,
                'nama' => null,
                'nik' => null,
                'status' => 'VP',
                'log_user' => null,
            ]);
        }
        $this->svpCheck();
        return redirect()->route('recheck.index');
    }

    public function svpCheck()
    {
        // $unitKerjaRecords = UnitKerja::whereNotIn('unitId', function ($query) {
        //     $query->select('idBag as unitId')
        //         ->from('data_pegawai')
        //         ->whereColumn('idKomp', 'idBag')
        //         ->where('gradeName', '!=', 'xx')
        //         ->where('grade', 'like', '10%');
        // })->get();
        // $arr = []; $unitAll = UnitKerja::all();
        $kompNames = [];
        $unitTidakDitemukan = [];

        $pegawai = Pegawai::where('grade', 'like', '10%')->get();
        $unitPegawai = $pegawai->pluck('idKomp')->toArray();

        $unitAll = UnitKerja::all();

        foreach ($unitAll as $name) {
            if (substr($name->unitName, 0, 4) === "Komp") {
                $kompNames[] = $name;
            }
        }

        foreach ($kompNames as $unit) {
            if (!in_array($unit->unitId, $unitPegawai)) {
                $unitTidakDitemukan[] = $unit->unitId;
            }
        }

        foreach ($unitTidakDitemukan as $vp) {
            DaftarManager::create([
                'unit_id' => $vp,
                'nama' => null,
                'nik' => null,
                'status' => 'SVP',
                'log_user' => null,
            ]);
        }
        return;
    }


    public function getPts($departemen)
    {
        $dd = DaftarManager::where('unit_id', $departemen)->first();

        if ($dd->status == 'VP') {
            $data_pts = DB::table('data_pegawai')
                ->where('unit_id', $departemen)
                ->where('grade', 'like', '3%')
                ->get();
            if ($data_pts->isEmpty()) {
                $data_pts = DB::table('data_pegawai')
                    ->where('unit_id', $departemen)
                    ->where('grade', 'like', '4%')
                    ->get();
            }
        } else {
            $data_pts =   DB::table('data_pegawai')
                ->where('idKomp', $departemen)
                ->where('grade', 'like', '2%')
                ->get();
        }
        return response()->json($data_pts);
    }

    public function updatePTS(Request $request)
    {
        $pegawai = Pegawai::where('nik', $request->pts)->first();

        DaftarManager::where('unit_id', $request->departemen)
            ->update([
                'nama' => $pegawai->nama,
                'nik' => $request->pts,
                'log_user' => json_encode($pegawai),
            ]);

        return response()->json([
            'status' => 'success',
            'msg' => 'Data Berhasil Disimpan'
        ]);
        // return redirect()->route('recheck.index');
    }
}
