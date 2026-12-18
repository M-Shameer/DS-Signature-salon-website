<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    // Show all active services, grouped by active category (one query for categories, one for services).
    public function index(): View
    {
        $categories = Category::active()
            ->with(['services' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('pages.services', ['categories' => $categories]);
    }

    // Show one active service with its active stylists; 404 if the slug is unknown or switched off.
    public function show(string $slug): View
    {
        $service = Service::active()
            ->with(['category', 'staff' => fn ($query) => $query->active()->orderBy('sort_order')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.service-show', [
            'service' => $service,
            'category' => $service->category,
            'stylists' => $service->staff,
            'related' => Service::active()
                ->where('category_id', $service->category_id)
                ->whereKeyNot($service->id)
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
        ]);
    }
}
