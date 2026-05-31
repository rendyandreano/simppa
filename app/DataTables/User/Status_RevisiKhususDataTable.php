<?php

namespace App\DataTables\User;

use App\Models\User\Status_RevisiKhusu;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Status_RevisiKhususDataTable extends DataTable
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
            ->where("user_id", auth()->user()->nik)
            ->whereIn("formulir_pengajuan.status", ["Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
            ->select("formulir_pengajuan.*")
            ->latest();
        return datatables()
            ->query($query)
            ->addIndexColumn()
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
                    $span = "<span class='badge bg-dark'>"."$data->status"."</span>";
                }else{
                    $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
                }
                return $span;
            })
            ->addColumn("detail_pic", function ($data){
                $a = explode("-", $data->pic_id);
                $pic = "<span>".end($a)."</span>";
                return $pic;
            })
            ->addColumn("update", function ($data){
                $date = date_format(date_create($data->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($data){
                $action = "<a href='".route("detail-sp-bpo", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                if ($data->status =="Revisi"){
                    $action .= " <a href='".route("revisi-sp-bpo", $data->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                }
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('status_revisikhusus-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1)
            ->buttons(
                Button::make('create'),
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
            Column::make('type')->title("Basis"),
            Column::make('alamat_subdomain')->title("Sub Domain"),
            Column::make('dbms')->title("DBMS"),
            Column::make('status')->title("Status"),
            Column::make('pic')->title("PIC"),
            Column::computed('action')->title('Aksi')->orderable(false)->searchable(false)->exportable(false),
            Column::computed('update')->title("Terakhir di Update"),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'User\Status_RevisiKhusus_' . date('YmdHis');
    }
}
