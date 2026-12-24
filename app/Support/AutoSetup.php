<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AutoSetup
{
    /**
     * Automatically migrate and seed once when a configured MySQL/SQLite DB is empty.
     * Returns true if core tables are ready, false if DB connection itself is not configured.
     */
    public static function ensureDatabaseReady(): bool
    {
        try {
            DB::connection()->getPdo();

            if (Schema::hasTable('banners') && Schema::hasTable('products') && Schema::hasTable('categories')) {
                return true;
            }

            @set_time_limit(120);
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
            app()->forgetInstance('company.settings');

            return Schema::hasTable('banners') && Schema::hasTable('products');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
