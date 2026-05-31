<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\User;
use Illuminate\Support\Arr;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = ["Business Analyst","Developer","IT Insfrastructure"];

        $json = File::get("database/json/Pegawai.json");
        $pegawai = json_decode($json);

        $data = [];
        foreach ($pegawai as $items){
            $input["nik"] = $items->nik;
            $input["email"] = $items->email;
            $input["nama"] = $items->nama;
            $input["password"] = bcrypt("Petrokimia1");
            $input["grade"] = $items -> grade;
            if ($items -> unitId == "PBD200" and $items -> grade >= "21"){
                if ($items -> nik == "2145784"){
                    $input["role"] = "Lead Business Analyst";
                }elseif($items -> nik == "2156225" or $items -> nik == "2166539" or $items -> nik == "2166544" or $items -> nik == "2166541"){
                    $input["role"] = "Business Analyst";
                }elseif($items -> nik == "2156220"){
                    $input["role"] = "IT Pentester";
                }elseif($items -> nik == "2166542"){
                    $input["role"] = "IT Load Tester";
                }elseif ($items -> nik == "2145616"){
                    $input["role"] = "Lead IT Infrastructure";
                }else{
                    $input["role"] = Arr::random($role);
                }
            }else{
                $input["role"] = "User";
            };

            $data[]= $input;
//            User::insert($input);

        }

        $array = array_chunk($data, 100);
        foreach ($array as $items){
            User::insert($items);
        }

        User::insert([
            "nik" => "120500",
            "email" => "agung@gmail.com",
            "nama" => "Agung Santoso",
            "password" => bcrypt("Petrokimia1"),
            "grade" => "xx",
            "role" => "Super Admin"
        ]);

        User::insert([
            "nik" => "94809200",
            "email" => "Tekinfo@gmail.com",
            "nama" => "Admin MBLTI",
            "password" => bcrypt("Petrokimia1"),
            "grade" => "xx",
            "role" => "Admin TI"
        ]);

//        User::insert([
//            "nik" => "251000",
//            "email" => "251000@gmail.com",
//            "nama" => "Dep Audit Operasi & Produksi",
//            "password" => bcrypt("123456789"),
//            "grade" => "xx",
//            "role" => "Bpo"
//        ]);
//
//        User::insert([
//            "nik" => "252000",
//            "email" => "252000@gmail.com",
//            "nama" => "Dep Audit Keuangan & Umum",
//            "password" => bcrypt("123456789"),
//            "grade" => "xx",
//            "role" => "Bpo"
//        ]);

    }
}
