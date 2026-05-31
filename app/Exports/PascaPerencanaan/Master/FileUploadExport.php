<?php

namespace App\Exports\PascaPerencanaan\Master;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class FileUploadExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $id_template;
    protected $data;
    public function __construct($id_template)
    {
        $this->id_template = $id_template;
    }

    public function view(): View
    {
        $data['file_upload'] = DB::table('file_template')
            ->join('users', 'file_template.created_by', '=', 'users.nik')
            ->select('file_template.*', 'users.nama as nama_user')
            ->whereNull('deleted_at')
            ->where('id_template', $this->id_template)
            ->orderBy('id', 'asc')
            ->get();
    
        foreach ($data['file_upload'] as $key => $value) {
            $value->no = $key + 1;
            $value->created_at = date('d F Y', strtotime($value->created_at));
        }
    
        $data['nama_template'] = DB::table('template')
            ->select('nama_template')
            ->where('id', $this->id_template)
            ->first();
    
        $nama_template = $data['nama_template']->nama_template;
    
        $data['nama_template'] = preg_replace("/[\/\\\:\*\?\"\<\>\|]/", "-", $data['nama_template']->nama_template);
        
        $this->data = $data['file_upload'];
    
        return view('pasca_perencanaan.exports.master.file_upload', $data);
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
