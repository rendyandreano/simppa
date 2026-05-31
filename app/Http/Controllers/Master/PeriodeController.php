<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\PeriodeModel;
use Illuminate\Http\Request;
Use Session;
Use DB;

class PeriodeController extends Controller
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
    public function index(Request $request)
    {
        $data['column'] = [
            [
                'name'=>"Nama Periode",
                'type'=>"text",
                'text'=>"Nama Periode"
            ],[
                'name'=>"tgl_awal",
                'type'=>"date",
                'text'=>"Tanggal Awal"
            ],[
                'name'=>"tgl_akhir",
                'type'=>'date',
                'text'=>"Tanggal Akhir"
            ],[
                'name'=>"action",
                'type'=>'action',
                'text'=>"Action"
            ]
        ];
        $data['title']='';

        return view('master.periode',$data);

    }
    public function getTable(Request $request)
    {
        $data            = array();
		$draw            = $request["draw"];
        $start           = $request->get('start');
		$recordsTotal    = 0;
		$recordsFiltered = 0;
        $filter          = $request->get('search');
        $search          = (isset($filter['value']))? strtolower($filter['value']) : false;
		$limit           = is_null($request["length"]) ? 25 :$request["length"];
		$offset          = is_null($request["start"]) ? 0 : $request["start"];
		$dirs            = array("asc", "desc");
		$id_kode         = $request->id;
        $no			     = ($start==0)?0:$start;
        $auth            = auth()->user();

        $query = new PeriodeModel();
        $query = $query->whereNull('deleted_at');;
        $query = $query->orderBy('created_at','desc');
        // $query = $query->get();
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
		$query = $query->offset($offset);
        // $query = $query->with(['user', 'role']);
        // $query = $query->with('');
        $query = $query->get();
        $action = '';
        foreach ($query as $key => $value) {
            $no++;
            $id = encrypt($value->id);
            $edit = "<button class='btn  btn-outline-warning btn-sm btn-edit' data-id='".$id."' data-nama='".$value->nama."' data-tgl_awal='".$value->tgl_awal."' data-tgl_akhir='".$value->tgl_akhir."' data-aktif='".$value->status."' ><i class='fas fa-pencil-alt'></i></button>";

            $hapus = "<button onClick='deletefunction(this);'  class='btn  btn-outline-danger btn-sm btn-hapus' data-id='".$id."'><i class='fas fa-trash'></i></button>";
            $action = $edit.' '.$hapus;
            $row = array(
                'no'=>$no,
                'nama'=>$value->nama,
                'tgl_awal'=>$value->tgl_awal,
                'tgl_akhir'=>$value->tgl_akhir,
                'aksi'=>$action
            );
            array_push($data,$row);
        }
        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }
    public function simpan(Request $request)
    {
        DB::beginTransaction();
        $type = $request->type;
        $id = try_decrypt($request->id);
        // dd($id);
        try {
            if ($type==1) {

                $simpan = array(
                    'nama' =>$request->inputNama,
                    'tgl_awal' =>$request->inputtglawal,
                    'tgl_akhir' =>$request->inputtglakhir,
                    'status' =>$request->aktif,
                );
                // dd($simpan);
                $cek = DB::table("ref.periode")->latest()->first();
                DB::table('ref.periode')->insert($simpan);
                if (!is_null($cek) and $request->aktif = "1"){
                    DB::table('ref.periode')->where("id", $cek->id)->update([
                        "status" => '0'
                    ]);
                }

                $return["status"] = 1;
            }else{
                $simpan = array(
                    'nama' =>$request->inputNama,
                    'tgl_awal' =>$request->inputtglawal,
                    'tgl_akhir' =>$request->inputtglakhir,
                    'status' =>$request->aktif,
                );
                DB::table('ref.periode')->where('id',$id)->update($simpan);
              $return["status"] = 1;
            }

            DB::commit();
        } catch (\Throwable $th) {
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
     * @param  \App\Models\PeriodeModel  $periodeModel
     * @return \Illuminate\Http\Response
     */
    public function show(PeriodeModel $periodeModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PeriodeModel  $periodeModel
     * @return \Illuminate\Http\Response
     */
    public function edit(PeriodeModel $periodeModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PeriodeModel  $periodeModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PeriodeModel $periodeModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PeriodeModel  $periodeModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,PeriodeModel $periodeModel)
    {
        $id = try_decrypt($request->id);
        DB::beginTransaction();
        try {
            DB::table('ref.periode')
                ->where('id',$id)
                ->update(array('deleted_at'=>now()));
            $return["status"] = 1;
            DB::commit();
        } catch (\Throwable $th) {
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }
}
