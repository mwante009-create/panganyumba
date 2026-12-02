@extends('admin.layout')

@section('title', 'Audit Logs')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Audit Logs</h1>
            <p class="text-muted mb-0">
                Historia ya shughuli zilizofanyika kwenye mfumo.
            </p>
        </div>

        <span class="badge bg-dark">
            {{ $logs->total() }} Records
        </span>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            @if($logs->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Description</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($logs as $log)

                                <tr>

                                    <td>{{ $log->id }}</td>

                                    <td>
                                        {{ $log->created_at
                                            ? $log->created_at->format('d/m/Y H:i:s')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @if($log->user)
                                            <strong>{{ $log->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $log->user->email }}
                                            </small>
                                        @else
                                            <span class="text-muted">System</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $log->action }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $log->module ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $log->description ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $log->ip_address ?? '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $logs->withQueryString()->links() }}
                </div>

            @else

                <div class="text-center py-5">
                    <h5>No Audit Logs Found</h5>
                    <p class="text-muted mb-0">
                        Hakuna activity iliyorekodiwa bado.
                    </p>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
