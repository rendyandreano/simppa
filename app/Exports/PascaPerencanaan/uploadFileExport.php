<?php

namespace App\Exports\PascaPerencanaan;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class uploadFileExport implements FromView, ShouldAutoSize, WithStyles
{
    private $id;
    private $id_template;
    private $data;

    public function __construct($id, $id_template)
    {
        $this->id = $id;
        $this->id_template = $id_template;
    }

    public function view(): View
    {
        $id = $this->id;
        $id_template = $this->id_template;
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
        $nama_template = DB::table('template')
                ->select('nama_template')
                ->whereNull('deleted_at')
                ->where('id', $id_template)
                ->first();
        $query = DB::table('file')
                ->join('users', 'users.nik', '=', 'file.created_by')
                ->select('file.original_name', 'file.created_at' ,'users.nama as nama_user')
                ->whereNull('file.deleted_at')
                ->where('file.id_pasca_perencanaan', $id)
                ->where('file.id_template', $id_template)
                ->orderBy('file.id', 'asc')
                ->get();
        foreach ($query as $key => $value) {
            $query[$key]->no = $key + 1;
            $query[$key]->created_at = date('d F Y', strtotime($value->created_at));
        }
        $this->data = $query;
        return view('pasca_perencanaan.exports.upload_file', [
            'data' => $this->data,
            'nama_aplikasi' => $nama_aplikasi->nama_aplikasi,
            'nama_template' => $nama_template->nama_template,
        ]);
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
        $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center'); 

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
