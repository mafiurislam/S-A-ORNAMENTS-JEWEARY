@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Showroom Overview')
@section('page_subtitle', 'Real-time summary of your S A ORNAMENTS digital catalogue')

@section('content')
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
                <div class="small mt-3 opacity-75">Complete jewellery inventory</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Active Products</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['active_products'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Visible on showroom display</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-ruby">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">New Arrivals</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['new_arrivals'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-star"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Featured new launches</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl">
            <div class="ad-stat-card ad-stat-sapphire">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Total Categories</div>
                        <div class="display-6 fw-bold mt-1">{{ $stats['total_categories'] }}</div>
                    </div>
                    <div class="ad-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                </div>
                <div class="small mt-3 opacity-75">Jewellery collections</div>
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
                <div class="small mt-3 opacity-75">{{ $stats['total_banners'] }} / 18 total slots used</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Products -->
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
                                <th>Category</th>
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
                                                @if($item->is_new_arrival)
                                                    <span class="badge bg-danger-subtle text-danger rounded-pill">New Arrival</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->product_code }}</span></td>
                                    <td class="small">{{ $item->category?->name }}</td>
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
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-dark btn-sm">
                            <i class="fa-solid fa-folder-plus me-1 text-warning"></i> Add Jewellery Category
                        </a>
                        <a href="{{ route('admin.settings.company') }}" class="btn btn-outline-dark btn-sm">
                            <i class="fa-solid fa-building me-1 text-warning"></i> Update Logo & Showroom Info
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
