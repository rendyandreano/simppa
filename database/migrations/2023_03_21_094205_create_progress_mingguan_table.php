<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgressMingguanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('progress_mingguan', function (Blueprint $table) {
            $table->id();
            $table->integer('id_pasca_perencanaan')->unsigned();
            $table->integer('id_kategori')->unsigned();
            $table->string('keterangan_progress');
            $table->string('rencana_progress_selanjutnya');
            $table->string('status');
            $table->string('pic');
            $table->integer('progress');
            $table->date('deleted_at')->nullable();
            $table->string('created_by');
            $table->string('updated_by');
            $table->timestamps();
            $table->string('bulan');
            $table->string('minggu');
            $table->date('tanggal');
            $table->index('id_pasca_perencanaan');
            $table->index('id_kategori');
            $table->foreign('id_pasca_perencanaan')->references('id')->on('pasca_perencanaan');
            $table->foreign('id_kategori')->references('id')->on('kategori');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('progress_mingguan');
    }
}
