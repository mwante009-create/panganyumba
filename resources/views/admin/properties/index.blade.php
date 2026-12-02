@extends('admin.layout')
@section('title','Properties')
@section('heading','Properties Management')
@section('content')
<div class="card">
<form method="GET" action="{{ route('admin.properties') }}" class="grid">
<div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Title, location"></div>
<div class="field"><label>Status</label><select name="status"><option value="">All statuses</option><option value="available" @selected(request('status')==='available')>Available</option><option value="rented" @selected(request('status')==='rented')>Rented</option><option value="sold" @selected(request('status')==='sold')>Sold</option></select></div>
<div><button class="btn primary">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.properties') }}">Reset</a></div>
</form>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Title</th><th>Owner</th><th>Location</th><th>Price</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@forelse($properties as $property)
<tr><td>{{ $property->id }}</td><td>{{ $property->title }}</td><td>{{ optional($property->owner)->name }}</td><td>{{ $property->location }}</td><td>{{ number_format((float)$property->price,2) }}</td><td>{{ $property->property_type }}</td><td><span class="badge {{ $property->status==='available'?'green':($property->status==='sold'?'red':'yellow') }}">{{ ucfirst($property->status) }}</span></td>
<td>
    <div class="actions">
        <a class="btn btn-outline-primary btn-sm" href="{{ route('properties.show', $property) }}">View</a>
        <a class="btn btn-secondary btn-sm" href="{{ route('properties.edit', $property) }}">Edit</a>
    </div>
</td></tr>
@empty<tr><td colspan="8">No properties found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($properties,'links'))<div class="pagination">{{ $properties->withQueryString()->links() }}</div>@endif
</div>
@endsection
