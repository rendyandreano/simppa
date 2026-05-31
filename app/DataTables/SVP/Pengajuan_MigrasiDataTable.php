<?php

namespace App\DataTables\SVP;

use App\Models\Pegawai;
use App\Models\SVP\Pengajuan_Migrasi;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class Pengajuan_MigrasiDataTable extends DataTable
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

        if (auth()->user()->nik == "2944769"){
            $query = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($data) use ($vp){
                    $data->where(function ($query){
                        $query
                            ->where("formulir_pengajuan.status", "Review SVP Unit Kerja")
                            ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp);
                    })
                        ->orwhere(function ($query1) use ($vp){
                            $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                ->where("formulir_pengajuan.status", "Review SVP Unit Kerja");
                        })->orWhere(function ($query2){
                            $query2->where("formulir_pengajuan.status", "Review SVP TI");
                        });
                });
        }else{
            $query = DB::table("formulir_pengajuan")
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where(function ($data) use ($vp){
                    $data->where(function ($query){
                        $query->where ([
                            "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                            "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp
                        ]);
                    })
                        ->orwhere(function ($query1) use ($vp){
                            $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                ->where([
                                    "formulir_pengajuan.status"=> "Review SVP Unit Kerja"
                                ]);
                        });
                });
        }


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
                if ($data->status == "Review SVP TI"){
                    $action = "<a href='".route("sp-svp-ti-detail", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";

                }else{
                    if ($data->type == "Website"){
                        $action = "<a href='".route("sp-svp-detail-web", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail' title='Detail'><i class='fas fa-eye'></i></a>";
                    }else{
                        $action = "<a href='".route("sp-svp-detail-mobile", $data->kode_unik)."' class='btn btn-outline-primary btn-sm detail align-middle' title='Detail'><i class='fas fa-eye'></i></a>";
                    }
                }


                return $action;
            })
            ->escapeColumns([]);
    }

    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('pengajuan_migrasi-table')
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
            Column::make('user')->title("Nama"),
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
        return 'SVP\Pengajuan_Migrasi_' . date('YmdHis');
    }
}
