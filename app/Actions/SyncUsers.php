<?php

namespace App\Actions;

use App\Models\Pegawai;
use App\Models\UnitKerja;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Lorisleiva\Actions\Action;
use function Symfony\Component\Translation\t;

class SyncUsers extends Action
{
    public function handle($token)
    {
        $pass = Hash::make('Petrokimia1');
        $now = Carbon::now();;

        $role = [
            'Lead IT Infrastructure',
            'Lead Business Analyst',
            'IT Insfrastructure',
            'Developer',
            'Business Analyst',
            'IT Pentester',
            'IT Load Tester',
            'Admin TI',
        ];

        $dataUsersKhusus = User::whereIn('role', $role)
            ->get()
            ->pluck('nik')
            ->all();


        $data = DB::table('data_pegawai')
            ->select(
                'nik',
                'nama',
                'email',
                'grade'
            )
            ->where('aktif', true)
            ->whereNotIn('nik', $dataUsersKhusus)
            ->get();

        DB::transaction(function () use ($data, $pass, $now, $role){
            try {
                foreach ($data as $items){

                    $dataUserCheck = User::where('nik', $items->nik)
                        ->first();

                    if ($dataUserCheck != NULL){
                        $dataUserCheck->grade = $items->grade;
                        $dataUserCheck->save();
                    }else{
                        User::create([
                            'nik'=>$items->nik,
                            'nama'=>$items->nama,
                            'email'=>$items->email,
                            'password'=>$pass,
                            'role'=>'User',
                            'roles_id'=> 5,
                            'created_at'=> $now,
                            'updated_at'=> $now,
                        ]);
                    }
                }

                User::where('role', 'bpo')
                    ->delete();

                $datauser = User::whereNotIn('role', $role)
                    ->get()
                    ->pluck('nik')
                    ->all();

                $dataPegawai = DB::table('data_pegawai')
                    ->where('aktif', true)
                    ->get()->pluck('nik')->all();

                $checkArray = array_diff($datauser, $dataPegawai);

                User::whereIn('nik', $checkArray)->delete();

                $unitKerja = UnitKerja::select(
                    'unitId',
                    'unitName',
                    'deleted_at'
                )
                    ->whereNull('deleted_at')
                    ->where('unitName', 'ilike', '%Dep %')
                    ->get();

                $resultUserInput = [];

                foreach ($unitKerja as $items_unit){
                    $input['nik'] = $items_unit->unitId.'01';
                    $input['email'] = $items_unit->unitId.'@gmail.com';
                    $input['nama'] = $items_unit->unitName;
                    $input['password'] = $pass;
                    $input['grade'] = 'xx';
                    $input['role'] = 'Bpo';
                    $input['roles_id'] = 11;
                    $input['created_at'] = $now;
                    $input['updated_at'] = $now;

                    array_push($resultUserInput, $input);
                }

                $result = array_chunk($resultUserInput, 100);

                foreach ($result as $item){
                    User::insert($item);
                }

//                BPO

                $userBPO = User::where('role', 'Bpo')
                    ->get();


                $resultDataPegawaiInput = [];
                foreach ($userBPO as $item){
                    $string = $item->nik;
                    $newString = substr($string, 0, -2);

                    $dataPegawai = Pegawai::where('nik', $item->nik)
                        ->first();

                    $userPegawai = Pegawai::where('unit_id', $newString)
                        ->where('grade', '!=', 'xx')
                        ->first();

                    if ($dataPegawai != NULL){
                        $dataPegawai->aktif = true;

                        if ($dataPegawai->idKomp != $userPegawai->idKomp){
                            $dataPegawai->idKomp = $userPegawai->idKomp;
                            $dataPegawai->namaKomp = $userPegawai->namaKomp;
                        }

                        $dataPegawai->save();

                    }else{

                        if ($userPegawai != NULL){
                            $inputData['nik'] = $item->nik;
                            $inputData['nama'] = $item->nama;
                            $inputData['email'] = $item->email;
                            $inputData['foto'] = 'foto';
                            $inputData['grade'] = 'xx';
                            $inputData['gradeName'] = 'xx';
                            $inputData['unit_id'] = $newString;
                            $inputData['superiorNik'] = 'xx';
                            $inputData['superiorName'] = 'xx';
                            $inputData['idKomp'] = $userPegawai->idKomp;
                            $inputData['namaKomp'] = $userPegawai->namaKomp;
                            $inputData['idDep'] = 'xx';
                            $inputData['namaDep'] = 'xx';
                            $inputData['idBag'] = 'xx';
                            $inputData['namaBag'] = 'xx';
                            $inputData['updated_at'] = $now;
                            $inputData['aktif'] = true;

                            array_push($resultDataPegawaiInput, $inputData);
                        }
                    }

                }

                $resultDataPegawai = array_chunk($resultDataPegawaiInput, 500);

                foreach ($resultDataPegawai as $dataResultDataPegawai){
                    Pegawai::insert($dataResultDataPegawai);
                }

                return 'Done';
            }catch (\Exception $exception){
                return 'Something went wrong';
            }
        });


    }
}
