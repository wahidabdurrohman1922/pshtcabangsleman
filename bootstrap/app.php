<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureMaintenanceMode;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Alias middleware khusus SIMASHTER
        $middleware->alias([
            'account.active' => EnsureAccountIsActive::class,
            'role' => EnsureUserHasRole::class,
        ]);

        // Terapkan pemeriksaan maintenance pada seluruh request web.
        // Middleware memiliki pengecualian untuk halaman maintenance dan Admin Cabang.
        $middleware->web(append: [
            EnsureMaintenanceMode::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();