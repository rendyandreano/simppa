<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approval', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik")->references("kode_unik")->on("formulir_pengajuan")->onDelete("cascade")->onUpdate("cascade");
            $table->string("user_id")->references("nik")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->string("proses");
            $table->string("pesan")->default("-");
            $table->enum("status", ["0", "1", "2", "3", "4", "5"]);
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
        Schema::dropIfExists('approval');
    }
}
