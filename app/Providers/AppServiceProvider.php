<?php

namespace App\Providers;

use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Setting;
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
        // Share global site settings with all views
        View::composer('*', function ($view) {
            if (Schema::hasTable('settings')) {
                $view->with('globalSettings', Setting::allKeyed());
            }
        });

        // Mobile menu sub-items (services + project categories)
        View::composer('layouts.app', function ($view) {
            $view->with('navServices', Schema::hasTable('services')
                ? Service::orderBy('order')->get(['title', 'slug'])
                : collect());
            $view->with('navCategories', Schema::hasTable('project_categories')
                ? ProjectCategory::orderBy('name')->get(['name', 'slug'])
                : collect());
        });
    }
}
