<?php

namespace App\Support;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AutoSetup
{
    private static bool $usingFallbackSqlite = false;

    /**
     * Configure a fallback SQLite database + file sessions if MySQL isn't connected yet.
     */
    public static function configureRuntimeDatabase(): void
    {
        try {
            DB::connection()->getPdo();
            // Ensure session driver doesn't crash before sessions table exists
            if (config('session.driver') === 'database' && !Schema::hasTable('sessions')) {
                Config::set('session.driver', 'file');
            }
            if (config('cache.default') === 'database' && !Schema::hasTable('cache')) {
                Config::set('cache.default', 'file');
            }
            return;
        } catch (\Throwable $e) {
            // Fall back cleanly to file-based SQLite inside storage/app when MySQL isn't configured yet
            if (!extension_loaded('pdo_sqlite')) {
                Config::set('session.driver', 'file');
                Config::set('cache.default', 'file');
                return;
            }

            $sqlitePath = storage_path('app/catalogue.sqlite');
            if (!is_dir(dirname($sqlitePath))) {
                @mkdir(dirname($sqlitePath), 0775, true);
            }
            if (!file_exists($sqlitePath)) {
                @touch($sqlitePath);
            }

            Config::set('database.default', 'sqlite');
            Config::set('database.connections.sqlite.database', $sqlitePath);
            DB::purge('sqlite');
            Config::set('session.driver', 'file');
            Config::set('cache.default', 'file');
            self::$usingFallbackSqlite = true;
        }
    }

    public static function isUsingFallbackSqlite(): bool
    {
        return self::$usingFallbackSqlite;
    }

    /**
     * Automatically migrate and seed once when a configured DB is empty or missing new columns.
     */
    public static function ensureDatabaseReady(): bool
    {
        try {
            self::configureRuntimeDatabase();
            DB::connection()->getPdo();

            $needsMigrate = !Schema::hasTable('banners')
                || !Schema::hasTable('products')
                || !Schema::hasTable('categories')
                || !Schema::hasTable('users')
                || !Schema::hasTable('company_settings')
                || !Schema::hasTable('showcase_sections')
                || !Schema::hasColumn('company_settings', 'whatsapp_number');

            if ($needsMigrate) {
                @set_time_limit(120);
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('users') && User::where('is_admin', true)->count() === 0) {
                @set_time_limit(120);
                Artisan::call('db:seed', ['--force' => true]);
                app()->forgetInstance('company.settings');
            }

            return Schema::hasTable('banners') && Schema::hasTable('products') && Schema::hasTable('users');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
