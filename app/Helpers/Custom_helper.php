<?php

/* Miscellaneous helper functions */

if (!function_exists('encrypt_dataset')) {
    function encrypt_dataset($dataset = [], $keys = '', $replace_old = FALSE)
    {
        $keys = is_array($keys) ? $keys : [$keys];
        $dataset = (object) $dataset;
        foreach ($dataset as $index => $item) {
            foreach ($keys as $key) {
                if (isset($dataset[$index]->{$key})) {
                    if ($replace_old) {
                        $dataset[$index]->{$key} = encrypt($dataset[$index]->{$key});
                    } else {
                        $dataset[$index]->{$key . '_enc'} = encrypt($dataset[$index]->{$key});
                    }
                }
            }
        }
        return $dataset;
    }
}

if (!function_exists('decrypt_dataset')) {
    function decrypt_dataset($dataset = [], $keys = '', $replace_old = FALSE)
    {
        $keys = is_array($keys) ? $keys : [$keys];
        $dataset = (object) $dataset;
        foreach ($dataset as $index => $item) {
            foreach ($keys as $key) {
                if (isset($dataset[$index]->{$key})) {
                    if ($replace_old) {
                        $dataset[$index]->{$key} = decrypt($dataset[$index]->{$key});
                    } else {
                        $dataset[$index]->{$key . '_enc'} = decrypt($dataset[$index]->{$key});
                    }
                }
            }
        }
        return $dataset;
    }
}

if (!function_exists('print_die')) {
    function print_die($data)
    {
        echo "<pre>" . print_r($data, TRUE) . "</pre>";
        die();
    }
}

if (!function_exists('try_decrypt')) {
    function try_decrypt($enc_data)
    {
        try {
            $data = decrypt($enc_data);
        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            return null;
            exit();
        }
        return $data;
    }
}

if (!function_exists('generate_arr_num')) {
    function generate_arr_num($min = 0, $max = 0, $sort = 'ASC')
    {
        $result = [];
        for ($i = $min; $i <= $max; $i++) {
            $result[] = $i;
        }
        if (strtolower($sort) == 'desc') {
            $result = array_reverse($result);
        }
        return $result;
    }
}

