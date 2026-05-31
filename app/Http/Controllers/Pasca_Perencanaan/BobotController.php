<?php

namespace App\Http\Controllers\Pasca_Perencanaan;
use App\Models\Bobot;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use FontLib\Table\Type\name;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PascaPerencanaan\Master\BobotExport;

class BobotController extends Controller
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
        $bobot= Bobot::all();
        return view('pasca_perencanaan/bobot', [
            'detail' => $bobot
        ]);
    }

    public function getbobot(Request $request){
        // $bobot = bobot::all()->whereNull('deleted_at');
        // dd($bobot);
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
		// $id_kode         = try_decrypt($request->id);
        // $id_kode         = $id_kode->id;
        // $id_kode         = 14;
        $no			     = ($start==0)?0:$start;
        $auth            = auth()->user();

        $nama_activity = $request['columns'][1]['search']['value'];
        $deliverable = $request['columns'][2]['search']['value'];
        $confident_level = $request['columns'][3]['search']['value'];
        $bobot = $request['columns'][4]['search']['value'];
        $jenis_pengadaan = $request['columns'][5]['search']['value'];

        $query = new Bobot();
        $query = $query->whereNull('deleted_at');
        $query = $query->orderBy('id','asc');
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
		$query = $query->offset($offset);

        if($nama_activity != ''){
            $query = $query->where(DB::raw("lower(trim(nama_activity))"), 'like', '%' . strtolower(trim($nama_activity)) . '%');
        }
        if($deliverable != ''){
            $query = $query->where(DB::raw("lower(trim(deliverable))"), 'like', '%' . strtolower(trim($deliverable)) . '%');
        }
        if($confident_level != ''){
            $query = $query->where(DB::raw("lower(trim(confident_level))"), 'like', '%' . strtolower(trim($confident_level)) . '%');
        }
        if($bobot != ''){
            $query = $query->where(DB::raw("lower(trim(bobot))"), 'like', '%' . strtolower(trim($bobot)) . '%');
        }
        if($jenis_pengadaan != ''){
            $query = $query->where(DB::raw("lower(trim(jenis_pengadaan))"), 'like', '%' . strtolower(trim($jenis_pengadaan)) . '%');
        }
        // dd($id_kode);
        $query = $query->get();
        // $query = DB::table('detail_kategori')->whereNull('deleted_at')->where('id',$id_kode)->orderBy('created_at','asc')->offset($offset)->limit($limit)->get();
        // // dd($query);
        // $totalFiltered = DB::table('kategori')->whereNull('deleted_at')->where('id_pasca_perencanaan',$id_kode)->count();
        $action = '';
        foreach ($query as $key => $value) {
            $no++;
            $nama_activity = $value->nama_activity ;
            $deliverable = $value->deliverable;
            $confident_level = $value->confident_level;

            if($confident_level == 'low'){
                $confident_level = '<h5><span class="badge bg-success">Low</span></h5>';
            }elseif($confident_level == 'medium'){
                $confident_level = '<h5><span class="badge bg-warning">Medium</span></h5>';
            }elseif($confident_level == 'high'){
                $confident_level = '<h5><span class="badge bg-danger">High</span></h5>';
            }

            $bobot2 = $value->bobot;
            $jenis_pengadaan = $value->jenis_pengadaan;
            if($jenis_pengadaan == 'all'){
                $jenis_pengadaan = '<h5><span class="badge bg-success">All</span></h5>';
            } else if($jenis_pengadaan == 'internal'){
                $jenis_pengadaan = '<h5><span class="badge bg-warning">Internal</span></h5>';
            } else if($jenis_pengadaan == 'vendor'){
                $jenis_pengadaan = '<h5><span class="badge bg-danger">Vendor</span></h5>';
            }
            
            $row = array(
                'no'=>$no,
                'nama_activity'=>$nama_activity,
                'deliverable'=>$deliverable,
                'confident_level'=>$confident_level,
                'bobot'=>$bobot2,
                'jenis_pengadaan'=>$jenis_pengadaan,
                'prioritas'=>$value->prioritas,
                'aksi'=>'<button class="btn btn-outline-danger btn-sm btn-edit tooltips" id="btn-delete-activity" data-bs-toggle="tooltip" data-bs-placement="top" title="delete data" data-id="'.encrypt($value->id).'"><i class="fa fa-trash"></i></button>',
            );
            array_push($data,$row);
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
        // return view('/pasca_perencanaan/bobot');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $auth = auth()->user();
        $status=0;
        DB::beginTransaction();
        try {
            $nama_activities = $request->input('nama_activity');
            $deliverables = $request->input('deliverable');
            $bobots = $request->input('bobot');
            $confident_levels = $request->input('confident_level');
            $prioritas = $request->input('prioritas');
            // dd($confident_levels);
            $jenis_pengadaans = $request->input('jenis_pengadaan');
            
            foreach ($nama_activities as $index => $nama_activity) {
                $model = new Bobot();
                $model->nama_activity = $nama_activity;
                $model->deliverable = $deliverables[$index];
                $model->bobot = $bobots[$index];
                $model->confident_level = $confident_levels[$index];
                $model->jenis_pengadaan = $jenis_pengadaans[$index];
                $model->prioritas = $prioritas[$index];
                $model->created_by = $auth->nik;
                $model->updated_by =$auth->nik;
                $model->save();
            }
           $status =1;
           DB::commit();
           return response()->json(['bobot created successfully.', 'status'=>$status]);
        }
           catch (Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        } 
         
    }

    public function sumbobot(){
        $data = bobot::where('deleted_at', null)->sum('bobot');
        return response()->json($data);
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
    public function edit()
    {
        
        $data['data'] = bobot::orderBy('id','ASC')->where('deleted_at', null)->get();
        $data['sum'] = bobot::where('deleted_at', null)->sum('bobot');

        return response()->json($data);
            // 'message' => 'Ubah data berhasil!!'

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        foreach ($request->data as $key => $value){
            Bobot::where('id', $value[0])->update([
                'nama_activity' => $value[1],
                'bobot' => $value[2],
                'confident_level' => $value[3],
                'deliverable' => $value[4],
                'jenis_pengadaan' => $value[5],
                'prioritas' => $value[6],
            ]);
        }
            $bobot = Bobot::where('deleted_at', null)->sum('bobot');
        $status =1;
        DB::commit();
        return response()->json(['bobot edit successfully.', 'status'=>$status, 'bobot'=>$bobot]);
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,bobot $bobot)
    {
        $id = try_decrypt($request->id);
        DB::beginTransaction();
        try {
            Bobot::where('id',$id)->update([
                'deleted_at' => now(),
                
            ]);
            // $bobot= bobot::all()
            //     ->where('id',$id)
            //     ->update(array('deleted_at'=>now()));
            $return["status"] = 1;
            DB::commit();
        } catch (\Throwable $th) {
            $return["status"] = 2;
            DB::rollback();
            
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }

    public function exportBobot(){
        return Excel::download(new BobotExport, 'bobot.xlsx');
    }
    
}