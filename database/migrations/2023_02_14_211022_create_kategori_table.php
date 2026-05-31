<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKategoriTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->integer('id_pasca_perencanaan')->unsigned();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('deliverable');
            $table->string('convident_level');
            $table->integer('bobot');
            $table->string('created_by');
            $table->string('updated_by');
            $table->date('deleted_at')->nullable();
            $table->timestamps();
            $table->string('nama_activity');
            $table->string('progres_rencana')->nullable();
            $table->integer('prioritas')->nullable();
            $table->index('id_pasca_perencanaan');
            $table->foreign('id_pasca_perencanaan')->references('id')->on('pasca_perencanaan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kategori');
    }
}
