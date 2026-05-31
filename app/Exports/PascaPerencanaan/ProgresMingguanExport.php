<?php

namespace App\Exports\PascaPerencanaan;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProgresMingguanExport implements FromView, ShouldAutoSize, WithStyles
{
    private $id;
    private $data;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function view(): View
    {
        $id = $this->id;
        $pasca_perencanaan = DB::table('pasca_perencanaan')
                ->select('id_formulir_perencanaan')
                ->whereNull('deleted_at')
                ->where('id', $id)
                ->first();
        $nama_aplikasi = DB::table('formulir_perencanaan')
                ->select('nama_aplikasi')
                ->whereNull('deleted_at')
                ->where('id', $pasca_perencanaan->id_formulir_perencanaan)
                ->first();
        $query = DB::table('progress_mingguan')->join('kategori', 'kategori.id', '=', 'progress_mingguan.id_kategori')
                ->whereNull('progress_mingguan.deleted_at')
                ->where('progress_mingguan.id_pasca_perencanaan', $id)
                ->orderBy('progress_mingguan.tanggal', 'asc')
                ->select('progress_mingguan.*', 'kategori.id as id_kategori', 'kategori.nama_activity as nama_activity')
                ->get();
        $pic_proyek = DB::table('pasca_perencanaan')
                ->join('bussines_analys as ba', 'ba.id', '=', 'pasca_perencanaan.ba')
                ->join('projectmanager as pm', 'pm.id', '=', 'pasca_perencanaan.pm')
                ->join('quality_assurance as qa', 'qa.id', '=', 'pasca_perencanaan.qa')
                ->join('unit_kerja as stakeholder', 'stakeholder.unitId', '=', 'pasca_perencanaan.stackholder')
                ->where('pasca_perencanaan.id', $id)
                ->select(
                    'ba.nama_ba as ba',
                    'pm.nama_pm as pm',
                    'qa.nama_qa as qa',
                    'stakeholder.unitName as stakeholder',
                    'pasca_perencanaan.ba as ba_nik',
                    'pasca_perencanaan.pm as pm_nik',
                    'pasca_perencanaan.qa as qa_nik',
                    'pasca_perencanaan.stackholder as stakeholder_id',
                    'pasca_perencanaan.internal_id as internal_id',
                    'pasca_perencanaan.vendor_id as vendor_id'
                )
                ->first();
        // mapping pic proyek ba and ba_nik, pm and pm_nik, qa and qa_nik, stakeholder and stakeholder_id
        $pic_proyek->ba = [$pic_proyek->ba, $pic_proyek->ba_nik];
        $pic_proyek->pm = [$pic_proyek->pm, $pic_proyek->pm_nik];
        $pic_proyek->qa = [$pic_proyek->qa, $pic_proyek->qa_nik];
        $pic_proyek->stakeholder = [$pic_proyek->stakeholder, $pic_proyek->stakeholder_id];
    
        if ($pic_proyek->vendor_id != null) {
            $pic_proyek->vendor = DB::table('vendor')->where('id', $pic_proyek->vendor_id)->select('id', 'nama_vendor')->first();
        } else {
            $pic_proyek->internal_id = explode(',', $pic_proyek->internal_id);
            $pic_proyek->internal = DB::table('internal')->whereIn('id', $pic_proyek->internal_id)->select('id', 'nama_internal')->get();
        }

        foreach ($query as $key => $value) {
            $query[$key]->no = $key + 1;
            $query[$key]->tanggal = date('d F Y', strtotime($value->tanggal));
            $pic = [];
            $picData = json_decode($value->pic, true);
            
            foreach ($picData as $value_pic) {
                $name = '';
                if (in_array($value_pic[1], ['pm', 'ba', 'qa'])) {
                    if ($value_pic[1] == 'pm') {
                        if ($value_pic[0] == $pic_proyek->pm_nik) {
                            $name = $pic_proyek->pm[0];
                        } else {
                            $name = DB::table('projectmanager')->where('id', $value_pic[0])->pluck('nama_pm')->first();
                        }
                    } else if ($value_pic[1] == 'ba') {
                        if ($value_pic[0] == $pic_proyek->ba_nik) {
                            $name = $pic_proyek->ba[0];
                        } else {
                            $name = DB::table('bussines_analys')->where('id', $value_pic[0])->pluck('nama_ba')->first();
                        }
                    } else if ($value_pic[1] == 'qa') {
                        if ($value_pic[0] == $pic_proyek->qa_nik) {
                            $name = $pic_proyek->qa[0];
                        } else {
                            $name = DB::table('quality_assurance')->where('id', $value_pic[0])->pluck('nama_qa')->first();
                        }
                    }
                } else if ($value_pic[1] == 'internal') {
                    // if value pic internal is equal with internal_id in pasca_perencanaan
                    if (in_array($value_pic[0], $pic_proyek->internal_id)) {
                        foreach ($pic_proyek->internal as $value_internal) {
                            if ($value_internal->id == $value_pic[0]) {
                                $name = $value_internal->nama_internal;
                            }
                        }
                    } else {
                        $name = DB::table('internal')->where('id', $value_pic[0])->pluck('nama_internal')->first();
                    }
                } else if ($value_pic[1] == 'vendor') {
                    if ($value_pic[0] == $pic_proyek->vendor_id) {
                        $name = $pic_proyek->vendor->nama_vendor;
                    } else {
                        $name = DB::table('vendor')->where('id', $value_pic[0])->pluck('nama_vendor')->first();
                    }
                } else {
                    $name = $value_pic[0];
                }

                if (!empty($name)) {
                    $pic[] = $name;
                }
            }
            $query[$key]->pic = implode(', ', $pic);
        }
        $this->data = $query;
        return view('pasca_perencanaan.exports.progres_mingguan', [
            'data' => $this->data,
            'nama_aplikasi' => $nama_aplikasi->nama_aplikasi,
        ]);
    }

