<?php


namespace App\Providers;

use App\Services\FcmService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(FcmService::class, function ($app) {
            return new FcmService();
        });
    }

    public function boot()
    {
        //
    }
}