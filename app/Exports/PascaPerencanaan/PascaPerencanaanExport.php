<?php

namespace App\Exports\PascaPerencanaan;

use App\Models\Perencanaanmodel;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PascaPerencanaanExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $data;
    public function view(): View
    {
        $nomor = 0;
        $data['pasca_perencanaan'] = Perencanaanmodel::with('pascaPerencanaan:id,id_formulir_perencanaan,tanggal_mulai,tanggal_selesai')
        ->select('formulir_perencanaan.id as id_formulir_perencanaan', 'formulir_perencanaan.nomor', 'formulir_perencanaan.nama_aplikasi')
        ->leftJoin('pasca_perencanaan', 'formulir_perencanaan.id', '=', 'pasca_perencanaan.id_formulir_perencanaan')
        ->whereNull('formulir_perencanaan.deleted_at')
        ->where('formulir_perencanaan.is_done', 1)
        ->orderBy('formulir_perencanaan.created_at', 'desc')
        ->get();
        foreach ($data['pasca_perencanaan'] as $key => $value) {
            if($value->pascaPerencanaan){
                $data['pasca_perencanaan'][$key]->tanggal_mulai = date('d F Y', strtotime($value->pascaPerencanaan->tanggal_mulai));
                $data['pasca_perencanaan'][$key]->tanggal_selesai = date('d F Y', strtotime($value->pascaPerencanaan->tanggal_selesai));
                $data['pasca_perencanaan'][$key]->no = ++$nomor;
                $count_act = DB::table('kategori')->where('id_pasca_perencanaan', $value->pascaPerencanaan->id)->count();
                $sum_progress = DB::table('progress_mingguan')->where('id_pasca_perencanaan', $value->pascaPerencanaan->id)->sum('progress');
                $data['pasca_perencanaan'][$key]->progres = round($sum_progress / $count_act, 2);
            } else{
                $data['pasca_perencanaan'][$key]->tanggal_mulai = 'Not Set';
                $data['pasca_perencanaan'][$key]->tanggal_selesai = 'Not Set';
                $data['pasca_perencanaan'][$key]->no = ++$nomor;
                $data['pasca_perencanaan'][$key]->progres = 'Not Set';
            }
        }

        $this->data = $data['pasca_perencanaan'];

        return view('pasca_perencanaan.exports.pasca_perencanaan', $data);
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
        $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
        $sheet->getStyle('E4:E' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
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

        foreach($this->data as $value){
            // set color tanggal mulai
            if($value->tanggal_mulai == 'Not Set'){
                $sheet->getStyle('D' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('6c757d');
                $sheet->getStyle('D' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('D' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');
            }

            // set color tanggal selesai
            if($value->tanggal_selesai == 'Not Set'){
                $sheet->getStyle('E' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('6c757d');
                $sheet->getStyle('E' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('E' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');
            }

            // set color berdasarkan progres jika bernilai kurang 0 maka merah, jika lebih dari 0 dan kurang dari 100 maka kuning, jika 100 maka hijau
            if($value->progres == 'Not Set' && !is_float($value->progres)){
                $sheet->getStyle('F' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('6c757d');
                $sheet->getStyle('F' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('F' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');
            }else{
                if($value->progres <= 0){
                    $sheet->getStyle('F' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('dc3545');
                    $sheet->getStyle('F' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                }else if($value->progres > 0 && $value->progres < 100){
                    $sheet->getStyle('F' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('ffc107');
                    $sheet->getStyle('F' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                }else if($value->progres == 100){
                    $sheet->getStyle('F' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('198754');
                    $sheet->getStyle('F' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                }
            }
        }
    }
}
