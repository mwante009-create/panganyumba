<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Users - PangaNyumba Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #222;
        }

        .container {
            width: 94%;
            max-width: 1400px;
            margin: 30px auto;
        }

        .header {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            color: #666;
        }

        .nav {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .nav a {
            text-decoration: none;
            background: #2563eb;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 14px;
        }

        .nav a:hover {
            background: #1d4ed8;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            background: #ffffff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .button {
            border: none;
            cursor: pointer;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 14px;
        }

        .button-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .button-primary:hover {
            background: #1d4ed8;
        }

        .button-warning {
            background: #f59e0b;
            color: #ffffff;
        }

        .button-danger {
            background: #dc2626;
            color: #ffffff;
        }

        .button-success {
            background: #16a34a;
            color: #ffffff;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th,
        td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-role {
            background: #dbeafe;
            color: #1e40af;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .small-form {
            min-width: 170px;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #666;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 800px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .container {
                width: 96%;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Admin - Users Management</h1>
        <p>Manage PangaNyumba system users, roles and account status.</p>

        <div class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.properties') }}">Properties</a>
            <a href="{{ route('admin.applications') }}">Applications</a>
            <a href="{{ route('admin.leases') }}">Leases</a>
            <a href="{{ route('admin.payments') }}">Payments</a>
            <a href="{{ route('admin.audit-logs') }}">Audit Logs</a>
            <a href="{{ route('admin.settings') }}">Settings</a>
        </div>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- CREATE USER --}}
    <div class="card">

        <h2>Create New User</h2>

        <form method="POST" action="{{ route('admin.users.store') }}">

            @csrf

            <div class="grid">

                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="role">Role</label>

                    <select id="role" name="role" required>

                        <option value="">
                            -- Select Role --
                        </option>

                        @foreach ($roles as $role)

                            <option
                                value="{{ $role->name }}"
                                {{ old('role') === $role->name ? 'selected' : '' }}
                            >
                                {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                            </option>

                        @endforeach

                    </select>
                </div>

            </div>

            <button
                type="submit"
                class="button button-primary"
            >
                Create User
            </button>

        </form>

    </div>


    {{-- FILTER USERS --}}
    <div class="card">

        <h2>Search & Filter Users</h2>

        <form method="GET" action="{{ route('admin.users') }}">

            <div class="grid">

                <div class="form-group">
                    <label for="search">
                        Search
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Name or email..."
                    >
                </div>

                <div class="form-group">
                    <label for="filter_role">
                        Role
                    </label>

                    <select id="filter_role" name="role">

                        <option value="">
                            All Roles
                        </option>

                        @foreach ($roles as $role)

                            <option
                                value="{{ $role->name }}"
                                {{ request('role') === $role->name ? 'selected' : '' }}
                            >
                                {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                            </option>

                        @endforeach

                    </select>
                </div>

            </div>

            <button
                type="submit"
                class="button button-primary"
            >
                Filter
            </button>

            <a
                href="{{ route('admin.users') }}"
                class="button"
                style="display:inline-block; text-decoration:none; background:#e5e7eb; color:#111827;"
            >
                Reset
            </a>

        </form>

    </div>


    {{-- USERS TABLE --}}
    <div class="card">

        <h2>
            Users
            @if (method_exists($users, 'total'))
                ({{ $users->total() }})
            @else
                ({{ $users->count() }})
            @endif
        </h2>

        <div class="table-wrapper">

            @if ($users->count())

                <table>

                    <thead>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach ($users as $user)

                        <tr>

                            <td>
                                {{ $user->id }}
                            </td>

                            <td>
                                <strong>
                                    {{ $user->name }}
                                </strong>
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>

                                @forelse ($user->roles as $role)

                                    <span class="badge badge-role">
                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                    </span>

                                @empty

                                    <span>
                                        No role
                                    </span>

                                @endforelse

                            </td>

                            <td>

                                @if ($user->is_active)

                                    <span class="badge badge-active">
                                        Active
                                    </span>

                                @else

                                    <span class="badge badge-inactive">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ optional($user->created_at)->format('Y-m-d H:i') }}
                            </td>

                            <td>

                                @if (auth()->id() !== $user->id)

                                    <div class="actions">

                                        {{-- CHANGE ROLE --}}
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.role', $user) }}"
                                            class="small-form"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <select
                                                name="role"
                                                onchange="this.form.submit()"
                                            >

                                                @foreach ($roles as $role)

                                                    <option
                                                        value="{{ $role->name }}"
                                                        @selected(
                                                            $user->roles->contains('name', $role->name)
                                                        )
                                                    >
                                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                                    </option>

                                                @endforeach

                                            </select>

                                        </form>


                                        {{-- ACTIVATE / DEACTIVATE --}}
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.toggle', $user) }}"
                                        >

                                            @csrf
                                            @method('PUT')

                                            @if ($user->is_active)

                                                <button
                                                    type="submit"
                                                    class="button button-warning"
                                                >
                                                    Deactivate
                                                </button>

                                            @else

                                                <button
                                                    type="submit"
                                                    class="button button-success"
                                                >
                                                    Activate
                                                </button>

                                            @endif

                                        </form>


                                        {{-- DELETE --}}
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="button button-danger"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                @else

                                    <span style="color:#666;">
                                        Current Admin
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty">
                    No users found.
                </div>

            @endif

        </div>

        @if (method_exists($users, 'links'))

            <div class="pagination">
                {{ $users->withQueryString()->links() }}
            </div>

        @endif

    </div>

</div>

</body>
</html>