<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Weka Nenosiri Jipya — PangaNyumba</title>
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
            min-height: 580px;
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

        /* Tips list */
        .illus-tips { margin: 24px 0 0; padding: 0; list-style: none; position: relative; }
        .illus-tips li {
            display: flex; align-items: center; gap: 10px;
            color: #dce8f4; font-size: 13.5px;
            margin-bottom: 10px;
        }
        .illus-tips li::before {
            content: "✓";
            flex: 0 0 20px; height: 20px;
            border-radius: 50%;
            background: rgba(74,222,128,.2);
            border: 1px solid rgba(74,222,128,.4);
            display: grid; place-items: center;
            color: #86efac;
            font-size: 10px; font-weight: 800;
        }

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
        .form-desc { color: var(--muted); font-size: 14px; line-height: 1.65; margin: 0 0 26px; }

        /* Alerts */
        .alert { margin-bottom: 20px; padding: 14px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
        .alert-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }

        /* Fields */
        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 14px; font-weight: 700; color: #334155; margin-bottom: 7px; }
        .field-err { font-size: 13px; color: #b91c1c; margin-top: 5px; display: block; }

        /* Input with toggle */
        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-wrap input {
            width: 100%; height: 50px;
            padding: 0 44px 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px; outline: none;
            background: #f8fafc; color: var(--ink);
            font: inherit; font-size: 15px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input-wrap input:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 3.5px rgba(217,130,5,.14);
        }
        .input-wrap input::placeholder { color: #9daab8; }
        .input-wrap input.is-invalid { border-color: #f87171; }

        .pwd-toggle {
            position: absolute; right: 0; top: 0; bottom: 0; width: 44px;
            display: grid; place-items: center;
            border: none; background: transparent;
            cursor: pointer; color: var(--muted);
            transition: color .18s;
        }
        .pwd-toggle:hover { color: var(--navy); }
        .pwd-toggle svg { width: 19px; height: 19px; pointer-events: none; }

        /* Strength bar */
        .pwd-strength { margin-top: 7px; }
        .pwd-strength-bar { height: 4px; border-radius: 2px; background: #e5e9f0; overflow: hidden; margin-bottom: 4px; }
        .pwd-strength-fill { height: 100%; border-radius: 2px; width: 0; transition: width .3s, background .3s; }
        .pwd-strength-label { font-size: 11.5px; color: var(--muted); }

        /* Submit */
        .btn-submit {
            width: 100%; height: 50px; margin-top: 6px;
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
            .illus-desc, .illus-tips { display: none; }
            .form-panel { padding: 36px 28px; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body>
<div class="page-wrap">

    {{-- ═══ Left: Illustration ═══ --}}
    <section class="illus-panel" aria-label="Badilisha nenosiri">
        <a href="{{ url('/') }}" class="illus-logo" aria-label="PangaNyumba — ukurasa wa mwanzo">
            <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="41" stroke="url(#g4)" stroke-width="7"/>
                <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z"
                      stroke="url(#g4)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="g4" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="illus-logo-name">Panga<span>Nyumba</span></span>
        </a>

        <div class="illus-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
        </div>

        <p class="illus-eyebrow">Badilisha nenosiri</p>
        <h1 class="illus-heading">Linda akaunti<br>yako vizuri.</h1>
        <p class="illus-desc">Weka nenosiri jipya imara ili kulinda akaunti yako ya PangaNyumba.</p>

        <ul class="illus-tips">
            <li>Tumia herufi kubwa na ndogo</li>
            <li>Jumuisha nambari angalau moja</li>
            <li>Weka ishara maalum (kama @, #, !)</li>
            <li>Angalau herufi 8 au zaidi</li>
        </ul>
    </section>

    {{-- ═══ Right: Form ═══ --}}
    <section class="form-panel">
        <div class="form-wrap">

            <p class="form-eyebrow">Hatua ya mwisho</p>
            <h2 class="form-heading">Weka nenosiri jipya</h2>
            <p class="form-desc">Nenosiri jipya lazima liwe tofauti na la zamani na liwe imara.</p>

            @if ($errors->any())
                <div class="alert alert-error" role="alert" aria-live="polite">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" novalidate>
                @csrf

                {{-- Hidden fields --}}
                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Email (readonly, pre-filled) --}}
                <div class="field">
                    <label for="email">Barua pepe yako</label>
                    <div class="input-wrap">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            required
                            autocomplete="email"
                            placeholder="mfano@barua.com"
                            class="@error('email') is-invalid @enderror"
                        >
                    </div>
                    @error('email') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- New Password --}}
                <div class="field">
                    <label for="password">Nenosiri jipya</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Angalau herufi 8"
                            minlength="8"
                            class="@error('password') is-invalid @enderror"
                        >
                        <button type="button" class="pwd-toggle" aria-label="Onyesha au ficha nenosiri" data-target="password">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    {{-- Strength bar --}}
                    <div class="pwd-strength" aria-live="polite">
                        <div class="pwd-strength-bar"><div class="pwd-strength-fill" id="pwd-fill"></div></div>
                        <span class="pwd-strength-label" id="pwd-label">Weka nenosiri angalau herufi 8</span>
                    </div>
                    @error('password') <span class="field-err" role="alert">{{ $message }}</span> @enderror
                </div>

                {{-- Confirm New Password --}}
                <div class="field">
                    <label for="password_confirmation">Rudia nenosiri jipya</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Rudia nenosiri jipya"
                            minlength="8"
                        >
                        <button type="button" class="pwd-toggle" aria-label="Onyesha au ficha nenosiri" data-target="password_confirmation">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    Badilisha Nenosiri
                </button>
            </form>

            <a href="{{ route('login') }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Rudi kwenye ukurasa wa kuingia
            </a>

        </div>
    </section>
</div>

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

    // ── Password strength ───────────────────────────────────
    var pwdInput = document.getElementById('password');
    var pwdFill  = document.getElementById('pwd-fill');
    var pwdLabel = document.getElementById('pwd-label');
    var levels = [
        { color: '#e5e9f0', label: 'Weka nenosiri angalau herufi 8', pct: '0%' },
        { color: '#f87171', label: 'Dhaifu sana',  pct: '20%' },
        { color: '#fb923c', label: 'Dhaifu',       pct: '40%' },
        { color: '#facc15', label: 'Ya wastani',   pct: '60%' },
        { color: '#4ade80', label: 'Nzuri',        pct: '80%' },
        { color: '#22c55e', label: '✓ Imara sana', pct: '100%' },
    ];
    if (pwdInput && pwdFill && pwdLabel) {
        pwdInput.addEventListener('input', function () {
            var v = this.value, score = 0;
            if (v.length >= 8)         score++;
            if (v.length >= 12)        score++;
            if (/[A-Z]/.test(v))      score++;
            if (/[0-9]/.test(v))      score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            var lvl = levels[score] || levels[0];
            pwdFill.style.width      = lvl.pct;
            pwdFill.style.background = lvl.color;
            pwdLabel.textContent     = lvl.label;
        });
    }

    // ── Confirm match ───────────────────────────────────────
    var pwdConf = document.getElementById('password_confirmation');
    if (pwdConf && pwdInput) {
        pwdConf.addEventListener('input', function () {
            this.style.borderColor = (this.value && this.value !== pwdInput.value) ? '#f87171' : '';
        });
    }
</script>
</body>
</html>
