@extends('layouts.public')

@section('title', $company->company_name . ' — Fine Jewellery Showroom Catalogue')

@section('content')
    <!-- 1. HERO BANNER SLIDER (SMOOTH LUXURY FADE, AUTOPLAY + MANUAL ARROWS) -->
    @if($banners->isNotEmpty())
        <section class="kisna-hero-wrap">
            <div id="saHeroCarousel" class="carousel slide carousel-fade kisna-hero-carousel" data-bs-ride="carousel" data-bs-interval="6500" data-bs-pause="false" data-bs-wrap="true">
                <div class="carousel-inner">
                    @foreach($banners as $idx => $banner)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            @if($banner->button_link)
                                <a href="{{ $banner->button_link }}" class="d-block w-100 h-100">
                            @endif
                            <picture>
                                @if($banner->mobile_image_url)
                                    <source media="(max-width: 767px)" srcset="{{ $banner->mobile_image_url }}">
                                @endif
                                <img src="{{ $banner->desktop_image_url }}" class="kisna-hero-img" alt="{{ $banner->banner_name }}">
                            </picture>
                            @if($banner->button_link)
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($banners->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#saHeroCarousel" data-bs-slide="prev" aria-label="Previous slide">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#saHeroCarousel" data-bs-slide="next" aria-label="Next slide">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </div>

            @if($banners->count() > 1)
                <div id="saHeroIndicators" class="kisna-hero-indicators">
                    @foreach($banners as $idx => $banner)
                        <button type="button" data-bs-target="#saHeroCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    <!-- 2. HORIZONTAL PHOTOGRAPHIC CATEGORY STRIP -->
    @if($categories->isNotEmpty())
        <section class="kisna-cat-strip-wrap">
            <button type="button" class="kisna-scroll-arrow d-none d-md-flex" style="left: 18px;" data-scroll-target="kisnaCatTrack" data-scroll-dir="left" aria-label="Scroll categories left">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div id="kisnaCatTrack" class="kisna-cat-track">
                @foreach($categories as $category)
                    <a href="{{ route('collections', ['category' => $category->slug]) }}" class="kisna-cat-tile">
                        @if($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">
                        @endif
                        <span class="kisna-cat-label">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>

            <button type="button" class="kisna-scroll-arrow d-none d-md-flex" style="right: 18px;" data-scroll-target="kisnaCatTrack" data-scroll-dir="right" aria-label="Scroll categories right">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </section>
    @endif

    <!-- 3. BESTSELLERS / FEATURED CAROUSEL (WITH AUTOPLAY VIDEOS, NO PRICE) -->
    @if($bestsellers->isNotEmpty())
        <section class="kisna-section">
            <div class="kisna-section-header">
                <div class="d-flex align-items-baseline gap-3">
                    <h2 class="kisna-section-title">BESTSELLERS</h2>
                    <a href="{{ route('collections') }}" class="kisna-view-all">View All</a>
                </div>

                @php
                    $bsCategories = $bestsellers->pluck('category')->filter()->unique('id')->take(4);
                @endphp
                @if($bsCategories->isNotEmpty())
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <button type="button" class="kisna-tab-btn active" data-bs-cat="all">All</button>
                        @foreach($bsCategories as $bsCat)
                            <button type="button" class="kisna-tab-btn" data-bs-cat="{{ $bsCat->slug }}">{{ $bsCat->name }}</button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="position-relative">
                <button type="button" class="kisna-scroll-arrow d-none d-md-flex" style="left: -14px;" data-scroll-target="kisnaBestSellersTrack" data-scroll-dir="left" aria-label="Previous bestsellers">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div id="kisnaBestSellersTrack" class="kisna-product-track">
                    @foreach($bestsellers as $product)
                        <div class="kisna-carousel-card-col kisna-bs-item" data-cat="{{ $product->category?->slug }}">
                            @include('public.partials.product-card', ['product' => $product, 'showCardVideo' => true])
                        </div>
                    @endforeach
                </div>

                <button type="button" class="kisna-scroll-arrow d-none d-md-flex" style="right: -14px;" data-scroll-target="kisnaBestSellersTrack" data-scroll-dir="right" aria-label="Next bestsellers">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </section>
    @endif

    <!-- 4. DISCOVER SPECIAL (BENTO GRID: EARRINGS, PENDANTS, BRACELETS/KADA, FEATURED) -->
    @if($discoverSpecial->isNotEmpty())
        <section class="kisna-section">
            <div class="kisna-section-header">
                <h2 class="kisna-section-title">DISCOVER SPECIAL</h2>
            </div>

            <div class="kisna-bento-grid">
                <div class="kisna-bento-left">
                    @if($discoverSpecial->has('top_left'))
                        @php $slot = $discoverSpecial->get('top_left'); @endphp
                        <a href="{{ $slot->link_url ?: route('collections') }}" class="kisna-bento-tile is-square">
                            <img src="{{ $slot->image_url }}" alt="{{ $slot->title }}" loading="lazy">
                            @if($slot->title)
                                <span class="kisna-bento-cta">{{ $slot->title }} <i class="fa-solid fa-angle-right ms-1"></i></span>
                            @endif
                        </a>
                    @endif

                    @if($discoverSpecial->has('top_mid'))
                        @php $slot = $discoverSpecial->get('top_mid'); @endphp
                        <a href="{{ $slot->link_url ?: route('collections') }}" class="kisna-bento-tile is-square">
                            <img src="{{ $slot->image_url }}" alt="{{ $slot->title }}" loading="lazy">
                            @if($slot->title)
                                <span class="kisna-bento-cta">{{ $slot->title }} <i class="fa-solid fa-angle-right ms-1"></i></span>
                            @endif
                        </a>
                    @endif

                    @if($discoverSpecial->has('bottom_wide'))
                        @php $slot = $discoverSpecial->get('bottom_wide'); @endphp
                        <a href="{{ $slot->link_url ?: route('collections') }}" class="kisna-bento-tile is-wide">
                            <img src="{{ $slot->image_url }}" alt="{{ $slot->title }}" loading="lazy">
                            @if($slot->title)
                                <span class="kisna-bento-cta">{{ $slot->title }} <i class="fa-solid fa-angle-right ms-1"></i></span>
                            @endif
                        </a>
                    @endif
                </div>

                @if($discoverSpecial->has('right_tall'))
                    @php $slot = $discoverSpecial->get('right_tall'); @endphp
                    <a href="{{ $slot->link_url ?: route('collections') }}" class="kisna-bento-tile is-tall">
                        <img src="{{ $slot->image_url }}" alt="{{ $slot->title }}" loading="lazy">
                        @if($slot->title)
                            <span class="kisna-bento-cta">{{ $slot->title }} <i class="fa-solid fa-angle-right ms-1"></i></span>
                        @endif
                    </a>
                @endif
            </div>
        </section>
    @endif

    <!-- 5. OUR PRODUCTS (4-COLUMN KISNA READY-TO-SHIP GRID DESIGN, NO PRICE) -->
    <section id="our-products" class="kisna-section">
        <div class="kisna-section-header">
            <div class="d-flex align-items-baseline gap-3">
                <h2 class="kisna-section-title">OUR PRODUCTS</h2>
                <a href="{{ route('collections') }}" class="kisna-view-all">View All</a>
            </div>
        </div>

        @if($ourProducts->isNotEmpty())
            <div class="row g-3 g-lg-4">
                @foreach($ourProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('public.partials.product-card', ['product' => $product, 'showCardVideo' => true])
                    </div>
                @endforeach
            </div>

            @if($ourProducts->hasPages())
                <div class="d-flex justify-content-center mt-4 pt-2">
                    {{ $ourProducts->fragment('our-products')->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 border rounded-3">
                <p class="text-muted mb-2">No products available in this category yet.</p>
                <a href="{{ route('home') }}#our-products" class="sa-btn-luxury">Show All Products</a>
            </div>
        @endif
    </section>

    <!-- 6. EXPLORE COLLECTIONS (2x2 WIDE BANNERS — LAST MAIN SECTION) -->
    @if($exploreCollections->isNotEmpty())
        <section class="kisna-section pb-5">
            <div class="kisna-section-header">
                <h2 class="kisna-section-title">EXPLORE COLLECTIONS</h2>
                <a href="{{ route('collections') }}" class="kisna-view-all">View All</a>
            </div>

            <div class="row g-3 g-lg-4">
                @foreach($exploreCollections as $item)
                    <div class="col-12 col-md-6">
                        <a href="{{ $item->link_url ?: route('collections') }}" class="kisna-collection-banner">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
