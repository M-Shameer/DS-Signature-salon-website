
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Categories</h2>
            <p class="text-muted">Manage your salon service categories.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.categories.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search categories..."
                        value="{{ $search ?? '' }}"
                    >
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>

                <div class="col-auto">
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)

                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>

                                <td>{{ $category->slug }}</td>

                                <td>{{ $category->sort_order }}</td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        class="d-inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                data-confirm="Delete this category?">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    No categories found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
