<?php

namespace App\Providers;

use App\Models\CompanySetting;
use App\Support\AutoSetup;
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
                if (AutoSetup::ensureDatabaseReady() || Schema::hasTable('company_settings')) {
                    return CompanySetting::current();
                }
            } catch (\Throwable $e) {
                // Fallback when database isn't initialized yet
            }

            return new CompanySetting([
                'company_name' => 'S A ORNAMENTS',
                'tagline' => 'Signature Gold, Polki & Fine Diamond Showroom',
                'phone' => '62943 69976',
                'whatsapp_number' => '62943 69976',
                'email' => 'Bhaiazim10@gmail.com',
                'address' => 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.',
                'logo_path' => 'company/sa-ornaments-logo.png',
                'favicon_path' => 'company/sa-ornaments-logo.png',
                'copyright_text' => '© ' . date('Y') . ' S A ORNAMENTS. All Rights Reserved.',
                'theme_preset' => 'kisna_royal',
                'primary_color' => '#221361',
                'secondary_color' => '#E4A92C',
                'surface_color' => '#F3F1FE',
                'background_color' => '#FFFFFF',
                'dark_text_color' => '#1E1930',
            ]);
        });
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        if (!$this->app->runningInConsole()) {
            AutoSetup::configureRuntimeDatabase();
        }

        View::composer('*', function ($view) {
            $view->with('company', app('company.settings'));
        });
    }
}
