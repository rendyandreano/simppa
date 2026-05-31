<?php

namespace App\DataTables\Pegawai;

use App\Models\Pegawai;
use App\Models\LII\Dalam_Prose;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PegawaiDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable()
    {
        $query = Pegawai::select('namaDep')->where('grade', 'NOT LIKE', '2%')
            ->whereNotNull('namaDep')
            ->distinct()
            ->get();

        return datatables()
            ->query($query)
            ->addIndexColumn()
            ->escapeColumns([]);
    }


    public function html()
    {
        return $this->builder()
            ->addTableClass('table table-bordered align-middle dt-responsive  nowrap w-100')
            ->setTableId('pegawai-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(1)
            ->lengthMenu([
                [10, 25, 50, 100],
                ['10 rows', '25 rows', '50 rows', '100 rows']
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
            Column::make('namaDep')->title("Nama Departemen"),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'LII\Dalam_Proses_' . date('YmdHis');
    }
}
