<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Thibitisha Barua Pepe — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy: #102238;
            --navy-mid: #193552;
            --gold: #d98205;
            --gold-light: #f6bd57;
            --gold-pale: #fffbf0;
            --ink: #172033;
            --muted: #5a6880;
            --border: #dce3ed;
            --bg: #f4f7fb;
            --success: #166534;
            --success-bg: #f0fdf4;
            --success-bd: #bbf7d0;
            --error: #991b1b;
            --error-bg: #fef2f2;
            --error-bd: #fecaca;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, "Instrument Sans", Arial, sans-serif; background: var(--bg); color: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }

        .verify-card {
            width: 100%; max-width: 440px;
            background: #fff; border: 1px solid var(--border);
            border-radius: 18px; box-shadow: 0 12px 40px rgba(16,34,56,.1);
            overflow: hidden;
        }

        .vc-header {
            background: linear-gradient(135deg, var(--navy), var(--navy-mid));
            padding: 36px 32px 28px; text-align: center; color: #fff;
        }
        .vc-logo { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 22px; text-decoration: none; color: #fff; font-size: 22px; font-weight: 900; }
        .vc-logo svg { width: 38px; height: 38px; }
        .vc-logo span { color: var(--gold-light); }
        .vc-icon { width: 64px; height: 64px; border-radius: 50%; background: rgba(246,189,87,.15); border: 2px solid rgba(246,189,87,.3); display: grid; place-items: center; margin: 0 auto 16px; }
        .vc-icon svg { width: 28px; height: 28px; color: var(--gold-light); }
        .vc-header h1 { font-size: 22px; font-weight: 800; margin: 0 0 6px; letter-spacing: -.5px; }
        .vc-header p { font-size: 14px; color: #9bbcd4; margin: 0; line-height: 1.6; }

        .vc-body { padding: 28px 32px 32px; }

        .email-box {
            background: var(--gold-pale); border: 1px solid rgba(217,130,5,.2);
            border-radius: 10px; padding: 14px 16px; margin-bottom: 22px;
            display: flex; align-items: center; gap: 10px; font-size: 14px;
        }
        .email-box svg { width: 18px; height: 18px; color: var(--gold); flex: 0 0 18px; }
        .email-box strong { color: var(--ink); font-weight: 700; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 18px; line-height: 1.55; }
        .alert-success { border: 1px solid var(--success-bd); background: var(--success-bg); color: var(--success); }
        .alert-info { border: 1px solid #bfdbfe; background: #eff6ff; color: #1d4ed8; }

        .btn-primary {
            width: 100%; height: 50px; border: none; border-radius: 11px;
            background: var(--navy); color: #fff; font: inherit; font-size: 15px; font-weight: 700;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 8px 20px rgba(16,34,56,.18); transition: background .2s, transform .18s;
        }
        .btn-primary:hover { background: var(--gold); transform: translateY(-2px); }
        .btn-primary svg { width: 17px; height: 17px; }

        .btn-logout {
            display: block; width: 100%; text-align: center; margin-top: 14px;
            padding: 11px; border: none; background: transparent; color: var(--muted);
            font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none;
            border-radius: 9px; transition: background .18s, color .18s;
        }
        .btn-logout:hover { background: var(--bg); color: var(--error); }

        .vc-footer { text-align: center; padding-top: 18px; border-top: 1px solid var(--border); margin-top: 18px; }
        .vc-footer a { font-size: 13px; color: var(--gold); font-weight: 700; text-decoration: none; }
        .vc-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <main class="verify-card" role="main">
        <div class="vc-header">
            <a href="{{ url('/') }}" class="vc-logo" aria-label="PangaNyumba">
                <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <circle cx="50" cy="50" r="41" stroke="url(#vg)" stroke-width="7"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#vg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs><linearGradient id="vg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
                </svg>
                Panga<span>Nyumba</span>
            </a>
            <div class="vc-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            <h1>Thibitisha Barua Pepe</h1>
            <p>Tumetuma kiungo cha uthibitishaji kwenye barua pepe yako.</p>
        </div>

        <div class="vc-body">
            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info" role="alert">{{ session('info') }}</div>
            @endif

            <div class="email-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>Tumetuma kiungo kwa: <strong>{{ auth()->user()->email }}</strong></span>
            </div>

            <p style="font-size:14px;color:var(--muted);line-height:1.7;margin:0 0 22px">
                Angalia inbox yako (pamoja na Spam/Junk) na bonyeza kiungo cha uthibitishaji.
                Kama hujapokea, unaweza kuomba kiungo kipya kwa kubonyeza kitufe hapa chini.
            </p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Tuma Kiungo Tena
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Toka kwenye akaunti</button>
            </form>

            <div class="vc-footer">
                <a href="{{ route('dashboard') }}">Rudi kwenye Dashibodi →</a>
            </div>
        </div>
    </main>
</body>
</html>
