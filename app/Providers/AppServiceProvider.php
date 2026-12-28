<?php

namespace App\Providers;

use App\Models\SeoManagement;
use App\Models\WebSetting;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    public function boot(): void
    {
        // Protiti view/component-e query na kore request-e ekbar
        $this->app->scoped('web_setting', fn () => WebSetting::latest()->first());

        View::composer(['*'],function ($view){
            $view->with('web_setting', app('web_setting'));
        });

        View::composer('frontEnd.layout.app', function ($view) {
            $slug = Request::path() == '/' ? 'home' : Request::path();
            $seo = SeoManagement::where('page_slug', $slug)->first();
            $view->with('seo', $seo);
        });
    }
}
