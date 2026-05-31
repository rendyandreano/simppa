<?php

use Illuminate\Database\Seeder;
use App\Models\Log_Aktivitas;

class LogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [];
        for ($i = 0 ; $i < 500000 ; $i++){
            $data[]=[
                "user_id" => "2145784",
                "aktivitas" => "haloo",

            ];
        }

//        $array = array_chunk($data, 5000);
        foreach ($data as $items){
            Log_Aktivitas::create($items);
        }

    }
}
