@extends('layouts.admin')

@section('title', 'Services')

@section('content')

<div class="container-fluid">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Services</h2>
            <p class="text-muted mb-0">Manage your salon services.</p>
        </div>

        <a href="{{ route('admin.services.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add Service
        </a>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search and filters --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.services.index') }}">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Search Service</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Enter service name"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string) request('category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i> Search
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Services table --}}
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($services as $service)

                            <tr>
                                <td>
                                    @if($service->image_url)
                                        <img class="admin-thumb"
                                             src="{{ $service->image_url }}"
                                             alt="{{ $service->name }}">
                                    @else
                                        <span class="text-muted small">No image</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $service->name }}</strong>
                                    <div class="small text-muted">
                                        {{ $service->slug }}
                                    </div>
                                </td>

                                <td>{{ $service->category?->name ?? '—' }}</td>

                                <td>NZ${{ number_format((float) $service->price, 2) }}</td>

                                <td>{{ $service->formatted_duration }}</td>

                                <td>
                                    @if($service->is_featured)
                                        <span class="badge bg-warning text-dark">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>

                                <td>
                                    @if($service->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.services.edit', $service) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.services.destroy', $service) }}"
                                              method="POST"
                                              data-confirm="Are you sure you want to delete this service?">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No services found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $services->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
