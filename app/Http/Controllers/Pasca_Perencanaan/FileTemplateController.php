<?php

namespace App\Http\Controllers\Pasca_Perencanaan;

use DateTime;
use DatePeriod;
use DateInterval;
use Illuminate\Http\Request;
use App\Models\Perencanaanmodel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Str;
use ZipArchive;
use Exception;
use Illuminate\Support\Arr;
use Yajra\DataTables\DataTables;
use App\Exports\PascaPerencanaan\Master\FileTemplateExport;
use App\Exports\PascaPerencanaan\Master\FileUploadExport;
use Maatwebsite\Excel\Facades\Excel;

class FileTemplateController extends Controller
{
    public function __construct()
    {

        $this->middleware("auth");

    }

    public function index()
    {
        $data['title'] = "File Template";
        $data['template'] = Template::all();
        return view("pasca_perencanaan.file_template.index", $data);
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
        $no			     = ($start==0)?0:$start;
        $auth            = auth()->user();

        $jenis_dokumen = $request["columns"][1]["search"]["value"];
        $template_desc = $request["columns"][2]["search"]["value"];        

        $query = DB::table('template')->whereNull('deleted_at')->orderBy('id','asc')->whereNull('deleted_at');
        if($jenis_dokumen){
            $query = $query->where(DB::raw("lower(trim(nama_template))"), "ilike", "%". $jenis_dokumen ."%");
        }
        if($template_desc){
            $query = $query->where(DB::raw("lower(trim(template_desc))"), "ilike", "%". $template_desc ."%");
        }
        
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
		$query = $query->offset($offset);
        $query = $query->get();
        $action = '';
        foreach ($query as $key => $value) {
            $no++;
            $id = encrypt($value->id);
            $view = '<a href="'.route('file-template.viewDokumen',$id).'" class="btn btn-sm btn-outline-info btn-outline tooltips mx-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat File" data-id="'.$id.'"><i class="fas fa-eye"></i></a> ';
            $edit = '<a class="btn btn-sm btn-outline-warning btn-outline tooltips mx-1 btn-edit-template" data-id="'.$id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fas fa-pencil-alt"></i></a>';
            $delete = '<a class="btn btn-sm btn-outline-danger btn-outline tooltips mx-1 btn-hapus-template" data-id="'.$id.'" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="fas fa-trash"></i></a> ';
            $count_file = DB::table('file_template')->where('id_template', $value->id)->count();
            $row = array(
                'no'=>$no,
                'jenis_dokumen'=>$value->nama_template,
                'template_desc'=>$value->template_desc,
                'jumlah_file'=>"<h5><span class='badge bg-primary'>$count_file Files</span></h5>",
                'aksi'=> $view.$edit.$delete,
            );
            array_push($data,$row);
        }
        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required',
            'deskripsi' => 'required',
        ]);

        $auth = auth()->user();
        $nama_template = strip_tags($request->nama_template);
        $deskripsi = strip_tags($request->deskripsi);

        $query = DB::table('template')->insert([
            'nama_template' => $nama_template,
            'template_desc' => $deskripsi,
            'created_by' => $auth->nik,
            'updated_by' => $auth->nik,
        ]);

        if ($query) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal disimpan'
            ]);
        }
    }


    public function show(Request $request){
        $id = try_decrypt($request->id);
        $data['status'] = 'success';
        try {
            $data['data']= DB::table('template')->where('id', $id)->first();
            $data['data']->id = encrypt($data['data']->id);
        } catch (\Throwable $th) {
            $data['status'] = 'error';
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'nama_template' => 'required',
            'deskripsi' => 'required',
        ]);

        $auth = auth()->user();
        $id = try_decrypt($request->id);
        $nama_template = strip_tags($request->nama_template);
        $deskripsi = strip_tags($request->deskripsi);

        $query = DB::table('template')->where('id', $id)->update([
            'nama_template' => $nama_template,
            'template_desc' => $deskripsi,
            'updated_by' => $auth->nik,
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


    public function delete(Request $request){
        $id = try_decrypt($request->id);
        $query = DB::table('template')->where('id', $id)->update([
            'deleted_at' => date('Y-m-d H:i:s'),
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

    public function viewDokumen($id){
        $template = Template::find(try_decrypt($id));
        $nama_template = $template->nama_template;
        $data['title'] = "File Template ".$nama_template;
        $data['id'] = $id;
        return view("pasca_perencanaan.file_template.view", $data);
    }

    public function view_getTable(Request $request)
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
        $no			     = ($start==0)?0:$start;
        $auth            = auth()->user();

        $original_name = $request['columns'][1]['search']['value'];
        $created_by = $request['columns'][2]['search']['value'];
        $created_at = $request['columns'][3]['search']['value'];


        $query = DB::table('file_template')->whereNull('deleted_at')->orderBy('id','asc')->where('id_template', try_decrypt($request->id_template));
        $query = $query->join('users', 'users.nik', '=', 'file_template.created_by');
        $query = $query->select('file_template.*', 'users.nama as upload_by');
        if($original_name != ''){
            $query = $query->where(DB::raw("lower(trim(original_name))"), "ilike", "%". $original_name ."%");
        }
        if($created_by != ''){
            $query = $query->where(DB::raw("lower(trim(users.nama))"), "ilike", "%". $created_by ."%");
        }
        if($created_at != ''){
            $query = $query->whereDate('file_template.created_at', date('Y-m-d', strtotime($created_at)));
        }
        $totalFiltered = $query->count();
        $query = $query->limit($limit);
		$query = $query->offset($offset);
        $query = $query->get();
        $action = '';
        foreach ($query as $key => $value) {
            $no++;
            $value->created_at = date('d F Y', strtotime($value->created_at));
            $nama_file_ori = explode('.', $value->original_name);
            $nama_file = $nama_file_ori[0];
            $ext = $nama_file_ori[1];
            // $download = "<a href='".url('file_template/download/'.$value->id)."' class='btn btn-sm btn-primary' title='Download'><i class='fa fa-download'></i></a>";
            $rename = "<a class='btn btn-outline-warning btn-sm tooltips btn-rename' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit' data-id='".encrypt($value->id)."' data-nama='".$nama_file."' data-ext='".$ext."'><i class='fas fa-pencil-alt'></i></a>";
            $download = "<a href='/file-template-view-downloadFile/".encrypt($value->id)."' class='btn btn-sm btn-outline-success mx-1' title='Download'><i class='fa fa-download'></i></a>";
            $delete = "<a href='javascript:void(0)' class='btn btn-sm btn-outline-danger mx-1 btn-delete-file' title='Hapus' data-id='".encrypt($value->id)."' ><i class='fa fa-trash'></i></a>";
            $id = encrypt($value->id);
            $row = array(
                'no'=>$no,
                'nama_file'=>$value->original_name,
                'upload_by'=>$value->upload_by,
                'upload_at'=>$value->created_at,
                'aksi'=> $rename.$download.$delete,
            );
            array_push($data,$row);
        }
        $draw = $request->draw;
        $recordsTotal = empty($totalFiltered) ? 0 : $totalFiltered;
        $recordsFiltered = empty($totalFiltered) ? 0 : $totalFiltered;

        return response()->Json(compact("data", "draw", "recordsTotal", "recordsFiltered"));
    }

    public function uploadFile(Request $request){
        $messages = [
            'required' => 'Please select file to upload',
        ];
  
        $this->validate($request, [
            'file' => 'required',
            'file.*' => 'mimes:csv,xlx,xls,xlsx,pdf,docx,pptx'
        ], $messages);

        $auth = auth()->user();
        $id_template = try_decrypt($request->id_template);
        $nama_template = Template::find($id_template)->nama_template;
        // remove /, \, :, *, ?, ", <, >, | from filename
        $nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "", $nama_template);
        

        if($request->TotalFiles < 1){
            return response()->json([
                'status' => 'error',
                'message' => 'Please select file to upload'
            ]);
        }
        DB::beginTransaction();
        try {
            $files = $request->file('file');
            foreach($files as $file){
                $original_name = $file->getClientOriginalName();
                $nama_file = 'file_template-'.$nama_template.'-'.Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
                $nama_file = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "", $nama_file);
                $path = public_path('file_template');
                $file->move($path, $nama_file);
                $query = DB::table('file_template')->insert([
                    'id_template' => $id_template,
                    'original_name' => $original_name,
                    'nama_file' => $nama_file,
                    'created_by' => $auth->nik,
                    'updated_by' => $auth->nik,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'File berhasil diupload'
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function downloadFile($id){
        $id = try_decrypt($id);
        $file = DB::table('file_template')->where('id', $id)->first();
        $nama_template = Template::find($file->id_template)->nama_template;
        $nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "", $nama_template);

        $path = public_path('file_template/'.$file->nama_file);
        return response()->download($path, $file->original_name);
    }

    public function deleteFile(Request $request){
        $id = try_decrypt($request->id);
        $file = DB::table('file_template')->where('id', $id)->first();
        // dd($request->all());
        $nama_template = Template::find($file->id_template)->nama_template;
        $nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "", $nama_template);

        DB::beginTransaction();
        try {
            DB::table('file_template')->where('id', $id)->delete();
            $path = public_path('file_template/'.$file->nama_file);
            // unlink file
            unlink($path);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'File berhasil dihapus'
            ]);
        } catch (Exception $th) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    public function downloadZip($id)
    {
        $id = try_decrypt($id);
        $template = Template::find($id);
        $nama_template = $template->nama_template;
        $nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "", $nama_template);
        $files = DB::table('file_template')->where('id_template', $id)->get();
        $zip = new ZipArchive();
        $zip_name = "file_template-" . $nama_template . ".zip";
        $zip_path = public_path($zip_name);
    
        if ($zip->open($zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($files as $file) {
                $file_path = public_path('file_template/'.$file->nama_file);
                $zip->addFile($file_path, $file->original_name);
            }
            $zip->close();
            return response()->download($zip_path)->deleteFileAfterSend(true);
        } else {
            // Failed to create the zip archive
            abort(500);
        }
    }
    

    public function renameFile(Request $request)
    {
        $request->validate([
            'id_rename' => 'required',
            'nama_file' => 'required',
            'ext' => 'required',
        ]);

        $id_rename = try_decrypt($request->id_rename);
        $nama_file = strip_tags($request->nama_file);
        $ext = strip_tags($request->ext);

        $query = DB::table('file_template')->where('id', $id_rename)->update([
            'original_name' => $nama_file . '.' . $ext,
            'updated_at' => now(),
        ]);

        if ($query) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal diubah'
            ]);
        }
    }


    public function exportFileTemplate(){
        return Excel::download(new FileTemplateExport, 'File Template.xlsx');
    }

    public function exportFileUpload($id)
    {
        $id = try_decrypt($id);
        $nama_template = Template::find($id)->nama_template;
        $cleaned_nama_template = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "-", $nama_template);
        $filename = 'File_Upload_Template_' . $cleaned_nama_template . '.xlsx';
        return Excel::download(new FileUploadExport($id), $filename);
    }

}