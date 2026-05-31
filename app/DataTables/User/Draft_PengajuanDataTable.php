<?php

namespace App\DataTables\User;

use App\Models\User\Draft_Pengajuan;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Draft_PengajuanDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $query = DB::table("draf_formulir")
            ->where("user_id", auth()->user()->nik)->latest();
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
            ->addColumn("update", function ($data){
                $date = date_format(date_create($data->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($data){
                $action = "<a href='".route("dr-bpo-draft", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('draft_pengajuan-table')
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
            Column::make('detail_type')->name("type")->title("Basis"),
            Column::make('alamat_subdomain')->title("Sub Domain"),
            Column::make('dbms')->title("DBMS"),
            Column::make('detail_status')->name("status")->title("Status"),
            Column::computed('action')->title('Aksi')->orderable(false)->searchable(false)->exportable(false),
            Column::computed('update')->name("updated_at")->title("Terakhir di Update"),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'User\Draft_Pengajuan_' . date('YmdHis');
    }
}
