<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ShowcaseController;
use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public Showroom Digital Catalogue Routes
Route::get('/', [CatalogueController::class, 'home'])->name('home');
Route::get('/collections', [CatalogueController::class, 'collections'])->name('collections');
Route::get('/jewellery/{product:slug}', [CatalogueController::class, 'show'])->name('product.show');
Route::get('/about', [CatalogueController::class, 'about'])->name('about');
Route::get('/contact', [CatalogueController::class, 'contact'])->name('contact');

// Fallback media server (works seamlessly on Windows/OneDrive and shared hosting without symlinks)
Route::get('/media/{path}', function (string $path) {
    $clean = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    if ($clean === '') {
        abort(404);
    }

    if (Storage::disk('public')->exists($clean)) {
        return response()->file(Storage::disk('public')->path($clean));
    }

    $seedAsset = database_path('seeders/assets/'.$clean);
    if (is_file($seedAsset)) {
        return response()->file($seedAsset);
    }

    abort(404);
})->where('path', '.*')->name('media.show');

// Admin Panel Authentication & Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Product Management
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/new-arrivals', [ProductController::class, 'newArrivals'])->name('products.new-arrivals');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::patch('/products/{product}/toggle-active', [ProductController::class, 'toggleActive'])->name('products.toggle-active');
        Route::patch('/products/{product}/toggle-new-arrival', [ProductController::class, 'toggleNewArrival'])->name('products.toggle-new-arrival');
        Route::delete('/product-images/{productImage}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        // Category Management
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::patch('/categories/{category}/toggle-active', [CategoryController::class, 'toggleActive'])->name('categories.toggle-active');

        // Banner Management (Up to 18 banners)
        Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
        Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
        Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
        Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
        Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
        Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
        Route::patch('/banners/{banner}/toggle-active', [BannerController::class, 'toggleActive'])->name('banners.toggle-active');
        Route::post('/banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');

        // Discover Special & Explore Collections Blocks
        Route::get('/showcase', [ShowcaseController::class, 'index'])->name('showcase.index');
        Route::put('/showcase/{showcaseSection}', [ShowcaseController::class, 'update'])->name('showcase.update');

        // Company Settings
        Route::get('/settings/company', [CompanySettingController::class, 'edit'])->name('settings.company');
        Route::put('/settings/company', [CompanySettingController::class, 'update'])->name('settings.company.update');

        // Admin Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
