@extends('admin.layout')

@section('title', 'Roles')
@section('heading', 'Roles & Permissions')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Access control</p>
        <h2>Roles</h2>
        <p class="muted">Dhibiti roles za mfumo na permissions wanazopata.</p>
    </div>
    <a class="btn primary" href="{{ route('roles.create') }}">+ Create Role</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Description</th>
                    <th>Users</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td><strong>{{ ucfirst(str_replace('_', ' ', $role->name)) }}</strong></td>
                        <td>{{ $role->description ?: '—' }}</td>
                        <td>{{ $role->users_count }}</td>
                        <td>{{ $role->permissions->count() }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-secondary btn-sm" href="{{ route('roles.edit', $role) }}">Edit</a>
                                @if(!in_array($role->name, ['admin','tenant','owner','agent','property_manager'], true))
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger btn-sm" type="submit">Delete</button>
                                    </form>
                                @else
                                    <span class="muted">System role</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No roles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $roles->withQueryString()->links() }}</div>
</div>
@endsection
