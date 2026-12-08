<?php

namespace App\Providers;

use App\Models\StoreProfile;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            if (array_key_exists('storeProfile', $view->getData())) {
                return;
            }

            $profile = null;
            try {
                if (Schema::hasTable('store_profiles')) {
                    $profile = StoreProfile::current();
                }
            } catch (\Throwable) {
                $profile = null;
            }

            $view->with('storeProfile', $profile);
        });
    }
}
