<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Payment Management - PangaNyumba</title>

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

        .grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
        }

        input,
        select {
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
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

        <h1>Payment Management</h1>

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
                    placeholder="Search tenant/property/reference"
                    value="{{ request('search') }}"
                >

                <select name="status">

                    <option value="">
                        All
                    </option>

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

                        <td>
                            {{ $payment->id }}
                        </td>

                        <td>
                            {{ $payment->payment_date?->format(
                                'd/m/Y'
                            ) }}
                        </td>

                        <td>
                            {{ $payment->tenant?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $payment->lease?->property?->title ?? '-' }}
                        </td>

                        <td>
                            TZS
                            {{ number_format(
                                $payment->amount,
                                2
                            ) }}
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