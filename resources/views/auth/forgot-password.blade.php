<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Umesahau Nenosiri — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy:       #102238;
            --gold:       #d98205;
            --gold-light: #f6bd57;
            --ink:        #172033;
            --muted:      #5a6880;
            --border:     #dce3ed;
            --bg:         #f4f7fb;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, "Instrument Sans", Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .page-wrap {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 560px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 72px rgba(16,34,56,.14);
        }

        /* ─── Left: Illustration Panel ──────────────────── */
        .illus-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 52px 48px;
            color: #fff;
            overflow: hidden;
            background: linear-gradient(160deg, #0d1c2e 0%, #13304d 55%, #0d1c2e 100%);
        }
        .illus-panel::before {
            content: ""; position: absolute;
            width: 380px; height: 380px;
            top: -160px; right: -100px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.18);
            pointer-events: none;
        }
        .illus-panel::after {
            content: ""; position: absolute;
            width: 260px; height: 260px;
            bottom: -110px; left: -80px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.12);
            pointer-events: none;
        }
        .illus-logo {
            display: inline-flex; align-items: center; gap: 11px;
            text-decoration: none; color: #fff;
            margin-bottom: 52px; position: relative;
        }
        .illus-logo svg { width: 44px; height: 44px; }
        .illus-logo-name { font-size: 24px; font-weight: 800; letter-spacing: -.5px; }
        .illus-logo-name span { color: var(--gold-light); }

        .illus-icon {
            position: relative;
            width: 72px; height: 72px;
            border-radius: 20px;
            background: rgba(246,189,87,.15);
            border: 1px solid rgba(246,189,87,.3);
            display: grid; place-items: center;
            margin-bottom: 24px;
        }
        .illus-icon svg { width: 36px; height: 36px; color: var(--gold-light); }

        .illus-eyebrow { color: var(--gold-light); font-size: 11px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; margin: 0 0 14px; position: relative; }
        .illus-heading { font-size: clamp(26px, 2.8vw, 40px); font-weight: 800; letter-spacing: -1.2px; line-height: 1.15; margin: 0 0 16px; position: relative; }
        .illus-desc { color: #cbd8e8; font-size: 15px; line-height: 1.8; max-width: 360px; margin: 0; position: relative; }

        /* ─── Right: Form Panel ──────────────────────────── */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 52px 48px;
            background: #fff;
        }
        .form-wrap { width: 100%; max-width: 380px; }

        .form-eyebrow { color: var(--gold); font-size: 11px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; margin: 0 0 10px; }
        .form-heading { font-size: 26px; font-weight: 800; letter-spacing: -.6px; margin: 0 0 8px; color: var(--ink); }
        .form-desc { color: var(--muted); font-size: 14.5px; line-height: 1.65; margin: 0 0 26px; }

        /* Alerts */
        .alert { margin-bottom: 20px; padding: 14px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
        .alert-success { border: 1px solid #bbf7d0; background: #f0fdf4; color: #166534; display: flex; gap: 10px; align-items: flex-start; }
        .alert-success svg { flex: 0 0 18px; margin-top: 1px; }
        .alert-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }

        /* Field */
        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 14px; font-weight: 700; color: #334155; margin-bottom: 7px; }
        input.field-input {
            width: 100%; height: 50px;
            padding: 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px; outline: none;
            background: #f8fafc; color: var(--ink);
            font: inherit; font-size: 15px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        input.field-input:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 3.5px rgba(217,130,5,.14);
        }
        input.field-input::placeholder { color: #9daab8; }
        .field-err { font-size: 13px; color: #b91c1c; margin-top: 5px; display: block; }

        /* Submit */
        .btn-submit {
            width: 100%; height: 50px; margin-top: 4px;
            border: none; border-radius: 10px;
            background: var(--navy); color: #fff;
            font: inherit; font-size: 15.5px; font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(16,34,56,.18);
            transition: background .2s, transform .18s, box-shadow .18s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover {
            background: var(--gold); color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(217,130,5,.24);
        }
        .btn-submit:active { transform: translateY(0); }

        .back-link {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            margin-top: 22px; font-size: 14px; font-weight: 600;
            color: var(--muted); text-decoration: none;
            transition: color .18s;
        }
        .back-link:hover { color: var(--navy); }
        .back-link svg { width: 16px; height: 16px; }

        /* ─── Responsive ─────────────────────────────────── */
        @media (max-width: 760px) {
            body { padding: 0; align-items: stretch; }
            .page-wrap { grid-template-columns: 1fr; border-radius: 0; min-height: 100vh; box-shadow: none; }
            .illus-panel { min-height: 220px; padding: 90px 28px 32px; justify-content: flex-end; }
            .illus-logo { position: absolute; top: 24px; left: 28px; margin: 0; }
            .illus-desc { display: none; }
            .form-panel { padding: 36px 28px; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body>
<div class="page-wrap">

    {{-- ═══ Left: Illustration ═══ --}}
    <section class="illus-panel" aria-label="Rejesha nenosiri">
        <a href="{{ url('/') }}" class="illus-logo" aria-label="PangaNyumba — ukurasa wa mwanzo">
            <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="41" stroke="url(#g3)" stroke-width="7"/>
                <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                      stroke="url(#g3)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="g3" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="illus-logo-name">Panga<span>Nyumba</span></span>
        </a>

        <div class="illus-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
        </div>

        <p class="illus-eyebrow">Usalama wa akaunti</p>
        <h1 class="illus-heading">Rejesha ufikiaji<br>wa akaunti yako.</h1>
        <p class="illus-desc">Tumia barua pepe yako tuliyohifadhi ili kupokea kiungo cha kubadilisha nenosiri. Mchakato ni salama na wa siri.</p>
    </section>

    {{-- ═══ Right: Form ═══ --}}
    <section class="form-panel">
        <div class="form-wrap">

            <p class="form-eyebrow">Umesahau nenosiri</p>
            <h2 class="form-heading">Tuma kiungo cha kubadilisha</h2>
            <p class="form-desc">
                Ingiza barua pepe uliyotumia kusajili akaunti yako. Tutakutumia kiungo cha kubadilisha nenosiri.
            </p>

            {{-- Success message --}}
            @if (session('status'))
                <div class="alert alert-success" role="alert" aria-live="polite">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Errors --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert" aria-live="polite">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if (!session('status'))
                <form method="POST" action="{{ route('password.email') }}" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">Barua pepe</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="field-input"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="mfano@barua.com"
                        >
                        @error('email')
                            <span class="field-err" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Tuma Kiungo cha Kubadilisha
                    </button>
                </form>
            @endif

            <a href="{{ route('login') }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Rudi kwenye ukurasa wa kuingia
            </a>

        </div>
    </section>
</div>
</body>
</html>
