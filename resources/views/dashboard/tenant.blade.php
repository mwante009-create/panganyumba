<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tenant Dashboard - PangaNyumba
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

        .header,
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        h1,
        h2 {
            color: #111827;
        }

        .header h1 {
            margin-top: 0;
        }

        .header p {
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
            font-size: 30px;
            font-weight: bold;
            margin-top: 8px;
        }

        .properties {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .property,
        .application {
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 18px;
        }

        .property h3,
        .application h3 {
            margin-top: 0;
        }

        .meta {
            color: #6b7280;
            margin: 7px 0;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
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

        .cancelled {
            background: #e5e7eb;
            color: #374151;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            color: #6b7280;
            text-align: center;
            padding: 25px;
        }

        .application {
            margin-bottom: 12px;
        }

        @media (max-width: 950px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .properties {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .properties {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 420px) {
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
            Tenant Dashboard
        </h1>

        <p>
            Karibu, {{ $user->name }}
        </p>

        <div class="navigation">

            <a
                href="{{ route('properties.index') }}"
                class="button blue"
            >
                Browse Properties
            </a>

            <a
                href="{{ route('applications.index') }}"
                class="button green"
            >
                My Applications
            </a>

            <a href="{{ route('notifications.index') }}" class="button gray">Ujumbe na taarifa</a>

        </div>

    </div>

    <div class="stats">

        <div class="stat">

            <span class="stat-label">
                Available Properties
            </span>

            <span class="stat-value">
                {{ $stats['available_properties'] }}
            </span>

        </div>

        <div class="stat">

            <span class="stat-label">
                My Applications
            </span>

            <span class="stat-value">
                {{ $stats['my_applications'] }}
            </span>

        </div>

        <div class="stat">

            <span class="stat-label">
                Pending
            </span>

            <span class="stat-value">
                {{ $stats['pending_applications'] }}
            </span>

        </div>

        <div class="stat">

            <span class="stat-label">
                Approved
            </span>

            <span class="stat-value">
                {{ $stats['approved_applications'] }}
            </span>

        </div>

        <div class="stat">

            <span class="stat-label">
                Rejected
            </span>

            <span class="stat-value">
                {{ $stats['rejected_applications'] }}
            </span>

        </div>

    </div>

    <div class="section">

        <h2>
            My Recent Applications
        </h2>

        @forelse($recentApplications as $application)

            <div class="application">

                <h3>
                    {{ $application->property->title }}
                </h3>

                <div class="meta">
                    📍 {{ $application->property->location }}
                </div>

                <div class="meta">
                    Owner:
                    {{ $application->property->owner->name ?? 'Unknown' }}
                </div>

                <span class="status {{ $application->status }}">
                    {{ ucfirst($application->status) }}
                </span>

                <p>

                    <a
                        href="{{ route('applications.show', $application) }}"
                        class="button blue"
                    >
                        View Application
                    </a>

                </p>

            </div>

        @empty

            <div class="empty">
                Hujatuma application yoyote bado.
            </div>

        @endforelse

    </div>

    <div class="section">

        <h2>
            Available Properties
        </h2>

        @if($availableProperties->count() > 0)

            <div class="properties">

                @foreach($availableProperties as $property)

                    <div class="property">

                        <h3>
                            {{ $property->title }}
                        </h3>

                        <div class="meta">
                            📍 {{ $property->location }}
                        </div>

                        <div class="meta">
                            Price:
                            {{ number_format((float) $property->price, 2) }}
                        </div>

                        <div class="meta">
                            Owner:
                            {{ $property->owner->name ?? 'Unknown' }}
                        </div>

                        <span class="status available">
                            Available
                        </span>

                        <p>

                            <a
                                href="{{ route('applications.create', $property) }}"
                                class="button blue"
                            >
                                Omba nyumba hii
                            </a>

                            <a href="{{ route('properties.show', $property) }}" class="button gray">View Property</a>

                        </p>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Hakuna property available kwa sasa.
            </div>

        @endif

    </div>

</div>

<x-mwantex-footer />
</body>
</html>