    public function styles($sheet)
    {
        // Header styles
        $headerRange = 'A3:J3';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->getStyle($headerRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('009E3C');

        // Data styles
        $dataRange = 'A4:J' . $sheet->getHighestRow();
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle('thin');

        // Additional styling for column A (No)
        $sheet->getStyle('A4:A' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('B4:B' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('C4:C' . $sheet->getHighestRow())->getAlignment()->setVertical('center')->setHorizontal('center');
        $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('E4:E' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('F4:F' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('G4:G' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('H4:H' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('I4:I' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('J4:J' . $sheet->getHighestRow())->getAlignment()->setVertical('center')->setHorizontal('center');

        // Additional styling for the whole table
        $sheet->getDefaultRowDimension()->setRowHeight(20);
        // Set height of row 1
        $sheet->getRowDimension('1')->setRowHeight(45);

        // Add logo
        $logoPath = public_path('assets/images/logo/SIMAPP2.png');
        $logo = new Drawing();
        $logo->setPath($logoPath);
        $logo->setWidth(175);
        $logo->setCoordinates('A1');
        $logo->setWorksheet($sheet);

        // jika ada nilai yang sama di kolom B, maka kolom B tersebut maka merge and center kolom B tersebut
        $this->mergeColumnB($sheet);
        $this->mergeColumnC($sheet);
        $this->mergeColumnD($sheet);
        $this->mergeColumnE($sheet);
    }

    private function mergeColumnB(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $columnValues = $sheet->rangeToArray('B4:B' . $lastRow);

        $this->mergeColumns($sheet, $columnValues, 'B');
    }

    private function mergeColumnC(Worksheet $sheet)
{
    $lastRow = $sheet->getHighestRow();
    $columnBValues = $sheet->rangeToArray('B4:B' . $lastRow);
    $columnCValues = $sheet->rangeToArray('C4:C' . $lastRow);

    $startRow = 4;
    $endRow = $startRow;

    for ($i = 1; $i < count($columnCValues); $i++) {
        if ($columnBValues[$i][0] != $columnBValues[$i - 1][0] || $columnCValues[$i][0] != $columnCValues[$i - 1][0]) {
            if ($endRow - $startRow > 0) {
                $sheet->mergeCells('C' . $startRow . ':C' . ($endRow));
            }
            $startRow = $i + 4;
        }
        $endRow++;
    }

    // Merge the last set of values if needed
    if ($endRow - $startRow > 0) {
        $sheet->mergeCells('C' . $startRow . ':C' . ($endRow));
    }
}

private function mergeColumnD(Worksheet $sheet)
{
    $lastRow = $sheet->getHighestRow();
    $columnBValues = $sheet->rangeToArray('B4:B' . $lastRow);
    $columnCValues = $sheet->rangeToArray('C4:C' . $lastRow);
    $columnDValues = $sheet->rangeToArray('D4:D' . $lastRow);

    $startRow = 4;
    $endRow = $startRow;

    for ($i = 1; $i < count($columnDValues); $i++) {
        if ($columnBValues[$i][0] != $columnBValues[$i - 1][0] || $columnCValues[$i][0] != $columnCValues[$i - 1][0] || $columnDValues[$i][0] != $columnDValues[$i - 1][0]) {
            if ($endRow - $startRow > 0) {
                $sheet->mergeCells('D' . $startRow . ':D' . ($endRow));
            }
            $startRow = $i + 4;
        }
        $endRow++;
    }

    // Merge the last set of values if needed
    if ($endRow - $startRow > 0) {
        $sheet->mergeCells('D' . $startRow . ':D' . ($endRow));
    }
}

private function mergeColumnE(Worksheet $sheet)
{
    $lastRow = $sheet->getHighestRow();
    $columnBValues = $sheet->rangeToArray('B4:B' . $lastRow);
    $columnCValues = $sheet->rangeToArray('C4:C' . $lastRow);
    $columnDValues = $sheet->rangeToArray('D4:D' . $lastRow);
    $columnEValues = $sheet->rangeToArray('E4:E' . $lastRow);

    $startRow = 4;
    $endRow = $startRow;

    for ($i = 1; $i < count($columnEValues); $i++) {
        if ($columnBValues[$i][0] != $columnBValues[$i - 1][0] || $columnCValues[$i][0] != $columnCValues[$i - 1][0] || $columnDValues[$i][0] != $columnDValues[$i - 1][0] || $columnEValues[$i][0] != $columnEValues[$i - 1][0]) {
            if ($endRow - $startRow > 0) {
                $sheet->mergeCells('E' . $startRow . ':E' . ($endRow));
            }
            $startRow = $i + 4;
        }
        $endRow++;
    }

    // Merge the last set of values if needed
    if ($endRow - $startRow > 0) {
        $sheet->mergeCells('E' . $startRow . ':E' . ($endRow));
    }
}

    

    private function mergeColumns(Worksheet $sheet, $columnValues, $column)
    {
        $startRow = 4;
        $endRow = $startRow;

        for ($i = 1; $i < count($columnValues); $i++) {
            if ($columnValues[$i][0] != $columnValues[$i - 1][0]) {
                if ($endRow - $startRow > 0) {
                    $sheet->mergeCells($column . $startRow . ':' . $column . $endRow);
                }
                $startRow = $i + 4;
            }
            $endRow++;
        }

        // Merge the last set of values if needed
        if ($endRow - $startRow > 0) {
            $sheet->mergeCells($column . $startRow . ':' . $column . $endRow);
        }
    }
}
