@extends('layouts.admin')

@section('title', 'Add Package')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Add Package</h2>
        <p class="text-muted">Create a new salon package.</p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.packages.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Package Name *</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Package Price (NZD) *</label>
                        <input type="number" name="price"
                               class="form-control"
                               step="0.01" min="0"
                               value="{{ old('price') }}" required>
                        @error('price')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Package Image</label>
                        <input type="file" name="image"
                               class="form-control"
                               accept="image/*">
                        @error('image')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Valid From</label>
                        <input type="date" name="valid_from"
                               class="form-control"
                               value="{{ old('valid_from') }}">
                        @error('valid_from')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Valid Until</label>
                        <input type="date" name="valid_until"
                               class="form-control"
                               value="{{ old('valid_until') }}">
                        @error('valid_until')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Select Services *</label>

                        <div class="border rounded p-3">
                            <div class="row g-2">

                                @forelse($services as $service)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="service_ids[]"
                                                   value="{{ $service->id }}"
                                                   id="service{{ $service->id }}"
                                                   {{ in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}>

                                            <label class="form-check-label"
                                                   for="service{{ $service->id }}">
                                                {{ $service->name }}
                                                (NZD ${{ number_format((float) $service->price, 2) }})
                                            </label>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">
                                        No active services available.
                                    </p>
                                @endforelse

                            </div>
                        </div>

                        @error('service_ids')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                        @error('service_ids.*')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order"
                               class="form-control"
                               min="0"
                               value="{{ old('sort_order', 0) }}">
                    </div>

                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input type="checkbox"
                                   name="is_featured"
                                   value="1"
                                   class="form-check-input"
                                   id="is_featured"
                                   {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Featured Package
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   id="is_active"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active Package
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Save Package
                        </button>

                        <a href="{{ route('admin.packages.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>

@endsection
