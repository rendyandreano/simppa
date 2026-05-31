<?php

namespace App\DataTables\BA;

use App\Models\Approval;
use App\Models\BA\Dalam_Prose;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Dalam_ProsesDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $data_approval = Approval::select("kode_unik")
            ->where("user_id", auth()->user()->nik)
            ->groupBy("kode_unik")->get()->toArray();

        $query = DB::table("formulir_pengajuan")
            ->selectRaw(
                "	formulir_pengajuan.*,
                            data_pegawai.nama,
                            data_pegawai.unit_id,
                            CASE
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '1'
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '0'
                            END as remed_status,
                            CASE
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from bast_migrasi) THEN bast_migrasi.status
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi) THEN 'DATA TIDAK DITEMUKAN'
                            END as ba_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($data) use ($data_approval){
                $data->where(function ($query) use ($data_approval){
                    $query->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                        ->whereNotIn("formulir_pengajuan.status", ['Review Business Analyst', 'Dokumentasi Lengkap'])
                        ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                        ->where("formulir_pengajuan.user_ba", auth()->user()->nik);
//                    ->where("bast_migrasi.status", "!=", "Disetujui");
                })->orWhere(function ($query1) use ($data_approval){
                    $query1
                        ->whereIn("formulir_pengajuan.kode_unik", $data_approval)
                        ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                        ->whereNotIn("formulir_pengajuan.status", ['Review Business Analyst', 'Dokumentasi Lengkap'])
                        ->where("formulir_pengajuan.user_ba", auth()->user()->nik);
                })->orWhere(function ($query2) use ($data_approval){
                    $query2
                        ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0')")
                        ->where("formulir_pengajuan.user_ba", auth()->user()->nik)
                        ->where("bast_migrasi.status", "!=", "Disetujui");
                });
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.unit_id", "data_pegawai.nama", "ba_status","remed_status");
        return datatables()
            ->query($query)
            ->addIndexColumn()
            ->addColumn("user", function ($data){
                $date = $data->nama." / ".$data->user_id;
                return $date;
            })
            ->addColumn("detail_type", function ($data){
                if ($data->type == "Website"){
                    $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                }else{
                    $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                }
                return $span;
            })
            ->addColumn("detail_pic", function ($query){
                $a = explode("-", $query->pic_id);
                $pic = "<span>".end($a)."</span>";
                return $pic;
            })
            ->addColumn("detail_status", function ($data){
                if ($data->status == "Lolos Pengajuan Migrasi"){
                    $span = "<span class='badge bg-info'>"."$data->ba_status"." (BAST)"."</span>";
                }elseif ($data->status == "Revisi"){
                    $span = "<span class='badge bg-warning'>"."$data->status"."</span>";
                }elseif ($data->remed_status== "0"){
                    if ($data->status == "Dokumentasi Lengkap"){
                        if ($data->type == "1"){
                            $span = "<span class='badge bg-danger'>"."Remedial Functional Testing"."</span>";
                        }else{
                            $span = "<span class='badge bg-danger'>"."Remedial Code Sreening Testing"."</span>";
                        }
                    }elseif ($data->status == "Review IT Insfrastructure" or $data->status == "Revisi khusus Penetration Test"){
                        $span = "<span class='badge bg-danger'>"."Remedial Penetration Testing"."</span>";
                    }elseif ($data->status == "Lolos Penetration Test" or $data->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-danger'>"."Remedial Load Testing"."</span>";
                    }
                }else{
                    if ($data->status == "Revisi khusus Penetration Test" or  $data->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-dark'>"."$data->status"."</span>";
                    }elseif ($data->status == "Lolos Pengajuan Migrasi"){
                        $span = "<span class='badge bg-success'>"."$data->ba_status"." (BAST) "."</span>";
                    }else{
                        $span = "<span class='badge bg-info'>"."$data->status"."</span>";
                    }
                }
                return $span;
            })
            ->addColumn("update", function ($data){
                $date = date_format(date_create($data->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($data){
                $action = "<a href='".route("sp-ba-revisi-detail", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('dalam_proses-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1)
            ->lengthMenu([
                [ 10, 25, 50, 100 ],
                [ '10 rows', '25 rows', '50 rows', '100 rows' ]
            ])
            ->buttons(
                Button::make('pageLength'),
                Button::make('export'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            );
    }


    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make("DT_RowIndex")->title("No")->orderable(false)->searchable(false)->exportable(false),
            Column::make('nama_aplikasi')->title("Nama Aplikasi"),
            Column::make('user')->name('user_id')->title("Nama"),
            Column::make('alamat_subdomain')->title("Sub Domain"),
            Column::make('dbms')->title("DBMS"),
            Column::make('detail_status')->name('status')->title("Status"),
            Column::make('detail_type')->name('type')->title("Basis"),
            Column::computed('action')->title('Aksi')->orderable(false)->searchable(false)->exportable(false),
            Column::computed('update')->name('updated_at')->title("Terakhir di Update"),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'BA\Dalam_Proses_' . date('YmdHis');
    }
}
