<?php

namespace App\Exports\PascaPerencanaan\Master;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class BobotExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $data;
    public function view(): View
    {
        $data['bobot'] = DB::table('detail_kategori')
            ->select(
                'id',
                'nama_activity',
                'deliverable',
                'confident_level',
                'bobot',
                'jenis_pengadaan',
                'created_by',
                'updated_by'
            )
            ->whereNull('deleted_at')
            ->orderBy('id', 'asc')
            ->get();
        foreach ($data['bobot'] as $key => $value) {
            $data['bobot'][$key]->no = $key + 1;
        }

        $this->data = $data['bobot'];

        return view('pasca_perencanaan.exports.master.bobot', $data);
    }

    public function styles($sheet)
    {
        // Header styles
        $headerRange = 'A3:F3';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->getStyle($headerRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('009E3C');

        // Data styles
        $dataRange = 'A4:F' . $sheet->getHighestRow();
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle('thin');

        // Additional styling for column A (No)
        $sheet->getStyle('A4:A' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('B4:B' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('C4:C' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center')->setHorizontal('center');
        $sheet->getStyle('E4:E' . $sheet->getHighestRow())->getAlignment()->setVertical('center')->setHorizontal('center');
        $sheet->getStyle('F4:F' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');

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

        foreach ($this->data as $key => $value) {
            // if confident level
            if($value->confident_level == 'high'){
                $sheet->getStyle('D' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('dc3545');
                $sheet->getStyle('D' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }else if($value->confident_level == 'medium'){
                $sheet->getStyle('D' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('ffc107');
                $sheet->getStyle('D' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }else if($value->confident_level == 'low'){
                $sheet->getStyle('D' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('198754');
                $sheet->getStyle('D' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }

            // if jenis pengadaan
            if($value->jenis_pengadaan == 'all'){
                $sheet->getStyle('F' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('34C38F');
                $sheet->getStyle('F' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }else if($value->jenis_pengadaan == 'vendor'){
                $sheet->getStyle('F' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('F46A6A');
                $sheet->getStyle('F' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }else if($value->jenis_pengadaan == 'internal'){
                $sheet->getStyle('F' . ($key + 4))->getFill()->setFillType('solid')->getStartColor()->setRGB('2caffe');
                $sheet->getStyle('F' . ($key + 4))->getFont()->getColor()->setRGB('FFFFFF');
            }
        }
    }
}
