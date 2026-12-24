<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S A ORNAMENTS — Database Setup</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="max-width: 680px;">
        <h2 class="fw-bold mb-2" style="color: #221361;">S A ORNAMENTS — Almost Ready</h2>
        <p class="text-muted mb-4">Your Laravel files are deployed successfully. Complete one of the two database steps below to launch the showroom website:</p>

        <div class="p-3 rounded-3 bg-light border mb-3">
            <h6 class="fw-bold mb-2">Option A: Without SSH (Hostinger phpMyAdmin)</h6>
            <ol class="small mb-0">
                <li>Ensure <code>.env</code> has your Hostinger MySQL database name, username, password, and <code>APP_KEY</code>.</li>
                <li>Open <strong>Hostinger hPanel → Databases → phpMyAdmin</strong>.</li>
                <li>Click <strong>Import</strong> and upload <code>database/sa_ornaments_hostinger.sql</code>.</li>
                <li>Refresh this page.</li>
            </ol>
        </div>

        <div class="p-3 rounded-3 bg-light border">
            <h6 class="fw-bold mb-2">Option B: With SSH</h6>
            <code class="d-block small">php artisan key:generate --force && php artisan migrate --seed --force</code>
        </div>
    </div>
</body>
</html>
