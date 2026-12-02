<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Property Manager Area - PangaNyumba</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="bg-white rounded-xl shadow p-8 max-w-lg w-full">

            <h1 class="text-2xl font-bold text-blue-600 mb-3">
                Property Manager Area
            </h1>

            <p class="text-gray-600 mb-4">
                Karibu {{ $user->name }}.
            </p>

            <p class="text-green-600 font-medium mb-6">
                ✓ Una ruhusa ya kufikia sehemu ya Property Manager.
            </p>

            <a
                href="{{ route('dashboard') }}"
                class="text-blue-600 hover:underline"
            >
                ← Rudi Dashboard
            </a>

        </div>

    </div>

</body>
</html>