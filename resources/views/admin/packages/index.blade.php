@extends('layouts.admin')

@section('title', 'Packages')

@section('content')

<div class="container-fluid">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Packages</h2>
            <p class="text-muted mb-0">Manage your salon packages.</p>
        </div>

        <a href="{{ route('admin.packages.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add Package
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
            <form method="GET" action="{{ route('admin.packages.index') }}">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Search Package</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Enter package name"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Packages</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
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

    {{-- Packages table --}}
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Package</th>
                            <th>Included Services</th>
                            <th>Price</th>
                            <th>Validity</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($packages as $package)

                            <tr>
                                <td>{{ $packages->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $package->name }}</strong>
                                    <div class="small text-muted">
                                        {{ $package->slug }}
                                    </div>
                                </td>

                                <td>
                                    @foreach($package->services as $service)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $service->name }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    NZD ${{ number_format((float) $package->price, 2) }}
                                </td>

                                <td>
                                    {{ $package->valid_from?->format('d/m/Y') ?? 'No start date' }}
                                    <br>
                                    <span class="text-muted small">
                                        to
                                        {{ $package->valid_until?->format('d/m/Y') ?? 'No end date' }}
                                    </span>
                                </td>

                                <td>
                                    @if($package->is_featured)
                                        <span class="badge bg-warning text-dark">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>

                                <td>
                                    @if($package->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.packages.edit', $package) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.packages.destroy', $package) }}"
                                              method="POST"
                                              data-confirm="Are you sure you want to delete this package?">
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
                                    No packages found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $packages->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
