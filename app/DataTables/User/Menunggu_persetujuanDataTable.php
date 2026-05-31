<?php

namespace App\DataTables\User;

use App\Models\Pengajuan_formulir;
use App\Models\User\Menunggu_persetujuan;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Menunggu_persetujuanDataTable extends DataTable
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
            ->where("user_id", auth()->user()->nik)
            ->whereNotIn("status", ["Revisi", "Lolos Pengajuan Migrasi"])
            ->latest();
        return datatables()
            ->query($query)
            ->addIndexColumn()
            ->addColumn("detail_type", function ($query){
                if ($query->type == "Website"){
                    $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                }else{
                    $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                }
                return $span;
            })
            ->addColumn("detail_status", function ($query){
                if ($query->status != "Revisi"){
                    if ($query->status == "Revisi khusus Penetration Test" or  $query->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-dark'>"."$query->status"."</span>";
                    }else{
                        $span = "<span class='badge bg-info'>"."$query->status"."</span>";
                    }
                }
                return $span;
            })
            ->addColumn("update", function ($query){
                $date = date_format(date_create($query->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($query){
                $action = "<a href='".route("detail-sp-bpo-main-page", $query->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->addColumn("detail_pic", function ($query){
                $a = explode("-", $query->pic_id);
                $pic = "<span>".end($a)."</span>";
                return $pic;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('waiting-table')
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
//                        Button::make('create'),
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
            Column::make('detail_pic')->name("user_id")->title("PIC"),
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
        return 'User\Menunggu_persetujuan_' . date('YmdHis');
    }
}
