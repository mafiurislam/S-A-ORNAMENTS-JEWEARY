<?php

namespace App\Providers;

use App\Models\CompanySetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped('company.settings', function () {
            try {
                if (Schema::hasTable('company_settings')) {
                    return CompanySetting::current();
                }
            } catch (\Throwable $e) {
                // Fallback during initial setup before DB migration
            }

            return new CompanySetting([
                'company_name' => 'S A ORNAMENTS',
                'tagline' => 'Signature Gold, Polki & Fine Diamond Showroom',
                'phone' => '62943 69976',
                'email' => 'Bhaiazim10@gmail.com',
                'address' => 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.',
                'copyright_text' => '© ' . date('Y') . ' S A ORNAMENTS. All Rights Reserved.',
            ]);
        });
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $view->with('company', app('company.settings'));
        });
    }
}
