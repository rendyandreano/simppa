<?php

namespace App\Exports\PascaPerencanaan\Master;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;


class HariLiburExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $data;

    public function view(): View
    {
        $data['hari_libur'] = DB::table('hari_libur')
            ->orderBy('id', 'asc')
            ->get();
        foreach ($data['hari_libur'] as $key => $value) {
            $value->no = $key + 1;
            $value->tanggal_hari_libur = date('d F Y', strtotime($value->tanggal_hari_libur));
        }
        $this->data = $data['hari_libur'];
        return view('pasca_perencanaan.exports.master.hari_libur', $data);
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
    }
}
