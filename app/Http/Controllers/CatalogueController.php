<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShowcaseSection;
use App\Support\AutoSetup;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function home(Request $request): View
    {
        if (!AutoSetup::ensureDatabaseReady()) {
            return $this->renderStarterFallbackHome();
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
        if (!AutoSetup::ensureDatabaseReady()) {
            $starterProducts = $this->starterProductsCollection();
            $products = new LengthAwarePaginator($starterProducts, $starterProducts->count(), 16, 1);
            $categories = collect([
                new Category(['name' => 'Rings', 'slug' => 'rings']),
                new Category(['name' => 'Earrings', 'slug' => 'earrings']),
                new Category(['name' => 'Bracelets', 'slug' => 'bracelets']),
                new Category(['name' => 'Nose Wear', 'slug' => 'nose-wear']),
            ]);
            $categorySlug = '';
            $onlyNew = false;

            return view('public.collections', compact('categories', 'products', 'categorySlug', 'onlyNew'));
        }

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

    public function show(string $slug): View
    {
        if (!AutoSetup::ensureDatabaseReady()) {
            $product = $this->starterProductBySlug($slug);
            if (!$product) {
                abort(404);
            }
            $galleryUrls = $product->galleryUrls();
            $generalRows = $product->generalInformationRows();
            $specificationRows = $product->specificationRows();
            $relatedProducts = $this->starterProductsCollection()
                ->reject(fn ($p) => $p->slug === $product->slug)
                ->take(4);

            return view('public.product-detail', compact(
                'product',
                'galleryUrls',
                'generalRows',
                'specificationRows',
                'relatedProducts'
            ));
        }

        $product = Product::with(['category', 'images'])->where('slug', $slug)->firstOrFail();

        if (!$product->is_active || !$product->category || !$product->category->is_active) {
            abort(404);
        }

        $galleryUrls = $product->galleryUrls();
        $generalRows = $product->generalInformationRows();
        $specificationRows = $product->specificationRows();
        $relatedProducts = Product::with('category')
            ->active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderBy('sort_order')
            ->latest('id')
            ->take(4)
            ->get();

        if ($relatedProducts->isEmpty()) {
            $relatedProducts = Product::with('category')
                ->active()
                ->where('id', '!=', $product->id)
                ->whereHas('category', fn ($q) => $q->active())
                ->orderBy('sort_order')
                ->latest('id')
                ->take(4)
                ->get();
        }

        return view('public.product-detail', compact(
            'product',
            'galleryUrls',
            'generalRows',
            'specificationRows',
            'relatedProducts'
        ));
    }

    public function about(): View
    {
        if (!AutoSetup::ensureDatabaseReady()) {
            return view('public.about', ['categoriesCount' => 9, 'productsCount' => 12]);
        }

        $categoriesCount = Category::active()->count();
        $productsCount = Product::active()->whereHas('category', fn ($q) => $q->active())->count();

        return view('public.about', compact('categoriesCount', 'productsCount'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    private function starterProductsCollection(): Collection
    {
        return collect([
            new Product(['name' => 'Infinia Sculpted Gold Ring', 'slug' => 'infinia-sculpted-gold-ring', 'product_code' => 'SAO-RG-101', 'badge_text' => 'BEST SELLER', 'main_image' => 'products/kisna-ring-3.jpg', 'video_path' => 'products/kisna-ring-video.mp4', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 3.450, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Aurelia Floral Diamond Earrings', 'slug' => 'aurelia-floral-diamond-earrings', 'product_code' => 'SAO-ER-102', 'badge_text' => 'TRENDING', 'main_image' => 'products/kisna-earring-1.jpg', 'video_path' => 'products/kisna-earring-video.mp4', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 4.210, 'diamond_weight' => 0.420, 'hallmark_info' => 'BIS 750 & IGI Certified']),
            new Product(['name' => 'Celeste Diamond & Gold Bracelet', 'slug' => 'celeste-diamond-gold-bracelet', 'product_code' => 'SAO-BR-103', 'badge_text' => 'BEST SELLER', 'main_image' => 'products/kisna-bracelet-1.jpg', 'video_path' => 'products/kisna-bracelet-video.mp4', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 11.650, 'diamond_weight' => 0.850, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Noor Solitaire Diamond Nose Pin', 'slug' => 'noor-solitaire-diamond-nose-pin', 'product_code' => 'SAO-NW-104', 'badge_text' => 'EXCLUSIVE', 'main_image' => 'products/kisna-nosepin-1.jpg', 'video_path' => 'products/kisna-nosepin-video.mp4', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 0.850, 'diamond_weight' => 0.120, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Round Classic Diamond Band Ring', 'slug' => 'round-classic-diamond-band-ring', 'product_code' => 'SAO-RG-105', 'badge_text' => 'EXCLUSIVE', 'main_image' => 'products/kisna-ring-4.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 5.820, 'diamond_weight' => 0.250, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Danielica Solitaire Twist Ring', 'slug' => 'danielica-solitaire-twist-ring', 'product_code' => 'SAO-RG-106', 'badge_text' => 'NEW ARRIVAL', 'main_image' => 'products/kisna-ring-5.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 3.920, 'diamond_weight' => 0.380, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Edgar Marquise Diamond Pendant', 'slug' => 'edgar-marquise-diamond-pendant', 'product_code' => 'SAO-PD-107', 'badge_text' => 'TRENDING', 'main_image' => 'products/kisna-pendant-1.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 3.150, 'diamond_weight' => 0.280, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Solkyra Twin Square Diamond Ring', 'slug' => 'solkyra-twin-square-diamond-ring', 'product_code' => 'SAO-RG-108', 'badge_text' => 'BEST SELLER', 'main_image' => 'products/kisna-ring-1.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 4.880, 'diamond_weight' => 0.560, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Rajwadi Noor Kundan Gold Choker', 'slug' => 'rajwadi-noor-kundan-gold-choker', 'product_code' => 'SAO-NK-109', 'badge_text' => 'SPECIAL', 'main_image' => 'products/royal-kundan-choker.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '22K (916)', 'gross_weight' => 68.450, 'hallmark_info' => 'BIS 916 Certified']),
            new Product(['name' => 'Surya Nakshi Carved Gold Kada Pair', 'slug' => 'surya-nakshi-carved-gold-kada-pair', 'product_code' => 'SAO-BG-110', 'badge_text' => 'BEST SELLER', 'main_image' => 'products/nakshi-gold-bangles.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '22K (916)', 'gross_weight' => 54.200, 'hallmark_info' => 'BIS 916 Certified']),
            new Product(['name' => 'Kiana Geometric Diamond Pendant', 'slug' => 'kiana-geometric-diamond-pendant', 'product_code' => 'SAO-PD-111', 'badge_text' => 'EXCLUSIVE', 'main_image' => 'products/kisna-pendant-2.jpg', 'metal_type' => 'White & Yellow Gold', 'gold_purity' => '18K (750)', 'gross_weight' => 2.750, 'diamond_weight' => 0.210, 'hallmark_info' => 'BIS 750 Certified']),
            new Product(['name' => 'Imperial Solid Cuban Link Gold Chain', 'slug' => 'imperial-solid-cuban-link-gold-chain', 'product_code' => 'SAO-CH-112', 'badge_text' => null, 'main_image' => 'products/imperial-cuban-chain.jpg', 'metal_type' => 'Yellow Gold', 'gold_purity' => '22K (916)', 'gross_weight' => 48.500, 'hallmark_info' => 'BIS 916 Certified']),
        ]);
    }

    private function starterProductBySlug(string $slug): ?Product
    {
        return $this->starterProductsCollection()->firstWhere('slug', $slug);
    }

    private function renderStarterFallbackHome(): View
    {
        $banners = collect([
            new Banner(['banner_name' => 'Mangalsutra Banner', 'desktop_image' => 'banners/kisna-banner-1.jpg', 'mobile_image' => 'banners/kisna-banner-1.jpg', 'button_link' => '#our-products']),
            new Banner(['banner_name' => 'Festive Offer Banner', 'desktop_image' => 'banners/kisna-banner-2.jpg', 'mobile_image' => 'banners/kisna-banner-2.jpg', 'button_link' => '#our-products']),
        ]);

        $categories = collect([
            new Category(['name' => 'Rings', 'slug' => 'rings', 'image' => 'categories/rings.jpg']),
            new Category(['name' => 'Earrings', 'slug' => 'earrings', 'image' => 'categories/earrings.jpg']),
            new Category(['name' => 'Pendants', 'slug' => 'pendants', 'image' => 'categories/pendants.jpg']),
            new Category(['name' => 'Bangles', 'slug' => 'bangles', 'image' => 'categories/bangles.jpg']),
            new Category(['name' => 'Bracelets', 'slug' => 'bracelets', 'image' => 'categories/bracelets.jpg']),
            new Category(['name' => 'Mangalsutra', 'slug' => 'mangalsutra', 'image' => 'categories/mangalsutra.jpg']),
            new Category(['name' => 'Necklace', 'slug' => 'necklace', 'image' => 'categories/necklace.jpg']),
            new Category(['name' => 'Nose Wear', 'slug' => 'nose-wear', 'image' => 'categories/nosewear.jpg']),
            new Category(['name' => 'Chain', 'slug' => 'chain', 'image' => 'categories/chain.jpg']),
        ]);

        $starterProducts = $this->starterProductsCollection();

        $bestsellers = $starterProducts;
        $ourProducts = new LengthAwarePaginator($starterProducts, $starterProducts->count(), 12, 1);
        $categorySlug = '';

        $discoverSpecial = collect([
            'top_left' => new ShowcaseSection(['slot_key' => 'top_left', 'title' => "MEN'S STUDS", 'image_path' => 'showcase/discover-studs.jpg', 'link_url' => '#our-products']),
            'top_mid' => new ShowcaseSection(['slot_key' => 'top_mid', 'title' => 'BUY PENDANTS', 'image_path' => 'showcase/discover-pendant.jpg', 'link_url' => '#our-products']),
            'bottom_wide' => new ShowcaseSection(['slot_key' => 'bottom_wide', 'title' => "MEN'S KADA & BRACELETS", 'image_path' => 'showcase/discover-kada.jpg', 'link_url' => '#our-products']),
            'right_tall' => new ShowcaseSection(['slot_key' => 'right_tall', 'title' => 'EXPLORE 9KT & FINE JEWELLERY', 'image_path' => 'showcase/discover-9kt.jpg', 'link_url' => '#our-products']),
        ]);

        $exploreCollections = collect([
            new ShowcaseSection(['title' => 'Vienna Collection', 'image_path' => 'showcase/collection-vienna.jpg', 'link_url' => '#our-products']),
            new ShowcaseSection(['title' => 'Esme Collection', 'image_path' => 'showcase/collection-esme.jpg', 'link_url' => '#our-products']),
            new ShowcaseSection(['title' => 'Mangalyam Collection', 'image_path' => 'showcase/collection-mangalyam.jpg', 'link_url' => '#our-products']),
            new ShowcaseSection(['title' => 'Nura Collection', 'image_path' => 'showcase/collection-nura.jpg', 'link_url' => '#our-products']),
        ]);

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
}
