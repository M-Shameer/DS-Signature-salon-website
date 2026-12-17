@extends('layouts.admin')

@section('title', 'Offers')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Offers</h2>
            <p class="text-muted mb-0">Manage salon discounts and promotional offers.</p>
        </div>

        <a href="{{ route('admin.offers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Offer
        </a>
    </div>

    {{-- Search and Filter --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.offers.index') }}">
                <div class="row g-3">

                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by title or code"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">All Offers</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Offers Table --}}
    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Offer</th>
                        <th>Discount</th>
                        <th>Applies To</th>
                        <th>Promo Code</th>
                        <th>Validity</th>
                        <th>Usage</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($offers as $offer)

                        <tr>
                            <td>{{ $offers->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $offer->title }}</strong>
                                <div class="text-muted small">
                                    {{ Str::limit($offer->description, 50) }}
                                </div>
                            </td>

                            <td>
                                @if($offer->discount_type->value === 'percent')
                                    {{ number_format((float) $offer->discount_value, 2) }}%
                                @else
                                    NZD {{ number_format((float) $offer->discount_value, 2) }}
                                @endif
                            </td>

                            <td>{{ ucfirst($offer->applies_to) }}</td>

                            <td>
                                {{ $offer->code ?? 'No code' }}
                            </td>

                            <td>
                                <div>{{ $offer->starts_at->format('d/m/Y H:i') }}</div>
                                <div class="text-muted small">
                                    to {{ $offer->ends_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <td>
                                {{ $offer->used_count }}
                                /
                                {{ $offer->usage_limit ?? 'Unlimited' }}
                            </td>

                            <td>
                                @if(!$offer->is_active)
                                    <span class="badge bg-secondary">Inactive</span>
                                @elseif($offer->starts_at->isFuture())
                                    <span class="badge bg-info">Scheduled</span>
                                @elseif($offer->ends_at->isPast())
                                    <span class="badge bg-danger">Expired</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.offers.edit', $offer) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.offers.destroy', $offer) }}"
                                        method="POST"
                                        data-form-confirm="Are you sure you want to delete this offer?"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No offers found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $offers->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>

@endsection
