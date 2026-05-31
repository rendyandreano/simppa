<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeToTextField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('formulir_perencanaan', function (Blueprint $table) {
            $table->text('penjelasan')->change();
            $table->text('penjelasan_kriteria')->change();
            $table->text('nilai_kriteria')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('formulir_perencanaan', function (Blueprint $table) {
            $table->string('penjelasan')->change();
            $table->string('penjelasan_kriteria')->change();
            $table->string('nilai_kriteria')->change();
        });
    }
}
