<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file', function (Blueprint $table) {
            $table->id();
            $table->integer('id_pasca_perencanaan')->unsigned();
            $table->integer('id_template')->unsigned();
            $table->string('nama_file');
            $table->string('original_name');
            $table->string('created_by');
            $table->string('updated_by');
            $table->date('deleted_at')->nullable();
            $table->timestamps();
            $table->index('id_pasca_perencanaan');
            $table->index('id_template');
            $table->foreign('id_pasca_perencanaan')->references('id')->on('pasca_perencanaan');
            $table->foreign('id_template')->references('id')->on('template');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('file');
    }
}
