<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        $stakeholeder = ["Lead Business Analyst", "Business Analyst","Developer","IT Insfrastructure","User","Super Admin", "IT Pentester", "IT Load Tester", "Lead IT Infrastructure"];
        Schema::create('users', function (Blueprint $table) {
            $table->string('nik')->primary();
            $table->string('email')->unique();
            $table->string("nama");
            $table->string('password');
            $table->string("grade");
            $table->string("role");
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
        Schema::dropIfExists('users');
    }
}
