<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPenjelasanKriteriaOnFormulirPerenceanaan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('formulir_perencanaan', function (Blueprint $table) {
            $table->string('kriteria')->nullable()->after('uraian_permintaan');
            $table->integer('nilai_kriteria')->nullable()->after('kriteria');
            $table->string('penjelasan_kriteria')->nullable()->after('nilai_kriteria');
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
            $table->dropColumn('kriteria');
            $table->dropColumn('nilai_kriteria');
            $table->dropColumn('penjelasan_kriteria');
        });
    }
}
