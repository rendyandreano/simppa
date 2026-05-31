<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActiveOrNonactiveOnDataPegawai extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('data_pegawai', function (Blueprint $table) {
            $table->boolean('aktif')->default(1)->after('namaBag')->comment('1 = active, 0 = nonactive');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_pegawai', function (Blueprint $table) {
            $table->dropColumn('aktif');
        });
    }
}
