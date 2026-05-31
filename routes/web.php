<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\Pengajuan_FormulirController;
use App\Http\Controllers\VP\Pengajuan_Formulir_VpController;
use App\Http\Controllers\SVP\Pengajuan_Formulir_SvpController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\All\CekFormulirController;
use App\Http\Controllers\User\Edit_Pengajuan_FormulirController;
use App\Http\Controllers\Super_Admin\Log_Aktivitas_AdminController;
use App\Http\Controllers\Tes\TesController;
use App\Http\Controllers\Super_Admin\DatabaseController;
use App\Http\Controllers\Super_Admin\Bahasa_PemrogramanController;
use App\Http\Controllers\Business_Analyst\Pengajuan_Formulir_BAController;
use App\Http\Controllers\Business_Analyst\Status_Pengajuan_BAController;
use App\Http\Controllers\VP_TI\Pengajuan_Formulir_Vp_TIController;
use App\Http\Controllers\All\Dokumen_Controller;
use App\Http\Controllers\LBA\Pengajuan_Formulir_LBAController;
use App\Http\Controllers\Super_Admin\Searching_AdminController;
use App\Http\Controllers\Business_Analyst\View_Production_BAController;
use App\Http\Controllers\LBA\View_Production_LBAController;
use App\Http\Controllers\IT_Insfrastructure\Load_TestingController;
use App\Http\Controllers\IT_Insfrastructure\Dokumen_BAST_ITIController;
use App\Http\Controllers\SVP\Final_PengajuanController;
use App\Http\Controllers\User\MainPageController;
use App\Http\Controllers\VP\MainPage_VPController;
use App\Http\Controllers\SVP\MainPage_SVPController;
use App\Http\Controllers\LBA\MainPage_LBAController;
use App\Http\Controllers\Business_Analyst\MainPage_BAController;
use App\Http\Controllers\IT_Insfrastructure\MainPage_IT_InsfrastructureController;
use App\Http\Controllers\VP_TI\MainPage_VP_TIController;
use App\Http\Controllers\Error_Hendler\IndexController;
use App\Http\Controllers\Business_Analyst\Remedial_Tes_Controller;
use App\Http\Controllers\LBA\Remedial_Tes_LBA_Controller;
use App\Http\Controllers\LII\Pengajuan_Formulir_LIIController;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Perencanaan\PerencanaanController;
use App\Http\Controllers\Pasca_Perencanaan\PascaPerencanaanController;
use App\Http\Controllers\RecheckManager\RecheckManagerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::group(['middleware' => 'auth'], function (){
    //  Change Password
    Route::post("/change_pass/{nik}", [HomeController::class, "change_password"])->name("change_pass");
});

