<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateRemedialTestView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        DB::statement(
//            "create view remedial_test_view as select formulir_pengajuan.*, data_pegawai.unit_id, data_pegawai.nama from formulir_pengajuan
//            left join data_pegawai
//            on formulir_pengajuan.user_id = data_pegawai.nik
//            where formulir_pengajuan.kode_unik NOT IN (select remedial_test.kode_unik from remedial_test where status = '0')
//            and formulir_pengajuan.status = 'Dokumentasi Lengkap' or formulir_pengajuan.status = 'Lolos Load Testing Development'
//            or formulir_pengajuan.status = 'Lolos Load Testing Production' or formulir_pengajuan.status = 'Review IT Insfrastructure'
//            and formulir_pengajuan.keterangan = 'Business Analyst' or formulir_pengajuan.keterangan = 'IT Insfrastructure'
//            and formulir_pengajuan.a_vp_unit = '1' and formulir_pengajuan.a_svp_unit = '1'"
//        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
//        DB::statement("DROP VIEW remedial_test_view");
//        Schema::dropIfExists('remedial_test_view');
    }
}
