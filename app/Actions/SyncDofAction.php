<?php

namespace App\Actions;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\Action;

class SyncDofAction extends Action
{

    /**
     * Execute the action and return a result.
     *
     * @return mixed
     */
    public function handle()
    {
        $data = new \stdClass();

        $client = new Client(array('verify' => public_path('cacert.pem')));
        $Body = array(
            "grant_type" => "password",
            "username" => "app_vendor",
            "password" => "apP@v3nd0r123!!",
        );

        $base_url_prod = 'https://sso.petrokimia-gresik.net/api/User/Login';

        $data_post = $client->post($base_url_prod, array('form_params' => $Body));
        $data_json = \GuzzleHttp\json_decode($data_post->getBody(), true);

        if ($data_json['status'] == true) {
            $token = $data_json['access_token'];
            DB::beginTransaction();
            app(SyncUnitAction::class)->handle($token);
            app(SyncPegawaiAction::class)->handle($token);
            app(SyncUsers::class)->handle($token);
            DB::commit();
            Log::info('Sync Dof Success');
            return true;
        } else {
            Log::info('Sync Dof Failed');
            return false;
        }
    }
}
