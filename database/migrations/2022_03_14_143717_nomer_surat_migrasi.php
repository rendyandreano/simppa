<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class NomerSuratMigrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nomer_surat_migrasi', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->references("kode_unik")->on("formulir_pengajuan")->onDelete("cascade")->onUpdate("cascade");
            $table->integer("nomer_surat");
            $table->string("type_surat");
            $table->string("kode_unit");
            $table->string("type_permintaan");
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
        Schema::dropIfExists('nomer_surat_migrasi');
    }
}