if (!function_exists('generate_arr_months')) {
    function generate_arr_months($short = NULL)
    {
        return (empty($short) ? ['Januari', 'Pebruari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'Nopember', 'Desember'] : ['Jan', 'Peb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nop', 'Des']);
    }
}

if (!function_exists('arr_bulan')) {
    function arr_bulan($bulan)
    {
        $out = date('M', mktime(0, 0, 0, $bulan, 10));
        $eng = array("/Jan/", "/Feb/", "/Mar/", "/Apr/", "/May/", "/Jun/", "/Jul/", "/Aug/", "/Sep/", "/Oct/", "/Nov/", "/Dec/");
        $ina = array("Januari", "Pebruari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "Nopember", "Desember");
        $out = preg_replace($eng, $ina, $out);
        return $out;
    }
}

if (!function_exists('contains_decimal')) {
    // https://stackoverflow.com/questions/6772603/check-if-number-is-decimal
    function contains_decimal($value)
    {
        if (strpos($value, ".") !== false) {
            return true;
        }
        return false;
    }
}

if (!function_exists('arr_tipe_nilai')) {
    function arr_tipe_nilai()
    {
        $tipe_nilai = array();
        $tipe_nilai[1] = "(realisasi/target)*100";
        $tipe_nilai[2] = "rentang nilai";
        $tipe_nilai[3] = "(target/realisasi)";
        $tipe_nilai[4] = "Piutang jatuh tempo";
        return $tipe_nilai;
    }
}

if (!function_exists('arr_durasi')) {
    function arr_durasi()
    {
        $durasi = array();
        $durasi[1] = "Bulanan";
        $durasi[2] = "Triwulan";
        return $durasi;
    }
}

if (!function_exists('arr_tipe_realisasi')) {
    function arr_tipe_realisasi()
    {
        $tipe_realisasi = array();
        $tipe_realisasi[1] = "Isi Nilai";
        $tipe_realisasi[2] = "Pilihan";
        return $tipe_realisasi;
    }
}

if (!function_exists('arr_jenis_pupuk')) {
    function arr_jenis_pupuk()
    {
        return ['Pupuk Subsidi', 'Pupuk Subsidi-Petroganik', 'Pupuk Non Subsidi'];
    }
}

if (!function_exists('arr_status_perencanaan')) {
    function arr_status_perencanaan($value = '', $list = false)
    {
        if ($list == true) {
            $status = array();
            $status[1] = "Draft";
            $status[2] = "Dikirim ke VP";
            $status[3] = "Ditolak VP";
            $status[4] = "Dikirim ke SVP";
            $status[5] = "Ditolak SVP ";
            $status[6] = "Dikirim Ke Admin TI";
            $status[7] = "Ditolak Admin TI";
            $status[8] = "Disetujui Admin TI";
            return $status;
        } else {
            if ($value == 1) {
                $status = '<span class="badge bg-primary"></i> Draft</span>';
            } elseif ($value == 2) {
                $status = '<span class="badge bg-warning">Dikirim ke VP</span>';
            } elseif ($value == 3) {
                $status = '<span class="badge bg-danger">Ditolak VP</span>';
            } elseif ($value == 4) {
                $status = '<span class="badge bg-info">Dikirim ke SVP</span>';
            } elseif ($value == 5) {
                $status = '<span class="badge bg-danger">Ditolak SVP</span>';
            } elseif ($value == 6) {
                $status = '<span class="badge bg-success">Dikirim ke Admin TI</span>';
            } elseif ($value == 7) {
                $status = '<span class="badge bg-danger">Ditolak Admin TI</span>';
            } elseif ($value == 8) {
                $status = '<span class="badge bg-success">Disetujui Admin TI</span>';
            }
        }
        return $status;
    }
}
// Numbers of days between January 1, 1900 and 1970 (including 19 leap years)
define("MIN_DATES_DIFF", 25569);

// Numbers of second in a day:
define("SEC_IN_DAY", 86400);

function excel2timestamp($excelDate)
{
    $excel_timestamp = $excelDate - 25567; // 1970-01-01 is day 25567.
    $php_timestamp = mktime(0, 0, 0, 1, $excel_timestamp, 1970); // No, really - this works!
    $mysql_timestamp = date('Y-m-d', $php_timestamp);
    $date1 = str_replace('-', '/', $mysql_timestamp);
    $tomorrow = date('Y-m-d', strtotime($date1 . "-1 days"));
    return $tomorrow;
}

if (!function_exists("arrayOfRoleBaru")) {
    function arrayOfRoleBaru()
    {
        return array(
            "1" => "super-admin",
            "2" => "lead-business-analyst",
            "3" => "it-load-tester",
            "4" => "it-pentester",
            "5" => "user",
            "6" => "developer",
            "7" => "it-insfrastructure",
            "8" => "business-analyst",
            "9" => "lead-it-infrastructure",
            "10" => "admin-ti",
            "11" => "bpo",
        );
    }
}
if (!function_exists("arrayruang_lingkup")) {
    function arrayruang_lingkup($sts)
    {
        $status = array(
            "1" => "Internal Departemen",
            "2" => "Multi Departemen",
            "3" => "External Perusahaan",

        );

        if (!is_null($sts) && is_numeric($sts) && isset($status[$sts])) {
            return $status[$sts];
        } else {
            return $status;
        }
    }
}

if (!function_exists("prioritas_array")) {
    function prioritas_array($sts)
    {
        $status = array(
            "1" => "Low",
            "2" => "Medium",
            "3" => "High",

        );

        if (!is_null($sts) && is_numeric($sts) && isset($status[$sts])) {
            return $status[$sts];
        } else {
            return $status;
        }
    }
}
// Approval
// 0 Ditolak
// 1 Draft (Disetujui Buyer)
// 2 Disetujui Kabag
// 3 Disetujui Manager
// 4 Disetujui GM
// 5 Disetujui Dirut TB
// 6 Disetujui Dirut

function isApprovalAllowed($status, $nominal, $role, $type)
{
    $return = array("approve" => false, "reject" => false);

    //  Mencegah agar admin tidak bisa approve/tolak tender
    /*if (roleWhat($role) == "superadmin") {
        return ["approve" => true, "reject" => true];
    }*/

    $arrN = arrayOfNominal();

    //buyer
    if (($type == "barang" && roleWhat($role) == "buyer-barang") || ($type == "jasa" && roleWhat($role) == "buyer-jasa")) {
        if (in_array($status, array(0, 1))) {
            return array("approve" => true, "reject" => false);
        }
    }
    // Kabag
    if (($type == "barang" && roleWhat($role) == "kabag-barang") || ($type == "jasa" && roleWhat($role) == "kabag-jasa")) {
        if ($status == 7) {
            return array("approve" => true, "reject" => true);
        }
    }

    // Manager
    if (($type == "barang" && roleWhat($role) == "manager-barang") || ($type == "jasa" && roleWhat($role) == "manager-jasa")) {
        if ($nominal <= $arrN[1]) {
            if ($status == 2) {
                return array("approve" => true, "reject" => true);
            }
        } else {
            if ($status == 2) {
                return array("approve" => true, "reject" => true);
            }
        }
    }

    // GM
    if (roleWhat($role) == "general-manager") {
        if ($nominal <= $arrN[2]) {
            if ($nominal > $arrN[1]) {
                if ($status == 3) {
                    return array("approve" => true, "reject" => true);
                }
            }
        } else {
            if ($status == 3) {
                return array("approve" => true, "reject" => true);
            }
        }
    }

    // Dirut TB
    if (roleWhat($role) == "dirut-tb") {
        // if ($nominal <= $arrN[3]) {
        if ($nominal > $arrN[2]) {
            if ($status == 4) {
                return array("approve" => true, "reject" => true);
            }
        }
        /*} else {
            if ($status == 4) {
                return ["approve" => true, "reject" => true];
            }
        }*/
    }

    /* if (roleWhat($role) == "dirut") {
        // Top 2.5 M
        if ($nominal > $arrN[3]) {
            if ($status == 5) {
                return ["approve" => true, "reject" => true];
            }
        }
    }*/

    return $return;
}

if (!function_exists("arrayOfStatusApproval")) {
    function arrayOfStatusApproval()
    {
        return array(
            0 => '<span class="label bg-orange">Dikembalikan Dengan Catatan</span>',
            1 => '<span class="label label-primary">Draft</span>',
            7 => '<span class="label label-warning">Dikirimkan Kabag</span>',
            2 => '<span class="label label-light bg-dark">Disetujui Kabag</span>',
            3 => '<span class="label label-success">Disetujui Mgr</span>',
            4 => '<span class="label label-light bg-dark">Disetujui GM</span>',
            5 => '<span class="label label-success">Disetujui DTB</span>',
            6 => '<span class="label label-warning">Disetujui DU</span>',
            13 => '<span class="label label-primary">Proses Penawaran</span>',
            9 => '<span class="label label-success">Sedang Dievaluasi Pengadaan</span>',
            10 => '<span class="label label-success">Sedang Dievaluasi PPBJ</span>',
            11 => '<span class="label label-success">Sedang Dievaluasi User</span>',
            8 => '<span class="label label-danger">Final</span>',
            12 => '<span class="label label-success">Closed</span>',
        );
    }
}

if (!function_exists("approvalWhat")) {
    function approvalWhat($sts)
    {
        $status = arrayOfStatusApproval();

        if (!is_null($sts) && is_numeric($sts) && isset($status[$sts])) {
            return $status[$sts];
        } else {
            return $status;
        }
    }
}

if (!function_exists("roleWhat")) {
    function roleWhat($uuid)
    {
        $data = arrayOfRole();
        return isset($data[$uuid]) ? $data[$uuid] : null;
    }
}
if (!function_exists("roleWhatNew")) {
    function roleWhatNew($uuid)
    {
        $data = arrayOfRoleBaru();
        return isset($data[$uuid]) ? $data[$uuid] : null;
    }
}

if (!function_exists("getClientAddress")) {
    function getClientAddress()
    {
        $r = "";

        if (!empty($_SERVER["HTTP_CLIENT_IP"])) {
            $r = $_SERVER["HTTP_CLIENT_IP"];
        } elseif (!empty($_SERVER["HTTP_X_FORWARDED_FOR"])) {
            $r = $_SERVER["HTTP_X_FORWARDED_FOR"];
        } else {
            $r = $_SERVER["REMOTE_ADDR"];
        }

        return $r;
    }
}

if (!function_exists("nominalToApprove")) {
    function nominalToApprove($role, $nominal)
    {
        $nominal = intval($nominal);
        $return = false;
        $im = 50000000;
        $gm = 250000000;
        $dt = 25000000000;

        if ($role == "manager" && $nominal < $im) {
            // Manager
            $return = true;
        } elseif ($role == "general_manager" && $nominal > $im && $nominal < $gm) {
            // General Manager
            $return = true;
        } elseif ($role == "dirtb" && $nominal > $gm && $nominal < $dt) {
            // Direktur
            $return = true;
        } elseif ($role == "dirtb" && $nominal > $dt) {
            // Dirut
            $return = "dirut";
        }

        return $return;
    }
}

if (!function_exists("approveWhat")) {
    function approveWhat($what  = "reject", $role)
    {
        $return = 0;
        switch ($what) {
            case 'approve':
                if ($role == 'manager') {
                    // Manager
                    $return = 3;
                } elseif ($role == 'general_manager') {
                    // General Manager
                    $return = 5;
                } elseif ($role == 'dirtb') {
                    // Direktur
                    $return = 7;
                } elseif ($role == 'dirut') {
                    // Dirut
                    $return = 9;
                }
                break;
            case 'send':
                if (!is_null($nominal)) {
                    if ($role == 'manager') {
                        // Manager
                        $return = 2;
                    } elseif ($role == 'general_manager') {
                        // General Manager
                        $return = 4;
                    } elseif ($role == 'dirtb') {
                        // Direktur
                        $return = 6;
                    } elseif ($role == 'dirut') {
                        // Dirut
                        $return = 8;
                    }
                }
                break;
                /* case 'approve_send':
                $return = 3;
                break;*/
        }

        return $return;
    }

    function nominalacc($nominal, $status)
    {
        if ($nominal > 0 && $nominal <= 50000000) {
            // manager barang/jasa
            if ($status == '3' || $status == '8' || $status == '9' || roleWhat($role) == "manager-barang" || roleWhat($role) == "manager-jasa") {
                $cek = "true";
            } else {
                $cek = "false";
            }
        } elseif ($nominal > 50000000 && $nominal <= 250000000) {
            //GM
            if ($status == '4' || $status == '8' || $status == '9' || roleWhat($role) == 'general-manager') {
                $cek = "true";
            } else {
                $cek = "false";
            }
        } elseif ($nominal > 250000000) {
            // dtb
            if ($status == '5' || $status == '8' || $status == '9' || roleWhat($role) == 'dirut-tb') {
                $cek = "true";
            } else {
                $cek = "false";
            }
        }
        return $cek;
    }

    function tendernoteacc($nominal, $role)
    {
        if ($nominal > 0 && $nominal <= 50000000) {
            // manager barang/jasa
            if (roleWhat($role) == "manager-barang" || roleWhat($role) == "manager-jasa") {
                $cek = true;
            } else {
                $cek = false;
            }
        } elseif ($nominal > 50000000 && $nominal <= 250000000) {
            //GM
            if (roleWhat($role) == 'general-manager') {
                $cek = true;
            } else {
                $cek = false;
            }
        } elseif ($nominal > 250000000) {
            // dtb
            if (roleWhat($role) == 'dirut-tb') {
                $cek = true;
            } else {
                $cek = false;
            }
        }
        return $cek;
    }

    if (!function_exists("isTenderFinalApprover")) {
        function isTenderFinalApprover($role, $approval, $nominal)
        {
            $arrN = arrayOfNominal();
            $status = false;

            // Manager
            if ($nominal > 0 && $nominal <= $arrN["1"]) {
                if ($role == "manager-barang" || $role == "manager-jasa") {
                    if ($approval == 2) {
                        $status = true;
                    }
                }
            }
            // General Manager
            elseif ($nominal > $arrN["1"] && $nominal <= $arrN["2"]) {
                if ($role == "general-manager") {
                    if ($approval == 3) {
                        $status = true;
                    }
                }
            }
            // Dirtekbang (Dirut TB)
            elseif ($nominal > $arrN["2"]) {
                if ($role == "dirut-tb") {
                    if ($approval == 4) {
                        $status = true;
                    }
                }
            }

            return $status;
        }
    }

    if (!function_exists("isTenderFinalApproved")) {
        function isTenderFinalApproved($role, $status_approval, $nominal)
        {
            $arrN = arrayOfNominal();
            $status = false;
            $approval = intval($status_approval);

            // Manager
            if ($nominal > 0 && $nominal <= $arrN["1"]) {
                if ($role == "manager-barang" || $role == "manager-jasa") {
                    if ($approval == 3 || $approval > 7) {
                        $status = true;
                    }
                }
            }
            // General Manager
            elseif ($nominal > $arrN["1"] && $nominal <= $arrN["2"]) {
                if ($role == "general-manager") {
                    if ($approval == 4 || $approval > 7) {
                        $status = true;
                    }
                }
            }
            // Dirtekbang (Dirut TB)
            elseif ($nominal > $arrN["2"]) {
                if ($role == "dirut-tb") {
                    if ($approval == 5 || $approval > 7) {
                        $status = true;
                    }
                }
            }

            return $status;
        }
    }

    function jenisdata($je)
    {
        $data = DB::table('ref.jenis')->where('id_jenis', '=', $je)->first();

        return $data->nm_jenis;
    }
    function cektender($idtender)
    {
        $cek = DB::select("SELECT a.id_tender,a.jumlah,
                MAX ( a.purcase_group ) AS purchase_group
            FROM
                (
                SELECT A
                    .id_tender,
                    ( jumlah_a * jumlah_b ) jumlah,
                    p_item.purcase_group
                FROM
                    ( SELECT id_tender, COUNT ( DISTINCT ( ID ) ) jumlah_a FROM DATA.tender_rekanan GROUP BY id_tender )
                    A LEFT JOIN ( SELECT id_tender, COUNT ( DISTINCT ( ID ) ) jumlah_b FROM DATA.tender_item GROUP BY id_tender ) b ON A.id_tender = b.id_tender
                    JOIN data.tender_item t_item ON b.id_tender = t_item.id_tender
                    JOIN data.pr_item p_item ON t_item.id_itempr = p_item.id
                ) a  WHERE a.id_tender='$idtender' GROUP BY a.id_tender,a.jumlah");
        $d = str_replace('B', '', $cek[0]->purchase_group);
        if ($d > 0 && $d < 33) {
            $jenis = 1; //barang
        } else if ($d > 32 && $d < 101) {
            $jenis = 2; //jasa

        }
        return $jenis;
    }
    function ttd_tender($nik, $nominal, $jenis)
    {
        $view = DB::select("select * from ref.view_ttd");

        $kabag = array(
            'nik' => '',
            'nama' => '',
            'gradename'  => '',
            'unitname'  => '',
            'superiornik'  => '',
            'status'  => '',
        );
        $manager = array(
            'nik' => '',
            'nama' => '',
            'gradename'  => '',
            'unitname'  => '',
            'superiornik'  => '',
            'status'  => '',
        );
        $gm = array(
            'nik' => '',
            'nama' => '',
            'gradename'  => '',
            'unitname'  => '',
            'superiornik'  => '',
            'status'  => '',
        );
        $dirtek = array(
            'nik' => '',
            'nama' => '',
            'gradename'  => '',
            'unitname'  => '',
            'superiornik'  => '',
            'status'  => '',
        );
        $dirut = array(
            'nik' => '',
            'nama' => '',
            'gradename'  => '',
            'unitname'  => '',
            'superiornik'  => '',
            'status'  => '',
        );

        //  Checking Kabag
        $kabag_def = $kabag;
        $kabag_exists = false;

        foreach ($view as $key1 => $value) {
            /*if ($nik == $value->nik) {
                if($nik != $value->nik){
                    continue;
                 }
                $kabag['nik'] = $value->nik;
                $kabag['nama'] = $value->nama;
                $kabag['gradename'] = $value->gradename;
                $kabag['unitname'] = $value->unitname;
                $kabag['superiornik'] = $value->superiornik;
                $kabag['status'] = '2';

            }else {
                if ($jenis==1) {
                    $nik = '2125406';
                }else{
                    $nik = '2944780';
                }
                if($nik != $value->nik){
                    continue;
                 }
                $kabag['nik'] = $value->nik;
                $kabag['nama'] = $value->nama;
                $kabag['gradename'] = $value->gradename;
                $kabag['unitname'] = $value->unitname;
                $kabag['superiornik'] = $value->superiornik;
                $kabag['status'] = '2';

            }*/

            if ($nik == $value->nik) {
                $kabag_exists = true;

                $kabag['nik'] = $value->nik;
                $kabag['nama'] = $value->nama;
                $kabag['gradename'] = $value->gradename;
                $kabag['unitname'] = $value->unitname;
                $kabag['superiornik'] = $value->superiornik;
                $kabag['status'] = '2';
            }

            if ($jenis == 1 && $value->nik == "2125406") {
                $kabag_def['nik'] = $value->nik;
                $kabag_def['nama'] = $value->nama;
                $kabag_def['gradename'] = $value->gradename;
                $kabag_def['unitname'] = $value->unitname;
                $kabag_def['superiornik'] = $value->superiornik;
                $kabag_def['status'] = '2';
            } elseif ($value->nik == "2944780") {
                $kabag_def['nik'] = $value->nik;
                $kabag_def['nama'] = $value->nama;
                $kabag_def['gradename'] = $value->gradename;
                $kabag_def['unitname'] = $value->unitname;
                $kabag_def['superiornik'] = $value->superiornik;
                $kabag_def['status'] = '2';
            }
        }

        if (!$kabag_exists) {
            $kabag = $kabag_def;
        }

        //  Checking Manager
        foreach ($view as $v1) {
            if ($kabag['superiornik'] != $v1->nik) {
                continue;
            }

            $manager['nik'] = $v1->nik;
            $manager['nama'] = $v1->nama;
            $manager['gradename'] = $v1->gradename;
            $manager['unitname'] = $v1->unitname;
            $manager['superiornik'] = $v1->superiornik;
            $manager['status'] = '3';
        }

        foreach ($view as $key => $va1) {
            if ($manager['superiornik'] != $va1->nik) {
                continue;
            }
            $gm['nik'] = $va1->nik;
            $gm['nama'] = $va1->nama;
            $gm['gradename'] = $va1->gradename;
            $gm['unitname'] = $va1->unitname;
            $gm['superiornik'] = $va1->superiornik;
            $gm['status'] = '4';
        }
        foreach ($view as $key => $va2) {
            if ($gm['superiornik'] != $va2->nik) {
                continue;
            }
            $dirtek['nik'] = $va2->nik;
            $dirtek['nama'] = $va2->nama;
            $dirtek['gradename'] = $va2->gradename;
            $dirtek['unitname'] = $va2->unitname;
            $dirtek['superiornik'] = $va2->superiornik;
            $dirtek['status'] = '5';
        }
        foreach ($view as $key => $va3) {
            if ($dirtek['superiornik'] != $va3->nik) {
                continue;
            }
            $dirut['nik'] = $va3->nik;
            $dirut['nama'] = $va3->nama;
            $dirut['gradename'] = $va3->gradename;
            $dirut['unitname'] = $va3->unitname;
            $dirut['superiornik'] = $va3->superiornik;
            $dirut['status'] = '6';
        }
        if ($nominal > 0 && $nominal <= 50000000) {

            $tampil = array('ttd1' => $kabag, 'ttd2' => $manager);
        } elseif ($nominal > 50000000 && $nominal <= 250000000) {
            $tampil = array('ttd1' => $manager, 'ttd2' => $gm);
        } elseif ($nominal > 250000000) {
            $tampil = array('ttd1' => $gm, 'ttd2' => $dirtek);
        }

        /*elseif ($nominal >250000000 && $nominal <= 2500000000) {
            $tampil = array('ttd1'=>$gm,'ttd2'=>$dirtek);

        }elseif ($nominal >2500000000) {
            $tampil = array('ttd1'=>$dirtek,'ttd2'=>$dirut);
        }*/

        return $tampil;
    }

    function get_ttd($nominal, $status, $jenis)
    {
        if ($nominal > 0 && $nominal <= 50000000) {
            if ($status == '5') {
                $cek = "true";
                if ($jenis = 1) {
                    // barang
                    $data = array('type' => $cek, 'lv1' => '3bc5a11c-f5e5-46b9-8bf7-6112cd6b165d', 'lv2' => 'deb10012-bfaf-4a2f-8ffc-7c3808565d1e');
                } elseif ($jenis = 2) {
                    //jasa
                    $data = array('type' => $cek, 'lv1' => '3bc5a11c-f5e5-46b9-8bf7-6112cd6b165d', 'lv2' => '6d0287d7-da9f-4776-850c-c8f4215e18e7');
                }
            } else {
                $cek = "false";
                if ($jenis = 1) {
                    // barang
                    $data = array('type' => $cek, 'lv1' => '3bc5a11c-f5e5-46b9-8bf7-6112cd6b165d', 'lv2' => 'deb10012-bfaf-4a2f-8ffc-7c3808565d1e');
                } elseif ($jenis = 2) {
                    //jasa
                    $data = array('type' => $cek, 'lv1' => '3bc5a11c-f5e5-46b9-8bf7-6112cd6b165d', 'lv2' => '6d0287d7-da9f-4776-850c-c8f4215e18e7');
                }
            }
        } elseif ($nominal > 50000000 && $nominal <= 250000000) {
            if ($status == '7') {
                $cek = "true";
                if ($jenis = 1) {
                    // barang
                    $data = array('type' => $cek, 'lv1' => 'deb10012-bfaf-4a2f-8ffc-7c3808565d1e', 'lv2' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1');
                } elseif ($jenis = 2) {
                    //jasa
                    $data = array('type' => $cek, 'lv1' => '6d0287d7-da9f-4776-850c-c8f4215e18e7', 'lv2' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1');
                }
            } else {
                $cek = "false";
                if ($jenis = 1) {
                    // barang
                    $data = array('type' => $cek, 'lv1' => 'deb10012-bfaf-4a2f-8ffc-7c3808565d1e', 'lv2' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1');
                } elseif ($jenis = 2) {
                    //jasa
                    $data = array('type' => $cek, 'lv1' => '6d0287d7-da9f-4776-850c-c8f4215e18e7', 'lv2' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1');
                }
            }
        } elseif ($nominal > 250000000) {
            if ($status == '9') {
                $cek = "true";
                $data = array('type' => $cek, 'lv1' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1', 'lv2' => '098ac8e1-fac2-4569-b42a-456b09f2f374');
            } else {
                $cek = "false";
                $data = array('type' => $cek, 'lv1' => 'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1', 'lv2' => '098ac8e1-fac2-4569-b42a-456b09f2f374');
            }
        }
        /*elseif($nominal >250000000 && $nominal <= 2500000000){
         if($status == '9'){
            $cek="true";
                 $data=array('type'=>$cek,'lv1'=>'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1','lv2'=>'098ac8e1-fac2-4569-b42a-456b09f2f374');

            }else{
             $cek ="false";
                $data=array('type'=>$cek,'lv1'=>'f6345c0f-d6e7-4b83-9e6b-3193593dd3e1','lv2'=>'098ac8e1-fac2-4569-b42a-456b09f2f374');
            }
        }elseif ($nominal > 2500000000) {
         if($status == '11'){

             $cek="true";
             $data=array('type'=>$cek,'lv2'=>'162df0b3-7b1b-43e4-9f31-af9712a179d8','lv1'=>'098ac8e1-fac2-4569-b42a-456b09f2f374');
            }else{
                $cek ="false";
                $data=array('type'=>$cek,'lv2'=>'162df0b3-7b1b-43e4-9f31-af9712a179d8','lv1'=>'098ac8e1-fac2-4569-b42a-456b09f2f374');
            }
        }*/

        return $data;
    }
    function jumlah_file($item)
    {
        $file = DB::table('data.pr_dokumen')->selectRaw('count(*) jumlah')->where('id_item_pr', '=', $item)->first();
        // $file=DB::select("SELECT count(p.*) jumlah from data.pr_dokumen p where p.id_item_pr=$item");

        if ($file) {
            $r = $file->jumlah;
        } else {
            $r = 0;
        }
        return $r;
    }
}
function query_tgl_evaluasi($id_item_pr)
{
    $evaluasi = DB::select("SELECT
                *
            FROM
                data.pr_item item
                RIGHT JOIN (
                SELECT
                    t_item.id_itempr,
                    A.created_at AS tanggal_final,
                    B.created_at tanggal_awal
                FROM
                    data.tender_item t_item
                    LEFT JOIN (
                    SELECT MAX
                        ( ta.status_approval ) status_approval,
                        ta.id_tender,
                        ta.created_at
                    FROM
                        data.tender_approval ta
                    WHERE
                        ta.status_approval = '8'
                    GROUP BY
                        ta.id_tender,
                        ta.created_at
                    ) A ON t_item.id_tender = A.id_tender
                    LEFT JOIN (
                    SELECT MAX
                        ( ta.status_approval ) status_approval,
                        ta.id_tender,
                        ta.created_at
                    FROM
                        data.tender_approval ta
                    WHERE
                        ta.status_approval = '9'
                    GROUP BY
                        ta.id_tender,
                        ta.created_at
                    ) b ON b.id_tender = t_item.id_tender
                ) evaluasi ON item.id = evaluasi.id_itempr where evaluasi.id_itempr='$id_item_pr'");
    $data = array();
    foreach ($evaluasi as $key => $value) {
        # code...
        $data[$value->id_itempr]['no_pr'] = $value->no_pr;
        $data[$value->id_itempr]['tanggal_awal'] = $value->tanggal_awal;
        $data[$value->id_itempr]['tanggal_final'] = $value->tanggal_final;
    }

    return $data;
}

if (!function_exists("isEmailValid")) {
    function isEmailValid($email)
    {
        $pattern = "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$^";
        return (!preg_match($pattern, trim($email))) ? false : true;
    }
}

if (!function_exists("isEmailValidV2")) {
    function isEmailValidV2($email)
    {
        if (is_null($email) || empty($email)) {
            return false;
        }

        $e = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        return filter_var($e, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists("getUserPurchaseGroup")) {
    function getUserPurchaseGroup($role)
    {
        $purchase_group = "";

        switch ($role) {
            case 'buyer-barang':
            case 'kabag-barang':
            case 'manager-barang':
            case 'staff':
            case 'staff-iet':
            case 'kabag-barangppbj':
            case 'kabag-iet':
                $purchase_group = "barang";
                break;
            case 'buyer-jasa':
            case 'kabag-jasa':
            case 'manager-jasa':
            case 'staff-jasappbj':
            case 'staff-koordinator':
            case 'kabag-jasappbj':
                $purchase_group = "jasa";
                break;
            default:
                $purchase_group = "";
                break;
        }

        return $purchase_group;
    }
}

if (!function_exists("isValidUUID")) {
    function isValidUUID($uuid)
    {
        $patern = '/^[0-9A-F]{8}-[0-9A-F]{4}-4[0-9A-F]{3}-[89AB][0-9A-F]{3}-[0-9A-F]{12}$/i';
        return preg_match($patern, $uuid);
    }
}

if (!function_exists("getCriteriaPresentaseHtml")) {
    function getCriteriaPresentaseHtml($presentase)
    {
        //  digunakan untuk menyesuaikan jumlah presentase
        if ($presentase >= 100) {
            return '<span class="text-success">100%</span>';
        } else {
            return '<span class="text-danger">' . $presentase . "%</span>";
        }
    }
}

if (!function_exists("slaStatusPRApproval")) {
    //  array ini hanya berkaitan dengan inbox
    function slaStatusPRApproval()
    {
        return array(
            111 => "<span class=\"label label-success\">Approval PR</span>",
            112 => "<span class=\"label label-success\">PR Masuk</span>",
            113 => "<span class=\"label label-success\">Disposisi PR</span>",
            114 => "<span class=\"label label-success\">Disposisi PR Agreement</span>",
        );
    }
}

if (!function_exists("slaStatusWhat")) {
    function slaStatusWhat($i)
    {
        //  Karena tidak bisa di merge, maka akan dicek per array mulai dari status tender
        $arr1 = arrayOfStatusApproval();
        $arr2 = slaStatusPRApproval();
        $r = "";

        if (is_numeric($i)) {
            if (isset($arr1[$i])) {
                $r = $arr1[$i];
            } elseif (isset($arr2[$i])) {
                $r = $arr2[$i];
            }
        }

        return $r;
    }
}

if (!function_exists("statusLogEvaluations")) {
    function statusLogEvaluations($key = null, $return_string = false)
    {
        $arr = array(
            1 => '<label class="label bg-dark text-white text-center">No Action</label>',
            2 => '<label class="label label-info text-center">Sesuai</label>',
            3 => '<label class="label label-warning text-center">Tidak Sesuai</label>',
            4 => '<label class="label label-success text-center">Diterima</label>',
            5 => '<label class="label label-warning text-center">Diterima dengan Catatan</label>',
            6 => '<label class="label label-danger text-center">Ditolak</label>',
            7 => '<label class="label label-primary text-center">Mengirimkan Evaluasi</label>',
            // 8 => '<label class="label label-warning text-center">Disposisi</label>',
            10 => '<label class="label label-info text-center">Catatan Komersil</label>',
            11 => '<label class="label label-info text-center">Catatan Teknis</label>',
            12 => '<label class="label label-success text-center">Approve Komersil</label>',
            13 => '<label class="label label-success text-center">Approve Teknis</label>',
            14 => '<label class="label label-warning text-center">Perubahan OE</label>',
            15 => '<label class="label label-danger text-center">Final</label>',
            16 => '<label class="label label-success text-center">Mengunggah File Lampiran</label>',
            17 => '<label class="label label-warning text-center">Memperbarui File Lampiran</label>'
        );

        if (!is_null($key) && is_numeric($key) && isset($arr[intval($key)])) {
            return $arr[$key];
        } elseif ($return_string) {
            return "";
        }

        return $arr;
    }
}

//  Akan digunakan untuk pemberian label (button) role yang diatur secara statis. Agar nanti memudahkan pada saat penggantian.
//  Data key jangan dirubah hanya alias nya saja.
if (!function_exists("roleAlias")) {
    function roleAlias($role = null)
    {
        $r = "";

        $alias = array(
            "superadmin" => "Admin",
            "departement" => "Departement",
            "manager-departement" => "VP Departement",
            "buyer-barang" => "Buyer Barang",
            "buyer-jasa" => "Buyer Jasa",
            "kabag-barang" => "Superintenden Daan Barang",
            "kabag-jasa" => "Superintenden Daan Jasa",
            "manager-barang" => "VP Daan Barang",
            "manager-jasa" => "VP Daan Jasa",
            "general-manager" => "SVP Pengadaan",
            "dirut-tb" => "DIRTEKBANG",
            "staff" => "Staf PPBJ Barang",
            "staff-iet" => "Staf PPBJ IET",
            "staff-jasappbj" => "Staf PPBJ Jasa",
            "kabag-jasappbj" => "Superintenden PPBJ Jasa",
            "kabag-barangppbj" => "Superintenden PPBJ Barang",
            "kabag-iet" => "Superintenden PPBJ IET",
            "manager-perencanaanppbj" => "VP PPBJ"
        );

        if (!is_null($role) && !empty($role) && isset($alias[$role])) {
            $r = $alias[$role];
        }
    }
}

if (!function_exists("getPurchaseGroupType")) {
    function getPurchaseGroupType($purchase_group)
    {
        $str = substr(trim($purchase_group), 1, strlen(trim($purchase_group)) - 1);
        $int = is_numeric($str) ? intval($str) : 0;

        return $int < 33 ? "barang" : "jasa";
    }
}

if (!function_exists("ribbonKeys")) {
    function ribbonKeys($key = null)
    {
        $keys = array(
            // Can & Pengawasan
            "MCPPRL" => "PR List",
            // Pengadaan
            "MPDPR" => "Disposisi PR",
            "MPDPRA" => "Disposisi PR (Agreement)",
            "MPPRI" => "PR Masuk",
            "MPT" => "Tender",
            "MPP" => "Penawaran",
            "MPEP" => "Evaluasi Penawaran",
            "MPPO" => "Purchase Order",
            // Master
            "RKMK1" => "Jenis Upload Dokumen",
            "RKMV1" => "Rekanan",
            "RKMP1" => "Pegawai",
            "RKMJ1" => "Metode Pengadaan",
            "RKMC1" => "Arsip Kontrak/SP",
            "RKMC2" => "Kriteria Evaluasi",
            "RKMU1" => "Unit Kerja",
            "RKMST1" => "SLA Tender",
            "RKMSST1" => "SLA Status Tender",
            // Laporan
            "MLT" => "Laporan Tender",
            "MLIP1" => "Laporan Item PR",
            "MLPO" => "Laporan PO",
            "MLIP2" => "Laporan Info Progress",
            // Setting
            "MSR" => "Role",
            "MSM" => "Menu",
            "MSP" => "Pengguna",
            "MSML" => "Mapping Login"
        );

        if (is_null($key)) {
            return $keys;
        } else {
            return isset($keys[$key]) ? $keys[$key] : "";
        }
    }
}

if (!function_exists("getStaticApproveTo")) {
    function getStaticApproveTo($param)
    {
        if (is_null($param)) {
            return "";
        } else {
            $arr = array("kbg_iet" => "2094922", "kbg_canbar" => "2864478", "kbg_canjas" => "2115316");

            return $arr[$param];
        }
    }
}

if (!function_exists("arrayOfStatusPenawaran")) {
    function arrayOfStatusPenawaran()
    {
        return array(
            '0' => '<label class="label label-danger">DRAFT BELUM DIBUAT</label>',
            '1' => '<label class="label label-success">DRAFT TELAH DIBUAT</label>',
            '2' => '<label class="label label-success">DIKIRIM KE EVALUASI</label>',
            '3' => '<label class="label label-success">DATA COMPLETE</label>'
        );
    }
}

if (!function_exists("createOrIgnoreDir")) {
    function createOrIgnoreDir($dir)
    {
        if (!is_dir($dir)) {
            mkdir($path, 0777, true);
        }
    }
}

if (!function_exists("removeOrIgnoreFile")) {
    function removeOrIgnoreFile($filename)
    {
        if (file_exists($filename)) {
            unlink($filename);
        }
    }
}

if (!function_exists("isJson")) {
    function isJson($str)
    {
        if (!empty($str)) {
            json_decode($str);

            return (json_last_error() === JSON_ERROR_NONE);
        }

        return false;
    }
}

if (!function_exists("isNullOrEmptyString")) {
    function isNullOrEmptyString($str)
    {
        return (!isset($str) || trim($str) === "");
    }
}

if (!function_exists("getPriorityFromValue")) {
    function getPriorityFromValue($value)
    {
        if (!empty($value)) {
            $param = strtolower(trim($value));
            $arr_priority = array();

            foreach (prioritas() as $k => $v) {
                $arr_priority[strtolower(trim($v))] = $k;
            }

            if (isset($arr_priority[$param])) {
                return $arr_priority[$param];
            }

            return "";
        }

        return "";
    }
}

if (!function_exists("arrayOfStatusEmail")) {
    function statusEmail($status = "")
    {
        $arr = array(
            "1" => '<label class="label label-danger text-center text-uppercase">Belum Dikirim</label>',
            "2" => '<label class="label label-warning text-center text-uppercase">Belum Dibaca</label>',
            "3" => '<label class="label label-success text-center text-uppercase">Sudah Dibaca</label>'
        );

        if (!isNullOrEmptyString($status)) {
            if (is_numeric($status) && isset($arr[$status])) {
                return $arr[$status];
            }
        }

        return $arr;
    }
}

if (!function_exists("isBuyer")) {
    function isBuyer($grade)
    {
        if (!is_null($grade) && !empty($grade)) {
            $first_grade = substr($grade, 0, 1);

            if (is_numeric($first_grade) && in_array(intval($first_grade), array(4, 5, 6))) {
                return true;
            }
        }

        return false;
    }
}
