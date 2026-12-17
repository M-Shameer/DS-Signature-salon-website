@extends('layouts.admin')

@section('title', 'Edit Offer')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Edit Offer</h2>
        <p class="text-muted">Update the promotional offer details.</p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.offers.update', $offer) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Offer Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $offer->title) }}" required>
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Promo Code</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code', $offer->code) }}">
                        @error('code') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $offer->description) }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Banner Image</label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*">
                        @if($offer->banner_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $offer->banner_image) }}"
                                     alt="Offer banner" width="150">
                            </div>
                        @endif
                        @error('banner_image') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Discount Type *</label>
                        <select name="discount_type" class="form-select" required>
                            <option value="percent" {{ old('discount_type', $offer->discount_type->value) === 'percent' ? 'selected' : '' }}>
                                Percentage (%)
                            </option>
                            <option value="fixed" {{ old('discount_type', $offer->discount_type->value) === 'fixed' ? 'selected' : '' }}>
                                Fixed Amount (NZD)
                            </option>
                        </select>
                        @error('discount_type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Discount Value *</label>
                        <input type="number" name="discount_value" class="form-control"
                               step="0.01" min="0.01"
                               value="{{ old('discount_value', $offer->discount_value) }}" required>
                        @error('discount_value') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Applies To *</label>
                        <select name="applies_to" class="form-select" required>
                            <option value="all" {{ old('applies_to', $offer->applies_to) === 'all' ? 'selected' : '' }}>
                                All Services and Packages
                            </option>
                            <option value="services" {{ old('applies_to', $offer->applies_to) === 'services' ? 'selected' : '' }}>
                                Selected Services
                            </option>
                            <option value="packages" {{ old('applies_to', $offer->applies_to) === 'packages' ? 'selected' : '' }}>
                                Selected Packages
                            </option>
                        </select>
                        @error('applies_to') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Minimum Booking Amount (NZD)</label>
                        <input type="number" name="min_amount" class="form-control"
                               step="0.01" min="0"
                               value="{{ old('min_amount', $offer->min_amount) }}">
                        @error('min_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Usage Limit</label>
                        <input type="number" name="usage_limit" class="form-control"
                               min="1"
                               value="{{ old('usage_limit', $offer->usage_limit) }}"
                               placeholder="Leave empty for unlimited">
                        @error('usage_limit') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Start Date and Time *</label>
                        <input type="datetime-local" name="starts_at" class="form-control"
                               value="{{ old('starts_at', $offer->starts_at->format('Y-m-d\TH:i')) }}" required>
                        @error('starts_at') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Date and Time *</label>
                        <input type="datetime-local" name="ends_at" class="form-control"
                               value="{{ old('ends_at', $offer->ends_at->format('Y-m-d\TH:i')) }}" required>
                        @error('ends_at') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Select Services</label>
                        <select name="service_ids[]" class="form-select" multiple size="5">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ in_array($service->id, old('service_ids', $offer->services->pluck('id')->all())) ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hold Ctrl to select multiple services.</small>
                        @error('service_ids') <small class="text-danger">{{ $message }}</small> @enderror
                        @error('service_ids.*') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Select Packages</label>
                        <select name="package_ids[]" class="form-select" multiple size="5">
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}"
                                    {{ in_array($package->id, old('package_ids', $offer->packages->pluck('id')->all())) ? 'selected' : '' }}>
                                    {{ $package->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hold Ctrl to select multiple packages.</small>
                        @error('package_ids') <small class="text-danger">{{ $message }}</small> @enderror
                        @error('package_ids.*') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="is_active"
                                   {{ old('is_active', $offer->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Activate this offer
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Offer
                        </button>

                        <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>

@endsection
