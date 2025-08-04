<?php

namespace App\Providers;

use App\custom\OpenGraph;
use App\Models\Course;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        $adminMenu = require dirname(__FILE__, 2) . '/custom/menus.php';
        //load the menu when the site header view is rendered
        view()->composer(['layouts.header', 'layouts.footer'], function ($view) {
            $view->with('menu', loadJson('menu'));
        });
        view()->share('og', new OpenGraph());

        //share site data stored in json to all views
        View::share('siteData', loadJson('data'));

        view()->composer(['components.image-box'], function ($view)  {
            $featured_courses = Cache::get('featured_courses');;
            if(!$featured_courses):
                $featured_courses = Course::featured();
                if($featured_courses->count() > 0)
                Cache::put('featured_courses',$featured_courses);
            endif;

            $view->with('featuredCourses',$featured_courses);
        });

        view()->composer(['dashboard.index'], function ($view) use ($adminMenu) {
            $view->with('menuLinks', $adminMenu['dashboard']);
        });
    }
}
