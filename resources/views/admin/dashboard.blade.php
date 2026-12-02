@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('heading', 'Admin Dashboard')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">System overview</p>
        <h2>Karibu, {{ auth()->user()->name }}</h2>
        <p class="muted">Muhtasari wa shughuli za PangaNyumba na hali ya mfumo.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('public.properties') }}" target="_blank">View Public Site</a>
</div>

<div class="stat-grid">
    @foreach([
        ['Users', $users, 'neutral'],
        ['Active Users', $activeUsers, 'success'],
        ['Properties', $properties, 'neutral'],
        ['Available', $availableProperties, 'success'],
        ['Rented', $rentedProperties, 'warning'],
        ['Applications', $applications, 'neutral'],
        ['Pending Applications', $pendingApplications, 'warning'],
        ['Leases', $leases, 'neutral'],
        ['Active Leases', $activeLeases, 'success'],
        ['Payments', $payments, 'neutral'],
    ] as [$label, $value, $tone])
        <div class="stat-card">
            <span class="stat-label">{{ $label }}</span>
            <strong class="stat-value {{ $tone }}">{{ $value }}</strong>
        </div>
    @endforeach
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-title-row">
            <div>
                <h3>Payment Summary</h3>
                <p class="muted">Kiasi kilicholipwa na kinachosubiri approval.</p>
            </div>
            <a href="{{ route('admin.payments') }}" class="btn btn-secondary btn-sm">View</a>
        </div>
        <div class="money-grid">
            <div class="metric-box">
                <span class="muted">Paid</span>
                <strong>TZS {{ number_format((float) $paidAmount, 2) }}</strong>
            </div>
            <div class="metric-box">
                <span class="muted">Pending</span>
                <strong>TZS {{ number_format((float) $pendingPayments, 2) }}</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title-row">
            <div>
                <h3>Quick Actions</h3>
                <p class="muted">Sehemu muhimu za usimamizi.</p>
            </div>
        </div>
        <div class="quick-actions">
            <a href="{{ route('admin.users') }}" class="quick-action">Manage Users</a>
            <a href="{{ route('admin.properties') }}" class="quick-action">Manage Properties</a>
            <a href="{{ route('admin.applications') }}" class="quick-action">Applications</a>
            <a href="{{ route('admin.leases') }}" class="quick-action">Leases</a>
            <a href="{{ route('admin.payments') }}" class="quick-action">Payments</a>
            <a href="{{ route('reports.index') }}" class="quick-action">Reports</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title-row">
        <div>
            <h3>Recent Users</h3>
            <p class="muted">Watumiaji wa mwisho walioingia kwenye mfumo.</p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">All Users</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
            @forelse($recentUsers as $recentUser)
                <tr>
                    <td><strong>{{ $recentUser->name }}</strong></td>
                    <td>{{ $recentUser->email }}</td>
                    <td>{{ $recentUser->roles->pluck('name')->map(fn($r) => ucfirst(str_replace('_',' ',$r)))->implode(', ') ?: '—' }}</td>
                    <td><span class="badge {{ $recentUser->is_active ? 'green' : 'red' }}">{{ $recentUser->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>{{ $recentUser->created_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-title-row">
        <div>
            <h3>Recent Audit Activity</h3>
            <p class="muted">Historia ya vitendo muhimu vya mfumo.</p>
        </div>
        <a href="{{ route('admin.audit-logs') }}" class="btn btn-secondary btn-sm">Audit Logs</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>User</th><th>Module</th><th>Action</th><th>Description</th></tr></thead>
            <tbody>
            @forelse($recentAuditLogs as $log)
                <tr>
                    <td>{{ $log->created_at?->format('d M Y H:i') }}</td>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td>{{ $log->module ?: '—' }}</td>
                    <td><span class="badge blue">{{ $log->action }}</span></td>
                    <td>{{ $log->description ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Hakuna audit activity bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
