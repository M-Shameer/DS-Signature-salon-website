<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\PackageService;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    protected PackageService $packageService;

    // Inject the package business logic service.
    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    // Display all packages with search and filters.
    public function index(Request $request)
    {
        $packages = $this->packageService->getAllPackages(
            $request->only(['search', 'status'])
        );

        return view('admin.packages.index', compact('packages'));
    }

    // Show the form to create a package.
    public function create()
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.packages.create', compact('services'));
    }

    // Validate and save a new package.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:packages,name'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', Rule::exists('services', 'id')->whereNull('deleted_at')->where('is_active', true)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'packages');
        }

        $package = $this->packageService->createPackage($validated);
        app(ActivityLogger::class)->log('package_create', $package);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    // Show the edit form for a package.
    public function edit(Package $package)
    {
        $services = Service::orderBy('name')->get();

        $package->load('services');

        return view('admin.packages.edit', compact('package', 'services'));
    }

    // Validate and update an existing package.
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('packages', 'name')->ignore($package->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['required', 'integer', 'distinct', Rule::exists('services', 'id')->whereNull('deleted_at')->where('is_active', true)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $oldImage = $package->image;

        if ($request->hasFile('image')) {
            $validated['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'packages');
        }

        $this->packageService->updatePackage($package, $validated);
        app(ActivityLogger::class)->log('package_update', $package);

        if (isset($validated['image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    // Soft-delete a package.
    public function destroy(Package $package)
    {
        $this->packageService->deletePackage($package);
        app(ActivityLogger::class)->log('package_delete', $package);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}
