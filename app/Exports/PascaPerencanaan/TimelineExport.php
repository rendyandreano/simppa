<?php

namespace App\Exports\PascaPerencanaan;

use DateTime;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class TimelineExport implements FromView, ShouldAutoSize, WithStyles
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
        $query = DB::table('kategori')
                ->whereNull('deleted_at')
                ->where('id_pasca_perencanaan', $id)
                ->orderBy('id', 'asc')
                ->get();
        foreach ($query as $key => $value) {
            $query[$key]->no = $key + 1;
            $query[$key]->tanggal_mulai = date('d F Y', strtotime($value->tanggal_mulai));
            $query[$key]->tanggal_selesai = date('d F Y', strtotime($value->tanggal_selesai));
            $query[$key]->durasi = $this->networkDays($value->tanggal_mulai, $value->tanggal_selesai);
        }
        $this->data = $query;
        return view('pasca_perencanaan.exports.timeline', [
            'data' => $this->data,
            'nama_aplikasi' => $nama_aplikasi->nama_aplikasi
        ]);
    }

    private function networkDays($startDate, $endDate)
    {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $networkDays = 0;
        $currentDate = clone $start;
        $holiday = DB::table('hari_libur')->whereBetween('tanggal_hari_libur', [$startDate, $endDate])->get();
        // hitung selisih hari dari start date ke end date kecuali hari sabtu dan hari minggu
        while ($currentDate <= $end) {
            if ($currentDate->format('N') < 6) {
                $networkDays++;
            }
            $currentDate->modify('+1 day');
        }
        // kurangi selisih hari dengan hari libur
        foreach ($holiday as $key => $value) {
            $networkDays--;
        }

        return $networkDays;
    }

    public function styles($sheet)
    {
            // Header styles
            $headerRange = 'A3:H3';
            $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center')->setVertical('center');
            $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle('thin');
            $sheet->getStyle($headerRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('009E3C');
    
            // Data styles
            $dataRange = 'A4:H' . $sheet->getHighestRow();
            $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle('thin');
    
            // Additional styling for column A (No)
            $sheet->getStyle('A4:A' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
            $sheet->getStyle('B4:B' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
            $sheet->getStyle('C4:C' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
            $sheet->getStyle('D4:D' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
            $sheet->getStyle('E4:E' . $sheet->getHighestRow())->getAlignment()->setVertical('center');
            $sheet->getStyle('F4:F' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
            $sheet->getStyle('G4:G' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
            $sheet->getStyle('H4:H' . $sheet->getHighestRow())->getAlignment()->setHorizontal('center')->setVertical('center');
    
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
                if($value->convident_level == 'low'){
                    $sheet->getStyle('G' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('198754');
                    $sheet->getStyle('G' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                    $sheet->getStyle('G' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');    
                } else if($value->convident_level == 'medium'){
                    $sheet->getStyle('G' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('ffc107');
                    $sheet->getStyle('G' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                    $sheet->getStyle('G' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');    
                } else if($value->convident_level == 'high'){
                    $sheet->getStyle('G' . ($value->no +3 ))->getFill()->setFillType('solid')->getStartColor()->setRGB('dc3545');
                    $sheet->getStyle('G' . ($value->no +3 ))->getFont()->getColor()->setRGB('FFFFFF');
                    $sheet->getStyle('G' . ($value->no +3 ))->getAlignment()->setHorizontal('center')->setVertical('center');    
                }
            }
    }
}
