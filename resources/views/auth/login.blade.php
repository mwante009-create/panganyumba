<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Ingia — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy:       #102238;
            --navy-mid:   #193552;
            --navy-light: #1e4570;
            --gold:       #d98205;
            --gold-light: #f6bd57;
            --gold-pale:  #fef3dc;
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
        }

        /* ─── Page Shell ─────────────────────────────────── */
        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ─── Left Branding Panel ────────────────────────── */
        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 56px 60px;
            color: #fff;
            overflow: hidden;
            background: linear-gradient(160deg, #0d1c2e 0%, #13304d 55%, #0d1c2e 100%);
        }
        .brand-panel::before {
            content: "";
            position: absolute;
            width: 420px; height: 420px;
            top: -180px; right: -120px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.18);
            pointer-events: none;
        }
        .brand-panel::after {
            content: "";
            position: absolute;
            width: 300px; height: 300px;
            bottom: -130px; left: -90px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.12);
            pointer-events: none;
        }
        .bp-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            margin-bottom: 56px;
            position: relative;
        }
        .bp-logo svg { width: 48px; height: 48px; flex: 0 0 48px; }
        .bp-logo-name { font-size: 26px; font-weight: 800; letter-spacing: -.6px; line-height: 1; }
        .bp-logo-name span { color: var(--gold-light); }
        .bp-eyebrow {
            color: var(--gold-light);
            font-size: 11px; font-weight: 700;
            letter-spacing: .2em; text-transform: uppercase;
            margin: 0 0 16px;
        }
        .bp-heading {
            font-size: clamp(32px, 3.5vw, 50px);
            font-weight: 850;
            letter-spacing: -1.4px;
            line-height: 1.1;
            margin: 0 0 18px;
            position: relative;
        }
        .bp-desc {
            color: #cbd8e8;
            font-size: 16px;
            line-height: 1.8;
            max-width: 420px;
            margin: 0 0 36px;
            position: relative;
        }
        .bp-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
        }
        .bp-features a {
            padding: 9px 14px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 50rem;
            background: rgba(255,255,255,.07);
            color: #dce8f4;
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            transition: background .18s, color .18s;
        }
        .bp-features a:hover {
            background: var(--gold-light);
            color: var(--navy);
        }

        /* ─── Right Form Panel ───────────────────────────── */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: #fff;
        }
        .form-wrap { width: 100%; max-width: 400px; }

        /* Mobile brand shown only on small screens */
        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            text-decoration: none;
            color: var(--navy);
        }
        .mobile-brand svg { width: 40px; height: 40px; }
        .mobile-brand-name { font-size: 22px; font-weight: 800; letter-spacing: -.5px; }
        .mobile-brand-name span { color: var(--gold); }

        .form-eyebrow {
            color: var(--gold);
            font-size: 11px; font-weight: 700;
            letter-spacing: .2em; text-transform: uppercase;
            margin: 0 0 10px;
        }
        .form-heading {
            font-size: 30px; font-weight: 800;
            letter-spacing: -.7px;
            margin: 0 0 6px;
            color: var(--ink);
        }
        .form-sub {
            color: var(--muted);
            font-size: 15px; line-height: 1.6;
            margin: 0 0 28px;
        }

        /* Alert boxes */
        .alert {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.55;
        }
        .alert-error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }
        .alert-error ul { margin: 0; padding-left: 16px; }
        .alert-success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }
        .alert-info {
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
        }
        .alert-warn {
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #92400e;
        }

        /* Fields */
        .field { margin-bottom: 18px; }
        .field-label {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 7px;
        }
        .field-label label {
            font-size: 14px; font-weight: 700;
            color: #334155;
        }
        .field-label a {
            font-size: 13px; font-weight: 600;
            color: var(--gold);
            text-decoration: none;
        }
        .field-label a:hover { text-decoration: underline; }

        /* Input wrapper for password toggle */
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap input {
            width: 100%;
            height: 50px;
            padding: 0 44px 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: #f8fafc;
            color: var(--ink);
            font: inherit;
            font-size: 15px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .field > input {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: #f8fafc;
            color: var(--ink);
            font: inherit;
            font-size: 15px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input-wrap input:focus,
        .field > input:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 3.5px rgba(217,130,5,.15);
        }
        input::placeholder { color: #9daab8; }

        /* Password toggle button */
        .pwd-toggle {
            position: absolute;
            right: 0;
            top: 0; bottom: 0;
            width: 44px;
            display: grid;
            place-items: center;
            border: none;
            background: transparent;
            cursor: pointer;
            color: var(--muted);
            transition: color .18s;
        }
        .pwd-toggle:hover { color: var(--navy); }
        .pwd-toggle svg { width: 20px; height: 20px; pointer-events: none; }

        /* Submit button */
        .btn-submit {
            width: 100%;
            height: 52px;
            margin-top: 6px;
            border: none;
            border-radius: 10px;
            background: var(--navy);
            color: #fff;
            font: inherit;
            font-size: 16px; font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(16,34,56,.18);
            transition: background .2s, transform .18s, box-shadow .18s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: var(--gold);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(217,130,5,.24);
        }
        .btn-submit:active { transform: translateY(0); }

        /* Register link */
        .register-prompt {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            margin: 22px 0 0;
        }
        .register-prompt a {
            color: var(--gold);
            font-weight: 700;
            text-decoration: none;
        }
        .register-prompt a:hover { text-decoration: underline; }

        /* Footer strip inside form panel */
        .form-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e8edf4;
        }
        .form-footer-title { font-size: 13px; font-weight: 700; color: var(--navy); margin: 0 0 5px; }
        .form-footer-desc { font-size: 13px; color: var(--muted); line-height: 1.55; margin: 0; }
        .social-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 14px;
        }
        .wa-link {
            font-size: 13px; font-weight: 800;
            color: #1a7d3b;
            text-decoration: none;
            white-space: nowrap;
        }
        .wa-link:hover { text-decoration: underline; }
        .socials { display: flex; gap: 7px; }
        .socials a {
            width: 32px; height: 32px;
            border: 1px solid var(--border);
            border-radius: 8px;
            display: grid; place-items: center;
            color: var(--navy);
            transition: background .18s, border-color .18s, color .18s, transform .18s;
        }
        .socials a:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: #fff;
            transform: translateY(-2px);
        }
        .socials svg { width: 15px; height: 15px; fill: currentColor; pointer-events: none; }

        /* ─── Responsive ─────────────────────────────────── */
        @media (max-width: 860px) {
            .auth-page { grid-template-columns: 1fr; }
            .brand-panel {
                min-height: 280px;
                padding: 100px 32px 40px;
                justify-content: flex-end;
            }
            .bp-logo { position: absolute; top: 28px; left: 32px; margin: 0; }
            .bp-features { display: none; }
            .form-panel { padding: 40px 32px; }
        }
        @media (max-width: 500px) {
            .brand-panel { display: none; }
            .form-panel { min-height: 100vh; padding: 32px 24px; }
            .mobile-brand { display: flex; }
            .form-heading { font-size: 26px; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>
<main class="auth-page">

    {{-- ═══ Left: Branding ═══ --}}
    <section class="brand-panel" aria-label="Karibu PangaNyumba">
        <a href="{{ url('/') }}" class="bp-logo" aria-label="PangaNyumba — ukurasa wa mwanzo">
            <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="41" stroke="url(#g1)" stroke-width="7"/>
                <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                      stroke="url(#g1)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="g1" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FCD34D"/>
                        <stop offset=".5" stop-color="#D97706"/>
                        <stop offset="1" stop-color="#92400E"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="bp-logo-name">Panga<span>Nyumba</span></span>
        </a>

        <p class="bp-eyebrow">Huduma za makazi kidijitali</p>
        <h1 class="bp-heading">Nyumba sahihi,<br>maamuzi sahihi.</h1>
        <p class="bp-desc">PangaNyumba huunganisha wapangaji, wamiliki na mawakala ili kurahisisha kutafuta, kutangaza na kusimamia nyumba kwa uaminifu.</p>
        <div class="bp-features">
            <a href="{{ route('public.properties', ['category' => 'houses']) }}">🏠 Tazama nyumba</a>
            <a href="{{ route('public.properties', ['category' => 'plots']) }}">🌿 Tazama viwanja</a>
            <a href="{{ url('/') }}#huduma">Huduma zetu</a>
        </div>
    </section>

    {{-- ═══ Right: Form ═══ --}}
    <section class="form-panel">
        <div class="form-wrap">

            {{-- Mobile logo (hidden on desktop) --}}
            <a href="{{ url('/') }}" class="mobile-brand" aria-label="Rudi nyumbani">
                <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <circle cx="50" cy="50" r="41" stroke="#D97706" stroke-width="7"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                          stroke="#D97706" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="mobile-brand-name">Panga<span>Nyumba</span></span>
            </a>

            <p class="form-eyebrow">Karibu tena</p>
            <h2 class="form-heading">Ingia kwenye akaunti yako</h2>
            <p class="form-sub">Endelea kusimamia nyumba, viwanja na maombi yako.</p>

            {{-- Flash Messages --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert" aria-live="polite">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            @if (session('status'))
                <div class="alert alert-info" role="alert">{{ session('status') }}</div>
            @endif
            @if (session('info'))
                <div class="alert alert-info" role="alert">{{ session('info') }}</div>
            @endif
            @if (session('warning'))
                <div class="alert alert-warn" role="alert">{{ session('warning') }}</div>
            @endif
            @if (session('session_expired') || request()->query('expired'))
                <div class="alert alert-warn" role="alert">
                    🔒 Kikao chako kimeisha muda — tafadhali ingia tena kwa usalama.
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" autocomplete="on" novalidate>
                @csrf

                {{-- Email --}}
                <div class="field">
                    <div class="field-label">
                        <label for="email">Barua pepe</label>
                    </div>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="mfano@barua.com"
                        aria-describedby="{{ $errors->has('email') ? 'email-err' : '' }}"
                    >
                    @error('email')
                        <span id="email-err" style="color:#b91c1c;font-size:13px;margin-top:5px;display:block" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <div class="field-label">
                        <label for="password">Nenosiri</label>
                        <a href="{{ route('password.request') }}" tabindex="-1">Umesahau nenosiri?</a>
                    </div>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Weka nenosiri lako"
                        >
                        <button
                            type="button"
                            class="pwd-toggle"
                            aria-label="Onyesha au ficha nenosiri"
                            data-target="password"
                        >
                            {{-- Eye icon (show) --}}
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            {{-- Eye-off icon (hide) --}}
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    Ingia kwenye PangaNyumba
                </button>
            </form>

            <p class="register-prompt">
                Huna akaunti? <a href="{{ route('register') }}">Jisajili sasa</a>
            </p>

            {{-- Contact Footer --}}
            <div class="form-footer">
                <p class="form-footer-title">Mawasiliano — PangaNyumba na Mwantex</p>
                <p class="form-footer-desc">Tunatoa msaada kupitia WhatsApp au mitandao ya kijamii.</p>
                <div class="social-row">
                    <a class="wa-link" href="https://wa.me/255763495509" target="_blank" rel="noopener noreferrer">
                        WhatsApp: 0763 495 509
                    </a>
                    <nav class="socials" aria-label="Mitandao ya kijamii">
                        <a href="https://www.instagram.com/m.t.mwantex/" target="_blank" rel="noopener" title="Instagram">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5Zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5ZM17.75 6a1.25 1.25 0 1 1-1.25 1.25A1.25 1.25 0 0 1 17.75 6Z"/></svg>
                        </a>
                        <a href="https://x.com/MTMwantex" target="_blank" rel="noopener" title="X (Twitter)">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-7.4L5.6 22H2.5l7.24-8.28L2.1 2h6.4l4.42 6.77L18.9 2Zm-1.09 18h1.72L7.57 3.9H5.72L17.81 20Z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/MTMwantex" target="_blank" rel="noopener" title="Facebook">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.03 1.79-4.7 4.53-4.7 1.31 0 2.69.24 2.69.24v2.97h-1.52c-1.49 0-1.96.93-1.96 1.89v2.26h3.34l-.53 3.49h-2.81V24C19.61 23.1 24 18.1 24 12.07Z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/in/m-t-mwantex" target="_blank" rel="noopener" title="LinkedIn">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5A2.5 2.5 0 1 1 0 3.5a2.5 2.5 0 0 1 4.98 0ZM.5 8h4.01v12H.5V8Zm6.52 0h3.84v1.64h.05c.54-1.01 1.85-2.08 3.81-2.08 4.07 0 4.82 2.68 4.82 6.17V20h-4.01v-5.56c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.15 1.45-2.15 2.94V20H7.02V8Z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@m.t.mwantex" target="_blank" rel="noopener" title="TikTok">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69A4.83 4.83 0 0 1 16.12 5v10.52a4.48 4.48 0 1 1-3.88-4.44v2.25a2.27 2.27 0 1 0 1.59 2.17V0h2.29a4.85 4.85 0 0 0 3.47 4.37v2.32Z"/></svg>
                        </a>
                    </nav>
                </div>
            </div>

        </div>
    </section>
</main>

<script>
    // Password visibility toggle
    document.querySelectorAll('.pwd-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            if (!input) return;
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.querySelector('.icon-eye').style.display     = isPassword ? 'none'  : '';
            this.querySelector('.icon-eye-off').style.display = isPassword ? ''      : 'none';
            this.setAttribute('aria-label', isPassword ? 'Ficha nenosiri' : 'Onyesha nenosiri');
        });
    });
</script>
</body>
</html>
