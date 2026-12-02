<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Payment Report - PangaNyumba</title>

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

        .filters {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(170px, 1fr)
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

        .btn-success {
            background: #15803d;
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

        <h1>Payment Report</h1>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">

            <a
                href="{{ route('reports.index') }}"
                class="btn"
            >
                Back to Reports
            </a>

            <a
                href="{{ route('reports.payments.export', request()->query()) }}"
                class="btn btn-success"
            >
                Export CSV
            </a>

        </div>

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
                            'paid',
                            'failed',
                            'reversed'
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
                    <label>Payment For</label>

                    <select name="payment_for">

                        <option value="">All</option>

                        @foreach([
                            'rent',
                            'security_deposit',
                            'late_fee',
                            'other'
                        ] as $type)

                            <option
                                value="{{ $type }}"
                                @selected(request('payment_for') === $type)
                            >
                                {{ ucwords(str_replace('_', ' ', $type)) }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div>
                    <label>Method</label>

                    <select name="payment_method">

                        <option value="">All</option>

                        @foreach([
                            'cash',
                            'bank',
                            'mobile_money',
                            'card',
                            'other'
                        ] as $method)

                            <option
                                value="{{ $method }}"
                                @selected(request('payment_method') === $method)
                            >
                                {{ ucwords(str_replace('_', ' ', $method)) }}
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
                    <th>Amount</th>
                    <th>For</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Status</th>
                </tr>
                </thead>

                <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>{{ $payment->id }}</td>

                        <td>
                            {{ $payment->payment_date?->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $payment->tenant?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $payment->lease?->property?->title ?? '-' }}
                        </td>

                        <td>
                            TZS
                            {{ number_format($payment->amount, 2) }}
                        </td>

                        <td>
                            {{ ucwords(str_replace(
                                '_',
                                ' ',
                                $payment->payment_for
                            )) }}
                        </td>

                        <td>
                            {{ ucwords(str_replace(
                                '_',
                                ' ',
                                $payment->payment_method
                            )) }}
                        </td>

                        <td>
                            {{ $payment->transaction_reference ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst($payment->status) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9">
                            Hakuna payments.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <br>

        {{ $payments->links() }}

    </div>

</div>

</body>
</html>