Route::group(['middleware' => 'checkPassword'], function (){
    // All
    Route::get("cek/{kode_unik}", [CekFormulirController::class, "index"]);
    Route::get("/file_pdf/{type}/{file}", [Dokumen_Controller::class, "index"])->name("view-pdf");

    Route::get("/sp-searhing", [CekFormulirController::class, "index_search"])->name("sp-vp-index-search");
    Route::get("/detail-search/{kode}", [CekFormulirController::class, "detail_search"])->name("detail_searching");

    Route::get('/', [HomeController::class, "index"]);
    Route::get('/home', [HomeController::class, "index"])->name('home');
    Route::get('/logout', [LoginController::class, "logout"])->name('logout');

//  Error Hendler
    Route::get("/404_Error", [IndexController::class, "index_404"])->name("404_error");
    Route::get("/coming_soon", [IndexController::class, "index_coming_soon"])->name("coming_soon");

////  Change Password
//    Route::post("/change_pass/{nik}", [HomeController::class, "change_password"])->name("change_pass");


//User
    Route::group(['middleware' => ['auth', 'role:User']], function () {

        Route::group(['middleware' => ['subrole:20F,20F']], function () {
            /*
            |-----------------------------------------------------------------------|
            |---------------------------------->> Route BPO <<----------------------|
            |-----------------------------------------------------------------------|
            */

            Route::get('/pf-web-bpo', [Pengajuan_FormulirController::class, "index_web"])->name("pf-bpo");
            Route::post('/pf-web-bpo/create', [Pengajuan_FormulirController::class, "create_web"])->name("pf-bpo-create");

            Route::get('/pf-mobile-bpo', [Pengajuan_FormulirController::class, "index_mobile"])->name("pf-mobile-bpo");
            Route::post('/pf-mobile-bpo/create', [Pengajuan_FormulirController::class, "create_mobile"])->name("pf-mobile-bpo-create");

            //        Route::get('/pf-bpo/draft/index',[Pengajuan_FormulirController::class, "index_draft"])->name("dr-bpo");
            Route::post('/pf-web-bpo/draft/create', [Pengajuan_FormulirController::class, "create_drafter_web"])->name("dr-web-bpo-create");
            Route::post('/pf-mobile-bpo/draft/create', [Pengajuan_FormulirController::class, "create_drafter_mobile"])->name("dr-mobile-bpo-create");
            Route::get("/pf-bpo/draft/detail/{kode}", [Pengajuan_FormulirController::class, "detail_draft"])->name("dr-bpo-draft");
            Route::post("/pf-bpo/draft/detail/send/post/{kode}", [Pengajuan_FormulirController::class, "send_draft"])->name("dr-bpo-draft-send");
            Route::post("/pf-bpo/draft/detail/post/{kode}", [Pengajuan_FormulirController::class, "update_draft"])->name("dr-bpo-draft-revisi");

            Route::get('/sp-bpo', [Pengajuan_FormulirController::class, "index_status"])->name("sp-bpo");

            // TES

            //        Route::get('/sp-bpo',[TesController::class, "index_status"])->name("sp-bpo");

            //


            Route::get("/sp-bpo-detail/{kode}", [Pengajuan_FormulirController::class, "detail_status"])->name("detail-sp-bpo");
            Route::get("/sp-bpo-done/{kode}", [Pengajuan_FormulirController::class, "detail_status_done"])->name("detail-done-sp-bpo");
            Route::get("/sp-bpo/detail-bast/{kode}", [Pengajuan_FormulirController::class, "detail_bast"])->name("sp-bpo-detail-bast");
            Route::get("/sp-bpo/detail/aproval-bast/{kode}", [Pengajuan_FormulirController::class, "aproval"])->name("sp-bpo-aproval-bast");
            Route::get("/sp-bpo/revisi/{kode}", [Edit_Pengajuan_FormulirController::class, "index"])->name("revisi-sp-bpo");
            Route::post("/sp-bpo/revisi/post/{kode}", [Edit_Pengajuan_FormulirController::class, "update_mobile"])->name("revisi-post-sp-bpo");

            Route::get('/sp-bpo-remedial-test', [Pengajuan_FormulirController::class, "index_remedial_test"])->name("sp-bpo-remedial-test");
            Route::get("/sp-bpo/detail-remedial_test/{kode}", [Pengajuan_FormulirController::class, "detail_remedial_test"])->name("sp-bpo-detail-remedial_test");

            Route::get("/sp-bpo/detail-mobile-form/{kode}", [Pengajuan_FormulirController::class, "show_formulir"])->name("sp-bpo-detail-web-form");
            Route::get("/sp-bpo/detail-mobile-dokumen/{kode}", [Pengajuan_FormulirController::class, "download_dokumen"])->name("sp-bpo-detail-web-dokumen");

            Route::get("/sp-waiting", [MainPageController::class, "waiting"])->name("sp-bpo-waiting");
            Route::get("/sp-aproval", [MainPageController::class, "lolos"])->name("sp-bpo-approval");
            Route::get("/sp-to-do", [MainPageController::class, "to_do"])->name("sp-bpo-to_do");
            Route::get("/sp-bpo-revisi/revisi/{kode}", [MainPageController::class, "detail_revisi"])->name("revisi-sp-bpo-main-page");
            Route::post("/sp-bpo-revisi/revisi/post/{kode}", [MainPageController::class, "update_revisi"])->name("revisi-post-sp-bpo-main-page");
            Route::get("/sp-main-page-bpo-detail/{kode}", [MainPageController::class, "detail_main_page"])->name("detail-sp-bpo-main-page");
        });

        Route::group(['middleware' => ['subrole:20,21']], function () {
            /*
              |-----------------------------------------------------------------------|
              |---------------------->> Route Vice President <<-----------------------|
              |-----------------------------------------------------------------------|
            */

            Route::get('/sp-vp-migrasi', [Pengajuan_Formulir_VpController::class, "index_migrasi"])->name("sp-vp-migrasi");

            //        Route::get('/sp-vp-web', [Pengajuan_Formulir_VpController::class, "index_web"])->name("sp-vp-web");
            Route::get("/sp-vp/detail-web/{kode}", [Pengajuan_Formulir_VpController::class, "detail_web"])->name("sp-vp-detail-web");
            Route::get("/sp-vp/detail/aproval-web/{kode}", [Pengajuan_Formulir_VpController::class, "aproval_web"])->name("sp-vp-web-aproval");
            Route::post("/sp-vp/detail/revisi-web/{kode}", [Pengajuan_Formulir_VpController::class, "revisi_web"])->name("sp-vp-web-revisi");

            //        Route::get('/sp-vp-mobile', [Pengajuan_Formulir_VpController::class, "index_mobile"])->name("sp-vp-mobile");
            Route::get("/sp-vp/detail-mobile/{id}", [Pengajuan_Formulir_VpController::class, "detail_mobile"])->name("sp-vp-detail-mobile");
            Route::get("/sp-vp/detail/aproval-mobile/{kode}", [Pengajuan_Formulir_VpController::class, "aproval_mobile"])->name("sp-vp-mobile-aproval");
            Route::post("/sp-vp/detail/revisi-mobile/{kode}", [Pengajuan_Formulir_VpController::class, "revisi_mobile"])->name("sp-vp-mobile-revisi");

            Route::get('/sp-vp-bast', [Pengajuan_Formulir_VpController::class, "index_bast"])->name("sp-vp-bast");
            Route::get("/sp-vp/detail-bast/{kode}", [Pengajuan_Formulir_VpController::class, "detail_bast"])->name("sp-vp-detail-bast");
            Route::get("/sp-vp/detail/aproval/{kode}", [Pengajuan_Formulir_VpController::class, "aproval"])->name("sp-vp-aproval");

            Route::get('/sp-vp', [Pengajuan_Formulir_VpController::class, "index_status"])->name("sp-vp");
            Route::get("/sp-vp-detail/{kode}", [Pengajuan_Formulir_VpController::class, "detail_status"])->name("detail-sp-vp");
            Route::get("/sp-vp/detail-web-form/{kode}", [Pengajuan_Formulir_VpController::class, "show_formulir"])->name("sp-vp-detail-web-form");
            Route::get("/sp-vp/detail-web-dokumen/{kode}", [Pengajuan_Formulir_VpController::class, "download_dokumen"])->name("sp-vp-detail-web-dokumen");

            Route::get('/sp-vp-crm', [Pengajuan_Formulir_VpController::class, "crm"])->name("data_crm_vp");

            Route::get("/sp-vp-waiting", [MainPage_VPController::class, "waiting"])->name("sp-vp-waiting");
            Route::get("/sp-vp-waiting/detail/aproval-web/{kode}", [MainPage_VPController::class, "aproval_web"])->name("sp-vp-web-waiting-aproval");
            Route::post("/sp-vp-waiting/detail/revisi-web/{kode}", [MainPage_VPController::class, "revisi_web"])->name("sp-vp-web-waiting-revisi");
            Route::get("/sp-vp-waiting/detail/aproval-mobile/{kode}", [MainPage_VPController::class, "aproval_mobile"])->name("sp-vp-mobile-waiting-aproval");
            Route::post("/sp-vp-waiting/detail/revisi-mobile/{kode}", [MainPage_VPController::class, "revisi_mobile"])->name("sp-vp-mobile-waiting-revisi");

            Route::get("/sp-vp-aproval", [MainPage_VPController::class, "lolos"])->name("sp-vp-approval");
            Route::get("/sp-vp-aproval/detail/{kode}", [MainPage_VPController::class, "detail_main_page"])->name("sp-vp-detail-main-page");

            Route::get("/vp-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_VpController::class, "detail_done"])->name("vp_detail_pengajuan_lolos");

            //  Sementara
            Route::get("/sp-vp-departemen-semt", [MainPage_VPController::class, "pengajuan_departemen_sementra"])->name("sp-vp-departemen-sementara");
        });

        Route::group(['middleware' => ['subrole:10,11']], function () {
            /*
            |-----------------------------------------------------------------------|
            |--------------->> Route Supervisor Vice President <<-------------------|
            |-----------------------------------------------------------------------|
            */

            Route::get('/sp-svp-migrasi', [Pengajuan_Formulir_SvpController::class, "index_migrasi"])->name("sp-svp-migrasi");

            Route::get('/sp-svp-web', [Pengajuan_Formulir_SvpController::class, "index_web"])->name("sp-svp-web");
            Route::get("/sp-svp/detail-web/{kode}", [Pengajuan_Formulir_SvpController::class, "detail_web"])->name("sp-svp-detail-web");
            Route::get("/sp-svp/detail/aproval-web/{kode}", [Pengajuan_Formulir_SvpController::class, "aproval_web"])->name("sp-svp-web-aproval");
            Route::post("/sp-svp/detail/revisi-web/{kode}", [Pengajuan_Formulir_SvpController::class, "revisi_web"])->name("sp-svp-web-revisi");

            Route::get('/sp-svp-mobile', [Pengajuan_Formulir_SvpController::class, "index_mobile"])->name("sp-svp-mobile");
            Route::get("/sp-svp/detail-mobile/{id}", [Pengajuan_Formulir_SvpController::class, "detail_mobile"])->name("sp-svp-detail-mobile");
            Route::get("/sp-svp/detail/aproval-mobile/{kode}", [Pengajuan_Formulir_SvpController::class, "aproval_mobile"])->name("sp-svp-mobile-aproval");
            Route::post("/sp-svp/detail/revisi-mobile/{kode}", [Pengajuan_Formulir_SvpController::class, "revisi_mobile"])->name("sp-svp-mobile-revisi");

            Route::get('/sp-svp', [Pengajuan_Formulir_SvpController::class, "index_status"])->name("sp-svp");
            Route::get("/sp-svp-detail/{kode}", [Pengajuan_Formulir_SvpController::class, "detail_status"])->name("detail-sp-svp");
            Route::get("/sp-svp/detail-mobile-form/{kode}", [Pengajuan_Formulir_SvpController::class, "show_formulir"])->name("sp-svp-detail-web-form");
            Route::get("/sp-svp/detail-mobile-dokumen/{kode}", [Pengajuan_Formulir_SvpController::class, "download_dokumen"])->name("sp-svp-detail-web-dokumen");

            Route::get('/sp-svp-crm', [Pengajuan_Formulir_SVpController::class, "crm"])->name("data_crm_svp");

            Route::get("/sp-svp-waiting", [MainPage_SVPController::class, "waiting"])->name("sp-svp-waiting");
            Route::get("/sp-svp-waiting/detail/aproval-web/{kode}", [MainPage_SVPController::class, "aproval_web"])->name("sp-svp-web-waiting-aproval");
            Route::post("/sp-svp-waiting/detail/revisi-web/{kode}", [MainPage_SVPController::class, "revisi_web"])->name("sp-svp-web-waiting-revisi");
            Route::get("/sp-svp-waiting/detail/aproval-mobile/{kode}", [MainPage_SVPController::class, "aproval_mobile"])->name("sp-svp-mobile-waiting-aproval");
            Route::post("/sp-svp-waiting/detail/revisi-mobile/{kode}", [MainPage_SVPController::class, "revisi_mobile"])->name("sp-svp-mobile-waiting-revisi");

            Route::get("/sp-svp-aproval", [MainPage_SVPController::class, "lolos"])->name("sp-svp-approval");
            Route::get("/sp-svp-kompartemen", [MainPage_SVPController::class, "pengajuan_kompartemen"])->name("sp-svp-kompartemen");
            Route::get("/sp-svp-revisi-list", [MainPage_SVPController::class, "revisi_list"])->name("sp-svp-revisi-list");
            Route::get("/sp-svp-aproval/detail/{kode}", [MainPage_SVPController::class, "detail_main_page"])->name("sp-svp-detail-main-page");

            Route::get("/svp-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_SvpController::class, "detail_done"])->name("svp_detail_pengajuan_lolos");
        });

        Route::group(['middleware' => ['subrole:PBD200,PBD200']], function () {
            /*
            |-----------------------------------------------------------------------|
            |----------------->> Route Vice President Tekinfo <<--------------------|
            |-----------------------------------------------------------------------|
            */

            Route::get('/sp-vp-ti-migrasi', [Pengajuan_Formulir_Vp_TIController::class, "index_migrasi"])->name("sp-vp-ti-migrasi");


            Route::get('/sp-vp-ti-web', [Pengajuan_Formulir_Vp_TIController::class, "index_web"])->name("sp-vp-ti-web");
            Route::get('/sp-vp-ti-mobile', [Pengajuan_Formulir_Vp_TIController::class, "index_mobile"])->name("sp-vp-ti-mobile");
            Route::get("/sp-vp-ti/detail/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "detail_web"])->name("sp-vp-ti-detail-web");
            Route::post("/sp-vp-ti/detail/aproval/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "aproval"])->name("sp-vp-ti-aproval");
            Route::post("/sp-vp-ti/detail/revisi/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "revisi"])->name("sp-vp-ti-revisi");

            Route::get("/sp-vp-ti/detail-bast/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "detail_bast"])->name("sp-vp-ti-detail-bast");

            Route::get('/sp-vp-ti', [Pengajuan_Formulir_Vp_TIController::class, "index_status"])->name("sp-vp-ti");
            Route::get("/sp-vp-ti/detail-web-form/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "show_formulir"])->name("sp-vp-ti-detail-web-form");
            Route::get("/sp-vp-ti/detail-web-dokumen/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "download_dokumen"])->name("sp-vp-ti-detail-web-dokumen");

            Route::get('/sp-vp-ti-crm', [Pengajuan_Formulir_Vp_TIController::class, "crm"])->name("data_crm_vp-ti");

            Route::get('/sp-vp-ti/revisi', [Pengajuan_Formulir_Vp_TIController::class, "index_status"])->name("sp-vp-ti-revisi-list");
            Route::get("/sp-vp-ti/revisi-detail/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "detail_status"])->name("sp-vp-ti-revisi-detail");

            //        Route::get("/sp-vp-ti/detail-mobile-form/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "show_formulir"])->name("sp-vp-ti-detail-web-form");
            //        Route::get("/sp-vp-ti/detail-mobile-dokumen/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "download_dokumen"])->name("sp-vp-ti-detail-web-dokumen");

            Route::get("/sp-vp-ti-waiting", [MainPage_VP_TIController::class, "waiting"])->name("sp-vp-ti-waiting");
            Route::post("/sp-vp-ti-waiting/detail/aproval/{kode}", [MainPage_VP_TIController::class, "aproval"])->name("sp-vp-ti-waiting-aproval");
            Route::post("/sp-vp-ti-waiting/detail/revisi/{kode}", [MainPage_VP_TIController::class, "revisi"])->name("sp-vp-ti-waiting-revisi");
            Route::get("/sp-vp-ti-aproval/detail/{kode}", [MainPage_VP_TIController::class, "detail_main_page"])->name("sp-vp-ti-detail-main-page");

            Route::get("/sp-vp-ti-aproval", [MainPage_VP_TIController::class, "lolos"])->name("sp-vp-ti-approval");
            Route::get("/sp-vp-ti-list-pengajuan", [MainPage_VP_TIController::class, "list_pengajuan"])->name("sp-vp-ti-list-pengajuan");

            Route::get("/vp-ti-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_Vp_TIController::class, "detail_done"])->name("vp_ti_detail_pengajuan_lolos");
        });

        Route::group(['middleware' => ['subrole:2944769,2944769']], function () {
            /*
            |-----------------------------------------------------------------------|
            |--------->> Route Supervisor Vice President Tekinfo <<-----------------|
            |-----------------------------------------------------------------------|
            */

            Route::get('/sp-svp-ti-web', [Final_PengajuanController::class, "index_web"])->name("sp-svp-ti-web");
            Route::get('/sp-svp-ti-mobile', [Final_PengajuanController::class, "index_mobile"])->name("sp-svp-ti-mobile");
            Route::get("/sp-svp-ti/detail/{kode}", [Final_PengajuanController::class, "detail"])->name("sp-svp-ti-detail");
            Route::get("/sp-svp-ti/detail/aproval/{kode}", [Final_PengajuanController::class, "aproval"])->name("sp-svp-ti-aproval");
            Route::post("/sp-svp-ti/detail/revisi/{kode}", [Final_PengajuanController::class, "revisi"])->name("sp-svp-ti-revisi");
        });
    });

    Route::group(['middleware' => ['auth', 'role:Lead Business Analyst']], function () {

        /*
        |-----------------------------------------------------------------------|
        |------------------>> Route Lead Business Analyts <<--------------------|
        |-----------------------------------------------------------------------|
        */

        Route::get('/sp-lba-migrasi', [Pengajuan_Formulir_LBAController::class, "index_migrasi"])->name("sp-lba-migrasi");

        Route::get('/sp-lba-web', [Pengajuan_Formulir_LBAController::class, "index_web"])->name("sp-lba-web");
        Route::get("/sp-lba/detail-web/{kode}", [Pengajuan_Formulir_LBAController::class, "detail_web"])->name("sp-lba-detail-web");

        Route::get('/sp-lba-mobile', [Pengajuan_Formulir_LBAController::class, "index_mobile"])->name("sp-lba-mobile");
        Route::get("/sp-lba/detail-mobile/{kode}", [Pengajuan_Formulir_LBAController::class, "detail_mobile"])->name("sp-lba-detail-mobile");

        Route::get("/sp-lba/detail/aproval/{kode}", [Pengajuan_Formulir_LBAController::class, "aproval"])->name("sp-lba-aproval");
        Route::post("/sp-lba/detail/revisi/{kode}", [Pengajuan_Formulir_LBAController::class, "revisi"])->name("sp-lba-revisi");
        Route::post("/sp-lba/disposisi/{kode}", [Pengajuan_Formulir_LBAController::class, "disposisi"])->name("sp-lba-disposisi");

        Route::get('/sp-lba-code-screening', [View_Production_LBAController::class, "index_code_screening"])->name("sp-lba-code-screening");
        Route::get("/sp-lba/detail-code-screening/{kode}", [View_Production_LBAController::class, "detail_code_screening"])->name("sp-lba-detail-code-screening");
        Route::get("/sp-lba/detail/aproval-code_screening/{kode}", [View_Production_LBAController::class, "approval_code_screening"])->name("sp-lba-aproval-code_screening");
        Route::post("/sp-lba/detail/revisi-code_screening/{kode}", [View_Production_LBAController::class, "revisi_code_screening"])->name("sp-lba-revisi-code_screening");

        Route::get('/sp-lba-functional-test', [View_Production_LBAController::class, "index_functional_test"])->name("sp-lba-functional-test");
        Route::get("/sp-lba/detail-functional-test/{kode}", [View_Production_LBAController::class, "detail_functional_test"])->name("sp-lba-detail-functional-test");
        Route::get("/sp-lba/detail/aproval-functional-test/{kode}", [View_Production_LBAController::class, "approval_functional_test"])->name("sp-lba-aproval-functional_test");
        Route::post("/sp-lba/detail/revisi-functional-test/{kode}", [View_Production_LBAController::class, "revisi_functional_test"])->name("sp-lba-revisi-functional_test");

        Route::get('/sp-lba-remedial-test', [Remedial_Tes_LBA_Controller::class, "index_remedial_test"])->name("sp-lba-remedial-test");
        Route::get("/sp-lba/detail-remedial_test/{kode}", [Remedial_Tes_LBA_Controller::class, "detail_remedial_test"])->name("sp-lba-detail-remedial_test");
        Route::get("/sp-lba/update-remedial_test/{kode}", [Remedial_Tes_LBA_Controller::class, "update_remedial"])->name("sp-lba-update-remedial_test");

        Route::get('/sp-lba/revisi', [Pengajuan_Formulir_LBAController::class, "index_dalam_perbaikan"])->name("sp-lba-revisi-list");
        Route::get("/sp-lba/revisi/{kode}", [Pengajuan_Formulir_LBAController::class, "detail_status"])->name("sp-lba-revisi-detail");

        Route::get("/sp-lba-searhing", [Pengajuan_Formulir_LBAController::class, "index_search_lab"])->name("sp_search_lba");
        Route::get("/sp-lba/detail-lba/{kode}", [Pengajuan_Formulir_LBAController::class, "detail_searching_lba"])->name("sp-lba-detail-searching");

        Route::get('/sp-lba-crm', [Pengajuan_Formulir_LBAController::class, "crm"])->name("data_crm_lba");

        Route::get("/sp-lba/detail-mobile-form/{kode}", [Pengajuan_Formulir_LBAController::class, "show_formulir"])->name("sp-lba-detail-web-form");
        Route::get("/sp-lba/detail-mobile-dokumen/{kode}", [Pengajuan_Formulir_LBAController::class, "download_dokumen"])->name("sp-lba-detail-web-dokumen");

        Route::get("/sp-lba-waiting", [MainPage_LBAController::class, "waiting"])->name("sp-lba-waiting");
        Route::post("/sp-lba-waiting/disposisi/{kode}", [MainPage_LBAController::class, "disposisi"])->name("sp-lba-disposisi-waiting");
        Route::get("/sp-lba-waiting/detail/aproval/{kode}", [MainPage_LBAController::class, "aproval"])->name("sp-lba-waiting-aproval");
        Route::post("/sp-lba-waiting/detail/revisi/{kode}", [MainPage_LBAController::class, "revisi"])->name("sp-lba-waiting-revisi");

        Route::get("/sp-lba-aproval", [MainPage_LBAController::class, "lolos"])->name("sp-lba-approval");
        Route::get("/sp-lba-list-pengajuan", [MainPage_LBAController::class, "list_pengajuan"])->name("sp-lba-list-pengajuan");
        Route::get("/sp-lba-list-pengajuan-detail/{kode}", [MainPage_LBAController::class, "detail_pengajuan"])->name("detail-list-pengajuan");
        Route::get("/sp-lba-aproval/detail/{kode}", [MainPage_LBAController::class, "detail_main_page"])->name("sp-lba-detail-main-page");

        Route::get("/lba-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_LBAController::class, "detail_done"])->name("lba_detail_pengajuan_lolos");
    });

    Route::group(['middleware' => ['auth', 'role:Business Analyst']], function () {

        /*
        |-----------------------------------------------------------------------|
        |------------------------>> Route Business Analyts <<-------------------|
        |-----------------------------------------------------------------------|
        */

        Route::get('/sp-ba-migrasi', [Pengajuan_Formulir_BAController::class, "index_migrasi"])->name("sp-ba-migrasi");

        Route::get('/sp-ba-web', [Pengajuan_Formulir_BAController::class, "index_web"])->name("sp-ba-web");
        Route::get("/sp-ba/detail-web/{kode}", [Pengajuan_Formulir_BAController::class, "detail_web"])->name("sp-ba-detail-web");
        Route::get("/sp-ba/detail/aproval-web/{kode}", [Pengajuan_Formulir_BAController::class, "aproval_web"])->name("sp-ba-web-aproval");
        Route::post("/sp-ba/detail/revisi-web/{kode}", [Pengajuan_Formulir_BAController::class, "revisi_web"])->name("sp-ba-web-revisi");

        Route::get('/sp-ba-mobile', [Pengajuan_Formulir_BAController::class, "index_mobile"])->name("sp-ba-mobile");
        Route::get("/sp-ba/detail-mobile/{kode}", [Pengajuan_Formulir_BAController::class, "detail_mobile"])->name("sp-ba-detail-mobile");
        Route::get("/sp-ba/detail/aproval-mobile/{kode}", [Pengajuan_Formulir_BAController::class, "aproval_mobile"])->name("sp-ba-mobile-aproval");
        Route::post("/sp-ba/detail/revisi-mobile/{kode}", [Pengajuan_Formulir_BAController::class, "revisi_mobile"])->name("sp-ba-mobile-revisi");

        Route::get('/sp-ba-code-screening', [View_Production_BAController::class, "index_code_screening"])->name("sp-ba-code-screening");
        Route::get("/sp-ba/detail-code-screening    /{kode}", [View_Production_BAController::class, "detail_code_screening"])->name("sp-ba-detail-code-screening");
        Route::get("/sp-ba/detail/aproval-code_screening/{kode}", [View_Production_BAController::class, "approval_code_screening"])->name("sp-ba-aproval-code_screening");
        Route::post("/sp-ba/detail/revisi-code_screening/{kode}", [View_Production_BAController::class, "revisi_code_screening"])->name("sp-ba-revisi-code_screening");

        Route::get('/sp-ba-functional-test', [View_Production_BAController::class, "index_functional_test"])->name("sp-ba-functional-test");
        Route::get("/sp-ba/detail-functional-test/{kode}", [View_Production_BAController::class, "detail_functional_test"])->name("sp-ba-detail-functional-test");
        Route::get("/sp-ba/detail/aproval-functional-test/{kode}", [View_Production_BAController::class, "approval_functional_test"])->name("sp-ba-aproval-functional_test");
        Route::post("/sp-ba/detail/revisi-functional-test/{kode}", [View_Production_BAController::class, "revisi_functional_test"])->name("sp-ba-revisi-functional_test");

        Route::get('/sp-ba-remedial-test', [Remedial_Tes_Controller::class, "index_remedial_test"])->name("sp-ba-remedial-test");
        Route::get("/sp-ba/detail-remedial_test/{kode}", [Remedial_Tes_Controller::class, "detail_remedial_test"])->name("sp-ba-detail-remedial_test");
        Route::get("/sp-ba/update-remedial_test/{kode}", [Remedial_Tes_Controller::class, "update_remedial"])->name("sp-ba-update-remedial_test");

        Route::get('/sp-ba/revisi', [Status_Pengajuan_BAController::class, "index_dalam_perbaikan"])->name("sp-ba-revisi");
        Route::get("/sp-ba/revisi/{kode}", [Status_Pengajuan_BAController::class, "detail_status"])->name("sp-ba-revisi-detail");
        //Route::get('/sp-ba/aproval', [Status_Pengajuan_BAController::class, "index_approval"])->name("sp-ba-aproval");

        //Route::get('/sp-ba/code-screening', [Status_Pengajuan_BAController::class, "index_code_screening"])->name("sp-ba-code-screening");
        Route::get("/sp-ba/detail/{kode}", [Status_Pengajuan_BAController::class, "detail"])->name("sp-ba-detail");
        Route::get("/sp-ba/detail/aproval/{kode}", [Status_Pengajuan_BAController::class, "aproval"])->name("sp-ba-aproval-code-screening");
        Route::post("/sp-ba/detail/revisi/{kode}", [Status_Pengajuan_BAController::class, "revisi"])->name("sp-ba-revisi-code-screening");

        Route::get('/sp-ba-crm', [Pengajuan_Formulir_BAController::class, "crm"])->name("data_crm_ba");

        Route::get("/sp-ba/detail-mobile-form/{kode}", [Pengajuan_Formulir_BAController::class, "show_formulir"])->name("sp-ba-detail-web-form");
        Route::get("/sp-ba/detail-mobile-dokumen/{kode}", [Pengajuan_Formulir_BAController::class, "download_dokumen"])->name("sp-ba-detail-web-dokumen");

        Route::get("/sp-ba-waiting", [MainPage_BAController::class, "waiting"])->name("sp-ba-waiting");
        //    Route::post("/sp-ba-waiting/disposisi/{kode}", [MainPage_BAController::class, "disposisi"])->name("sp-ba-disposisi-waiting");
        Route::get("/sp-ba-waiting/detail/aproval/{kode}", [MainPage_BAController::class, "aproval"])->name("sp-ba-waiting-aproval");
        Route::post("/sp-ba-waiting/detail/revisi/{kode}", [MainPage_BAController::class, "revisi"])->name("sp-ba-waiting-revisi");

        Route::get("/sp-ba-aproval", [MainPage_BAController::class, "lolos"])->name("sp-ba-approval");
        Route::get("/sp-ba-list-pengajuan", [MainPage_BAController::class, "list_pengajuan"])->name("sp-ba-list-pengajuan");
        Route::get("/sp-ba-list-pengajuan-detail/{kode}", [MainPage_BAController::class, "detail_pengajuan"])->name("detail-ba-list-pengajuan");
        Route::get("/sp-ba-aproval/detail/{kode}", [MainPage_BAController::class, "detail_main_page"])->name("sp-ba-detail-main-page");

        Route::get("/ba-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_BAController::class, "detail_done"])->name("ba_detail_pengajuan_lolos");
    });

    Route::group(['middleware' => ['auth', 'role:IT Pentester,IT Load Tester']], function () {

        /*
        |-----------------------------------------------------------------------|
        |----------------------->> Route IT Infrastructure <<-------------------|
        |-----------------------------------------------------------------------|
        */

        Route::get('/sp-iti-dev', [Load_TestingController::class, "index_development"])->name("sp-iti-development");
        Route::get("/sp-iti-dev/detail/{kode}", [Load_TestingController::class, "detail_dev"])->name("sp-iti-detail-dev");
        Route::get("/sp-iti-dev/detail/aproval/{kode}", [Load_TestingController::class, "approval_load_testing_dev"])->name("sp-iti-load-test-dev-aproval");
        Route::post("/sp-iti-dev/detail/revisi/{kode}", [Load_TestingController::class, "revisi_load_testing_dev"])->name("sp-iti-load-test-dev-revisi");

        Route::get('/sp-iti-prod', [Load_TestingController::class, "index_production"])->name("sp-iti-production");
        Route::get("/sp-iti-prod/detail/{kode}", [Load_TestingController::class, "detail_prod"])->name("sp-iti-detail-prod");

        Route::get("/sp-iti-prod/detail_revisi/{kode}", [Load_TestingController::class, "detail_revisi_khusus"])->name("sp-iti-detail-revisi-prod");
        Route::post('/sp-iti-bast/create/{kode}', [Load_TestingController::class, "create_bast_migrasi"])->name("sp-iti-bast-migrasi-create");
        Route::post('/sp-iti-bast/edit/{kode}', [Load_TestingController::class, "edit_bast_migrasi"])->name("sp-iti-bast-migrasi-edit");
        //    Route::get("/sp-iti-prod/detail/aproval/{kode}", [Load_TestingController::class, "approval_load_testing_prod"])->name("sp-iti-load-test-prod-aproval");
        Route::post("/sp-iti-prod/detail/revisi/{kode}", [Load_TestingController::class, "revisi_load_testing_prod"])->name("sp-iti-load-test-prod-revisi");

        Route::get('/sp-iti-penttest', [Dokumen_BAST_ITIController::class, "index_bast_migrasi"])->name("sp-iti-bast-migrasi");
        Route::get('/sp-iti-penttest/detail/{kode}', [Dokumen_BAST_ITIController::class, "detail_bast_migrasi"])->name("sp-iti-bast-migrasi-detail");
        Route::get('/sp-iti-penttest/detail_revisi/{kode}', [Dokumen_BAST_ITIController::class, "detail_revisi_khusus"])->name("sp-iti-bast-migrasi-detail-revisi");
        Route::post("/sp-iti-penetration/detail/aproval/{kode}", [Dokumen_BAST_ITIController::class, "aproval_penttest"])->name("sp-iti-penetration-migrasi-aproval");
        Route::post("/sp-iti-penetration/detail/revisi/{kode}", [Dokumen_BAST_ITIController::class, "revisi_penttest"])->name("sp-iti-penetration-migrasi-revisi");

        Route::post("/sp-iti-penetration/detail/aproval-revisi/{kode}", [Dokumen_BAST_ITIController::class, "edit_penttest"])->name("sp-iti-penetration-migrasi-aproval-revisi");
        //    Route::post("/sp-iti-penetration/detail/revisi-khusus/{kode}", [Dokumen_BAST_ITIController::class, "revisi_penttest"])->name("sp-iti-penetration-migrasi-revisi-khusus");


        Route::get('/sp-it-infra/revisi', [Dokumen_BAST_ITIController::class, "index_dalam_perbaikan"])->name("sp-it-infra-revisi");
        Route::get("/sp-it-infra/revisi/{kode}", [Dokumen_BAST_ITIController::class, "detail_status"])->name("sp-it-infra-revisi-detail");

        Route::get('/sp-it-load-infra/revisi', [Load_TestingController::class, "index_dalam_perbaikan"])->name("sp-it-infra-load-revisi");
        Route::get("/sp-it-load-infra/revisi/{kode}", [Load_TestingController::class, "detail_status"])->name("sp-it-infra-load-revisi-detail");

        Route::get('/sp-ti-pent-crm', [Dokumen_BAST_ITIController::class, "crm"])->name("data_crm_ti_pent_infra");
        Route::get('/sp-ti-infra-crm', [Load_TestingController::class, "crm"])->name("data_crm_ti_infra");

        Route::get("/sp-it-infra/detail-mobile-form/{kode}", [Load_TestingController::class, "show_formulir"])->name("sp-it-infra-detail-web-form");
        Route::get("/sp-it-infra/detail-mobile-dokumen/{kode}", [Load_TestingController::class, "download_dokumen"])->name("sp-it-infra-detail-web-dokumen");

        Route::get("/sp-it-infra-aproval", [MainPage_IT_InsfrastructureController::class, "lolos"])->name("sp-it-infra-approval");
        Route::get("/sp-it-infra-list-pengajuan", [MainPage_IT_InsfrastructureController::class, "list_pengajuan"])->name("sp-it-infra-list-pengajuan");
        Route::get("/sp-it-infra-list-pengajuan-detail/{kode}", [MainPage_IT_InsfrastructureController::class, "detail_pengajuan"])->name("detail-it-infra-list-pengajuan");

        Route::get("/it_infra-detail-pengajuan-lolos/{kode}", [MainPage_IT_InsfrastructureController::class, "detail_done"])->name("it_infra_detail_pengajuan_lolos");
    });

    Route::group(['middleware' => ['auth', 'role:Lead IT Infrastructure']], function () {

        /*
        |-----------------------------------------------------------------------|
        |----------------------->> Route Lead IT Infrastructure <<-------------------|
        |-----------------------------------------------------------------------|
        */

        Route::get("/sp-lii-pengajuan", [Pengajuan_Formulir_LIIController::class, "pengajuan_formulir"])->name("sp-lii-pengajuan");
        Route::get("/sp-lii-pengajuan/detail/{kode}", [Pengajuan_Formulir_LIIController::class, "detail_formulir"])->name("sp-lii-detail-pengajuan");
        Route::post("/sp-lii-pengajuan/detail/aproval/{kode}", [Pengajuan_Formulir_LIIController::class, "aproval"])->name("sp-lii-pengajuan-aproval");
        Route::post("/sp-lii-pengajuan/detail/revisi/{kode}", [Pengajuan_Formulir_LIIController::class, "revisi"])->name("sp-lii-pengajuan-revisi");

        Route::get('/sp-lii/revisi', [Pengajuan_Formulir_LIIController::class, "index_status"])->name("sp-lii-list");
        Route::get("/sp-lii/revisi/{kode}", [Pengajuan_Formulir_LIIController::class, "detail_status"])->name("sp-lii-revisi-detail");

        Route::get("/sp-lii-searhing", [Pengajuan_Formulir_LIIController::class, "index_search_lii"])->name("sp_search_lii");
        Route::get("/sp-lii/detail-lba/{kode}", [Pengajuan_Formulir_LIIController::class, "detail_searching_lii"])->name("sp-lii-detail-searching");

        Route::get('/sp-lii-infra-crm', [Pengajuan_Formulir_LIIController::class, "crm"])->name("data_crm_lii");

        Route::get("/sp-lii/detail-mobile-form/{kode}", [Pengajuan_Formulir_LIIController::class, "show_formulir"])->name("sp-lii-detail-web-form");
        Route::get("/sp-lii/detail-mobile-dokumen/{kode}", [Pengajuan_Formulir_LIIController::class, "download_dokumen"])->name("sp-lii-detail-web-dokumen");

        Route::get("/sp-lii-aproval", [Pengajuan_Formulir_LIIController::class, "lolos"])->name("sp-lii-approval");

        Route::get("/lii-detail-pengajuan-lolos/{kode}", [Pengajuan_Formulir_LIIController::class, "detail_done"])->name("lii_detail_pengajuan_lolos");

        Route::get("/sp-lii-list-pengajuan", [MainPage_IT_InsfrastructureController::class, "list_pengajuan"])->name("sp-lii-list-pengajuan");
        Route::get("/sp-lii-list-pengajuan-detail/{kode}", [MainPage_IT_InsfrastructureController::class, "detail_pengajuan"])->name("detail-it-infra-list-pengajuan");
    });


    Route::group(['middleware' => ['auth', 'role:Super Admin']], function () {

        /*
        |-----------------------------------------------------------------------|
        |----------------------->> Route Super Admin <<-------------------------|
        |-----------------------------------------------------------------------|
        */

        Route::get('/log-admin', [Log_Aktivitas_AdminController::class, "index"])->name("log-index");

        Route::get('/admin-bahasa-pemrograman', [Bahasa_PemrogramanController::class, "index"])->name("bahasa-pemrograman-index");
        Route::post('/admin-bahasa-pemrograman/create', [Bahasa_PemrogramanController::class, "create_bahasa"])->name("bahasa-pemrograman-admin-create");
        Route::post('/admin-bahasa-pemrograman/update/{id}', [Bahasa_PemrogramanController::class, "update_bahasa"])->name("bahasa-pemrograman-admin-update");

        Route::get('/admin-dbms', [DatabaseController::class, "index"])->name("dbms-index");
        Route::post('/admin-dbms/create', [DatabaseController::class, "create_dbms"])->name("dbms-admin-create");
        Route::post('/admin-dbms/update/{id}', [DatabaseController::class, "update_dbms"])->name("dbms-admin-update");

        Route::get("/sp-admin-searhing", [Searching_AdminController::class, "index_search_admin"])->name("sp_search_admin");
        Route::get("/sp-admin/detail-admin/{kode}", [Searching_AdminController::class, "detail_searching_admin"])->name("sp-admin-detail-searching");
        Route::get("/sp-admin/detail/cancel/{kode}", [Searching_AdminController::class, "cancel"])->name("sp-ba-cancel");
    });


// TES
//Route::get("tes", [CekFormulirController::class, "tes"]);
//Route::get("download", [CekFormulirController::class, "download"]);
    Route::get('/tes', [TesController::class, "index"])->name("tes-index");
    Route::get('/search', [TesController::class, "data2"])->name("tes-search");
    Route::get("/data", [TesController::class, "data2"])->name("data");
    Route::get("/tes-detail/{kode}", [TesController::class, "detail_tes"])->name("tes_detail");
    Route::get("/hmm", [TesController::class, "data_tes"])->name("data_tes");
    Route::get("/tes-load", [TesController::class, "tes_load_yajra"])->name("tes_load_yajra");
    Route::get("/tes-me", [TesController::class, "me"])->name("me");
    Route::get("/tes-me-ajax", [TesController::class, "me_ajax"])->name("me_ajax");
    Route::get('/tes-bast', [TesController::class, "view_bast"])->name("tes-bast");
//Route::get('/tes_dashboard',[Pengajuan_FormulirController::class, "dashboard"]);
    Route::get('/tes_dashboard', [HomeController::class, "index"]);
    Route::get('/mont', [TesController::class, "mont"]);
    Route::get('/test_view', [TesController::class, "test_view"]);
    Route::get("test_nomer", [TesController::class, "create_nomer"]);
    Route::get("test_tap", [TesController::class, "tap"])->name("test_tap");
    Route::get("final-detail", [TesController::class, "detail_status"])->name("final-detail");
    Route::get("log-final-detail", [TesController::class, "data_log"])->name("log-final-detail");

// Filter Search
    Route::get("search", [TesController::class, "search"]);
    Route::get("/teslagi", [TesController::class, "search"]);
    Route::get('/tes_mont', [Pengajuan_Formulir_LBAController::class, "crm"])->name("data_crm");

// test send mail
    Route::get('/tes_mail', [TesController::class, "sendemail"])->name("data_mail");

    Route::get("/logo_PG", [TesController::class, "logo_pg"]);
// Route::get('/token', function () {
//     return csrf_token();
// });

    Route::group(['namespace' => 'Perencanaan'], function () {
        Route::get('perencanaan-aplikasi', 'PerencanaanController@index')
            ->name('perencanaan.aplikasi');
        Route::post('perencanaan-get_table', 'PerencanaanController@get_table')
            ->name('perencanaan.gettable');
        Route::post('perencanaan-simpan', 'PerencanaanController@store')
            ->name('perencanaan.simpan');

        Route::post('perencanaan-edit', 'PerencanaanController@update')
            ->name('perencanaan.edit');

        Route::post('perencanaan-edit_row', 'PerencanaanController@updaterow')
            ->name('perencanaan.editrow');

        Route::post('perencanaan-edit_ba', 'PerencanaanController@updateAllDocumentBA')
            ->name('perencanaan.updateAllDocumentBA');


        Route::post('perencanaan-hapus', 'PerencanaanController@destroy')
            ->name('perencanaan.hapus');

        Route::post('perencanaan-approval', 'PerencanaanController@send_approval')
            ->name('perencanaan.approval');

        Route::get('perencanaan-detail/{id}', 'PerencanaanController@show')
            ->name('perencanaan.detail');


        Route::post('perencanaan-datatable_approval', 'PerencanaanController@datatable_approval')
            ->name('perencanaan.datatable_approval');


        Route::post('master-getItmp', 'PerencanaanController@getItmp')
            ->name('master.getItmp');

        Route::post('master-getNik', 'PerencanaanController@getnik')
            ->name('master.getNik');



        Route::get('data_tab', [PerencanaanController::class, 'tab'])->name('tab_method');
    });

    Route::group(['namespace' => 'Pasca_Perencanaan'], function () {
        /**
         * ==================================================================
         *                  Admin TI Pasca Perencanaan
         * ==================================================================
         */
        Route::group(['middleware' => ['auth', 'role:Admin TI']], function () {
            // bobot
            Route::get('pasca-perencanaan-bobot', 'BobotController@index')->name('pasca-perencanaan.bobot');
            Route::get('bobot-getbobot', 'BobotController@getbobot')->name('bobot.getbobot');
            Route::get('bobot-sumbobot', 'BobotController@sumbobot')->name('bobot.sumbobot');
            // Route::get('bobot-create','BobotController@create')->name('bobot.create');
            Route::post('bobot-store', 'BobotController@store')->name('bobot.store');
            Route::get('bobot-edit', 'BobotController@edit')->name('bobot.edit');
            Route::post('bobot-update', 'BobotController@update')->name('bobot.update');
            Route::post('bobot-hapus', 'BobotController@destroy')->name('bobot.hapus');


            // file template
            Route::get('file-template', 'FileTemplateController@index')->name('file-template.index');
            Route::get('file-template-gettable', 'FileTemplateController@getTable')->name('file-template.getTable');
            Route::post('file-template-store', 'FileTemplateController@store')->name('file-template.store');
            Route::post('file-template-show', 'FileTemplateController@show')->name('file-template.show');
            Route::post('file-template-update', 'FileTemplateController@update')->name('file-template.update');
            Route::post('file-template-delete', 'FileTemplateController@delete')->name('file-template.delete');
            Route::get('file-template-viewDokumen/{id}', 'FileTemplateController@viewDokumen')->name('file-template.viewDokumen');
            Route::get('file-template-view-gettable', 'FileTemplateController@view_getTable')->name('file-template-view.getTable');
            Route::post('file-template-view-uploadFile', 'FileTemplateController@uploadFile')->name('file-template-view.uploadFile');
            Route::get('file-template-view-downloadFile/{id}', 'FileTemplateController@downloadFile')->name('file-template-view.downloadFile');
            Route::post('file-template-view-deleteFile', 'FileTemplateController@deleteFile')->name('file-template-view.deleteFile');
            Route::get('file-template-view-downloadZip/{id}', 'FileTemplateController@downloadZip')->name('file-template-view.downloadZip');
            Route::post('file-template-view-renameFile', 'FileTemplateController@renameFile')->name('file-template-view.renameFile');

            // hari libur
            Route::get('hari-libur', 'HariLiburController@index')->name('hari-libur.index');
            Route::get('hari-libur-gettable', 'HariLiburController@getTable')->name('hari-libur.getTable');
            Route::post('hari-libur-store', 'HariLiburController@store')->name('hari-libur.store');
            Route::post('hari-libur-sync', 'HariLiburController@sync')->name('hari-libur.sync');
            Route::post('hari-libur-show', 'HariLiburController@show')->name('hari-libur.show');
            Route::post('hari-libur-update', 'HariLiburController@update')->name('hari-libur.update');
            Route::post('hari-libur-delete', 'HariLiburController@delete')->name('hari-libur.delete');

            //developer
            Route::get('pasca-perencanaan-developer', 'DeveloperController@index')->name('pasca-perencanaan.developer');
            Route::post('pasca-perencanaan-developer', 'DeveloperController@getdeveloper')->name('developer.getdeveloper');
            Route::post('pasca-perencanaan-developer-store', 'DeveloperController@store')->name('developer.simpandeveloper');
            Route::post('pasca-perencanaan-developer-edit', 'DeveloperController@edit')->name('developer.editdeveloper');
            Route::post('pasca-perencanaan-developer-update', 'DeveloperController@update')->name('developer.update');
            Route::post('pasca-perencanaan-developer-delete', 'DeveloperController@delete')->name('developer.hapusdeveloper');

            //vendor
            Route::get('pasca-perencanaan-vendor', 'VendorController@index')->name('pasca-perencanaan.vendor');
            Route::post('pasca-perencanaan-vendor', 'VendorController@getvendor')->name('vendor.getvendor');
            Route::post('pasca-perencanaan-vendor-store', 'VendorController@store')->name('vendor.simpanvendor');
            Route::post('pasca-perencanaan-vendor-edit', 'VendorController@edit')->name('vendor.editvendor');
            Route::post('pasca-perencanaan-vendor-update', 'VendorController@update')->name('vendor.update');
            Route::post('pasca-perencanaan-vendor-delete', 'VendorController@delete')->name('vendor.hapusvendor');

            //pm
            Route::get('pasca-perencanaan-pm', 'PmController@index')->name('pasca-perencanaan.pm');
            Route::post('pasca-perencanaan-pm', 'PmController@getPM')->name('pm.getpm');
            Route::post('pasca-perencanaan-pm-store', 'PmController@store')->name('pm.simpanpm');
            Route::post('pasca-perencanaan-pm-edit', 'PmController@edit')->name('pm.editpm');
            Route::post('pasca-perencanaan-pm-update', 'PmController@update')->name('pm.update');
            Route::post('pasca-perencanaan-pm-delete', 'PmController@delete')->name('pm.hapuspm');

            //qa
            Route::get('pasca-perencanaan-qa', 'QaController@index')->name('pasca-perencanaan.qa');
            Route::post('pasca-perencanaan-qa', 'QaController@getQA')->name('qa.getqa');
            Route::post('pasca-perencanaan-qa-store', 'QaController@store')->name('qa.simpanqa');
            Route::post('pasca-perencanaan-qa-edit', 'QaController@edit')->name('qa.editqa');
            Route::post('pasca-perencanaan-qa-update', 'QaController@update')->name('qa.update');
            Route::post('pasca-perencanaan-qa-delete', 'QaController@delete')->name('qa.hapusqa');

            //ba
            Route::get('pasca-perencanaan-ba', 'BaController@index')->name('pasca-perencanaan.ba');
            Route::post('pasca-perencanaan-ba', 'BaController@getBA')->name('ba.getba');
            Route::post('pasca-perencanaan-ba-store', 'BaController@store')->name('ba.simpanba');
            Route::post('pasca-perencanaan-ba-edit', 'BaController@edit')->name('ba.editba');
            Route::post('pasca-perencanaan-ba-update', 'BaController@update')->name('ba.update');
            Route::post('pasca-perencanaan-ba-delete', 'BaController@delete')->name('ba.hapusba');

            // Pasca Perencanaan
            Route::post('pasca-perencanaan-update', 'PascaPerencanaanController@update')->name('pasca-perencanaan.update-pasca');
            Route::get('pasca-perencanaan-create/{id}', 'PascaPerencanaanController@showcreate')->name('pasca-perencanaan.create');
            Route::post('pasca-perencanaan-simpan', 'PascaPerencanaanController@store')->name('pasca-perencanaan.simpan');
            Route::post('pasca-perencanaan-edit_activity', 'PascaPerencanaanController@showActivity')->name('pasca-perencanaan.editActivity');
            Route::post('pasca-perencanaan-update_activity', 'PascaPerencanaanController@updateActivity')->name('pasca-perencanaan.updateActivity');
            Route::post('pasca-perencanaan-showbobot', 'PascaPerencanaanController@showbobot')->name('pasca-perencanaan.showbobot');
            Route::post('pasca-perencanaan-upload-file', 'PascaPerencanaanController@uploadFile')->name('pasca-perencanaan.uploadFile');
            Route::post('pasca-perencanaan/hapus/', 'PascaPerencanaanController@hapusFile')->name('pasca-perencanaan.hapusFile');


            // Export Excel
            Route::get('bobot-export', 'BobotController@exportBobot')->name('bobot.export');
            Route::get('file_template-export', 'FileTemplateController@exportFileTemplate')->name('file_template.export');
            Route::get('file_upload-export/{id}', 'FileTemplateController@exportFileUpload')->name('file_upload.export');
            Route::get('/hari_libur-export', 'HariLiburController@exportHariLibur')->name('hari_libur.export');
            Route::get('/developer-export', 'DeveloperController@exportDeveloper')->name('developer.export');
            Route::get('/vendor-export', 'VendorController@exportVendor')->name('vendor.export');
            Route::get('/project_manager-export', 'PmController@exportProjectManager')->name('project_manager.export');
            Route::get('/quality_assurance-export', 'QAController@exportQualityAssurance')->name('quality_assurance.export');
            Route::get('/bussines_analys-export', 'BAController@exportBussinesAnalys')->name('bussines_analys.export');
        });
        // Pasca Perencanaan
        Route::get('pasca-perencanaan-aplikasi', 'PascaPerencanaanController@index')->name('pasca-perencanaan.aplikasi');
        Route::post('pasca-perencanaan-get_table', 'PascaPerencanaanController@get_table')->name('pasca-perencanaan.gettable');
        Route::get('pasca-perencanaan-detail/{id}', 'PascaPerencanaanController@show')->name('pasca-perencanaan.detail');
        Route::post('pasca_perencanaan/tab', 'PascaPerencanaanController@tab')->name('pasca-perencanaan.tab');
        Route::post('pasca-perencanaan-datatable_timeline', 'PascaPerencanaanController@datatable_timeline')->name('pasca-perencanaan.datatable_timeline');
        Route::post('pasca-perencanaan-datatable_timeline_time', 'PascaPerencanaanController@datatable_timeline_time')->name('pasca-perencanaan.datatable_timeline_time');
        Route::post('pasca-perencanaan-add_time_column', 'PascaPerencanaanController@add_time_column')->name('pasca-perencanaan.add_time_column');
        Route::post('pasca-perencanaan-datatable_activity', 'PascaPerencanaanController@datatable_activity')->name('pasca-perencanaan.datatable_activity');
        Route::post('pasca-perencanaan-test', 'PascaPerencanaanController@test')->name('pasca-perencanaan.test');
        Route::post('pasca-perencanaan-upload-dokumen', 'PascaPerencanaanController@uploadDokumen')->name('pasca-perencanaan.uploadDokumen');
        Route::post('pasca-perencanaan-download-ZIP', 'PascaPerencanaanController@downloadZIP')->name('pasca-perencanaan.downloadZIP');
        Route::post('pasca-perencanaan/getSCurve', 'PascaPerencanaanController@getSCurve')->name('pasca-perencanaan.getSCurve');
        // Route::post('pasca-perencanaan-post_file', 'PascaPerencanaanController@postFile')->name('pasca-perencanaan.submitFile');
        Route::post('pasca-perencanaan-upload-file', 'PascaPerencanaanController@uploadFile')->name('pasca-perencanaan.uploadFile');
        Route::get('pasca-perencanaan-download-ZIP/{id}', 'PascaPerencanaanController@downloadZIP')->name('pasca-perencanaan.downloadZIP');
        Route::get('pasca-perencanaan/download/{id}', 'PascaPerencanaanController@downloadFile')->name('pasca-perencanaan.downloadFile');
        Route::post('pasca-perencanaan/hapus/', 'PascaPerencanaanController@hapusFile')->name('pasca-perencanaan.hapusFile');
        Route::get('pasca-perencanaan/viewDokumen/{id}', 'PascaPerencanaanController@viewDokumen')->name('pasca-perencanaan.viewDokumen');
        Route::post('pasca-perencanaan/tabelDokumen', 'PascaPerencanaanController@tabelDokumen')->name('pasca-perencanaan.tabelDokumen');
        Route::post('pasca-perencanaan/getProgress', 'PascaPerencanaanController@getProgress')->name('pasca-perencanaan.getProgress');
        Route::post('pasca-perencanaan/getDetailProgress', 'PascaPerencanaanController@getDetailProgress')->name('pasca-perencanaan.getDetailProgress');
        Route::post('pasca-perencanaan/getRencanaProgress', 'PascaPerencanaanController@getRencanaProgress')->name('pasca-perencanaan.getRencanaProgress');
        Route::post('pasca-perencanaan/storeProgress', 'PascaPerencanaanController@storeProgress')->name('pasca-perencanaan.storeProgress');
        Route::post('pasca-perencanaan/tabelProgress', 'PascaPerencanaanController@tabelProgress')->name('pasca-perencanaan.tabelProgress');
        Route::post('pasca-perencanaan/hapusProgress/', 'PascaPerencanaanController@hapusProgress')->name('pasca-perencanaan.hapusProgress');
        Route::post('pasca-perencanaan/editProgress/', 'PascaPerencanaanController@editProgress')->name('pasca-perencanaan.editProgress');
        Route::post('pasca-perencanaan/updateProgress/', 'PascaPerencanaanController@updateProgress')->name('pasca-perencanaan.updateProgress');
        Route::post('pasca-perencanaan/getProgressAplikasi', 'PascaPerencanaanController@getProgressAplikasi')->name('pasca-perencanaan.getProgressAplikasi');



        // Route export excel
        Route::get('pasca-perencanaan-export', 'PascaPerencanaanController@exportPasca')->name('pasca-perencanaan.export');
        Route::get('pasca-perencanaan-export_timeline/{id}', 'PascaPerencanaanController@exportTimeline')->name('pasca-perencanaan.export_timeline');
        Route::get('pasca-perencanaan-export_folder_file/{id}', 'PascaPerencanaanController@exportFolderFile')->name('pasca-perencanaan.export_folder_file');
        Route::get('pasca-perencanaan-export_upload_file/{id}/{id_template}', 'PascaPerencanaanController@exportUploadFile')->name('pasca-perencanaan.export_upload_file');
        Route::get('pasca-perencanaan-export_progres_mingguan/{id}', 'PascaPerencanaanController@exportProgresMingguan')->name('pasca-perencanaan.export_progres_mingguan');
    });

    Route::group(['namespace' => 'Master'], function () {
        Route::get('periode-index', 'PeriodeController@index')->name('periode.index');
        Route::post('periode-gettable', 'PeriodeController@getTable')->name('periode.getTable');
        Route::post('periode-simpan', 'PeriodeController@simpan')->name('periode.simpan');
        Route::post('periode-hapus', 'PeriodeController@destroy')->name('periode.hapus');

        Route::get('pegawai-index', 'pegawaicontroller@index')->name('pegawai.index');
        Route::post('pegawai-getdata', 'pegawaicontroller@getdata')
            ->name('pegawai.getdata');

        Route::post('pegawai-simpan', 'pegawaicontroller@simpan')
            ->name('pegawai.simpan');
    });
// dashboard pie itmp
    Route::post('dashboard-itmp', 'HomeController@getdashboarditmp')
        ->name('dashboard.itmp');

    Route::post('dashboard-jenis', 'HomeController@getdashboardjenis')
        ->name('dashboard.jenis');

    Route::post('dashboard-type_aplikasi', 'HomeController@getdashboardtype_aplikasi')
        ->name('dashboard.type_aplikasi');
    Route::group(['namespace' => 'Informasi'], function () {
        Route::get('informasi-index', 'InformasiProgressControler@index')->name('informasi.index');
        Route::post('informasi-get_table', 'InformasiProgressControler@get_table')
            ->name('informasi.gettable');
    });

    Route::get('pts-pgs', [RecheckManagerController::class, 'index'])->name('recheck.index');
    Route::post('pts-pgs-list', [RecheckManagerController::class, 'getPtsList'])->name('recheck.pts-pgs-list');
    Route::get('recheck-vp', [RecheckManagerController::class, 'vpCheck'])->name('recheck.vpCheck');
    Route::get('get-pts/{departemen}', [RecheckManagerController::class, 'getPts'])->name('recheck.getPts');
    Route::post('recheck-updatePTS', [RecheckManagerController::class, 'updatePTS'])->name('recheck.updatePTS');

    Route::post('pengajuan_unit', [HomeController::class, 'get_rekap_dept'])->name('unit_pengajuan');
});
