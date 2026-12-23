@extends('layouts.public')

@section('title', $product->name . ' (' . $product->product_code . ') — ' . $company->company_name)

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small fw-semibold">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--sa-primary);">Home</a></li>
                        @if($product->category)
                            <li class="breadcrumb-item">
                                <a href="{{ route('collections', ['category' => $product->category->slug]) }}" class="text-decoration-none" style="color: var(--sa-primary);">
                                    {{ $product->category->name }}
                                </a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active text-dark" aria-current="page">{{ $product->product_code }}</li>
                    </ol>
                </nav>

                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('collections') }}" class="sa-btn-outline-luxury">
                    <i class="fa-solid fa-arrow-left"></i> Back to Catalogue
                </a>
            </div>

            <div class="sa-detail-stage">
                <div class="row g-4 g-xl-5 align-items-start">
                    <!-- LEFT: Large High-Resolution Thumbnail / Video Viewer -->
                    <div class="col-lg-6">
                        <div class="position-sticky" style="top: 90px;">
                            <div id="saDetailMainFrame" class="sa-detail-main-frame" title="Tap for Full-Screen Preview">
                                @if(!empty($galleryUrls))
                                    <img id="saDetailMainImg" src="{{ $galleryUrls[0] }}" alt="{{ $product->name }}">
                                    <video id="saDetailMainVideo" class="d-none" controls autoplay muted loop playsinline></video>
                                    <span id="saDetailZoomHint" class="sa-zoom-hint">
                                        <i class="fa-solid fa-magnifying-glass-plus me-1"></i> Hover to Zoom · Tap Full-Screen
                                    </span>
                                @elseif($product->video_url)
                                    <video id="saDetailMainVideo" src="{{ $product->video_url }}" controls autoplay muted loop playsinline></video>
                                @else
                                    <div class="text-center text-muted">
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
                                            <span class="position-absolute top-50 start-50 translate-middle badge bg-dark bg-opacity-75 rounded-circle p-2">
                                                <i class="fa-solid fa-play"></i>
                                            </span>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- RIGHT: Product Name, Code, Description & Custom Details (NO PRICE) -->
                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($product->category)
                                <span class="badge rounded-2 px-3 py-2 text-uppercase" style="background: var(--sa-surface); color: var(--sa-primary);">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            <span class="badge rounded-2 px-3 py-2" style="background: var(--sa-primary); color: #fff;">
                                {{ $product->product_code }}
                            </span>
                            @if($product->badge_text)
                                <span class="badge rounded-2 px-3 py-2 text-uppercase" style="background: var(--sa-gold); color: #171717;">
                                    {{ $product->badge_text }}
                                </span>
                            @endif
                        </div>

                        <h1 class="fw-bold mb-3" style="font-family: 'Outfit', sans-serif; font-size: clamp(1.65rem, 2.6vw, 2.25rem); color: var(--sa-text);">
                            {{ $product->name }}
                        </h1>

                        @if($product->description)
                            <div class="p-3 p-md-4 rounded-3 mb-4" style="background: var(--sa-surface); border-left: 3px solid var(--sa-primary);">
                                <div class="text-uppercase fw-bold small mb-2" style="letter-spacing: 0.12em; color: var(--sa-primary);">
                                    Description
                                </div>
                                <p class="mb-0" style="color: var(--sa-text); line-height: 1.7;">
                                    {!! nl2br(e($product->description)) !!}
                                </p>
                            </div>
                        @endif

                        @if(!empty($generalRows))
                            <div class="mb-4">
                                <h2 class="h6 text-uppercase fw-bold mb-3 pb-2 border-bottom" style="letter-spacing: 0.12em; color: var(--sa-primary);">
                                    <i class="fa-solid fa-circle-info me-2"></i> General Information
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
                                <h2 class="h6 text-uppercase fw-bold mb-3 pb-2 border-bottom" style="letter-spacing: 0.12em; color: var(--sa-primary);">
                                    <i class="fa-solid fa-gem me-2"></i> Jewellery Details & Specifications
                                </h2>
                                <div class="row g-2 g-md-3">
                                    @foreach($specificationRows as $spec)
                                        <div class="col-sm-6">
                                            <div class="sa-spec-card d-flex align-items-start gap-3">
                                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                                     style="width: 34px; height: 34px; background: #fff; color: var(--sa-primary);">
                                                    <i class="fa-solid {{ $spec['icon'] }} small"></i>
                                                </div>
                                                <div>
                                                    <div class="sa-spec-label">{{ $spec['label'] }}</div>
                                                    <div class="sa-spec-value">{{ $spec['value'] }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(!empty($galleryUrls))
        <div id="saLightbox" class="sa-lightbox" role="dialog" aria-modal="true" aria-label="Full-Screen Jewellery Preview">
            <div class="sa-lightbox-toolbar">
                <div>
                    <strong>{{ $product->name }}</strong>
                    <span class="ms-2 small opacity-75">({{ $product->product_code }})</span>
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
