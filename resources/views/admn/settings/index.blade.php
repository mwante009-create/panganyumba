<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>System Settings - PangaNyumba</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .setting {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button,
        .btn {
            background: #2563eb;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
        }

        .success {
            background: #dcfce7;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="panel">

        <h1>System Settings</h1>

        <a
            href="{{ route('admin.dashboard') }}"
            class="btn"
        >
            Back
        </a>

    </div>

    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif

    <div class="panel">

        <form
            method="POST"
            action="{{ route('admin.settings.update') }}"
        >
            @csrf
            @method('PUT')

            @forelse($settings as $setting)

                <div class="setting">

                    <label>
                        {{ ucwords(str_replace(
                            '_',
                            ' ',
                            $setting->key
                        )) }}
                    </label>

                    @if($setting->type === 'boolean')

                        <select
                            name="settings[{{ $setting->key }}]"
                        >
                            <option
                                value="1"
                                @selected($setting->value === '1')
                            >
                                Yes
                            </option>

                            <option
                                value="0"
                                @selected($setting->value === '0')
                            >
                                No
                            </option>
                        </select>

                    @elseif($setting->type === 'json')

                        <textarea
                            name="settings[{{ $setting->key }}]"
                            rows="5"
                        >{{ $setting->value }}</textarea>

                    @else

                        <input
                            type="text"
                            name="settings[{{ $setting->key }}]"
                            value="{{ $setting->value }}"
                        >

                    @endif

                    @if($setting->description)

                        <small>
                            {{ $setting->description }}
                        </small>

                    @endif

                </div>

            @empty

                <p>
                    Hakuna settings bado.
                </p>

            @endforelse

            @if($settings->count() > 0)

                <button type="submit">
                    Save Settings
                </button>

            @endif

        </form>

    </div>

</div>

</body>
</html>