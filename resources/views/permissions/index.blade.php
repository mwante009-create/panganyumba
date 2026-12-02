@extends('admin.layout')

@section('title', 'Permissions')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="h3 mb-1">Permissions</h1>
            <p class="text-muted mb-0">
                Manage system permissions.
            </p>
        </div>

        <a href="{{ route('permissions.create') }}" class="btn btn-primary">
            + Create Permission
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Roles Using</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($permissions as $permission)

                            <tr>

                                <td>
                                    {{ $permission->id }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $permission->name }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $permission->description ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $permission->roles_count }}
                                    </span>
                                </td>

                                <td>

                                    <a
                                        href="{{ route('permissions.edit', $permission) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    @if($permission->roles_count == 0)

                                        <form
                                            action="{{ route('permissions.destroy', $permission) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Delete this permission?')"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    @else

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-secondary"
                                            disabled
                                        >
                                            In Use
                                        </button>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <h5>No Permissions Found</h5>

                                    <p class="text-muted mb-0">
                                        Hakuna permissions zilizopatikana.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $permissions->links() }}
            </div>

        </div>

    </div>

</div>

@endsection