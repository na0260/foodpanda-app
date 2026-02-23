<?php

namespace App\Providers;

use App\Socialite\SSOProvider;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Socialite::extend('sso', function ($app) {
            $config = config('services.sso');

            return Socialite::buildProvider(
                SSOProvider::class,
                [
                    'client_id'     => $config['client_id'],
                    'client_secret' => $config['client_secret'],
                    'redirect'      => $config['redirect'],
                ]
            );
        });
    }
}
