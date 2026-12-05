<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    use DummyData;

    // Show all services, grouped by category.
    public function index(): View
    {
        $services = collect($this->services());
        $categories = $this->categories();

        foreach ($categories as $category) {
            $category->services = $services->where('category_slug', $category->slug)->values();
        }

        return view('pages.services', ['categories' => $categories]);
    }

    // Show one service with its stylists; 404 if the slug does not exist.
    public function show(string $slug): View
    {
        $services = collect($this->services());
        $service = $services->firstWhere('slug', $slug);

        abort_if($service === null, 404);

        return view('pages.service-show', [
            'service' => $service,
            'category' => collect($this->categories())->firstWhere('slug', $service->category_slug),
            'stylists' => collect($this->staff())->whereIn('slug', $service->staff_slugs)->values(),
            'related' => $services->where('category_slug', $service->category_slug)
                ->where('slug', '!=', $service->slug)
                ->take(3)
                ->values(),
        ]);
    }
}
