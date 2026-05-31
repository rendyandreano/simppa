<?php

namespace App\Exports\PascaPerencanaan;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class FolderFileExport implements FromView, ShouldAutoSize, WithStyles
{
    private $id;
    private $data;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function view(): View
    {
        $pasca_perencanaan = DB::table('pasca_perencanaan')
                ->select('id_formulir_perencanaan')
                ->whereNull('deleted_at')
                ->where('id', $this->id)
                ->first();
        $nama_aplikasi = DB::table('formulir_perencanaan')
                ->select('nama_aplikasi')
                ->whereNull('deleted_at')
                ->where('id', $pasca_perencanaan->id_formulir_perencanaan)
                ->first();
        $data['file'] = DB::table('template')->whereNull('deleted_at')->orderBy('id', 'asc')->get();
        foreach ($data['file'] as $key => $value) {
            $data['file'][$key]->no = $key + 1;
            $data['file'][$key]->jumlah_file = DB::table('file')
                ->whereNull('deleted_at')
                ->where('id_template', $value->id)
                ->where('id_pasca_perencanaan', $this->id)
                ->count();
        }

        $this->data = $data['file'];

        $data['nama_aplikasi'] = $nama_aplikasi->nama_aplikasi;
        return view('pasca_perencanaan.exports.folder_file', $data);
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

            foreach ($this->data as $value) {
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
