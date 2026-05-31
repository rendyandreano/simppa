<?php

namespace App\Providers;

use App\Models\Log_Aktivitas;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
//        parent::boot();
        Event::listen(Login::class, function ($event){
            Log_Aktivitas::create([
               "user_id" => auth()->user()->nik,
               "aktivitas" => "Melakukan Login"
            ]);
        });

        Event::listen(Logout::class, function ($event){
            try {
                Log_Aktivitas::create([
                    "user_id" => auth()->user()->nik,
                    "aktivitas" => "Melakukan Logout"
                ]);
            }catch (\Exception $exception){
                return redirect(url('/'));
            }
        });

        //
    }
}
