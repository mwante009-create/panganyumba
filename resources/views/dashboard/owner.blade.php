<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Owner Dashboard - PangaNyumba
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
        }

        .container {
            width: 94%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .header h1 {
            margin: 0 0 8px;
            color: #111827;
        }

        .header p {
            margin: 0;
            color: #6b7280;
        }

        .navigation {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .blue {
            background: #2563eb;
            color: white;
        }

        .green {
            background: #16a34a;
            color: white;
        }

        .gray {
            background: #6b7280;
            color: white;
        }

        .red {
            background: #dc2626;
            color: white;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .stat-label {
            color: #6b7280;
            font-size: 14px;
        }

        .stat-value {
            display: block;
            margin-top: 8px;
            font-size: 30px;
            font-weight: bold;
            color: #111827;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .section h2 {
            margin-top: 0;
        }

        .property,
        .application {
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 18px;
            margin-bottom: 12px;
        }

        .property:last-child,
        .application:last-child {
            margin-bottom: 0;
        }

        .title {
            font-weight: bold;
            font-size: 18px;
            color: #111827;
        }

        .meta {
            color: #6b7280;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .rented {
            background: #fef3c7;
            color: #92400e;
        }

        .sold {
            background: #fee2e2;
            color: #991b1b;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            margin-top: 12px;
        }

        .empty {
            color: #6b7280;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 650px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 450px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>
            Owner Dashboard
        </h1>

        <p>
            Karibu, {{ $user->name }}
        </p>

        <div class="navigation">

            <a
                href="{{ route('properties.index') }}"
                class="button blue"
            >
                My Properties
            </a>

            <a
                href="{{ route('properties.create') }}"
                class="button green"
            >
                Add Property
            </a>

            <a
                href="{{ route('applications.index') }}"
                class="button gray"
            >
                Applications
            </a>

            <a href="{{ route('notifications.index') }}" class="button gray">Ujumbe na taarifa</a>

        </div>

    </div>

    <div class="stats">

        <div class="stat">
            <span class="stat-label">
                Total Properties
            </span>

            <span class="stat-value">
                {{ $stats['total_properties'] }}
            </span>
        </div>

        <div class="stat">
            <span class="stat-label">
                Available
            </span>

            <span class="stat-value">
                {{ $stats['available_properties'] }}
            </span>
        </div>

        <div class="stat">
            <span class="stat-label">
                Rented
            </span>

            <span class="stat-value">
                {{ $stats['rented_properties'] }}
            </span>
        </div>

        <div class="stat">
            <span class="stat-label">
                Pending Applications
            </span>

            <span class="stat-value">
                {{ $stats['pending_applications'] }}
            </span>
        </div>

        <div class="stat">
            <span class="stat-label">
                Approved Applications
            </span>

            <span class="stat-value">
                {{ $stats['approved_applications'] }}
            </span>
        </div>

    </div>

    <div class="section">

        <h2>
            Recent Applications
        </h2>

        @forelse($recentApplications as $application)

            <div class="application">

                <div class="title">
                    {{ $application->property->title }}
                </div>

                <div class="meta">
                    Applicant:
                    {{ $application->tenant->name ?? 'Unknown' }}
                </div>

                <div class="meta">
                    Email:
                    {{ $application->tenant->email ?? 'Unknown' }}
                </div>

                <span class="status {{ $application->status }}">
                    {{ ucfirst($application->status) }}
                </span>

                <div class="actions">

                    <a
                        href="{{ route('applications.show', $application) }}"
                        class="button blue"
                    >
                        View Application
                    </a>

                </div>

            </div>

        @empty

            <div class="empty">
                Hakuna applications bado.
            </div>

        @endforelse

    </div>

    <div class="section">

        <h2>
            Recent Properties
        </h2>

        @forelse($recentProperties as $property)

            <div class="property">

                <div class="title">
                    {{ $property->title }}
                </div>

                <div class="meta">
                    📍 {{ $property->location }}
                </div>

                <div class="meta">
                    Price:
                    {{ number_format((float) $property->price, 2) }}
                </div>

                <span class="status {{ $property->status }}">
                    {{ ucfirst($property->status) }}
                </span>

                <div class="actions">

                    <a
                        href="{{ route('properties.show', $property) }}"
                        class="button blue"
                    >
                        View Property
                    </a>

                </div>

            </div>

        @empty

            <div class="empty">
                Huna properties bado.
            </div>

        @endforelse

    </div>

</div>

<x-mwantex-footer />
</body>
</html>
