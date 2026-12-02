@extends('admin.layout')
@section('title','Leases')
@section('heading','Lease Management')
@section('content')
<div class="card"><form method="GET" action="{{ route('admin.leases') }}" class="grid">
<div class="field"><label>Status</label><select name="status"><option value="">All statuses</option>@foreach(['active','expired','terminated'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
<div><button class="btn primary">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.leases') }}">Reset</a></div>
</form></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Lease No.</th><th>Property</th><th>Tenant</th><th>Rent</th><th>Start</th><th>End</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
@forelse($leases as $lease)
<tr><td>{{ $lease->id }}</td><td>{{ $lease->lease_number }}</td><td>{{ optional($lease->property)->title }}</td><td>{{ optional($lease->tenant)->name }}</td><td>{{ number_format((float)$lease->monthly_rent,2) }}</td><td>{{ $lease->start_date }}</td><td>{{ $lease->end_date }}</td><td><span class="badge {{ $lease->status==='active'?'green':($lease->status==='terminated'?'red':'yellow') }}">{{ ucfirst($lease->status) }}</span></td>
<td><a class="btn btn-outline-primary btn-sm" href="{{ route('leases.show', $lease) }}">View</a></td></tr>
@empty<tr><td colspan="9">No leases found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($leases,'links'))<div class="pagination">{{ $leases->withQueryString()->links() }}</div>@endif
</div>
@endsection
