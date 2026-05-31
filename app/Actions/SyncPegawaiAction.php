<?php

namespace App\Actions;

use App\Imports\EmployeeExcelImport;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;

class SyncPegawaiAction extends Action
{
    /**
     * Execute the action and return a result.
     *
     * @return mixed
     */
    public function handle($token)
    {
        $file = public_path('data_personil_2024.xlsx');
        Excel::import(new EmployeeExcelImport($token), $file);
    }
}
