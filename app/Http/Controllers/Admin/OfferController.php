<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\OfferService;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OfferController extends Controller
{
    protected OfferService $offerService;

    // Inject the offer business logic service.
    public function __construct(OfferService $offerService)
    {
        $this->offerService = $offerService;
    }

    // Display all offers with search and filters.
    public function index(Request $request)
    {
        $offers = $this->offerService->getAllOffers(
            $request->only(['search', 'status'])
        );

        return view('admin.offers.index', compact('offers'));
    }

    // Show the form to create an offer.
    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $packages = Package::where('is_active', true)->orderBy('name')->get();

        return view('admin.offers.create', compact('services', 'packages'));
    }

    // Validate and save a new offer.
    public function store(Request $request)
    {
        // Promo codes are saved in CAPITALS, so customers can type them in any case.
        $request->merge(['code' => $request->filled('code') ? strtoupper(trim($request->input('code'))) : null]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:offers,title'],
            'description' => ['nullable', 'string', 'max:5000'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'applies_to' => ['required', Rule::in(['all', 'services', 'packages'])],
            'code' => ['nullable', 'string', 'max:30', 'regex:/^[A-Z0-9]+$/', 'unique:offers,code'],
            'min_amount' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'distinct', Rule::exists('services', 'id')->whereNull('deleted_at')->where('is_active', true)],
            'package_ids' => ['nullable', 'array'],
            'package_ids.*' => ['integer', 'distinct', Rule::exists('packages', 'id')->whereNull('deleted_at')->where('is_active', true)],
        ]);

        if (
            $validated['discount_type'] === 'percent'
            && $validated['discount_value'] > 100
        ) {
            return back()->withErrors([
                'discount_value' => 'Percentage discount cannot exceed 100.',
            ])->withInput();
        }

        if (
            $validated['applies_to'] === 'services'
            && empty($validated['service_ids'])
        ) {
            return back()->withErrors([
                'service_ids' => 'Select at least one service.',
            ])->withInput();
        }

        if (
            $validated['applies_to'] === 'packages'
            && empty($validated['package_ids'])
        ) {
            return back()->withErrors([
                'package_ids' => 'Select at least one package.',
            ])->withInput();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['used_count'] = 0;

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = app(ImageOptimizer::class)->store($request->file('banner_image'), 'offers');
        }

        if ($validated['applies_to'] !== 'services') {
            $validated['service_ids'] = [];
        }
        if ($validated['applies_to'] !== 'packages') {
            $validated['package_ids'] = [];
        }
        $offer = $this->offerService->createOffer($validated);
        app(ActivityLogger::class)->log('offer_create', $offer);

        return redirect()
            ->route('admin.offers.index')
            ->with('success', 'Offer created successfully.');
    }

    // Show the edit form for an offer.
    public function edit(Offer $offer)
    {
        $services = Service::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        $offer->load(['services', 'packages']);

        return view('admin.offers.edit', compact(
            'offer',
            'services',
            'packages'
        ));
    }

    // Validate and update an existing offer.
    public function update(Request $request, Offer $offer)
    {
        // Promo codes are saved in CAPITALS, so customers can type them in any case.
        $request->merge(['code' => $request->filled('code') ? strtoupper(trim($request->input('code'))) : null]);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('offers', 'title')->ignore($offer->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'applies_to' => ['required', Rule::in(['all', 'services', 'packages'])],
            'code' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Z0-9]+$/',
                Rule::unique('offers', 'code')->ignore($offer->id),
            ],
            'min_amount' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'distinct', Rule::exists('services', 'id')->whereNull('deleted_at')->where('is_active', true)],
            'package_ids' => ['nullable', 'array'],
            'package_ids.*' => ['integer', 'distinct', Rule::exists('packages', 'id')->whereNull('deleted_at')->where('is_active', true)],
        ]);

        if (
            $validated['discount_type'] === 'percent'
            && $validated['discount_value'] > 100
        ) {
            return back()->withErrors([
                'discount_value' => 'Percentage discount cannot exceed 100.',
            ])->withInput();
        }

        if (
            $validated['applies_to'] === 'services'
            && empty($validated['service_ids'])
        ) {
            return back()->withErrors([
                'service_ids' => 'Select at least one service.',
            ])->withInput();
        }

        if (
            $validated['applies_to'] === 'packages'
            && empty($validated['package_ids'])
        ) {
            return back()->withErrors([
                'package_ids' => 'Select at least one package.',
            ])->withInput();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $oldImage = $offer->banner_image;

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = app(ImageOptimizer::class)->store($request->file('banner_image'), 'offers');
        }

        if ($validated['applies_to'] !== 'services') {
            $validated['service_ids'] = [];
        }
        if ($validated['applies_to'] !== 'packages') {
            $validated['package_ids'] = [];
        }
        $this->offerService->updateOffer($offer, $validated);
        app(ActivityLogger::class)->log('offer_update', $offer);

        if (isset($validated['banner_image']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.offers.index')
            ->with('success', 'Offer updated successfully.');
    }

    // Delete an offer.
    public function destroy(Offer $offer)
    {
        $oldImage = $offer->banner_image;
        // Keep offers referenced by booking history; deactivate them instead.
        if (Booking::withTrashed()->where('offer_id', $offer->id)->exists()) {
            $offer->update(['is_active' => false]);
            app(ActivityLogger::class)->log('offer_deactivated', $offer);

            return back()->with('success', 'Offer deactivated to preserve booking history.');
        }
        $this->offerService->deleteOffer($offer);
        app(ActivityLogger::class)->log('offer_delete', $offer);
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.offers.index')
            ->with('success', 'Offer deleted successfully.');
    }
}
