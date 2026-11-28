<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('settings')) {
                    $view->with('cafeName', Setting::getValue('cafe_name', 'Locus Caffe'));
                    $view->with('cafeLogo', Setting::getValue('cafe_logo'));
                }
            } catch (\Throwable $e) {
                $view->with('cafeName', 'Locus Caffe');
                $view->with('cafeLogo', null);
            }
        });
    }
}