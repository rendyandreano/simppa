<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemedialTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('remedial_test', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->index()->references("kode_unik")->on("formulir_pengajuan")->onDelete("cascade")->onUpdate("cascade");
            $table->string("keterangan");
            $table->string("file_remedial")->nullable();
            $table->enum("status", ["1", "0", "2", "3"]);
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
        Schema::dropIfExists('remedial_test');
    }
}
