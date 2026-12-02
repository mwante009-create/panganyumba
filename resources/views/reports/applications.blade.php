<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Report - PangaNyumba</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(180px, 1fr)
            );
            gap: 12px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button,
        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 9px 13px;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            cursor: pointer;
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

        <h1>Rental Application Report</h1>

        <a
            href="{{ route('reports.index') }}"
            class="btn"
        >
            Back to Reports
        </a>

    </div>

    <div class="panel">

        <form method="GET">

            <div class="filters">

                <div>
                    <label>Status</label>

                    <select name="status">
                        <option value="">All</option>

                        @foreach([
                            'pending',
                            'approved',
                            'rejected',
                            'cancelled'
                        ] as $status)

                            <option
                                value="{{ $status }}"
                                @selected(request('status') === $status)
                            >
                                {{ ucfirst($status) }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div>
                    <label>From</label>

                    <input
                        type="date"
                        name="from"
                        value="{{ request('from') }}"
                    >
                </div>

                <div>
                    <label>To</label>

                    <input
                        type="date"
                        name="to"
                        value="{{ request('to') }}"
                    >
                </div>

                <div style="align-self:end;">
                    <button type="submit">
                        Filter
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="panel">

        <div class="table-wrapper">

            <table>

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Tenant</th>
                    <th>Property</th>
                    <th>Status</th>
                    <th>Reviewed</th>
                </tr>
                </thead>

                <tbody>

                @forelse($applications as $application)

                    <tr>
                        <td>{{ $application->id }}</td>

                        <td>
                            {{ $application->created_at?->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $application->tenant?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $application->property?->title ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst($application->status) }}
                        </td>

                        <td>
                            {{ $application->reviewed_at?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            Hakuna applications.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <br>

        {{ $applications->links() }}

    </div>

</div>

</body>
</html>