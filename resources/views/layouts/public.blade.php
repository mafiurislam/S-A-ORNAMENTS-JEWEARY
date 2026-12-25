<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $company->company_name . ' — Fine Jewellery Catalogue')</title>
    <meta name="description" content="@yield('meta_description', $company->tagline ?? 'Premium Jewellery Showroom Catalogue — S A ORNAMENTS')">

    @if($company->favicon_url)
        <link rel="icon" href="{{ $company->favicon_url }}">
    @endif

    <!-- Kisna-Inspired Clean Geometric & Editorial Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Prebuilt Bootstrap 5 & Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/storefront.css') }}">

    <!-- Dynamic Showroom Colour Theme -->
    <style>
        :root {
            --sa-primary: {{ $company->primary_color ?: '#221361' }};
            --sa-gold: {{ $company->secondary_color ?: '#E4A92C' }};
            --sa-surface: {{ $company->surface_color ?: '#F3F1FE' }};
            --sa-bg: {{ $company->background_color ?: '#FFFFFF' }};
            --sa-text: {{ $company->dark_text_color ?: '#1E1930' }};
        }
    </style>

    @stack('styles')
</head>
<body class="sa-body d-flex flex-column min-vh-100">

    @php
        $rawPhone = preg_replace('/\D+/', '', (string) ($company->phone ?: '6294369976'));
        $rawWa = preg_replace('/\D+/', '', (string) ($company->whatsapp_number ?: $company->phone ?: '6294369976'));
        $waNumber = strlen($rawWa) === 10 ? '91' . $rawWa : $rawWa;
        $displayPhone = $company->phone ?: '62943 69976';
        $displayWa = $company->whatsapp_number ?: $displayPhone;
    @endphp

    <!-- SMART HEADER: SCROLLS UP WITH BANNER ON SCROLL-DOWN, SMOOTHLY REVEALS ON SCROLL-UP -->
    <header id="saMainNavbar" class="sa-header-logo-only">
        <div class="container-fluid px-3 px-lg-5">
            <div class="sa-header-inner">
                <!-- Left: Larger Transparent PNG Logo -->
                <a class="sa-logo-link" href="{{ route('home') }}" aria-label="{{ $company->company_name }}">
                    @if($company->logo_url)
                        <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="sa-brand-logo-img">
                    @else
                        <span class="sa-brand-monogram">SA</span>
                    @endif
                </a>

                <!-- Right: Desktop Only Borderless WhatsApp & Contact Numbers -->
                <div class="sa-header-contacts d-none d-lg-flex">
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="sa-contact-item is-whatsapp" title="Chat on WhatsApp">
                        <span class="sa-contact-icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </span>
                        <span class="sa-contact-text">
                            <small class="sa-contact-label">WhatsApp</small>
                            <span class="sa-contact-number">{{ $displayWa }}</span>
                        </span>
                    </a>

                    <a href="tel:{{ $rawPhone }}" class="sa-contact-item is-phone" title="Call Showroom">
                        <span class="sa-contact-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </span>
                        <span class="sa-contact-text">
                            <small class="sa-contact-label">Call Showroom</small>
                            <span class="sa-contact-number">{{ $displayPhone }}</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <div id="saHeaderSpacer" style="height: 0px;"></div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- COMPACT SHOWROOM FOOTER -->
    <footer class="sa-footer-compact mt-auto">
        <div class="container">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-md-5 d-flex align-items-center gap-3">
                    @if($company->logo_url)
                        <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="rounded bg-white p-1" style="height: 46px; width: auto; max-width: 130px; object-fit: contain;">
                    @else
                        <span class="sa-brand-monogram">SA</span>
                    @endif
                    <div class="small">
                        <div class="fw-bold text-white">{{ $company->company_name }}</div>
                        @if($company->address)
                            <div class="opacity-75">{{ $company->address }}</div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4 small d-flex flex-wrap gap-3 justify-content-md-center">
                    @if($company->phone)
                        <a href="tel:{{ $rawPhone }}" class="sa-footer-link">
                            <i class="fa-solid fa-phone me-1"></i>{{ $company->phone }}
                        </a>
                    @endif
                    @if($company->email)
                        <a href="mailto:{{ $company->email }}" class="sa-footer-link">
                            <i class="fa-regular fa-envelope me-1"></i>{{ $company->email }}
                        </a>
                    @endif
                </div>

                <div class="col-md-3 small text-md-end opacity-75">
                    {{ $company->copyright_text ?: '© ' . date('Y') . ' ' . $company->company_name }}
                </div>
            </div>

            <div class="text-center small pt-3 mt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.14); opacity: 0.85;">
                Development by <a href="https://webgrid.store" target="_blank" rel="noopener noreferrer" class="sa-footer-link fw-semibold" style="color: var(--sa-gold);">webgrid.store</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/storefront.js') }}"></script>
    @stack('scripts')
</body>
</html>
