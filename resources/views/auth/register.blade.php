<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Jisajili — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy:       #102238;
            --navy-mid:   #193552;
            --gold:       #d98205;
            --gold-light: #f6bd57;
            --ink:        #172033;
            --muted:      #5a6880;
            --border:     #dce3ed;
            --bg:         #f4f7fb;
            --success:    #166534;
            --success-bg: #f0fdf4;
            --success-bd: #bbf7d0;
            --error:      #991b1b;
            --error-bg:   #fef2f2;
            --error-bd:   #fecaca;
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

        /* ─── Left Brand Panel ───────────────────────────── */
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
            content: ""; position: absolute;
            width: 420px; height: 420px;
            top: -180px; right: -120px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.18);
            pointer-events: none;
        }
        .brand-panel::after {
            content: ""; position: absolute;
            width: 300px; height: 300px;
            bottom: -130px; left: -90px;
            border-radius: 50%;
            border: 1px solid rgba(246,189,87,.12);
            pointer-events: none;
        }
        .bp-logo {
            display: inline-flex; align-items: center; gap: 12px;
            text-decoration: none; color: #fff;
            margin-bottom: 52px; position: relative;
        }
        .bp-logo svg { width: 48px; height: 48px; flex: 0 0 48px; }
        .bp-logo-name { font-size: 26px; font-weight: 800; letter-spacing: -.6px; line-height: 1; }
        .bp-logo-name span { color: var(--gold-light); }
        .bp-eyebrow { color: var(--gold-light); font-size: 11px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; margin: 0 0 16px; position: relative; }
        .bp-heading { font-size: clamp(30px, 3vw, 46px); font-weight: 850; letter-spacing: -1.4px; line-height: 1.1; margin: 0 0 18px; position: relative; }
        .bp-desc { color: #cbd8e8; font-size: 15.5px; line-height: 1.8; max-width: 400px; margin: 0 0 32px; position: relative; }
        .bp-steps { list-style: none; padding: 0; margin: 0; position: relative; }
        .bp-steps li {
            display: flex; align-items: flex-start; gap: 12px;
            color: #dce8f4; font-size: 14px; line-height: 1.55;
            margin-bottom: 14px;
        }
        .bp-step-num {
            flex: 0 0 26px; height: 26px;
            border-radius: 50%;
            background: rgba(246,189,87,.2);
            border: 1px solid rgba(246,189,87,.35);
            color: var(--gold-light);
            font-size: 11px; font-weight: 800;
            display: grid; place-items: center;
        }

        /* ─── Right Form Panel ───────────────────────────── */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: #fff;
            overflow-y: auto;
        }
        .form-wrap { width: 100%; max-width: 420px; }

        .mobile-brand {
            display: none; align-items: center; gap: 10px;
            margin-bottom: 36px; text-decoration: none; color: var(--navy);
        }
        .mobile-brand svg { width: 40px; height: 40px; }
        .mobile-brand-name { font-size: 22px; font-weight: 800; letter-spacing: -.5px; }
        .mobile-brand-name span { color: var(--gold); }

        .form-eyebrow { color: var(--gold); font-size: 11px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; margin: 0 0 10px; }
        .form-heading { font-size: 28px; font-weight: 800; letter-spacing: -.7px; margin: 0 0 6px; color: var(--ink); }
        .form-sub { color: var(--muted); font-size: 14.5px; line-height: 1.6; margin: 0 0 26px; }

        /* Alert boxes */
        .alert { margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
        .alert-error { border: 1px solid var(--error-bd); background: var(--error-bg); color: var(--error); }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }
        .alert-success { border: 1px solid var(--success-bd); background: var(--success-bg); color: var(--success); }

        /* Fields */
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13.5px; font-weight: 700; color: #334155; margin-bottom: 7px; }
        .field-hint { font-size: 12px; color: var(--muted); margin-top: 5px; line-height: 1.5; }
        .field-err { font-size: 12.5px; color: #b91c1c; margin-top: 5px; display: block; }

        /* Row: two columns */
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Base input styling */
        .input-base {
            width: 100%; height: 48px;
            padding: 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px; outline: none;
            background: #f8fafc; color: var(--ink);
            font: inherit; font-size: 14.5px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input-base:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 3.5px rgba(217,130,5,.14);
        }
        .input-base::placeholder { color: #9daab8; }
        .input-base.is-invalid { border-color: #f87171; }

        select.input-base { appearance: none; cursor: pointer; padding-right: 36px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 12px center; background-size: 18px;
        }

        /* Password wrapper */
        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-wrap .input-base { padding-right: 44px; }
        .pwd-toggle {
            position: absolute; right: 0; top: 0; bottom: 0; width: 44px;
            display: grid; place-items: center;
            border: none; background: transparent;
            cursor: pointer; color: var(--muted);
            transition: color .18s;
        }
        .pwd-toggle:hover { color: var(--navy); }
        .pwd-toggle svg { width: 19px; height: 19px; pointer-events: none; }

        /* Password strength bar */
        .pwd-strength { margin-top: 7px; }
        .pwd-strength-bar {
            height: 4px; border-radius: 2px; background: #e5e9f0;
            overflow: hidden; margin-bottom: 4px;
        }
        .pwd-strength-fill {
            height: 100%; border-radius: 2px;
            width: 0; transition: width .3s, background .3s;
        }
        .pwd-strength-label { font-size: 11.5px; color: var(--muted); }

        /* Submit */
        .btn-submit {
            width: 100%; height: 50px; margin-top: 8px;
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

        .login-prompt { text-align: center; color: var(--muted); font-size: 14px; margin: 20px 0 0; }
        .login-prompt a { color: var(--gold); font-weight: 700; text-decoration: none; }
        .login-prompt a:hover { text-decoration: underline; }

        .form-note { text-align: center; font-size: 12.5px; color: #8a97a8; margin-top: 14px; line-height: 1.55; }

        /* ─── Responsive ─────────────────────────────────── */
        @media (max-width: 900px) {
            .auth-page { grid-template-columns: 1fr; }
            .brand-panel { min-height: 240px; padding: 100px 32px 36px; justify-content: flex-end; }
            .bp-logo { position: absolute; top: 28px; left: 32px; margin: 0; }
            .bp-steps { display: none; }
            .form-panel { padding: 40px 32px; }
        }
        @media (max-width: 520px) {
            .brand-panel { display: none; }
            .form-panel { min-height: 100vh; padding: 28px 20px; }
            .mobile-brand { display: flex; }
            .field-row { grid-template-columns: 1fr; }
            .form-heading { font-size: 24px; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body>
<main class="auth-page">

    {{-- ═══ Left: Branding ═══ --}}
    <section class="brand-panel" aria-label="Kuhusu PangaNyumba">
        <a href="{{ url('/') }}" class="bp-logo" aria-label="PangaNyumba — ukurasa wa mwanzo">
            <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="41" stroke="url(#g2)" stroke-width="7"/>
                <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                      stroke="url(#g2)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="g2" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="bp-logo-name">Panga<span>Nyumba</span></span>
        </a>

        <p class="bp-eyebrow">Jiunge leo</p>
        <h1 class="bp-heading">Akaunti yako,<br>fursa zako.</h1>
        <p class="bp-desc">Jisajili kwa dakika chache na uanze kutumia mfumo wote wa PangaNyumba — kutangaza, kutafuta, na kusimamia mali yako.</p>

        <ul class="bp-steps">
            <li><span class="bp-step-num">1</span>Jaza fomu ya usajili na taarifa zako sahihi.</li>
            <li><span class="bp-step-num">2</span>Chagua aina ya akaunti: Mpangaji, Mmiliki, au Wakala.</li>
            <li><span class="bp-step-num">3</span>Ingia mara moja na uanze kutumia huduma za PangaNyumba.</li>
        </ul>
    </section>

    {{-- ═══ Right: Form ═══ --}}
    <section class="form-panel">
        <div class="form-wrap">

            {{-- Mobile logo --}}
            <a href="{{ url('/') }}" class="mobile-brand">
                <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <circle cx="50" cy="50" r="41" stroke="#D97706" stroke-width="7"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                          stroke="#D97706" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="mobile-brand-name">Panga<span>Nyumba</span></span>
            </a>

            <p class="form-eyebrow">Usajili mpya</p>
            <h2 class="form-heading">Tengeneza akaunti yako</h2>
            <p class="form-sub">Jaza taarifa zako zote kisha bonyeza kujisajili.</p>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert" aria-live="polite">
                    <strong>Tafadhali rekebisha makosa yafuatayo:</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                {{-- Name --}}
                <div class="field">
                    <label for="name">Jina kamili</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="input-base @error('name') is-invalid @enderror"
                        required autofocus autocomplete="name"
                        placeholder="Jina lako kamili"
                        maxlength="255"
                    >
                    @error('name') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- Email --}}
                <div class="field">
                    <label for="email">Barua pepe</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="input-base @error('email') is-invalid @enderror"
                        required autocomplete="email"
                        placeholder="mfano@barua.com"
                    >
                    @error('email') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- Phone --}}
                <div class="field">
                    <label for="phone">Namba ya simu</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="input-base @error('phone') is-invalid @enderror"
                        required autocomplete="tel"
                        placeholder="0712 345 678 au +255712345678"
                    >
                    @error('phone')
                        <span class="field-err" role="alert">{{ $message }}</span>
                    @else
                        <span class="field-hint">Namba halali ya Tanzania (Vodacom, Airtel, TTCL, Halotel, nk.).</span>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="field">
                    <label for="role">Aina ya akaunti</label>
                    <select
                        id="role"
                        name="role"
                        class="input-base @error('role') is-invalid @enderror"
                        required
                    >
                        <option value="" disabled @selected(!old('role'))>— Chagua aina yako —</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role') === $role->name)>
                                @switch($role->name)
                                    @case('tenant')  🏠 Mpangaji — Natafuta nyumba @break
                                    @case('owner')   🏢 Mmiliki — Nina mali za kutangaza @break
                                    @case('agent')   🤝 Wakala — Nahusika na manunuzi/upangaji @break
                                    @default {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                @endswitch
                            </option>
                        @endforeach
                    </select>
                    @error('role') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Nenosiri</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="input-base @error('password') is-invalid @enderror"
                            required autocomplete="new-password"
                            placeholder="Angalau herufi 8"
                            minlength="8"
                        >
                        <button type="button" class="pwd-toggle" aria-label="Onyesha au ficha nenosiri" data-target="password">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    {{-- Strength indicator --}}
                    <div class="pwd-strength" id="pwd-strength-wrap" aria-live="polite">
                        <div class="pwd-strength-bar"><div class="pwd-strength-fill" id="pwd-fill"></div></div>
                        <span class="pwd-strength-label" id="pwd-label">Weka nenosiri angalau herufi 8</span>
                    </div>
                    @error('password') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="field">
                    <label for="password_confirmation">Rudia nenosiri</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="input-base"
                            required autocomplete="new-password"
                            placeholder="Rudia nenosiri lako"
                            minlength="8"
                        >
                        <button type="button" class="pwd-toggle" aria-label="Onyesha au ficha nenosiri" data-target="password_confirmation">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Tengeneza Akaunti
                </button>
            </form>

            <p class="login-prompt">
                Tayari una akaunti? <a href="{{ route('login') }}">Ingia hapa</a>
            </p>
            <p class="form-note">
                Baada ya kujisajili utapokea ujumbe wa SMS kukukaribisha kwenye PangaNyumba.
            </p>

        </div>
    </section>
</main>

<script>
    // ── Password visibility toggle ──────────────────────────
    document.querySelectorAll('.pwd-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.querySelector('.icon-eye').style.display     = show ? 'none' : '';
            this.querySelector('.icon-eye-off').style.display = show ? ''     : 'none';
            this.setAttribute('aria-label', show ? 'Ficha nenosiri' : 'Onyesha nenosiri');
        });
    });

    // ── Password strength indicator ────────────────────────
    var pwdInput  = document.getElementById('password');
    var pwdFill   = document.getElementById('pwd-fill');
    var pwdLabel  = document.getElementById('pwd-label');

    var levels = [
        { score: 0,  color: '#e5e9f0', label: 'Weka nenosiri angalau herufi 8', pct: '0%' },
        { score: 1,  color: '#f87171', label: 'Dhaifu sana',  pct: '20%' },
        { score: 2,  color: '#fb923c', label: 'Dhaifu',       pct: '40%' },
        { score: 3,  color: '#facc15', label: 'Ya wastani',   pct: '60%' },
        { score: 4,  color: '#4ade80', label: 'Nzuri',        pct: '80%' },
        { score: 5,  color: '#22c55e', label: '✓ Imara sana', pct: '100%' },
    ];

    if (pwdInput && pwdFill && pwdLabel) {
        pwdInput.addEventListener('input', function () {
            var v = this.value;
            var score = 0;
            if (v.length >= 8)  score++;
            if (v.length >= 12) score++;
            if (/[A-Z]/.test(v)) score++;
            if (/[0-9]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            var lvl = levels[score] || levels[0];
            pwdFill.style.width      = lvl.pct;
            pwdFill.style.background = lvl.color;
            pwdLabel.textContent     = lvl.label;
        });
    }

    // ── Confirm password match hint ────────────────────────
    var pwdConfirm = document.getElementById('password_confirmation');
    if (pwdConfirm && pwdInput) {
        pwdConfirm.addEventListener('input', function () {
            if (this.value && this.value !== pwdInput.value) {
                this.style.borderColor = '#f87171';
            } else {
                this.style.borderColor = '';
            }
        });
    }
</script>
</body>
</html>
