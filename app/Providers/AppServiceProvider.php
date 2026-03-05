<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use App\Models\Location;
use App\Observers\LocationObserver;
use App\Models\Camera;
use App\Observers\CameraObserver;
use App\Models\LookupArea;
use App\Observers\LookupAreaObserver;
use App\Services\NullSMSService;
use App\Services\TilismSMSService;
use App\Services\TwilioSMSService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            \App\Services\Contracts\SMSServiceContract::class,
            function ($app) {
                if (env("SMS_DRIVER") == 'twilio') {
                    return new TwilioSMSService();
                } else if (env("SMS_DRIVER") == 'tilism') {
                    return new TilismSMSService();
                } else {
                    return new NullSMSService();
                }
            }
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        User::observe(UserObserver::class);
        Location::observe(LocationObserver::class);
        Camera::observe(CameraObserver::class);
        LookupArea::observe(LookupAreaObserver::class);
    }
}
