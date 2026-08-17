<?php

namespace App\Providers;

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
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
   public function boot(): void
{
    // هذا السطر سيجعل كل دوال الوقت في المشروع تتبع هذا التوقيت تلقائياً
    date_default_timezone_set('Asia/Damascus');
}
}
