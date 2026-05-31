<?php

namespace App\DataTables\BA;

use App\Models\BA\Remedial_Test;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Remedial_TestDataTable extends DataTable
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
                "formulir_pengajuan.a_vp_unit" => 1,
                "formulir_pengajuan.a_svp_unit" => 1,
                "formulir_pengajuan.user_ba" => auth()->user()->nik,
            ])
            ->whereIn("formulir_pengajuan.keterangan",["Business Analyst", "IT Insfrastructure"])
            ->whereIn("formulir_pengajuan.status",["Dokumentasi Lengkap", "Lolos Load Testing Development", "Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
            ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')");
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
                if ($data->status == "Dokumentasi Lengkap"){
                    if ($data->type_development == "0"){
                        $span = "<span class='badge bg-danger'>Remedial Code Screening Test</span>";
                    }elseif($data->type_development == "1"){
                        $span = "<span class='badge bg-danger'>Remedial Functional Test</span>";
                    }
                }elseif ($data->status == "Lolos Penetration Test" or $data->status == "Revisi khusus Load Test"){
                    $span = "<span class='badge bg-danger'>Remedial Load Test Production</span>";
                }
                elseif ($data->status == "Review IT Insfrastructure" or $data->status == "Revisi khusus Penetration Test"){
                    $span = "<span class='badge bg-danger'>Remedial Penetration Test</span>";
                }
                return $span;
            })
            ->addColumn("update", function ($data){
                $date = date_format(date_create($data->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($data){
                $action = "<a href='".route("sp-ba-detail-remedial_test", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('remedial_test-table')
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
        return 'BA\Remedial_Test_' . date('YmdHis');
    }
}
