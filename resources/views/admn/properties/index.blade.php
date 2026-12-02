<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Property Management - PangaNyumba</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        input,
        select {
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }

        .grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
        }

        button,
        .btn {
            background: #2563eb;
            color: white;
            padding: 9px 13px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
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
    </style>
</head>

<body>

<div class="container">

    <div class="panel">

        <h1>Property Management</h1>

        <a
            href="{{ route('admin.dashboard') }}"
            class="btn"
        >
            Back
        </a>

    </div>

    <div class="panel">

        <form method="GET">

            <div class="grid">

                <input
                    type="text"
                    name="search"
                    placeholder="Search property/location/type"
                    value="{{ request('search') }}"
                >

                <select name="status">

                    <option value="">
                        All Status
                    </option>

                    <option
                        value="available"
                        @selected(request('status') === 'available')
                    >
                        Available
                    </option>

                    <option
                        value="rented"
                        @selected(request('status') === 'rented')
                    >
                        Rented
                    </option>

                </select>

                <button type="submit">
                    Search
                </button>

            </div>

        </form>

    </div>

    <div class="panel">

        <div class="table-wrapper">

            <table>

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Property</th>
                    <th>Owner</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
                </thead>

                <tbody>

                @forelse($properties as $property)

                    <tr>

                        <td>{{ $property->id }}</td>

                        <td>
                            {{ $property->title }}
                        </td>

                        <td>
                            {{ $property->owner?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $property->location }}
                        </td>

                        <td>
                            {{ $property->property_type }}
                        </td>

                        <td>
                            TZS
                            {{ number_format($property->price, 2) }}
                        </td>

                        <td>
                            {{ ucfirst($property->status) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            Hakuna properties.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <br>

        {{ $properties->links() }}

    </div>

</div>

</body>
</html>