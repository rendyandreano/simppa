<?php

namespace App\Actions;

use App\Models\UnitKerja;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\Action;

class SyncUnitAction extends Action
{

    /**
     * Execute the action and return a result.
     *
     * @return mixed
     */
    public function handle($token)
    {
        $client = new Client(array('verify' => public_path('cacert.pem')));
        $unitProd = 'https://sso.petrokimia-gresik.net/api/Unit/List?unitId=&unitName=&isActive=true';
        $data_unit = $client->get($unitProd, array('headers' => array('Authorization' => 'Bearer ' . $token)));
        $data_unit_json = \GuzzleHttp\json_decode($data_unit->getBody(), true);
        $collection = collect($data_unit_json);

        // Ambil semua unit dari database yang aktif (isActive = true)
        $dataUnitDB = UnitKerja::all();
        $activeUnitIds = $dataUnitDB->pluck('unitId')->toArray(); // Dapatkan daftar unitId yang aktif dari database

        $apiUnitIds = $collection->pluck('unitId')->toArray();

        $unitsToDeactivate = array_diff($activeUnitIds, $apiUnitIds);
        if (!empty($unitsToDeactivate)) {
            DB::table('unit_kerja')->whereIn('unitId', $unitsToDeactivate)->update(['isActive' => false, 'deleted_at' => now()]);
        }

        foreach ($collection as $unit) {
            $unitDB = UnitKerja::where('isActive', true)->where('unitId', $unit['unitId'])->first();
            if ($unitDB) {
                UnitKerja::where('unitId', $unit['unitId'])->update(['unitName' => $unit['unitName'], 'companyCode' => $unit['companyCode'],  'isActive' => true, 'updated_at' => now()]);
            } else {
                DB::table('unit_kerja')->insert([
                    'unitId' => $unit['unitId'],
                    'unitName' => $unit['unitName'],
                    'companyCode' => $unit['companyCode'],
                    'isActive' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        Log::info('Sync Unit Success');
        return $data_unit_json;
    }
}
