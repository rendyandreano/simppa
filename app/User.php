<?php

namespace App;

use App\Http\Controllers\VP_TI\Pengajuan_Formulir_Vp_TIController;
use App\Models\Approval;
use App\Models\Draf_Formulir;
use App\Models\Pegawai;
use App\Models\Pengajuan_formulir;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $primaryKey = "nik";
    protected $fillable = [
        'nik',
        'nama',
        'email',
        'password',
        'grade',
        'role',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'nik' => 'varchar',
    ];
    public function pegawai(){
        return $this->hasOne(Pegawai::class, 'nik');
    }

    //  User
    public static function status_pengajuan(){
        if (auth()->user()->pegawai->unit_id != "PBD200"){
            if (auth()->user()->grade > "20F"){
                $data = DB::table("formulir_pengajuan")
                    ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status as bast_status", "data_pegawai.nama")
                    ->where ([
                        "bast_migrasi.status"=> "Review BPO",
                        "bast_migrasi.keterangan"=> "BPO",
                        "formulir_pengajuan.user_id" => auth()->user()->nik,
                    ])
                    ->orWhere(function ($query){
                        $query->where([
                            'formulir_pengajuan.status' => 'Revisi',
                            "formulir_pengajuan.user_id" => auth()->user()->nik,
                        ]);
                    })
                    ->count();
                if ($data != 0){
                    return $data;
                }
            }elseif (auth()->user()->grade >= "10" and auth()->user()->grade < "11"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();
                if ($data != 0){
                    return $data;
                }
            }
        }else{
            if (auth()->user()->role == "Super Admin"){
                // Code
            }elseif (auth()->user()->grade >= "20" and auth()->user()->grade < "21"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();

                if ($data != 0){
                    return $data;
                }
            }elseif (auth()->user()->role == "Lead Business Analyst"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();
                if ($data != 0){
                    return $data;
                }

            }elseif (auth()->user()->role == "Business Analyst"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();

                if ($data != 0){
                    return $data;
                }
            }elseif (auth()->user()->role == "IT Pentester" or auth()->user()->role == "IT Load Tester"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();

                if ($data != 0){
                    return $data;
                }
            }elseif (auth()->user()->role == "Lead IT Infrastructure"){
                $data_approval = Approval::select("kode_unik")
                    ->where("user_id", auth()->user()->nik)
                    ->groupBy("kode_unik")
                    ->get("kode_unik");

                $data = Pengajuan_formulir::whereIn("formulir_pengajuan.kode_unik", $data_approval->toArray())
                    ->count();

                if ($data != 0){
                    return $data;
                }
            }

        }
    }

