<?php

namespace App\Exports\PascaPerencanaan\Master;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class FileTemplateExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $data;
    public function view(): View
    {
        $data['file_template'] = DB::table('template')->whereNull('deleted_at')->orderBy('id', 'asc')->get();    
        foreach ($data['file_template'] as $key => $value) {
            $data['file_template'][$key]->no = $key + 1;
            $data['file_template'][$key]->jumlah_file = DB::table('file_template')
                ->whereNull('deleted_at')
                ->where('id_template', $value->id)
                ->count();
        }
        $this->data = $data['file_template'];
        return view('pasca_perencanaan.exports.master.file_template', $data);
    }

    public function styles($sheet)
    {
        // Header styles
        $headerRange = 'A3:D3';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->getStyle($headerRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('009E3C');

        // Data styles
        $dataRange = 'A4:D' . $sheet->getHighestRow();
        $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle('thin');

        // Additional styling for column A (No)
        $sheet->getStyle('A4:A' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('B4:B' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('C4:C' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center')->setHorizontal('center');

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
            if($value->jumlah_file == 0){
                $sheet->getStyle('D' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('dc3545');
                $sheet->getStyle('D' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
            } else{
                $sheet->getStyle('D' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('544fc5');
                $sheet->getStyle('D' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
            }
        }
    }
}
