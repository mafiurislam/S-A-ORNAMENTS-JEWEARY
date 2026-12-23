<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ $company->company_name }}</title>
    @if($company->favicon_url)
        <link rel="icon" href="{{ $company->favicon_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3"
      style="background: radial-gradient(circle at top, #292218 0%, #171717 65%, #0e0c09 100%); font-family: 'Plus Jakarta Sans', sans-serif;">

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 440px; width: 100%; border: 1px solid rgba(201,162,74,0.4) !important;">
        <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #171717 0%, #2B2317 100%); border-bottom: 2px solid #C9A24A;">
            @if($company->logo_url)
                <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="rounded-3 bg-white p-1 mb-3 shadow-sm" style="height: 68px; width: auto; max-width: 140px; object-fit: contain;">
            @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center border border-warning text-warning font-cinzel fw-bold" style="width: 64px; height: 64px; font-size: 1.35rem;">
                    SA
                </div>
            @endif
            <h1 class="h4 font-cinzel mb-1" style="color: #E8D7AE; letter-spacing: 0.14em;">{{ $company->company_name }}</h1>
            <p class="small mb-0 text-white-50">Showroom Administrator Portal</p>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger small">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="login" class="form-label fw-semibold small text-uppercase text-muted">Admin ID or Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user-shield text-warning"></i></span>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" class="form-control border-start-0 py-2" placeholder="Enter Admin ID or Email" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-uppercase text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-warning"></i></span>
                        <input type="password" id="password" name="password" class="form-control border-start-0 py-2" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                    </div>
                    <a href="{{ route('home') }}" class="small text-decoration-none fw-semibold" style="color: #9E7A2B;">
                        <i class="fa-solid fa-arrow-left me-1"></i>Back to Showroom
                    </a>
                </div>

                <button type="submit" class="btn ad-btn-gold w-100 py-2 fs-6">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>
</body>
</html>
