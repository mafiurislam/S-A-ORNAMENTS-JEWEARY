<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShowcaseSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function home(Request $request): View
    {
        try {
            if (!Schema::hasTable('banners') || !Schema::hasTable('products') || !Schema::hasTable('categories')) {
                return view('public.setup-required');
            }
        } catch (\Throwable $e) {
            return view('public.setup-required');
        }

        $banners = Banner::active()
            ->orderBy('display_order')
            ->orderBy('id')
            ->limit(Banner::MAX_BANNERS)
            ->get();

        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $bestsellers = Product::with('category')
            ->active()
            ->bestseller()
            ->whereHas('category', fn ($q) => $q->active())
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(16)
            ->get();

        if ($bestsellers->isEmpty()) {
            $bestsellers = Product::with('category')
                ->active()
                ->whereHas('category', fn ($q) => $q->active())
                ->orderBy('sort_order')
                ->latest('id')
                ->limit(10)
                ->get();
        }

        $categorySlug = trim((string) $request->query('category', ''));

        $ourProductsQuery = Product::with('category')
            ->active()
            ->whereHas('category', fn ($q) => $q->active());

        if ($categorySlug !== '') {
            $ourProductsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        } else {
            $ourProductsQuery->ourProduct();
        }

        $ourProducts = $ourProductsQuery
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $discoverSpecial = ShowcaseSection::active()
            ->where('group_key', 'discover_special')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('slot_key');

        $exploreCollections = ShowcaseSection::active()
            ->where('group_key', 'explore_collection')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'banners',
            'categories',
            'bestsellers',
            'ourProducts',
            'categorySlug',
            'discoverSpecial',
            'exploreCollections'
        ));
    }

    public function collections(Request $request): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $categorySlug = trim((string) $request->query('category', ''));
        $onlyNew = $request->boolean('new_arrivals');

        $productsQuery = Product::with('category')
            ->active()
            ->whereHas('category', fn ($q) => $q->active());

        if ($categorySlug !== '') {
            $productsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($onlyNew) {
            $productsQuery->newArrival();
        }

        $products = $productsQuery
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(16)
            ->withQueryString();

        return view('public.collections', compact(
            'categories',
            'products',
            'categorySlug',
            'onlyNew'
        ));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'images']);

        if (!$product->is_active || !$product->category || !$product->category->is_active) {
            abort(404);
        }

        $galleryUrls = $product->galleryUrls();
        $generalRows = $product->generalInformationRows();
        $specificationRows = $product->specificationRows();

        return view('public.product-detail', compact(
            'product',
            'galleryUrls',
            'generalRows',
            'specificationRows'
        ));
    }

    public function about(): View
    {
        $categoriesCount = Category::active()->count();
        $productsCount = Product::active()->whereHas('category', fn ($q) => $q->active())->count();

        return view('public.about', compact('categoriesCount', 'productsCount'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
