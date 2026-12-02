@extends('admin.layout')
@section('title','Users')
@section('heading','Users Management')
@section('content')
<div class="card">
    <h2>Create User</h2>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="grid">
            <div class="field"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
            <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label>Password</label><input type="password" name="password" required></div>
            <div class="field"><label>Confirm Password</label><input type="password" name="password_confirmation" required></div>
            <div class="field"><label>Role</label><select name="role" required><option value="">Select role</option>@foreach($roles as $role)<option value="{{ $role->name }}">{{ ucfirst(str_replace('_',' ',$role->name)) }}</option>@endforeach</select></div>
        </div>
        <button class="btn primary" type="submit">Create User</button>
    </form>
</div>
<div class="card">
    <h2>Users ({{ method_exists($users,'total') ? $users->total() : $users->count() }})</h2>
    <form method="GET" action="{{ route('admin.users') }}" class="grid">
        <div class="field"><label>Search</label><input name="search" value="{{ request('search') }}" placeholder="Name or email"></div>
        <div class="field"><label>Role</label><select name="role"><option value="">All roles</option>@foreach($roles as $role)<option value="{{ $role->name }}" @selected(request('role')===$role->name)>{{ ucfirst(str_replace('_',' ',$role->name)) }}</option>@endforeach</select></div>
        <div><button class="btn primary" type="submit">Filter</button> <a class="btn" style="background:#e5e7eb;color:#111" href="{{ route('admin.users') }}">Reset</a></div>
    </form>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@forelse($users as $user)
<tr>
<td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td>
<td>@forelse($user->roles as $role)<span class="badge blue">{{ ucfirst(str_replace('_',' ',$role->name)) }}</span>@empty No role @endforelse</td>
<td><span class="badge {{ $user->is_active ? 'green':'red' }}">{{ $user->is_active ? 'Active':'Inactive' }}</span></td>
<td>
@if(auth()->id() !== $user->id)
<div class="actions">
<form method="POST" action="{{ route('admin.users.role',$user) }}">@csrf @method('PUT')<select name="role" onchange="this.form.submit()">@foreach($roles as $role)<option value="{{ $role->name }}" @selected($user->roles->contains('name',$role->name))>{{ ucfirst(str_replace('_',' ',$role->name)) }}</option>@endforeach</select></form>
<form method="POST" action="{{ route('admin.users.toggle',$user) }}">@csrf @method('PUT')<button class="btn warning" type="submit">{{ $user->is_active ? 'Deactivate':'Activate' }}</button></form>
<form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Delete</button></form>
</div>
@else<span class="muted">Current Admin</span>@endif
</td></tr>
@empty<tr><td colspan="6">No users found.</td></tr>@endforelse
</tbody></table></div>
@if(method_exists($users,'links'))<div class="pagination">{{ $users->withQueryString()->links() }}</div>@endif
</div>
@endsection
