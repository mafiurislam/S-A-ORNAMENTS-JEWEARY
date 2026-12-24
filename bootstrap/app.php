<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Auto-bootstrap .env, APP_KEY, and SQLite database on fresh Hostinger deployments
$rootDir = dirname(__DIR__);
$envFile = $rootDir . '/.env';
$envExample = $rootDir . '/.env.example';

if (!file_exists($envFile) && file_exists($envExample)) {
    @copy($envExample, $envFile);
}

if (file_exists($envFile) && is_writable($envFile)) {
    $envContents = @file_get_contents($envFile);
    if ($envContents !== false && preg_match('/^APP_KEY=[ \t]*$/m', $envContents)) {
        $generatedKey = 'base64:' . base64_encode(random_bytes(32));
        $updatedEnv = preg_replace('/^APP_KEY=[ \t]*$/m', 'APP_KEY=' . $generatedKey, $envContents, 1);
        if ($updatedEnv !== null) {
            @file_put_contents($envFile, $updatedEnv);
        }
    }
}

$sqliteDb = $rootDir . '/database/database.sqlite';
$starterDb = $rootDir . '/database/starter.sqlite';
if (!file_exists($sqliteDb) || filesize($sqliteDb) === 0) {
    if (file_exists($starterDb)) {
        @copy($starterDb, $sqliteDb);
    } elseif (!file_exists($sqliteDb)) {
        @touch($sqliteDb);
    }
}

return Application::configure(basePath: $rootDir)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
        $middleware->redirectGuestsTo('/admin/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
