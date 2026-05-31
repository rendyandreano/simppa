<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormulirPengajuanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('formulir_pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string("kode_unik");
            $table->string("nama_aplikasi");
            $table->string("deskripsi_aplikasi");
            $table->string("alamat_subdomain");
            $table->string("versi_mobile")->nullable();
            $table->string("keterangan_versi_mobile")->nullable();
            $table->string("bahasa_pemrograman");
            $table->string("bahasa_pemrograman_lainnya")->nullable();
            $table->string("bahasa_pemrograman_mobile")->nullable();
            $table->string("dbms");
            $table->string("operating_system");
            $table->string("memory");
            $table->string("storage");
            $table->string("prosessor");
            $table->string("versi_bahasa_pemrograman");
            $table->string("add_on_khusus");
            $table->string("internet");
            $table->string("jam_traffic");
            $table->string("jam_operasional");
            $table->string("web_server")->nullable();
            $table->string("pertumbuhan_data")->nullable();
            $table->string("versi_database")->nullable();
//            $table->string("user_id")->unsigned();
//            $table->foreign("user_id")->references("nik")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->string("user_id")->references("nik")->on("users")->onDelete("cascade")->onUpdate("cascade");


            $table->string("pic_id")->references("nik")->on("users")->onDelete("cascade")->onUpdate("cascade")->nullable();
            $table->string("unit_id")->references("unitId")->on("unit_kerja")->onDelete("cascade")->onUpdate("cascade")->nullable();
            $table->string("idKomp")->nullable();

            $table->string("status");
            $table->string("a_vp_unit")->nullable();
            $table->string("a_svp_unit")->nullable();
            $table->string("a_vp_ti")->nullable();
            $table->string("a_svp_ti")->nullable();
            $table->string("user_ba")->nullable()->references("nik")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->string("catatan_ba")->nullable();
            $table->string("keterangan")->nullable();
            $table->string("no_lampiran")->nullable();
            $table->string("brd")->nullable();
            $table->string("uat")->nullable();
            $table->string("eut")->nullable();
            $table->string("user_manual")->nullable();
            $table->string("bast")->nullable();
            $table->enum("type", ["Website","Mobile","Domain"]);
            $table->enum("type_development", ["1","0"]);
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
        Schema::dropIfExists('formulir_pengajuan');
    }
}
