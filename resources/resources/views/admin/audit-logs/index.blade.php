@extends('admin.layout')
@section('title','Audit Logs')
@section('heading','Audit Logs')
@section('content')
<div class="card"><form method="GET" action="{{ route('admin.audit-logs') }}" class="grid">
<div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Action, module, description"></div>
<div class="field"><label>Module</label><input name="module" value="{{ request('module') }}" placeholder="users, payments..."></div>
<div><button class="btn primary">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.audit-logs') }}">Reset</a></div>
</form></div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Date</th><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>IP</th></tr></thead>
<tbody>
@forelse($auditLogs as $log)
<tr><td>{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td><td>{{ optional($log->user)->email ?? 'System' }}</td><td>{{ $log->action }}</td><td>{{ $log->module }}</td><td>{{ $log->description }}</td><td>{{ $log->ip_address }}</td></tr>
@empty<tr><td colspan="6">No audit logs found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($auditLogs,'links'))<div class="pagination">{{ $auditLogs->withQueryString()->links() }}</div>@endif
</div>
@endsection
