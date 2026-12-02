@extends('admin.layout')
@section('title','Applications')
@section('heading','Rental Applications')
@section('content')
<div class="card"><form method="GET" action="{{ route('admin.applications') }}" class="grid">
<div class="field"><label>Status</label><select name="status"><option value="">All statuses</option>@foreach(['pending','approved','rejected','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
<div><button class="btn primary">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.applications') }}">Reset</a></div>
</form></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Property</th><th>Tenant</th><th>Status</th><th>Applied</th><th>Reviewed</th><th>Action</th></tr></thead>
<tbody>
@forelse($applications as $application)
<tr><td>{{ $application->id }}</td><td>{{ optional($application->property)->title }}</td><td>{{ optional($application->tenant)->name }}</td><td><span class="badge {{ $application->status==='approved'?'green':($application->status==='rejected'?'red':'yellow') }}">{{ ucfirst($application->status) }}</span></td><td>{{ optional($application->applied_at)->format('Y-m-d H:i') }}</td><td>{{ optional($application->reviewed_at)->format('Y-m-d H:i') }}</td>
<td><a class="btn btn-outline-primary btn-sm" href="{{ route('applications.show', $application) }}">View</a></td></tr>
@empty<tr><td colspan="7">No applications found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($applications,'links'))<div class="pagination">{{ $applications->withQueryString()->links() }}</div>@endif
</div>
@endsection
