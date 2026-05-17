<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Aquí puedes registrar bindings o singletons si necesitas
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // app('translator')->setLocale(config("config_page.app_locale", 'es'));
    }
}
