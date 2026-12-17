@extends('layouts.admin')

@section('title', 'Add Service')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Add Service</h2>
            <p class="text-muted">Create a new salon service.</p>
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

                    <div class="col-md-6">
                        <label class="form-label">Service Name *</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Price (NZD) *</label>
                        <input type="number" name="price"
                               class="form-control"
                               step="0.01" min="0"
                               value="{{ old('price') }}" required>
                        @error('price')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Duration (Minutes) *</label>
                        <input type="number" name="duration_minutes"
                               class="form-control"
                               min="1" max="1440"
                               value="{{ old('duration_minutes') }}" required>
                        @error('duration_minutes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Service Image</label>
                        <input type="file" name="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">
                        @error('image')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order"
                               class="form-control"
                               min="0" value="{{ old('sort_order', 0) }}">
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="hidden" name="is_featured" value="0">
                            <input type="checkbox" name="is_featured"
                                   value="1" class="form-check-input"
                                   id="is_featured"
                                   @checked(old('is_featured'))>
                            <label class="form-check-label" for="is_featured">
                                Featured Service
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active"
                                   value="1" class="form-check-input"
                                   id="is_active"
                                   @checked(old('is_active', true))>
                            <label class="form-check-label" for="is_active">
                                Active Service
                            </label>
                        </div>
                    </div>

                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Save Service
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
