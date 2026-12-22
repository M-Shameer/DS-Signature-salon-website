@extends('layouts.admin')

@section('title', 'Add Service')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Add Service</h2>
            <p class="text-muted">Create a salon service.</p>
        </div>

        <a href="{{ route('admin.services.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.services.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                

                <div class="row g-3">

                    <!-- Service Name -->
                    <div class="col-md-6">
                        <label class="form-label">Service Name *</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', ($service->name ?? null)) }}"
                               required>

                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-6">
                        <label class="form-label">Category *</label>

                        <select name="category_id"
                                class="form-select"
                                required>

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', ($service->category_id ?? null)) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label class="form-label">Price (NZD) *</label>

                        <input type="number"
                               name="price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="{{ old('price', ($service->price ?? null)) }}"
                               required>

                        @error('price')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <div class="form-check mt-2">
                            <input type="hidden" name="price_is_from" value="0">
                            <input type="checkbox" name="price_is_from" value="1" class="form-check-input" id="price_is_from"
                                   @checked(old('price_is_from', ($service->price_is_from ?? false)))>
                            <label class="form-check-label" for="price_is_from">Price starts from</label>
                        </div>
                    </div>

                    <!-- Duration -->
                    <div class="col-md-6">
                        <label class="form-label">Duration (Minutes) *</label>

                        <input type="number"
                               name="duration_minutes"
                               class="form-control"
                               min="1"
                               max="1440"
                               value="{{ old('duration_minutes', ($service->duration_minutes ?? null)) }}"
                               required>

                        @error('duration_minutes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Short summary for website cards -->
                    <div class="col-12">
                        <label class="form-label" for="summary">Short summary (website cards, max 160 characters)</label>
                        <input type="text" id="summary" name="summary" maxlength="160" class="form-control"
                               value="{{ old('summary', ($service->summary ?? null)) }}">
                        @error('summary')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4">{{ old('description', ($service->description ?? null)) }}</textarea>

                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Existing Image -->
                    <div class="col-md-6">

                        <label class="form-label">Current Service Image</label>

                        @if(($service->image ?? null))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . ($service->image ?? null)) }}"
                                     alt="{{ ($service->name ?? null) }}"
                                     class="img-thumbnail admin-thumb">
                            </div>
                        @else
                            <p class="text-muted">No image uploaded.</p>
                        @endif

                        <label class="form-label">Upload New Image</label>

                        <input type="file"
                               name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Leave empty to keep the current image.
                        </small>

                        @error('image')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- Sort Order -->
                    <div class="col-md-6">
                        <label class="form-label">Sort Order</label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               min="0"
                               value="{{ old('sort_order', ($service->sort_order ?? null)) }}">
                    </div>

                    <!-- Featured -->
                    <div class="col-md-6">
                        <div class="form-check">

                            <input type="hidden"
                                   name="is_featured"
                                   value="0">

                            <input type="checkbox"
                                   name="is_featured"
                                   value="1"
                                   class="form-check-input"
                                   id="is_featured"
                                   @checked(old('is_featured', ($service->is_featured ?? null)))>

                            <label class="form-check-label"
                                   for="is_featured">
                                Featured Service
                            </label>

                        </div>
                    </div>

                    <!-- Active -->
                    <div class="col-md-6">
                        <div class="form-check">

                            <input type="hidden"
                                   name="is_active"
                                   value="0">

                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   class="form-check-input"
                                   id="is_active"
                                   @checked(old('is_active', ($service->is_active ?? null)))>

                            <label class="form-check-label"
                                   for="is_active">
                                Active Service
                            </label>

                        </div>
                    </div>

                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Create Service
                </button>

                <a href="{{ route('admin.services.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
