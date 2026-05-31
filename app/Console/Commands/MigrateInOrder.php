<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateInOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate_in_order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $migrations = [
            '2014_10_12_000000_create_users_table.php',
            '2014_10_12_100000_create_password_resets_table.php',
            '2019_08_19_000000_create_failed_jobs_table.php',
            '2021_10_01_070211_create_unit_kerja_table.php',
            '2021_10_04_022055_create_data_pegawai_table.php',
            '2021_10_19_073721_create_bahasa_pemrograman_table.php',
            '2021_10_19_081048_create_log_aktifitas_table.php',
            '2021_10_19_082748_create_database_management_system_table.php',
            '2021_10_25_090619_create_formulir_pengajuan_table.php',
//            '2022_03_14_143717_nomer_surat_migrasi.php',
            '2021_10_27_071729_create_approval_table.php',
            '2021_11_19_090430_create_bast_migrasi_table.php',
            '2021_12_03_100651_create_hasil_pengujian_table.php',
            '2021_12_22_163234_create_draf_formulir_table.php',
            '2022_01_16_154851_create_notifications_table.php'
        ];

        foreach($migrations as $migration)
        {
            $basePath = 'database/migrations/';
            $migrationName = trim($migration);
            $path = $basePath.$migrationName;
            $this->call('migrate:refresh', [
                '--path' => $path ,
            ]);
        }
    }
}
