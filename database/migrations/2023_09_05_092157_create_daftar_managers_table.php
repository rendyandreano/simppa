<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDaftarManagersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('daftar_managers', function (Blueprint $table) {
            $table->id();
            $table->string('namaDep');
            $table->string('nama')->nullable();
            $table->string('nik')->nullable();
            $table->string('status')->nullable();
            $table->text('log_user')->nullable();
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
        Schema::dropIfExists('daftar_managers');
    }
}
