<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataPegawaiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_pegawai', function (Blueprint $table) {
            $table->string("nik")->primary();
            $table->string("nama");
            $table->string("email")->unique();
            $table->string("foto");
            $table->string("grade");
            $table->string("gradeName")->nullable();
//            $table->string("unit_id")->unsigned()->nullable();
//            $table->foreign("unit_id")->references("unitId")->on("unit_kerja")->onDelete("cascade")->onUpdate("cascade");
            $table->string("unit_id")->references("unitId")->on("unit_kerja")->onDelete("cascade")->onUpdate("cascade")->nullable();
            $table->string("superiorNik")->nullable();
            $table->string("superiorName")->nullable();
            $table->string("idKomp")->nullable();
            $table->string("namaKomp")->nullable();
            $table->string("idDep")->nullable();
            $table->string("namaDep")->nullable();
            $table->string("idBag")->nullable();
            $table->string("namaBag")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_pegawai');
    }
}
