<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailKategoriTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_activity');
            $table->string('created_by');
            $table->string('updated_by');
            $table->date('deleted_at')->nullable();
            $table->timestamps();
            $table->string('deliverable');
            $table->string('confident_level');
            $table->float('bobot');
            $table->string('jenis_pengadaan');
            $table->integer('prioritas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activity');
    }
}
