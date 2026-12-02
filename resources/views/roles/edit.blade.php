@extends('admin.layout')

@section('title', $role->exists ? 'Edit Role' : 'Create Role')
@section('heading', $role->exists ? 'Edit Role' : 'Create Role')

@section('content')
<div class="card form-card">
    <form method="POST" action="{{ $role->exists ? route('roles.update', $role) : route('roles.store') }}">
        @csrf
        @if($role->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Role name</label>
            <input id="name" name="name" value="{{ old('name', $role->name) }}" required maxlength="100">
            <small class="muted">Tumia jina la kipekee, mfano property_manager.</small>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="500">{{ old('description', $role->description) }}</textarea>
        </div>

        <div class="field">
            <label>Permissions</label>
            <div class="permission-grid">
                @foreach($permissions as $permission)
                    <label class="check-card">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                            @checked(in_array($permission->id, old('permissions', $role->exists ? $role->permissions->pluck('id')->all() : []), true))>
                        <span>
                            <strong>{{ $permission->name }}</strong>
                            <small>{{ $permission->description }}</small>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="actions">
            <button class="btn primary" type="submit">{{ $role->exists ? 'Save Changes' : 'Create Role' }}</button>
            <a class="btn btn-secondary" href="{{ route('roles.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
