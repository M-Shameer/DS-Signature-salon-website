<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Security headers for the public (customer) website. Admin pages get their own, stricter set
// from AdminSecurityHeaders. Answers customer partner-requests #14 and #16.
class SiteSecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('admin', 'admin/*')) {
            return $response;
        }

        // Only our own files may run or style the page; the only frame allowed is the Google Map.
        // Skipped while APP_DEBUG=true, because Laravel's local error page uses inline scripts.
        if (! config('app.debug')) {
            $response->headers->set('Content-Security-Policy', implode('; ', [
                "default-src 'self'",
                "script-src 'self'",
                "style-src 'self'",
                "img-src 'self' data:",
                "font-src 'self'",
                "connect-src 'self'",
                'frame-src https://www.google.com',
                "form-action 'self'",
                "base-uri 'self'",
                "frame-ancestors 'none'",
                "object-src 'none'",
            ]));
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS only over HTTPS on the live server, so local http:// keeps working.
        if (app()->environment('production') && $request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
