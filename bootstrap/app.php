<?php

use App\Http\Middleware\AdminSecurityHeaders;
use App\Http\Middleware\ApplySiteSettings;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SiteSecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',      // customer website routes
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Admin routes live in their own file but use the same "web" middleware (sessions, CSRF).
        then: function () {
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureAdmin::class,
        ]);

        // Not logged in on an admin page → admin login. (The customer site has no login.)
        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');

        // Website pages read the admin settings; then security headers
        // (strict set on /admin, website set everywhere else).
        $middleware->appendToGroup('web', [
            ApplySiteSettings::class,
            AdminSecurityHeaders::class,
            SiteSecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
