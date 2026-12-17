@extends('layouts.admin')
@section('title','Customers')
@section('content')
<h2>Customers</h2><form method="GET" class="d-flex gap-2 mb-3"><input class="form-control" name="search" placeholder="Search name or phone" value="{{ request('search') }}"><button class="btn btn-outline-primary">Search</button></form>
<div class="card card-body table-responsive"><table class="table"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Blocked</th><th></th></tr></thead><tbody>@forelse($customers as $customer)<tr><td>{{ $customer->name }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->email }}</td><td>{{ $customer->is_blocked ? 'Yes':'No' }}</td><td><a href="{{ route('admin.customers.show',$customer) }}">View / edit</a></td></tr>@empty<tr><td colspan="5">No customers.</td></tr>@endforelse</tbody></table>{{ $customers->links() }}</div>
@endsection
