@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'S A ORNAMENTS Control Center')
@section('page_subtitle', 'Manage every section of your digital jewellery showroom from one colourful dashboard')

@section('content')
    @if(!empty($usingFallbackSqlite))
        <div class="alert alert-info border-0 shadow-sm mb-4">
            <i class="fa-solid fa-database me-2"></i>
            <strong>Active Storage Mode:</strong> Running seamlessly on local SQLite database. Update <code>.env</code> with Hostinger MySQL credentials whenever you wish to switch to MySQL.
        </div>
    @endif

    <!-- Colourful Jewel-Toned Statistic Cards -->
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
                <div class="small mt-3 opacity-75">{{ $stats['active_products'] }} active on site</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Video Products</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['video_products'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-film"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Auto-play MP4 cards</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-ruby">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Bestsellers</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['bestseller_products'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-fire"></i></div>
                </div>
                <div class="small mt-3 opacity-75">{{ $stats['new_arrivals'] }} New Arrivals</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-sapphire">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Categories</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['total_categories'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Photo category strip</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-amethyst">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Active Banners</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['active_banners'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-images"></i></div>
                </div>
                <div class="small mt-3 opacity-75">{{ $stats['total_banners'] }} / 18 banner slots</div>
            </div>
        </div>
    </div>

    <!-- Section-Wise Frontend Website Control Center -->
    <div class="ad-card mb-4">
        <div class="ad-card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 font-cinzel fw-bold"><i class="fa-solid fa-wand-magic-sparkles text-warning me-2"></i>Section-Wise Website Control</h5>
                <small class="text-muted">Click any section below to upload photos, MP4 videos, logos, or edit text directly</small>
            </div>
        </div>
        <div class="p-4 row g-3">
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.settings.company') }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary">Section 1 · Header & Theme</span>
                        <i class="fa-solid fa-palette text-warning fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Logo, Phone, WhatsApp & Colour Theme</h6>
                    <p class="small text-muted mb-0">Upload PNG logo, update desktop WhatsApp/Call numbers, address & colours.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.banners.index') }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-info-subtle text-info-emphasis">Section 2 · Hero Slider</span>
                        <i class="fa-solid fa-images text-primary fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Hero Banner Slider ({{ $stats['active_banners'] }} Active)</h6>
                    <p class="small text-muted mb-0">Upload up to 18 wide promotional banner images & manage slide order.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.categories.index') }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-success-subtle text-success">Section 3 · Category Strip</span>
                        <i class="fa-solid fa-layer-group text-success fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Jewellery Categories ({{ $stats['total_categories'] }})</h6>
                    <p class="small text-muted mb-0">Upload square category photos & reorder Rings, Earrings, Bangles, etc.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.products.index', ['section' => 'video']) }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-danger-subtle text-danger">Section 4 · Video Showcase</span>
                        <i class="fa-solid fa-video text-danger fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Video Products ({{ $stats['video_products'] }} Videos)</h6>
                    <p class="small text-muted mb-0">Manage jewellery designs with autoplay MP4 videos in Bestsellers & Grid.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.products.create') }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-warning-subtle text-warning-emphasis">Section 5 · Our Products</span>
                        <i class="fa-solid fa-plus-circle text-warning fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Upload Photo / Video Product</h6>
                    <p class="small text-muted mb-0">Add new jewellery with photo, MP4 video, custom detail labels & section toggles.</p>
                </a>
            </div>

            <div class="col-md-6 col-xl-4">
                <a href="{{ route('admin.showcase.index') }}" class="ad-section-tile">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-secondary-subtle text-dark">Section 6 · Bento & Collections</span>
                        <i class="fa-solid fa-table-cells-large text-dark fs-5"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Discover Special & Explore Collections</h6>
                    <p class="small text-muted mb-0">Replace all 4 Discover Special bento cards & 4 Explore Collection banners.</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Products & Active Banners -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ad-card h-100">
                <div class="ad-card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-cinzel fw-bold">Latest Jewellery Designs</h5>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm ad-btn-gold">
                        <i class="fa-solid fa-plus me-1"></i> Add Product
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Design</th>
                                <th>Code</th>
                                <th>Media / Sections</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item->main_image_url)
                                                <img src="{{ $item->main_image_url }}" alt="{{ $item->name }}" class="ad-thumb">
                                            @else
                                                <div class="ad-thumb d-flex align-items-center justify-content-center"><i class="fa-solid fa-gem text-warning"></i></div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $item->name }}</div>
                                                <small class="text-muted">{{ $item->category?->name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->product_code }}</span></td>
                                    <td>
                                        @if($item->video_url)
                                            <span class="badge bg-danger-subtle text-danger rounded-pill"><i class="fa-solid fa-video me-1"></i>MP4</span>
                                        @endif
                                        @if($item->is_bestseller)
                                            <span class="badge bg-primary-subtle text-primary rounded-pill">Bestseller</span>
                                        @endif
                                        @if($item->is_our_product)
                                            <span class="badge bg-warning-subtle text-dark rounded-pill">Our Products</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success-subtle text-success rounded-pill">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.products.edit', $item) }}" class="btn btn-sm btn-outline-dark">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No products added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ad-card h-100">
                <div class="ad-card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-cinzel fw-bold">Active Hero Banners</h5>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-dark">Manage</a>
                </div>
                <div class="p-3 d-grid gap-3">
                    @forelse($activeBanners as $banner)
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3 border bg-light bg-opacity-50">
                            <img src="{{ $banner->desktop_image_url }}" alt="{{ $banner->banner_name }}" class="rounded" style="width: 78px; height: 48px; object-fit: cover;">
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-truncate">{{ $banner->banner_name }}</div>
                                <div class="text-muted" style="font-size: 0.74rem;">Position #{{ $banner->display_order }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No active banners configured.</p>
                    @endforelse

                    <div class="pt-2 border-top d-grid gap-2">
                        <a href="{{ route('admin.banners.create') }}" class="btn btn-outline-dark btn-sm">
                            <i class="fa-solid fa-plus me-1 text-warning"></i> Upload New Banner
                        </a>
                        <a href="{{ route('admin.profile') }}" class="btn btn-outline-dark btn-sm">
                            <i class="fa-solid fa-user-shield me-1 text-warning"></i> Admin Account & Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
