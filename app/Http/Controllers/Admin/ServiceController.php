<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\ServiceService;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService
    ) {}

    // Display services with search and filters.
    public function index(Request $request)
    {
        $services = $this->serviceService->getAllServices(
            $request->only(['search', 'category_id', 'status'])
        );

        $categories = Category::orderBy('name')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    // Show the form for creating a service.
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.create', compact('categories'));
    }

    // Store a new service.
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'summary' => ['nullable', 'string', 'max:160'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'price_is_from' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'services');
        }

        $data['price_is_from'] = $request->boolean('price_is_from');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $service = $this->serviceService->createService($data);
        app(ActivityLogger::class)->log('service_create', $service);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    // Show the form for editing a service.
    public function edit(Service $service)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    // Update an existing service.
    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'summary' => ['nullable', 'string', 'max:160'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'price_is_from' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'services');

        }

        $data['price_is_from'] = $request->boolean('price_is_from');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $oldImage = $service->image;
        $this->serviceService->updateService($service, $data);
        app(ActivityLogger::class)->log('service_update', $service);
        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    // Soft-delete a service.
    public function destroy(Service $service)
    {
        $this->serviceService->deleteService($service);
        app(ActivityLogger::class)->log('service_delete', $service);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
