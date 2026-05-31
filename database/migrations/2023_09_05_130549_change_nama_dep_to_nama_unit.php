<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNamaDepToNamaUnit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('daftar_managers', function (Blueprint $table) {
            $table->dropColumn('namaDep');
            $table->string('unit_id')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('daftar_managers', function (Blueprint $table) {
            $table->dropColumn('unit_id');
            $table->string('namaDep')->after('id');
        });
    }
}
