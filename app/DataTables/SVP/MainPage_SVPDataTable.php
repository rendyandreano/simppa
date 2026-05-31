<?php

namespace App\DataTables\SVP;

use App\Models\Pegawai;
use App\Models\SVP\MainPage_SVP;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MainPage_SVPDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
        $vp = [];
        foreach ($data_vp as $items){
            $vp[]=$items->unit_id;
        }

        $query = DB::table("formulir_pengajuan")
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
            ->when("formulir_pengajuan.idKomp != null", function ($query1){
                $query1->where("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp);
            })
            ->when("formulir_pengajuan.idKomp == null", function ($query2) use ($vp){
                $query2->whereIn("formulir_pengajuan.unit_id", $vp);
            });
        return datatables()
            ->query($query)
            ->addIndexColumn()
            ->addColumn('nama', function ($query){
                $nama = $query->nama.' / '.$query->user_id;
                return $nama;
            })
            ->addColumn("detail_type", function ($data){
                if ($data->type == "Website"){
                    $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                }else{
                    $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                }
                return $span;
            })
            ->addColumn("detail_status", function ($query){
                if ($query->status != "Revisi"){
                    $span = "<span class='badge bg-info'>".$query->status."</span>";
                }else{
                    $span = "<span class='badge bg-warning'>"."Revisi"."</span>";
                }
                return $span;
            })
            ->addColumn('update', function ($query){
                $update = date_format(date_create($query->updated_at), "D, d F Y h:i A");
                return $update;
            })
            ->addColumn("action", function ($query){
                $action = "<a href='".route("detail-sp-svp", $query->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
//            ->addColumn('action', 'svp\mainpage_svp.action');
    }


    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
                    ->setTableId('kompartemen-table')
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
            Column::make('nama')->name("user_id")->title("Nama"),
            Column::make('alamat_subdomain')->title("Sub Domain"),
            Column::make('dbms')->title("DBMS"),
            Column::make('detail_status')->name("status")->title("Status"),
            Column::make('detail_type')->name("type")->title("Basis"),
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
        return 'SVP\MainPage_SVP_' . date('YmdHis');
    }

}
