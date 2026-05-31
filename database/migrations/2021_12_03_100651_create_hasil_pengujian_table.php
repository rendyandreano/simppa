<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHasilPengujianTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hasil_pengujian', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->references("kode_unik")->on("formulir_pengajuan")->onDelete("cascade")->onUpdate("cascade");
            $table->enum("status", ["1", "0"]);
            $table->string("name_file");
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
        Schema::dropIfExists('hasil_pengujian');
    }
}
