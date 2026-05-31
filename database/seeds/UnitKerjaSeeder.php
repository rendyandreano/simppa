<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Unit;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/json/Unit_Kerja.json");
        $Unit_Kerja = json_decode($json);

        foreach ($Unit_Kerja as $items){
            Unit::create([
                "unitId" => $items->unitId,
                "unitName" => $items->unitName,
                "isActive" => $items->isActive,
                "companyCode" => $items->companyCode
            ]);
        }
    }
}
