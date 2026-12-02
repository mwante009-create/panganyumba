<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Admin Dashboard - PangaNyumba
    </title>

    <style>
        body {
            margin: 0;
            background: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
        }

        .container {
            width: 94%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .header,
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.07);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
        }

        .stat {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
        }

        .label {
            color: #6b7280;
        }

        .value {
            display: block;
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            margin-right: 8px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h1>
            Admin Dashboard
        </h1>

        <p>
            PangaNyumba System Administration
        </p>

        <a
            href="{{ route('properties.index') }}"
            class="button"
        >
            Properties
        </a>

        <a
            href="{{ route('applications.index') }}"
            class="button"
        >
            Applications
        </a>

    </div>

    <div class="card">

        <div class="stats">

            <div class="stat">
                <span class="label">
                    Users
                </span>

                <span class="value">
                    {{ $stats['total_users'] }}
                </span>
            </div>

            <div class="stat">
                <span class="label">
                    Properties
                </span>

                <span class="value">
                    {{ $stats['total_properties'] }}
                </span>
            </div>

            <div class="stat">
                <span class="label">
                    Available
                </span>

                <span class="value">
                    {{ $stats['available_properties'] }}
                </span>
            </div>

            <div class="stat">
                <span class="label">
                    Rented
                </span>

                <span class="value">
                    {{ $stats['rented_properties'] }}
                </span>
            </div>

            <div class="stat">
                <span class="label">
                    Applications
                </span>

                <span class="value">
                    {{ $stats['total_applications'] }}
                </span>
            </div>

            <div class="stat">
                <span class="label">
                    Pending
                </span>

                <span class="value">
                    {{ $stats['pending_applications'] }}
                </span>
            </div>

        </div>

    </div>

</div>

</body>
</html>