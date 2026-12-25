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
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <style>
        .login-clean-input[readonly] {
            background-color: #ffffff !important;
            cursor: text;
        }
        /* Hide browser autofill yellow/blue background if ever triggered */
        .login-clean-input:-webkit-autofill,
        .login-clean-input:-webkit-autofill:hover,
        .login-clean-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            box-shadow: 0 0 0 1000px #ffffff inset !important;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3"
      style="background: radial-gradient(circle at top left, #471A6B 0%, #7B1E58 45%, #1D1B4B 100%); font-family: 'Outfit', sans-serif;">

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 440px; width: 100%; border: 1px solid rgba(255,215,130,0.45) !important;">
        <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #471A6B 0%, #7B1E58 60%, #2B2A7B 100%); border-bottom: 2px solid #F6C453;">
            @if($company->logo_url)
                <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="rounded-3 bg-white p-1 mb-3 shadow-sm" style="height: 68px; width: auto; max-width: 140px; object-fit: contain;">
            @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center border border-warning text-warning fw-bold" style="width: 64px; height: 64px; font-size: 1.35rem; font-family: 'Playfair Display', serif;">
                    SA
                </div>
            @endif
            <h1 class="h4 mb-1" style="color: #FFE49E; letter-spacing: 0.12em; font-family: 'Playfair Display', serif;">{{ $company->company_name }}</h1>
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

            <form id="adminLoginForm" method="POST" action="{{ route('admin.login.submit') }}" autocomplete="off">
                @csrf

                <!-- Offscreen decoy inputs so browser password managers do not autofill the visible admin inputs -->
                <div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
                    <input type="text" name="decoy_username" tabindex="-1" autocomplete="username" value="">
                    <input type="password" name="decoy_password" tabindex="-1" autocomplete="current-password" value="">
                </div>

                <div class="mb-3">
                    <label for="login" class="form-label fw-semibold small text-uppercase text-muted">Admin ID or Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user-shield" style="color: #7B1E58;"></i></span>
                        <input type="text"
                               id="login"
                               name="login"
                               value=""
                               class="form-control border-start-0 py-2 login-clean-input"
                               placeholder="Enter Admin ID or Email"
                               autocomplete="off"
                               autocapitalize="none"
                               autocorrect="off"
                               spellcheck="false"
                               readonly
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-uppercase text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock" style="color: #7B1E58;"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               value=""
                               class="form-control border-start-0 border-end-0 py-2 login-clean-input"
                               placeholder="Enter password"
                               autocomplete="new-password"
                               readonly
                               required>
                        <button type="button" id="togglePassword" class="btn bg-light border border-start-0 text-muted" aria-label="Show or hide password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-end align-items-center mb-4">
                    <a href="{{ route('home') }}" class="small text-decoration-none fw-semibold" style="color: #7B1E58;">
                        <i class="fa-solid fa-arrow-left me-1"></i>Back to Showroom
                    </a>
                </div>

                <button type="submit" class="btn ad-btn-gold w-100 py-2 fs-6">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const loginInput = document.getElementById('login');
            const passInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            let allowFocusUnlock = false;

            function clearIfUntouched(el) {
                if (el && el.dataset.userTyped !== '1') {
                    el.value = '';
                }
            }

            function unlockInput(el) {
                if (!el) return;
                if (el.hasAttribute('readonly')) {
                    el.removeAttribute('readonly');
                }
            }

            [loginInput, passInput].forEach(function (el) {
                if (!el) return;
                el.addEventListener('input', function () {
                    el.dataset.userTyped = '1';
                });
                ['pointerdown', 'mousedown', 'touchstart'].forEach(function (evt) {
                    el.addEventListener(evt, function () {
                        allowFocusUnlock = true;
                        unlockInput(el);
                        clearIfUntouched(el);
                    });
                });
                el.addEventListener('focus', function () {
                    if (allowFocusUnlock) {
                        unlockInput(el);
                        clearIfUntouched(el);
                    }
                });
            });

            document.addEventListener('keydown', function () {
                allowFocusUnlock = true;
                if (document.activeElement === loginInput || document.activeElement === passInput) {
                    unlockInput(document.activeElement);
                }
            });

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passInput.type === 'password';
                    passInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.innerHTML = isHidden
                        ? '<i class="fa-regular fa-eye-slash"></i>'
                        : '<i class="fa-regular fa-eye"></i>';
                });
            }

            function purgeAutofill() {
                clearIfUntouched(loginInput);
                clearIfUntouched(passInput);
            }

            document.addEventListener('DOMContentLoaded', purgeAutofill);
            window.addEventListener('load', purgeAutofill);
            window.addEventListener('pageshow', purgeAutofill);
            setTimeout(purgeAutofill, 80);
            setTimeout(purgeAutofill, 250);
            setTimeout(function () {
                purgeAutofill();
                allowFocusUnlock = true;
            }, 400);
        })();
    </script>
</body>
</html>
