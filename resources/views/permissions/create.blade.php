@extends('admin.layout')

@section('title', 'Create Permission')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h1 class="h3 mb-1">Create Permission</h1>
        <p class="text-muted">
            Add a new permission to the system.
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                method="POST"
                action="{{ route('permissions.store') }}"
            >

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Permission Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="e.g. manage_reports"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Describe this permission..."
                    >{{ old('description') }}</textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Create Permission
                </button>

                <a
                    href="{{ route('permissions.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection