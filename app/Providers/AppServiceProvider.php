<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Schema::defaultStringLength(192);

        //load the menu when the site header view is rendered
        view()->composer(['layouts.header','layouts.footer'], function ($view) {
            $view->with('menu', loadJson('menu'));
        });

        //share site data stored in json to all views
        View::share('siteData',loadJson('data'));
    }
}
