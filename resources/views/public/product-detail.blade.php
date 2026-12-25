@extends('layouts.public')

@section('title', $product->name . ' — ' . $company->company_name)

@section('content')
    <div class="sa-detail-page py-4 py-lg-5">
        <div class="container">
            <!-- Floating Frosted Breadcrumb & Back Bar -->
            <div class="sa-detail-topbar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small fw-semibold align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--sa-primary);">
                                <i class="fa-solid fa-house me-1"></i>Home
                            </a>
                        </li>
                        @if($product->category)
                            <li class="breadcrumb-item">
                                <a href="{{ route('collections', ['category' => $product->category->slug]) }}" class="text-decoration-none" style="color: var(--sa-primary);">
                                    {{ $product->category->name }}
                                </a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">{{ Str::limit($product->name, 42) }}</li>
                    </ol>
                </nav>

                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('collections') }}" class="sa-btn-outline-luxury rounded-pill py-1 px-3 small">
                    <i class="fa-solid fa-arrow-left"></i> Back to Catalogue
                </a>
            </div>

            <!-- Luxury Presentation Stage -->
            <div class="sa-detail-stage">
                <div class="row g-4 g-xl-5 align-items-start">
                    <!-- LEFT: Museum-Grade High-Resolution Image / Video Viewer -->
                    <div class="col-lg-6">
                        <div class="position-sticky" style="top: 90px;">
                            <div id="saDetailMainFrame" class="sa-detail-main-frame" title="Tap for Full-Screen Preview">
                                @if($product->badge_text || $product->is_new_arrival)
                                    <span class="sa-detail-floating-badge">
                                        <i class="fa-solid fa-sparkles me-1"></i>{{ $product->badge_text ?: 'NEW ARRIVAL' }}
                                    </span>
                                @endif

                                @if(!empty($galleryUrls))
                                    <img id="saDetailMainImg" src="{{ $galleryUrls[0] }}" alt="{{ $product->name }}">
                                    <video id="saDetailMainVideo" class="d-none" controls autoplay muted loop playsinline></video>
                                    <span id="saDetailZoomHint" class="sa-zoom-hint">
                                        <i class="fa-solid fa-magnifying-glass-plus me-1"></i> Hover to Zoom · Tap Full-Screen
                                    </span>
                                @elseif($product->video_url)
                                    <video id="saDetailMainVideo" src="{{ $product->video_url }}" controls autoplay muted loop playsinline></video>
                                @else
                                    <div class="text-center text-muted p-4">
                                        <i class="fa-solid fa-gem fa-4x mb-3" style="color: var(--sa-primary);"></i>
                                        <p class="mb-0">High-resolution photograph unavailable</p>
                                    </div>
                                @endif
                            </div>

                            @if(count($galleryUrls) > 0 || $product->video_url)
                                <div class="sa-thumb-strip">
                                    @foreach($galleryUrls as $index => $url)
                                        <button type="button" class="sa-thumb-btn {{ $index === 0 ? 'active' : '' }}" data-type="image" data-src="{{ $url }}" aria-label="View image {{ $index + 1 }}">
                                            <img src="{{ $url }}" alt="{{ $product->name }} view {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                    @if($product->video_url)
                                        <button type="button" class="sa-thumb-btn" data-type="video" data-src="{{ $product->video_url }}" aria-label="Play product video">
                                            <video src="{{ $product->video_url }}" muted playsinline></video>
                                            <span class="position-absolute top-50 start-50 translate-middle badge rounded-circle p-2" style="background: rgba(123,30,88,0.88); color: #fff;">
                                                <i class="fa-solid fa-play"></i>
                                            </span>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- RIGHT: Editorial Product Title, Highlights & Dynamic Specifications (NO PRICE) -->
                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($product->category)
                                <a href="{{ route('collections', ['category' => $product->category->slug]) }}"
                                   class="badge rounded-pill px-3 py-2 text-uppercase text-decoration-none"
                                   style="background: linear-gradient(135deg, #F3EAF9, #FFF4DE); color: #6B1D5C; border: 1px solid rgba(107,29,92,0.18); letter-spacing: 0.08em;">
                                    <i class="fa-solid fa-gem me-1" style="color: #C98A1A;"></i>{{ $product->category->name }}
                                </a>
                            @endif
                            @if($product->collection_name)
                                <span class="badge rounded-pill px-3 py-2" style="background: #FFF9EC; color: #8A5A10; border: 1px solid rgba(201,162,74,0.38);">
                                    {{ $product->collection_name }}
                                </span>
                            @endif
                        </div>

                        <h1 class="sa-detail-title mb-0">{{ $product->name }}</h1>
                        <div class="sa-gold-divider">
                            <i class="fa-solid fa-diamond small" style="color: var(--sa-gold);"></i>
                        </div>

                        <!-- Instant Glance Highlights -->
                        @php
                            $glancePills = [];
                            if ($product->metal_type) $glancePills[] = ['icon' => 'fa-coins', 'text' => $product->metal_type];
                            if ($product->gold_purity) $glancePills[] = ['icon' => 'fa-certificate', 'text' => $product->gold_purity];
                            if ($product->gross_weight && (float) $product->gross_weight > 0) {
                                $glancePills[] = ['icon' => 'fa-scale-balanced', 'text' => rtrim(rtrim(number_format((float) $product->gross_weight, 3, '.', ''), '0'), '.') . ' g'];
                            }
                            if ($product->hallmark_info) $glancePills[] = ['icon' => 'fa-shield-halved', 'text' => $product->hallmark_info];
                        @endphp
                        @if(!empty($glancePills))
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach($glancePills as $pill)
                                    <span class="sa-highlight-pill">
                                        <i class="fa-solid {{ $pill['icon'] }}"></i>
                                        <span>{{ $pill['text'] }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if($product->description)
                            <div class="sa-detail-story mb-4">
                                <div class="text-uppercase fw-bold small mb-2" style="letter-spacing: 0.12em; color: #7B1E58;">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1" style="color: #C98A1A;"></i> Craftsmanship & Story
                                </div>
                                <p class="mb-0" style="color: var(--sa-text); line-height: 1.75; font-size: 0.96rem;">
                                    {!! nl2br(e($product->description)) !!}
                                </p>
                            </div>
                        @endif

                        @if(!empty($generalRows))
                            <div class="mb-4">
                                <h2 class="sa-section-heading mb-3 pb-2 border-bottom">
                                    <i class="fa-solid fa-circle-info" style="color: #C98A1A;"></i>
                                    <span>General Information</span>
                                </h2>
                                <div class="row g-2 g-md-3">
                                    @foreach($generalRows as $row)
                                        <div class="col-sm-6">
                                            <div class="sa-spec-card">
                                                <div class="sa-spec-label">{{ $row['label'] }}</div>
                                                <div class="sa-spec-value">{{ $row['value'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(!empty($specificationRows))
                            <div>
                                <h2 class="sa-section-heading mb-3 pb-2 border-bottom">
                                    <i class="fa-solid fa-gem" style="color: #C98A1A;"></i>
                                    <span>Jewellery Details & Specifications</span>
                                </h2>
                                <div class="row g-2 g-md-3">
                                    @foreach($specificationRows as $spec)
                                        <div class="col-sm-6">
                                            <div class="sa-spec-card d-flex align-items-center gap-3">
                                                <div class="sa-spec-icon-badge">
                                                    <i class="fa-solid {{ $spec['icon'] }}"></i>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <div class="sa-spec-label">{{ $spec['label'] }}</div>
                                                    <div class="sa-spec-value">{{ $spec['value'] }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Pure Informational Showroom Signature Bar -->
                        <div class="sa-showroom-assurance justify-content-between">
                            <span class="sa-assurance-item"><i class="fa-solid fa-award"></i> Authentic Craftsmanship</span>
                            <span class="sa-assurance-item"><i class="fa-solid fa-magnifying-glass-plus"></i> Tap Photo for Full-Screen Zoom</span>
                            <span class="sa-assurance-item"><i class="fa-solid fa-store"></i> {{ $company->company_name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related / More Jewellery Designs for Seamless Tablet Browsing -->
            @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
                <section class="mt-5 pt-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-0 text-uppercase" style="letter-spacing: 0.12em; color: #471A6B;">
                                <i class="fa-solid fa-sparkles me-2" style="color: #C98A1A;"></i>Explore More Designs
                            </h2>
                        </div>
                        <a href="{{ $product->category ? route('collections', ['category' => $product->category->slug]) : route('collections') }}" class="kisna-view-all-link">
                            VIEW COLLECTION <i class="fa-solid fa-chevron-right ms-1"></i>
                        </a>
                    </div>

                    <div class="row g-3 g-md-4">
                        @foreach($relatedProducts as $related)
                            <div class="col-6 col-md-4 col-lg-3">
                                @include('public.partials.product-card', ['product' => $related, 'showCardVideo' => true])
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    @if(!empty($galleryUrls))
        <div id="saLightbox" class="sa-lightbox" role="dialog" aria-modal="true" aria-label="Full-Screen Jewellery Preview">
            <div class="sa-lightbox-toolbar">
                <div>
                    <strong>{{ $product->name }}</strong>
                    <span id="saLightboxCounter" class="ms-3 badge bg-dark">1 / {{ count($galleryUrls) }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="saLightboxZoomBtn" class="sa-lightbox-btn">
                        <i class="fa-solid fa-magnifying-glass-plus me-1"></i> Toggle Zoom
                    </button>
                    <button type="button" id="saLightboxClose" class="sa-lightbox-btn">
                        <i class="fa-solid fa-xmark me-1"></i> Close
                    </button>
                </div>
            </div>

            <div class="sa-lightbox-stage">
                @if(count($galleryUrls) > 1)
                    <button type="button" id="saLightboxPrev" class="sa-lightbox-btn position-absolute start-0 ms-3 z-2" aria-label="Previous Image">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                @endif

                <img id="saLightboxImg" src="{{ $galleryUrls[0] }}" alt="{{ $product->name }}">

                @if(count($galleryUrls) > 1)
                    <button type="button" id="saLightboxNext" class="sa-lightbox-btn position-absolute end-0 me-3 z-2" aria-label="Next Image">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                @endif
            </div>

            <div class="text-center small text-white-50">
                Click image to zoom in/out · Use arrow keys to switch photos · Press Esc to exit
            </div>
        </div>
    @endif
@endsection
