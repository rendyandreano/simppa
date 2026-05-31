<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
Use Session;
Use DB;

class pegawaicontroller extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");

    }
    //
    public function index(Request $request)
    {
        $data['title'] = '';
        return view('master/pegawai',$data);
    }
    public function getdata(Request $request)
    {
        $s = empty($request->search) ? null : trim(strtolower($request->search));
		$data = array();

		$res = DB::table("users")
                ->where('roles_id','11')
				->when($s, function ($query) use ($s) {
					return $query->whereRaw("lower(nama) ilike ?", array("%". $s ."%"))
                                 ->orwhere(DB::raw("lower(nik)"),'ilike',array("%". $s ."%"));
				})
				->orderBy("nik", "desc")
				->get();

			foreach ($res as $v) {
                
				array_push($data, array("grade" => $v->grade, "nama" => $v->nama,'nik'=>$v->nik));
			}
		    $status = is_null($data) ? false : (count($data) > 0);

		return response()->json(compact("data"));
    }
    public function simpan(Request $request)
    {
        DB::beginTransaction();
        $url              = $request->url;
        $nik              = $request->nik;
        $new_password     = $request->new_password;
        $auth             = auth()->user();
        // dd($new_password);
        try {
            $input['password'] = bcrypt($new_password);
            DB::table("users")->where('nik', $nik)->update($input);
            $return["status"] = 1;
            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            $return["status"] = 2;
            DB::rollback();
        }
        return response()->json(array("status" => $return["status"], "msg" => ""));
    }
    
}
