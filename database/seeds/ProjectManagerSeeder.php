<?php

use App\Models\PM;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;


class ProjectManagerSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 300; $i++) {
            PM::create([
                'nama_pm' => $faker->name,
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
