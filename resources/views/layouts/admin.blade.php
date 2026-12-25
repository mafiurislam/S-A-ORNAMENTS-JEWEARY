<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — {{ $company->company_name }}</title>

    @if($company->favicon_url)
        <link rel="icon" href="{{ $company->favicon_url }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="ad-body">
    <div id="adSidebarBackdrop" class="ad-sidebar-backdrop"></div>

    <div class="ad-wrapper">
        <!-- Colourful Section-Wise Admin Sidebar -->
        <aside id="adSidebar" class="ad-sidebar">
            <div class="ad-sidebar-brand">
                @if($company->logo_url)
                    <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="rounded bg-white p-1" style="height: 44px; width: 44px; object-fit: contain;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center border border-warning text-warning fw-bold font-cinzel" style="width: 44px; height: 44px;">
                        SA
                    </div>
                @endif
                <div class="overflow-hidden">
                    <div class="font-cinzel fw-bold text-truncate" style="color: #F4C452; font-size: 0.96rem; letter-spacing: 0.06em;">
                        {{ $company->company_name }}
                    </div>
                    <small class="text-white-50 d-block" style="font-size: 0.72rem;">Showroom Admin Studio</small>
                </div>
            </div>

            <nav class="ad-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="ad-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-gold"><i class="fa-solid fa-gauge-high"></i></span>
                    <span>Dashboard Overview</span>
                </a>

                <div class="ad-nav-group-label">Homepage Sections</div>

                <a href="{{ route('admin.settings.company') }}" class="ad-nav-link {{ request()->routeIs('admin.settings.company') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-pink"><i class="fa-solid fa-palette"></i></span>
                    <span>Header, Logo & Theme</span>
                </a>

                <a href="{{ route('admin.banners.index') }}" class="ad-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-blue"><i class="fa-solid fa-images"></i></span>
                    <span>Hero Banner Slider</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="ad-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-emerald"><i class="fa-solid fa-layer-group"></i></span>
                    <span>Categories Section</span>
                </a>

                <a href="{{ route('admin.products.index', ['section' => 'bestsellers']) }}" class="ad-nav-link {{ request()->fullUrlIs('*section=bestsellers*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-purple"><i class="fa-solid fa-fire"></i></span>
                    <span>Bestsellers Section</span>
                </a>

                <a href="{{ route('admin.products.index', ['category_slug' => 'bracelets']) }}" class="ad-nav-link {{ request()->fullUrlIs('*category_slug=bracelets*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-teal"><i class="fa-solid fa-video"></i></span>
                    <span>Bracelets (Photo & Video)</span>
                </a>

                <a href="{{ route('admin.showcase.index') }}#discover-special" class="ad-nav-link {{ request()->routeIs('admin.showcase.*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-coral"><i class="fa-solid fa-table-cells-large"></i></span>
                    <span>Discover Special</span>
                </a>

                <a href="{{ route('admin.products.index', ['section' => 'our_products']) }}" class="ad-nav-link {{ request()->fullUrlIs('*section=our_products*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-gold"><i class="fa-solid fa-gem"></i></span>
                    <span>Our Products Section</span>
                </a>

                <a href="{{ route('admin.showcase.index') }}#explore-collections" class="ad-nav-link">
                    <span class="ad-nav-icon ad-icon-pink"><i class="fa-solid fa-panorama"></i></span>
                    <span>Explore Collections</span>
                </a>

                <div class="ad-nav-group-label">All Products & Media</div>

                <a href="{{ route('admin.products.index') }}" class="ad-nav-link {{ (request()->routeIs('admin.products.index') && !request()->hasAny(['section', 'category_slug'])) || request()->routeIs('admin.products.edit') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-blue"><i class="fa-solid fa-boxes-stacked"></i></span>
                    <span>All Products (CRUD)</span>
                </a>

                <a href="{{ route('admin.products.create') }}" class="ad-nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-emerald"><i class="fa-solid fa-plus"></i></span>
                    <span>Upload Photo / Video</span>
                </a>

                <a href="{{ route('admin.products.index', ['section' => 'video']) }}" class="ad-nav-link {{ request()->fullUrlIs('*section=video*') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-pink"><i class="fa-solid fa-film"></i></span>
                    <span>All Video Products</span>
                </a>

                <a href="{{ route('admin.products.new-arrivals') }}" class="ad-nav-link {{ request()->routeIs('admin.products.new-arrivals') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-coral"><i class="fa-solid fa-star"></i></span>
                    <span>New Arrivals</span>
                </a>

                <div class="ad-nav-group-label">Account</div>

                <a href="{{ route('admin.profile') }}" class="ad-nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <span class="ad-nav-icon ad-icon-purple"><i class="fa-solid fa-user-shield"></i></span>
                    <span>Admin Profile</span>
                </a>

                <form action="{{ route('admin.logout') }}" method="POST" class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                    @csrf
                    <button type="submit" class="ad-nav-link w-100 border-0 bg-transparent text-danger-emphasis">
                        <span class="ad-nav-icon bg-danger"><i class="fa-solid fa-right-from-bracket"></i></span>
                        <span class="text-danger fw-semibold">Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <div class="ad-main">
            <header class="ad-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button id="adSidebarToggle" class="btn btn-outline-dark d-lg-none" type="button" aria-label="Toggle Menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold font-cinzel" style="color: #221361;">@yield('page_title', 'Dashboard')</h1>
                        <small class="text-muted">@yield('page_subtitle', 'Manage S A ORNAMENTS digital catalogue')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm ad-btn-gold rounded-pill px-3">
                        <i class="fa-solid fa-eye me-1"></i> View Live Site
                    </a>
                    <div class="d-none d-sm-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill border">
                        <i class="fa-solid fa-circle-user" style="color: #8B2252;"></i>
                        <span class="small fw-semibold">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            <main class="ad-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Please fix the following errors:</div>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
