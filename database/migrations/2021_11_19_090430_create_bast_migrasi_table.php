<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBastMigrasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bast_migrasi', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->references("kode_unik")->on("formulir_pengajuan")->onDelete("cascade")->onUpdate("cascade");
            $table->text("deskripsi_pekerjaan");
            $table->dateTime("date_migrasi");
            $table->dateTime("date_serah_terima");
            $table->text("note");
            $table->text("coment")->nullable();
            $table->string("a_vp_unit")->nullable();
            $table->string("a_bpo")->nullable();
            $table->string("a_vp_ti")->nullable();
            $table->string("a_staff_ti")->nullable();
            $table->string("status");
            $table->string("keterangan")->nullable();
            $table->string("no_lampiran")->nullable();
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
        Schema::dropIfExists('bast_migrasi');
    }
}
