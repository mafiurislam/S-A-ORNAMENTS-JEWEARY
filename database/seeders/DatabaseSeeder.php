<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->publishStarterMedia();

        $this->call([
            AdminSeeder::class,
            CompanySettingSeeder::class,
            CategorySeeder::class,
            ShowcaseSectionSeeder::class,
            BannerSeeder::class,
            ProductSeeder::class,
        ]);
    }

    private function publishStarterMedia(): void
    {
        $sourceRoot = database_path('seeders/assets');
        if (!File::isDirectory($sourceRoot)) {
            return;
        }

        foreach (File::allFiles($sourceRoot) as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            if (!Storage::disk('public')->exists($relative)) {
                Storage::disk('public')->put($relative, File::get($file->getRealPath()));
            }
        }
    }
}