//    public static function draft_formulir(){
//        $data = Draf_Formulir::where("user_id", auth()->user()->nik)->count();
//        if ($data != 0){
//            return $data;
//        }
//    }

    public static function formulir_pengajuan($fitur, $jenis){
        if (auth()->user()->pegawai->unit_id != "PBD200"){
            if (auth()->user()->grade >= "20" and auth()->user()->grade <= "21"){
                if ($fitur == "vp"){
                    if ($jenis == "migrasi"){
                        $data = DB::table("formulir_pengajuan")
                            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                            ->select("formulir_pengajuan.*", "data_pegawai.unit_id","data_pegawai.nama", "bast_migrasi.status as bast_status")
                            ->where(function ($query){
                                $query->where("formulir_pengajuan.status", "Review VP Unit Kerja")
                                    ->where("formulir_pengajuan.unit_id", auth()->user()->pegawai->unit_id);
                            })
                            ->orWhere(function ($query){
                                $query->where("bast_migrasi.status", "Review VP Unit Kerja")
                                    ->where("formulir_pengajuan.unit_id", auth()->user()->pegawai->unit_id);
                            })
                            ->count();
//                        var_dump($data);
                        return $data;
                    }
                }
            }
            elseif (auth()->user()->grade >= "10" and auth()->user()->grade < "11"){
                if ($fitur == "svp"){
                    if ($jenis == "migrasi"){
                        $data_vp = Pegawai::where('superiorNik', auth()->user()->nik)->get();
                        $vp = [];
                        foreach ($data_vp as $items){
                            $vp[]=$items->unit_id;
                        }

                        if (auth()->user()->nik == "2944769"){
                            $data = DB::table("formulir_pengajuan")
                                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                                ->where(function ($query){
                                    $query
                                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja")
                                        ->where ("formulir_pengajuan.idKomp", auth()->user()->pegawai->idKomp);
                                })
                                ->orwhere(function ($query1) use ($vp){
                                    $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                        ->where("formulir_pengajuan.status", "Review SVP Unit Kerja");
                                })->orWhere(function ($query2){
                                    $query2->where("formulir_pengajuan.status", "Review SVP TI");
                                })->count();
                        }else{
                            $data = DB::table("formulir_pengajuan")
                                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                                ->where(function ($query){
                                    $query->where ([
                                        "formulir_pengajuan.status"=> "Review SVP Unit Kerja",
                                        "formulir_pengajuan.idKomp" => auth()->user()->pegawai->idKomp
                                    ]);
                                })
                                ->orwhere(function ($query1) use ($vp){
                                    $query1->whereIn("formulir_pengajuan.unit_id", $vp)
                                        ->where([
                                            "formulir_pengajuan.status"=> "Review SVP Unit Kerja"
                                        ]);
                                })->count();
                        }

                        return $data;
                    }
                }
            }
        }else{
            if (auth()->user()->role == "Super Admin"){
                //
            }elseif (auth()->user()->grade >= "20" and auth()->user()->grade < "21"){
                if ($fitur == "vp_ti"){
                    if ($jenis == "migrasi"){
                        $data = DB::table("formulir_pengajuan")
                            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                            ->select("formulir_pengajuan.*", "bast_migrasi.status as status_bast_migrasi", "data_pegawai.unit_id", "data_pegawai.nama")
                            ->where([
                                "formulir_pengajuan.status"=> "Review VP TI",
                                "formulir_pengajuan.keterangan" => "Vice President TI",
                            ])->count();
                        return $data;
                    }
                }
            }elseif (auth()->user()->role == "Lead Business Analyst"){
                if ($fitur == "lba"){
                    if ($jenis == "migrasi"){
                        $data = DB::table("formulir_pengajuan")
                            ->selectRaw(
                                "formulir_pengajuan.*,
                        data_pegawai.nama,
                        data_pegawai.unit_id,
                        CASE
                        WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '1'
                        WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '0'
                        END as remed_status"
                            )
                            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
                            ->where(function ($query){
                                $query->where([
                                    "formulir_pengajuan.user_ba" => null,
                                ])->whereIn("formulir_pengajuan.status", ["Review Business Analyst", "Dokumentasi Lengkap"]);
                            })
                            ->orWhere(function ($query1){
                                $query1->where([
                                    "remedial_test.status" => 0,
                                    "formulir_pengajuan.user_ba" => null
                                ]);
                            })
                            ->groupBy("formulir_pengajuan.id","data_pegawai.nama", "data_pegawai.unit_id", "remed_status")->get()->count();
                        return $data;
                    }
                }
            }elseif (auth()->user()->role == "Business Analyst"){
                if ($fitur == "ba"){
                    if ($jenis == "migrasi"){
                        $data = DB::table("formulir_pengajuan")
                            ->selectRaw(
                                "formulir_pengajuan.*,
                        data_pegawai.nama,
                        data_pegawai.unit_id,
                        CASE
                        WHEN formulir_pengajuan.kode_unik NOT IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '1'
                        WHEN formulir_pengajuan.kode_unik IN (select kode_unik from remedial_test where status = '0' limit 1) THEN  '0'
                        END as remed_status"
                            )
                            ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->leftJoin("remedial_test", "remedial_test.kode_unik", "=", "formulir_pengajuan.kode_unik")
                            ->where(function ($query){
                                $query->where([
                                    "formulir_pengajuan.user_ba" => auth()->user()->nik,
                                ])->whereIn("formulir_pengajuan.status", ["Review Business Analyst", "Dokumentasi Lengkap"]);
                            })
                            ->orWhere(function ($query1){
                                $query1->where([
                                    "remedial_test.status" => 0,
                                    "formulir_pengajuan.user_ba" => auth()->user()->nik
                                ]);
                            })
                            ->groupBy("formulir_pengajuan.id","data_pegawai.nama", "data_pegawai.unit_id", "remed_status")->get()->count();
                        return $data;
                    }
                }
            }elseif (auth()->user()->role == "IT Pentester" or auth()->user()->role == "IT Load Tester"){
                if ($fitur == "it_infra"){
                    $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                        ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                        ->where (["formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                            "formulir_pengajuan.a_vp_unit" => 1,
                            "formulir_pengajuan.a_svp_unit" => 1,])
                        ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test"])
                        ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                        ->count();
//                        var_dump($data);
                    return $data;
                }

                if ($fitur == "load"){
                    if ($jenis == "proses"){
                        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                            ->where ([
                                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                                "formulir_pengajuan.a_vp_unit" => 1,
                                "formulir_pengajuan.a_svp_unit" => 1
                            ])
                            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test"])
                            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                            ->orderBy("formulir_pengajuan.updated_at", "ASC")
                            ->count();

                        return $data;
                    }elseif ($jenis == "remedial"){
                        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                            ->where ([
                                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                                "formulir_pengajuan.a_vp_unit" => 1,
                                "formulir_pengajuan.a_svp_unit" => 1
                            ])
                            ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Lolos Penetration Test"])
                            ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                            ->orderBy("formulir_pengajuan.updated_at", "ASC")
                            ->count();
                        return $data;
                    }elseif ($jenis == "revisi"){
                        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                            ->where ([
                                "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                                "formulir_pengajuan.a_vp_unit" => 1,
                                "formulir_pengajuan.a_svp_unit" => 1
                            ])
                            ->whereIn("formulir_pengajuan.status", ["Revisi khusus Penetration Test", "Revisi khusus Load Test"])
                            ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                            ->orderBy("formulir_pengajuan.updated_at", "ASC")
                            ->count();
                        return $data;
                    }

                }
            }
        }
    }

    public static function formulir_bast_vp(){
        $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
            ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
            ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status")
            ->where (["bast_migrasi.status"=> "Review VP Unit Kerja",
                "formulir_pengajuan.unit_id" => auth()->user()->pegawai->unit_id])->count();
        if ($data != 0){
            return $data;
        }else{
            $data = null;
            return $data;
        }
    }

    public static function formulir_bast_it_infra($fitur){
        if ($fitur == "proses"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                ->where (["formulir_pengajuan.status"=> "Review IT Insfrastructure",
                    "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                ])
                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();
            if ($data != 0){
                return $data;
            }else{
                $data = null;
                return $data;
            }
        }elseif ($fitur == "remedial"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where ([
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                    "formulir_pengajuan.keterangan" => "IT Insfrastructure",
                ])
                ->whereIn("formulir_pengajuan.status", ["Review IT Insfrastructure", "Revisi khusus Penetration Test"])
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();

            if ($data != 0){
                return $data;
            }else{
                $data = null;
                return $data;
            }
        }elseif ($fitur == "revisi"){
            $data =Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where (["formulir_pengajuan.status"=> "Revisi khusus Penetration Test",
                    "formulir_pengajuan.keterangan"=> "IT Insfrastructure",
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                ])
                ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();

            if ($data != 0){
                return $data;
            }else{
                $data = null;
                return $data;
            }
        }
    }

    public static function formulir_lii($fitur){
        if ($fitur == "on_proses"){
            $data = DB::table('formulir_pengajuan')
                ->leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where([
                    "formulir_pengajuan.status" => "Review Lead IT Infrastructure",
                    "formulir_pengajuan.keterangan" => "Lead IT Infrastructure",
                ])
                ->count();

            if ($data != 0){
                return $data;
            }else{
                $data = null;
                return $data;
            }
        }elseif ($fitur == "revisi"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where("formulir_pengajuan.keterangan", "IT Insfrastructure")
                ->whereIn("formulir_pengajuan.status", ["Revisi khusus Penetration Test", "Revisi khusus Load Test"])
                ->count();

            if ($data != 0){
                return $data;
            }else{
                $data = null;
                return $data;
            }
        }

    }

    public static function final_form($type){
        if ($type == "website"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status")
                ->where (["formulir_pengajuan.type"=> "Website",
                    "formulir_pengajuan.status"=> "Review SVP TI",
                    "formulir_pengajuan.keterangan"=> "Supervisor Vice President Teknologi Informasi",
//                    "bast_migrasi.status" => "Review VP Unit Kerja"
                ])->count();
            return $data;
        }elseif ($type == "mobile"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->leftJoin("bast_migrasi", "bast_migrasi.kode_unik", "=", "formulir_pengajuan.kode_unik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "bast_migrasi.status")
                ->where (["formulir_pengajuan.type"=> "Mobile",
                    "formulir_pengajuan.status"=> "Review SVP TI",
                    "formulir_pengajuan.keterangan"=> "Supervisor Vice President Teknologi Informasi",
//                    "bast_migrasi.status" => "Review VP Unit Kerja"
                ])->count();
            return $data;
        }
    }

    public static function lingkungan_produksi($role, $type){
        if ($role == "lba"){
            if ($type == "code_screening_test"){
                $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->where (["formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                        "formulir_pengajuan.keterangan"=> "Lead Business Analyst",
                        "formulir_pengajuan.a_vp_unit" => 1,
                        "formulir_pengajuan.a_svp_unit" => 1,
                        "formulir_pengajuan.user_ba" => null,
                        "formulir_pengajuan.type_development" => 0
                    ])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                    ->count();
                return $data;
            }elseif ($type == "functional_testing"){
                $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->where (["formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                        "formulir_pengajuan.keterangan"=> "Lead Business Analyst",
                        "formulir_pengajuan.a_vp_unit" => 1,
                        "formulir_pengajuan.a_svp_unit" => 1,
                        "formulir_pengajuan.user_ba" => null,
                        "formulir_pengajuan.type_development" => 1
                    ])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                    ->count();
                return $data;
            }
        }elseif ($role == "ba"){
            if ($type == "code_screening_test"){
                $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->where (["formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                        "formulir_pengajuan.keterangan"=> "Business Analyst",
                        "formulir_pengajuan.a_vp_unit" => 1,
                        "formulir_pengajuan.a_svp_unit" => 1,
                        "formulir_pengajuan.user_ba" => auth()->user()->nik,
                        "formulir_pengajuan.type_development" => 0
                    ])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                    ->count();
                return $data;
            }elseif ($type == "functional_testing"){
                $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                    ->select("formulir_pengajuan.*", "data_pegawai.unit_id")
                    ->where (["formulir_pengajuan.status"=> "Dokumentasi Lengkap",
                        "formulir_pengajuan.keterangan"=> "Business Analyst",
                        "formulir_pengajuan.a_vp_unit" => 1,
                        "formulir_pengajuan.a_svp_unit" => 1,
                        "formulir_pengajuan.user_ba" => auth()->user()->nik,
                        "formulir_pengajuan.type_development" => 1
                    ])
                    ->whereRaw("formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                    ->count();
                return $data;
            }
        }
    }

    public static function remedial_test($role){
        if ($role == "lba"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where ([
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                    "formulir_pengajuan.user_ba" => null,
                ])
                ->whereIn("formulir_pengajuan.keterangan",["Lead Business Analyst", "IT Insfrastructure"])
                ->whereIn("formulir_pengajuan.status",["Dokumentasi Lengkap", "Lolos Load Testing Development", "Review IT Insfrastructure", "Lolos Penetration Test", "Revisi khusus Penetration Test", "Revisi khusus Load Test"])
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();

            return $data;
        }elseif ($role == "ba"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where ([
                    "formulir_pengajuan.a_vp_unit" => 1,
                    "formulir_pengajuan.a_svp_unit" => 1,
                    "formulir_pengajuan.user_ba" => auth()->user()->nik,
                ])
                ->whereIn("formulir_pengajuan.keterangan",["Business Analyst", "IT Insfrastructure"])
                ->whereIn("formulir_pengajuan.status",["Dokumentasi Lengkap", "Lolos Load Testing Development", "Review IT Insfrastructure", "Lolos Penetration Test"])
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();

            return $data;
        }elseif ($role == "bpo"){
            $data = Pengajuan_formulir::leftJoin("data_pegawai", "formulir_pengajuan.user_id", "=", "data_pegawai.nik")
                ->select("formulir_pengajuan.*", "data_pegawai.unit_id", "data_pegawai.nama")
                ->where("user_id", auth()->user()->nik)
                ->whereRaw("formulir_pengajuan.kode_unik IN (select remedial_test.kode_unik from remedial_test where status = '0')")
                ->count();
            return $data;
        }

    }

}
