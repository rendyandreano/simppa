<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use App\Exports\PascaPerencanaan\Master\HariLiburExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\HariLibur;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class HariLiburController extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");
    }

    public function index()
    {
        $data['title'] = 'Hari Libur';
        return view('pasca_perencanaan.hari_libur.index', $data);
    }

    public function getTable(Request $request)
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
        $no                 = ($start == 0) ? 0 : $start;
        $auth            = auth()->user();

        $nama_hari_libur = $request["columns"][1]["search"]["value"];
        $deskripsi = $request["columns"][2]["search"]["value"];
        $tanggal_hari_libur = $request["columns"][3]["search"]["value"];

        $query = DB::table('hari_libur')->orderBy('tanggal_hari_libur', 'asc');
        if ($nama_hari_libur) {
            $query = $query->where(DB::raw("lower(trim(nama_hari_libur))"), "ilike", "%" . $nama_hari_libur . "%");
        }
        if ($deskripsi) {
            $query = $query->where(DB::raw("lower(trim(keterangan_hari_libur))"), "ilike", "%" . $deskripsi . "%");
        }
        if ($tanggal_hari_libur) {
            $query = $query->whereDate('tanggal_hari_libur', date('Y-m-d', strtotime($tanggal_hari_libur)));
        }

        $totalFiltered = $query->count();
        $query = $query->limit($limit);
        $query = $query->offset($offset);
        $query = $query->get();
        $action = '';
        foreach ($query as $key => $value) {
            $no++;
            // make tanggal_hari_libur to date format 1 Januari 2021
            $id = encrypt($value->id);
            $edit = '<a class="btn btn-sm btn-outline-warning btn-outline tooltips mx-1 btn-edit-hari_libur" data-id="' . $id . '" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fas fa-pencil-alt"></i></a>';
            $delete = '<a class="btn btn-sm btn-outline-danger btn-outline tooltips mx-1 btn-hapus-hari_libur" data-id="' . $id . '" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="fas fa-trash"></i></a> ';
            $row = array(
                'no' => $no,
                'nama_hari_libur'       => $value->nama_hari_libur,
                'keterangan_hari_libur' => $value->keterangan_hari_libur,
                'tanggal_hari_libur'    => date('j F Y', strtotime($value->tanggal_hari_libur)),
                'aksi'                  => $edit . $delete,
            );
            array_push($data, $row);
        }
        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    public function store(Request $request)
    {
        $auth = auth()->user();

        $validatedData = $request->validate([
            'nama_hari_libur'       => 'required',
            'keterangan_hari_libur' => 'required',
            'tanggal_hari_libur'    => 'required',
        ]);

        $nama_hari_libur = strip_tags($validatedData['nama_hari_libur']);
        $keterangan_hari_libur = strip_tags($validatedData['keterangan_hari_libur']);
        $tanggal_hari_libur = date('Y-m-d', strtotime(strip_tags($validatedData['tanggal_hari_libur'])));

        $data = [
            'nama_hari_libur'       => $nama_hari_libur,
            'keterangan_hari_libur' => $keterangan_hari_libur,
            'tanggal_hari_libur'    => $tanggal_hari_libur,
            'created_at'            => now(),
            'created_by'            => $auth->nik,
            'updated_at'            => now(),
            'updated_by'            => $auth->nik,
        ];

        $insert = HariLibur::insert($data);

        if ($insert) {
            return response()->json(['status' => true, 'message' => 'Data berhasil disimpan']);
        } else {
            return response()->json(['status' => false, 'message' => 'Data gagal disimpan']);
        }
    }


    public function sync(Request $request)
    {
        $auth = auth()->user();

        // Get the current year
        $tahunSekarang = Carbon::now()->year;

        // API Configuration
        $apiUrl = "https://calendarific.com/api/v2/holidays";
        $apiKey = '9370a441b6c692d6a07ebc76ba012fb544ee5782';
        $countryCode = 'id';

        // Build query parameters
        $queryParams = [
            'api_key' => $apiKey,
            'country' => $countryCode,
            'year' => $tahunSekarang,
        ];

        // Use Guzzle HTTP client
        $client = new \GuzzleHttp\Client();
        $response = $client->get($apiUrl, [
            'query' => $queryParams,
            'verify' => false // Temporarily disable SSL verification for development purposes
        ]);

        // Get data from the API
        $data = json_decode($response->getBody(), true);

        // Check if the data is valid
        if ($data && isset($data['response']['holidays'])) {
            $holidays = $data['response']['holidays'];

            // Start a transaction
            DB::beginTransaction();

            try {
                foreach ($holidays as $holiday) {
                    $namaHariLibur = strip_tags($holiday['name']);
                    $tanggalHariLibur = Carbon::parse(strip_tags($holiday['date']['iso']))->toDateString();
                    $keteranganHariLibur = strip_tags($holiday['description']);

                    // Upsert the holiday record
                    HariLibur::updateOrCreate(
                        ['tanggal_hari_libur' => $tanggalHariLibur],
                        [
                            'nama_hari_libur' => $namaHariLibur,
                            'keterangan_hari_libur' => $keteranganHariLibur,
                            'updated_at' => now(),
                            'updated_by' => $auth->nik,
                            'created_by' => $auth->nik
                        ]
                    );
                }

                // Commit the transaction if no errors occur
                DB::commit();
                return response()->json(['status' => true, 'message' => 'Data berhasil disimpan']);
            } catch (\Exception $e) {
                // Rollback the transaction if an error occurs
                DB::rollback();
                return response()->json(['status' => false, 'message' => $e->getMessage()]);
            }
        } else {
            return response()->json(['status' => false, 'message' => 'Data gagal disimpan']);
        }
    }


    public function show(Request $request)
    {
        $id = try_decrypt($request->id_hari_libur);
        // select data tanpa id
        $data = HariLibur::where('id', $id)->first();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function update(Request $request)
    {
        $auth = auth()->user();

        $this->validate($request, [
            'nama_hari_libur' => 'required',
            'keterangan_hari_libur' => 'required',
            'tanggal_hari_libur' => 'required',
        ]);

        $data = [
            'nama_hari_libur' => strip_tags($request->nama_hari_libur),
            'keterangan_hari_libur' => strip_tags($request->keterangan_hari_libur),
            'tanggal_hari_libur' => Carbon::parse(strip_tags($request->tanggal_hari_libur))->toDateString(),
            'updated_at' => now(),
            'updated_by' => $auth->nik,
        ];

        $update = HariLibur::where('id', $request->id_hari_libur)->update($data);

        if ($update) {
            return response()->json(['status' => true, 'message' => 'Data berhasil diupdate']);
        } else {
            return response()->json(['status' => false, 'message' => 'Data gagal diupdate']);
        }
    }


    public function delete(Request $request)
    {
        $id = try_decrypt($request->id);
        $delete = HariLibur::where('id', $id)->delete();
        if ($delete) {
            return response()->json(['status' => true, 'message' => 'Data berhasil dihapus']);
        } else {
            return response()->json(['status' => false, 'message' => 'Data gagal dihapus']);
        }
    }

    public function exportHariLibur()
    {
        return Excel::download(new HariLiburExport, 'Hari Libur.xlsx');
    }
}
