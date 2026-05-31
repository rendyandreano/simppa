<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        Artisan::call('cache:clear');

        Validator::extend('active_url_custom', function ($attribute, $value, $parameters, $validator) {
            if (!preg_match('/^(https?|ftp):\/\/([A-Z0-9.-]+)(?::\d+)?/i', $value)) {
                $value = "http://" . $value;
            }

            return filter_var($value, FILTER_VALIDATE_URL) !== false;
        });

        Validator::replacer('active_url_custom', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute is not a valid URL.');
        });
    }
}
