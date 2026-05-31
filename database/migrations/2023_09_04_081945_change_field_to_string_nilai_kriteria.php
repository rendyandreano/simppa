<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeFieldToStringNilaiKriteria extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('formulir_perencanaan', function (Blueprint $table) {
            DB::statement('DROP VIEW IF EXISTS v_perencanaan_aplikasi');
            Schema::table('formulir_perencanaan', function (Blueprint $table) {
                $table->string('nilai_kriteria', 255)->change(); // Change the data type
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('formulir_perencanaan', function (Blueprint $table) {
            $table->integer('nilai_kriteria')->nullable()->change();
        });
    }
}
