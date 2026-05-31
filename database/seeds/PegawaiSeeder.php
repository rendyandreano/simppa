<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/json/Pegawai.json");
        $pegawai = json_decode($json);

        foreach ($pegawai as $items){
            $input["nik"] = $items -> nik;
            $input["nama"] = $items -> nama;
            $input["email"] = $items -> email;
            $input["foto"] = $items -> foto;
            $input["grade"] = $items -> grade;
            $input["gradeName"] = $items -> gradeName;
            $input["unit_id"] = $items -> unitId;
            $input["superiorNik"] = $items -> superiorNik;
            $input["superiorName"] = $items -> superiorName;
            $input["idKomp"] = $items -> idKomp;
            $input["namaKomp"] = $items -> namaKomp;
            $input["idDep"] = $items -> idDep;
            $input["namaDep"] = $items -> namaDep;
            $input["idBag"] = $items -> idBag;
            $input["namaBag"] = $items -> namaBag;

            Pegawai::insert($input);
        }
        Pegawai::create([
            "nik" => "120500",
            "nama" => "Agung Santoso",
            "email" => "agung@gmail.com",
            "foto" => "foto",
            "grade" => "xx",
            "gradeName" => "Admin",
            "unit_id" => "PBD200",
            "superiorNik" => "2145784",
            "superiorName" => "xx",
            "idKomp" => "xx",
            "namaKomp" => "xx",
            "idDep" => "xx",
            "namaDep" => "xx",
            "idBag" => "xx",
            "namaBag" => "xx"
        ]);

        Pegawai::create([
            "nik" => "94809200",
            "nama" => "Admin TI",
            "email" => "Tekinfo@gmail.com",
            "foto" => "foto",
            "grade" => "xx",
            "gradeName" => "Admin TI",
            "unit_id" => "PBD200",
            "superiorNik" => "2145784",
            "superiorName" => "xx",
            "idKomp" => "xx",
            "namaKomp" => "xx",
            "idDep" => "xx",
            "namaDep" => "xx",
            "idBag" => "xx",
            "namaBag" => "xx"
        ]);

//        Pegawai::create([
//            "nik" => "251000",
//            "nama" => "Dep Audit Operasi & Produksi",
//            "email" => "251000@gmail.com",
//            "foto" => "foto",
//            "grade" => "xx",
//            "gradeName" => "Dep Audit Operasi & Produksi",
//            "unit_id" => "251000",
//            "superiorNik" => "251000",
//            "superiorName" => "xx",
//            "idKomp" => "250000",
//            "namaKomp" => "xx",
//            "idDep" => "xx",
//            "namaDep" => "xx",
//            "idBag" => "xx",
//            "namaBag" => "xx"
//        ]);
//
//        Pegawai::create([
//            "nik" => "252000",
//            "nama" => "Dep Audit Keuangan & Umum",
//            "email" => "252000@gmail.com",
//            "foto" => "foto",
//            "grade" => "xx",
//            "gradeName" => "Dep Audit Keuangan & Umum",
//            "unit_id" => "252000",
//            "superiorNik" => "252000",
//            "superiorName" => "xx",
//            "idKomp" => "250000",
//            "namaKomp" => "xx",
//            "idDep" => "xx",
//            "namaDep" => "xx",
//            "idBag" => "xx",
//            "namaBag" => "xx"
//        ]);
    }
}

