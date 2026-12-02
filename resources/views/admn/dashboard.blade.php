<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard - PangaNyumba</title>

    <style>
        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 20px;
        }

        .header,
        .panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin-top: 0;
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .menu a {
            text-decoration: none;
            color: white;
            background: #2563eb;
            padding: 10px 14px;
            border-radius: 6px;
        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(190px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .label {
            color: #6b7280;
            font-size: 14px;
        }

        .value {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8fafc;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .success {
            color: #15803d;
        }

        .warning {
            color: #b45309;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>PangaNyumba Admin Management</h1>

        <p>
            Karibu,
            <strong>{{ auth()->user()->name }}</strong>
        </p>

        <div class="menu">

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.users') }}">
                Users
            </a>

            <a href="{{ route('admin.properties') }}">
                Properties
            </a>

            <a href="{{ route('admin.applications') }}">
                Applications
            </a>

            <a href="{{ route('admin.leases') }}">
                Leases
            </a>

            <a href="{{ route('admin.payments') }}">
                Payments
            </a>

            <a href="{{ route('admin.audit-logs') }}">
                Audit Logs
            </a>

            <a href="{{ route('admin.settings') }}">
                Settings
            </a>

        </div>

    </div>

    <div class="cards">

        <div class="card">
            <div class="label">Users</div>
            <div class="value">{{ $users }}</div>
        </div>

        <div class="card">
            <div class="label">Active Users</div>
            <div class="value success">
                {{ $activeUsers }}
            </div>
        </div>

        <div class="card">
            <div class="label">Properties</div>
            <div class="value">
                {{ $properties }}
            </div>
        </div>

        <div class="card">
            <div class="label">Available Properties</div>
            <div class="value success">
                {{ $availableProperties }}
            </div>
        </div>

        <div class="card">
            <div class="label">Rented Properties</div>
            <div class="value">
                {{ $rentedProperties }}
            </div>
        </div>

    </div>

    <div class="cards">

        <div class="card">
            <div class="label">Applications</div>
            <div class="value">
                {{ $applications }}
            </div>
        </div>

        <div class="card">
            <div class="label">Pending Applications</div>
            <div class="value warning">
                {{ $pendingApplications }}
            </div>
        </div>

        <div class="card">
            <div class="label">Leases</div>
            <div class="value">
                {{ $leases }}
            </div>
        </div>

        <div class="card">
            <div class="label">Active Leases</div>
            <div class="value success">
                {{ $activeLeases }}
            </div>
        </div>

        <div class="card">
            <div class="label">Payments</div>
            <div class="value">
                {{ $payments }}
            </div>
        </div>

    </div>

    <div class="cards">

        <div class="card">
            <div class="label">Paid Amount</div>
            <div class="value success">
                TZS {{ number_format($paidAmount, 2) }}
            </div>
        </div>

        <div class="card">
            <div class="label">Pending Amount</div>
            <div class="value warning">
                TZS {{ number_format($pendingPayments, 2) }}
            </div>
        </div>

    </div>

    <div class="panel">

        <h2>Recent Users</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
                </thead>

                <tbody>

                @foreach($recentUsers as $user)

                    <tr>

                        <td>
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>
                            {{ $user->roles->pluck('name')->implode(', ') }}
                        </td>

                        <td>
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        <td>
                            {{ $user->created_at?->format('d/m/Y') }}
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="panel">

        <h2>Recent Audit Activity</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Module</th>
                    <th>Action</th>
                    <th>Description</th>
                </tr>
                </thead>

                <tbody>

                @forelse($recentAuditLogs as $log)

                    <tr>

                        <td>
                            {{ $log->created_at?->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $log->user?->name ?? 'System' }}
                        </td>

                        <td>
                            {{ $log->module }}
                        </td>

                        <td>
                            {{ $log->action }}
                        </td>

                        <td>
                            {{ $log->description }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            Hakuna audit activity bado.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>