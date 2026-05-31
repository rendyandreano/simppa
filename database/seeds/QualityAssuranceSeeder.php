<?php

use App\Models\QA;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;


class QualityAssuranceSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 300; $i++) {
            QA::create([
                'nama_qa' => $faker->name,
                'perusahaan' => $faker->company,
                'jabatan' => $faker->jobTitle,
                'no_tlp' => $faker->phoneNumber,
                'aktif' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);
        }
    }
}
