@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'S A ORNAMENTS Dashboard')
@section('page_subtitle', 'Manage every homepage section with vibrant visual controls')

@section('content')
    @if(!empty($usingFallbackSqlite))
        <div class="alert alert-info border-0 shadow-sm mb-4">
            <i class="fa-solid fa-database me-2"></i>
            <strong>Active Storage Mode:</strong> Running on local SQLite database. Add Hostinger MySQL credentials in <code>.env</code> anytime to switch to MySQL.
        </div>
    @endif

    <!-- Multi-Variant Colourful Stat Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-gold">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Total Products</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['total_products'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-gem"></i></div>
                </div>
                <div class="small mt-3 opacity-75">{{ $stats['active_products'] }} active designs</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Categories</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['total_categories'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Homepage category strip</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-ruby">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Video Products</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['video_products'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-video"></i></div>
                </div>
                <div class="small mt-3 opacity-75">MP4 autoplay cards</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-sapphire">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Banners</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['active_banners'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-images"></i></div>
                </div>
                <div class="small mt-3 opacity-75">{{ $stats['total_banners'] }} / 18 slots used</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-amethyst">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Showcase Cards</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['showcase_blocks'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-table-cells-large"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Discover & Collections</div>
            </div>
        </div>
    </div>

    <!-- Section-Wise Website Controls (Matching Left Sidebar) -->
    <div class="ad-card mb-4">
        <div class="ad-card-header">
            <h5 class="mb-0 font-display-admin fw-bold" style="color: #471A6B;">
                <i class="fa-solid fa-wand-magic-sparkles text-warning me-2"></i>Manage Website Sections
            </h5>
            <small class="text-muted">Click any section card below to upload photos, MP4 videos, banners, or update text</small>
        </div>
        <div class="p-4 row g-3">
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.settings.company') }}" class="ad-section-tile ad-tile-rose">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-danger-subtle text-danger">Website Settings</span>
                        <i class="fa-solid fa-gear text-danger fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Logo, Phone, WhatsApp & Theme</h6>
                    <p class="small text-muted mb-0">Upload PNG logo, change header phone & WhatsApp numbers, and choose colour theme.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.banners.index') }}" class="ad-section-tile ad-tile-blue">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary">Banner Section</span>
                        <i class="fa-solid fa-images text-primary fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Hero Banner Slider</h6>
                    <p class="small text-muted mb-0">Upload, reorder, edit, or delete smooth-fading promotional banners.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.categories.index') }}" class="ad-section-tile ad-tile-emerald">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-success-subtle text-success">Category Section</span>
                        <i class="fa-solid fa-layer-group text-success fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Categories (Full CRUD)</h6>
                    <p class="small text-muted mb-0">Create, edit, delete, and upload square photos for every jewellery category.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.products.index', ['category_slug' => 'bracelets']) }}" class="ad-section-tile ad-tile-teal">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-info-subtle text-info-emphasis">Bracelets Section</span>
                        <i class="fa-solid fa-video text-info fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Bracelets Photos & Videos</h6>
                    <p class="small text-muted mb-0">View all Bracelets, upload new Bracelet MP4 videos or photos, edit, or delete.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.showcase.index', ['tab' => 'discover']) }}" class="ad-section-tile ad-tile-coral">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-warning-subtle text-warning-emphasis">Discover Special</span>
                        <i class="fa-solid fa-table-cells-large text-warning fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Discover Special Cards</h6>
                    <p class="small text-muted mb-0">Upload or replace images and links for the 4 Discover Special Bento tiles.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.products.index', ['section' => 'our_products']) }}" class="ad-section-tile ad-tile-purple">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary">Our Products</span>
                        <i class="fa-solid fa-gem text-primary fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Our Products (Photo / Video / Both)</h6>
                    <p class="small text-muted mb-0">Add products with photo, MP4 video, or both, plus custom specification labels.</p>
                </a>
            </div>

            <div class="col-md-12">
                <a href="{{ route('admin.showcase.index', ['tab' => 'collections']) }}" class="ad-section-tile ad-tile-amber flex-row align-items-center justify-content-between">
                    <div>
                        <span class="badge bg-warning-subtle text-warning-emphasis mb-1">Explore Collections</span>
                        <h6 class="fw-bold mb-0">Explore Collections (2×2 Wide Collection Banners)</h6>
                        <small class="text-muted">Upload & update Vienna, Esme, Mangalyam, and Nura collection banners</small>
                    </div>
                    <span class="btn ad-btn-gold btn-sm">Open Collections</span>
                </a>
            </div>
        </div>
    </div>
@endsection
