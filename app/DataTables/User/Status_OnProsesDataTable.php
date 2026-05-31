<?php

namespace App\DataTables\User;

use App\Models\Pengajuan_formulir;
use App\Models\User\Status_OnProse;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Status_OnProsesDataTable extends DataTable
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
            ->selectRaw(
                "	formulir_pengajuan.*,
                            data_pegawai.nama,
                            data_pegawai.unit_id,
                            CASE
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' ) THEN  '1'
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' ) THEN  '0'
                            END as remed_status,
                            CASE
                            WHEN formulir_pengajuan.kode_unik IN (select kode_unik from bast_migrasi) THEN bast_migrasi.status
                            WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi) THEN 'DATA TIDAK DITEMUKAN'
                            END as ba_status"
            )
            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("remedial_test","remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->where(function ($data){
                $data->where(function ($query){
                    $query->where("formulir_pengajuan.user_id", auth()->user()->nik)
                        ->where("formulir_pengajuan.status", "!=", "Revisi")
                        ->whereNotIn("bast_migrasi.status", ["Review BPO", "Disetujui"]);
                })
                    ->orWhere(function ($query1){
                        $query1->whereRaw("formulir_pengajuan.kode_unik NOT IN (select kode_unik from bast_migrasi)")
                            ->where("formulir_pengajuan.status", "!=", "Revisi")
                            ->where("formulir_pengajuan.user_id", auth()->user()->nik);
                    });
            })
            ->groupBy("formulir_pengajuan.id", "data_pegawai.nama", "data_pegawai.unit_id", "remed_status", "ba_status")
            ->latest();
        return datatables()
            ->query($query)
            ->addColumn("detail_type", function ($query){
                if ($query->type == "Website"){
                    $span = "<span class='badge badge-soft-success'>"."Website"."</span>";
                }else{
                    $span = "<span class='badge badge-soft-danger'>"."Mobile"."</span>";
                }
                return $span;
            })
            ->addColumn("detail_status", function ($query){
                if ($query->remed_status == "0"){
                    if ($query->status == "Dokumentasi Lengkap"){
                        if ($query->type == "1"){
                            $span = "<span class='badge bg-danger'>"."Remedial Functional Testing"."</span>";
                        }else{
                            $span = "<span class='badge bg-danger'>"."Remedial Code Sreening Testing"."</span>";
                        }
                    }elseif ($query->status == "Review IT Insfrastructure" or $query->status == "Revisi khusus Penetration Test"){
                        $span = "<span class='badge bg-danger'>"."Remedial Penetration Testing"."</span>";
                    }elseif ($query->status == "Lolos Penetration Test" or $query->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-danger'>"."Remedial Load Testing"."</span>";
                    }
                }else{
                    if ($query->status == "Revisi khusus Penetration Test" or  $query->status == "Revisi khusus Load Test"){
                        $span = "<span class='badge bg-dark'>"."$query->status"."</span>";
                    }elseif ($query->status == "Lolos Pengajuan Migrasi"){
                        $span = "<span class='badge bg-success'>"."$query->ba_status"." (BAST) "."</span>";
                    }else{
                        $span = "<span class='badge bg-info'>"."$query->status"."</span>";
                    }
                }

                return $span;
            })
            ->addColumn("detail_pic", function ($query){
                $a = explode("-", $query->pic_id);
                $pic = "<span>".end($a)."</span>";
                return $pic;
            })
            ->addColumn("update", function ($query){
                $date = date_format(date_create($query->updated_at), "D, d F Y h:i A");
                return $date;
            })
            ->addColumn("action", function ($query){
                $action = "<a href='".route("detail-sp-bpo", $query->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                if ($query->status =="Revisi"){
                    $action .= " <a href='".route("revisi-sp-bpo", $query->kode_unik)."' class='btn btn-outline-warning btn-sm edit' title='Edit'><i class='fas fa-pencil-alt'></i></a>";
                }
                return $action;
            })
            ->escapeColumns([]);
    }


    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('status_onproses-table')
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
        return 'User\Status_OnProses_' . date('YmdHis');
    }
}
