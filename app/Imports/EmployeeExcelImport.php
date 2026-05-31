<?php

namespace App\Imports;

use App\Models\Pegawai;
use GuzzleHttp\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;


class EmployeeExcelImport implements ToCollection, WithStartRow, WithHeadingRow
{
    protected $token;
    public function __construct($token)
    {
        $this->token = $token;
    }
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function collection(Collection $rows)
    {
        $client = new Client(array('verify' => public_path('cacert.pem')));
        $pegawaiProd = 'https://sso.petrokimia-gresik.net/api/Employee/List';
        $data_pegawai = $client->get($pegawaiProd, array('headers' => array('Authorization' => 'Bearer ' . $this->token)));
        $data_pegawai_json = \GuzzleHttp\json_decode($data_pegawai->getBody(), true);
        foreach ($rows as $row) {
            $data = collect($data_pegawai_json);
            $outputdof = $data->where('nik', $row['nik_sap'])->first();
            if ($outputdof) {
                $data = DB::table('data_pegawai')->where('nik', $row['nik_sap'])->first();
                if (!$data) {
                    $data = DB::table('data_pegawai')->insert([
                        'nik' => $outputdof['nik'],
                        'nama' => $outputdof['nama'],
                        'email' => $outputdof['email'],
                        'foto' => $outputdof['foto'],
                        'grade' => $outputdof['grade'],
                        'gradeName' => $outputdof['gradeName'],
                        'unit_id' => $outputdof['unitId'],
                        'superiorNik' => $outputdof['superiorNik'],
                        'superiorName' => $outputdof['superiorName'],
                        'idKomp' => $outputdof['idKomp'],
                        'namaKomp' => $outputdof['namaKomp'],
                        'idDep' => $outputdof['idDep'],
                        'namaDep' => $outputdof['namaDep'],
                        'idBag' => $outputdof['idBag'],
                        'aktif' => true
                    ]);
                } else {
                    DB::table('data_pegawai')->where('nik', $row['nik_sap'])->update([
                        'nama' => $outputdof['nama'],
                        'email' => $outputdof['email'],
                        'foto' => $outputdof['foto'],
                        'grade' => $outputdof['grade'],
                        'gradeName' => $outputdof['gradeName'],
                        'unit_id' => $outputdof['unitId'],
                        'superiorNik' => $outputdof['superiorNik'],
                        'superiorName' => $outputdof['superiorName'],
                        'idKomp' => $outputdof['idKomp'],
                        'namaKomp' => $outputdof['namaKomp'],
                        'idDep' => $outputdof['idDep'],
                        'namaDep' => $outputdof['namaDep'],
                        'idBag' => $outputdof['idBag'],
                        'aktif' => true
                    ]);
                }
            }
        }

        return true;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function headingRow(): int
    {
        return 1;
    }
}
