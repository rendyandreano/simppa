<?php

namespace App\DataTables\User;

use App\Models\User\Status_FinalBast;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Status_FinalBastDataTable extends DataTable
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
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status", "data_pegawai.nama")
            ->where ([
                "bast_migrasi.status"=> "Review BPO",
                "bast_migrasi.keterangan"=> "BPO",
                "formulir_pengajuan.user_id" => auth()->user()->nik
            ])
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
                    $span = "<span class='badge bg-info'>"."$data->status"."</span>";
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
                $action = "<a href='".route("sp-bpo-detail-bast", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('status_finalbast-table')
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
        return 'User\Status_FinalBast_' . date('YmdHis');
    }
}
