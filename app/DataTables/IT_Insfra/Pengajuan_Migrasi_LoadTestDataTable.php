<?php

namespace App\DataTables\IT_Insfra;

use App\Models\IT_Insfra\Pengajuan_Migrasi_LoadTest;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Pengajuan_Migrasi_LoadTestDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $query = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->where ([
                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1
            ])
            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Load Test", "Revisi khusus Penetration Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status ='0')")
            ->orderBy("formulir_pengajuan.updated_at", "ASC");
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
            ->addColumn("detail_status", function ($data){
                if ($data->status != "Revisi"){
                    if ($data->status == "Revisi khusus Penetration Test" or $data->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-dark'>"."$data->status"."</span>";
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
                $action = "<a href='".route("sp-iti-detail-prod", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('pengajuan_migrasi_loadtest-table')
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
        return 'IT_Insfra\Pengajuan_Migrasi_LoadTest_' . date('YmdHis');
    }
}
