<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePascaPerecanaanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pasca_perencanaan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_mulai')->nullable();
            $table->integer('id_formulir_perencanaan')->unsigned();
            $table->string('stackholder')->nullable();
            $table->integer('ba')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('status')->nullable();
            $table->string('vendor')->nullable();
            $table->string('anggota_tim')->nullable();
            $table->integer('vendor_id')->unsigned()->nullable();
            $table->string('created_by');
            $table->string('updated_by');
            $table->date('deleted_at')->nullable();
            $table->timestamps();
            $table->integer('is_done')->nullable();
            $table->string('internal_id')->nullable();
            $table->integer('pm')->nullable();
            $table->integer('qa')->nullable();
            $table->index('id_formulir_perencanaan');
            $table->index('stackholder');
            $table->index('ba');
            $table->index('vendor_id');
            $table->index('pm');
            $table->index('qa');
            $table->foreign('vendor_id')->references('id')->on('vendor')->nullable();
            $table->foreign('id_formulir_perencanaan')->references('id')->on('formulir_perencanaan');
            $table->foreign('stackholder')->references('unitId')->on('unit_kerja')->nullable();
            $table->foreign('ba')->references('id')->on('bussines_analys')->nullable();
            $table->foreign('pm')->references('id')->on('projectmanager')->nullable();
            $table->foreign('qa')->references('id')->on('quality_assurance')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pasca_perecanaan');
    }
}
