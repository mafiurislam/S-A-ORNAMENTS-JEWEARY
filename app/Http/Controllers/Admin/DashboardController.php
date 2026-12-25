<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShowcaseSection;
use App\Support\AutoSetup;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'video_products' => Product::whereNotNull('video_path')->where('video_path', '!=', '')->count(),
            'bestseller_products' => Product::bestseller()->count(),
            'new_arrivals' => Product::newArrival()->count(),
            'total_categories' => Category::count(),
            'active_banners' => Banner::active()->count(),
            'total_banners' => Banner::count(),
            'showcase_blocks' => ShowcaseSection::count(),
        ];

        $recentProducts = Product::with('category')
            ->latest('id')
            ->limit(6)
            ->get();

        $activeBanners = Banner::active()
            ->orderBy('display_order')
            ->limit(5)
            ->get();

        $usingFallbackSqlite = AutoSetup::isUsingFallbackSqlite();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'activeBanners', 'usingFallbackSqlite'));
    }
}
