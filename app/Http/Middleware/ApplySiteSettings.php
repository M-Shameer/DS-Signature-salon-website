<?php

namespace App\Http\Middleware;

use App\Services\SiteConfigService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Before a customer page is built, copy the admin settings into config('salon.*').
class ApplySiteSettings
{
    public function __construct(private SiteConfigService $siteConfig) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('admin', 'admin/*')) {
            $this->siteConfig->apply();
        }

        return $next($request);
    }
}
