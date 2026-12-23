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
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="ad-body">
    <div id="adSidebarBackdrop" class="ad-sidebar-backdrop"></div>

    <div class="ad-wrapper">
        <!-- Dark Luxury Admin Sidebar -->
        <aside id="adSidebar" class="ad-sidebar">
            <div class="ad-sidebar-brand">
                @if($company->logo_url)
                    <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="rounded bg-white p-1" style="height: 42px; width: 42px; object-fit: contain;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center border border-warning text-warning fw-bold font-cinzel" style="width: 42px; height: 42px;">
                        SA
                    </div>
                @endif
                <div class="overflow-hidden">
                    <div class="font-cinzel fw-bold text-truncate" style="color: var(--ad-champagne); font-size: 0.96rem; letter-spacing: 0.08em;">
                        {{ $company->company_name }}
                    </div>
                    <small class="text-secondary d-block" style="font-size: 0.72rem;">Showroom Admin</small>
                </div>
            </div>

            <nav class="ad-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="ad-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>

                <div class="ad-nav-group-label">Product Management</div>
                <a href="{{ route('admin.products.index') }}" class="ad-nav-link {{ request()->routeIs('admin.products.index', 'admin.products.edit') ? 'active' : '' }}">
                    <i class="fa-solid fa-gem"></i>
                    <span>All Products</span>
                </a>
                <a href="{{ route('admin.products.create') }}" class="ad-nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Add New Product</span>
                </a>
                <a href="{{ route('admin.products.new-arrivals') }}" class="ad-nav-link {{ request()->routeIs('admin.products.new-arrivals') ? 'active' : '' }}">
                    <i class="fa-solid fa-star"></i>
                    <span>New Arrivals</span>
                </a>

                <div class="ad-nav-group-label">Category Management</div>
                <a href="{{ route('admin.categories.index') }}" class="ad-nav-link {{ request()->routeIs('admin.categories.index', 'admin.categories.edit') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>All Categories</span>
                </a>
                <a href="{{ route('admin.categories.create') }}" class="ad-nav-link {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Add Category</span>
                </a>

                <div class="ad-nav-group-label">Banner Management</div>
                <a href="{{ route('admin.banners.index') }}" class="ad-nav-link {{ request()->routeIs('admin.banners.index', 'admin.banners.edit') ? 'active' : '' }}">
                    <i class="fa-solid fa-images"></i>
                    <span>All Banners</span>
                </a>
                <a href="{{ route('admin.banners.create') }}" class="ad-nav-link {{ request()->routeIs('admin.banners.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-photo-film"></i>
                    <span>Add Banner</span>
                </a>
                <a href="{{ route('admin.showcase.index') }}" class="ad-nav-link {{ request()->routeIs('admin.showcase.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Discover & Collections</span>
                </a>

                <div class="ad-nav-group-label">Showroom & Account</div>
                <a href="{{ route('admin.settings.company') }}" class="ad-nav-link {{ request()->routeIs('admin.settings.company') ? 'active' : '' }}">
                    <i class="fa-solid fa-palette"></i>
                    <span>Theme & Company Info</span>
                </a>
                <a href="{{ route('admin.profile') }}" class="ad-nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Admin Profile</span>
                </a>

                <form action="{{ route('admin.logout') }}" method="POST" class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                    @csrf
                    <button type="submit" class="ad-nav-link w-100 border-0 bg-transparent text-danger-emphasis">
                        <i class="fa-solid fa-right-from-bracket text-danger"></i>
                        <span class="text-danger">Logout</span>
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
                        <h1 class="h5 mb-0 fw-bold font-cinzel">@yield('page_title', 'Dashboard')</h1>
                        <small class="text-muted">@yield('page_subtitle', 'Manage S A ORNAMENTS digital catalogue')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                        <i class="fa-solid fa-eye me-1 text-warning"></i> View Showroom
                    </a>
                    <div class="d-none d-sm-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill border">
                        <i class="fa-solid fa-circle-user text-warning"></i>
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
