<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PangaNyumba — Tafuta na upange nyumba, viwanja na ofisi Tanzania. Rahisi, salama, haraka.">
    <meta name="theme-color" content="#102238">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="PangaNyumba">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <title>PangaNyumba — Makazi Tanzania</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --navy:#102238; --navy2:#193552; --navy3:#0d1c2e;
            --gold:#d98205; --gold2:#f6bd57; --gold3:#fef3dc;
            --ink:#172033; --muted:#5a6880; --border:#dce3ed;
            --soft:#f4f7fb; --white:#fff;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:Inter,"Instrument Sans","Segoe UI",system-ui,Arial,sans-serif;color:var(--ink);background:var(--white);-webkit-font-smoothing:antialiased}
        a{text-decoration:none;color:inherit}
        img{max-width:100%;display:block}

        /* ── NAV ─────────────────────────────────── */
        .nav{position:sticky;top:0;z-index:50;background:var(--navy);border-bottom:1px solid rgba(255,255,255,.07)}
        .nav-wrap{max-width:1200px;margin:0 auto;padding:0 24px;height:62px;display:flex;align-items:center;justify-content:space-between;gap:16px}
        .nav-brand{display:flex;align-items:center;gap:9px;color:#fff;font-size:20px;font-weight:900;letter-spacing:-.4px}
        .nav-brand svg{width:32px;height:32px;flex:0 0 32px}
        .nav-brand span{color:var(--gold2)}
        .nav-links{display:flex;align-items:center;gap:2px}
        .nav-link{color:#b8cfe0;font-size:13.5px;font-weight:600;padding:7px 11px;border-radius:7px;transition:background .15s,color .15s}
        .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-btn{background:var(--gold);color:var(--navy);font-size:13.5px;font-weight:800;padding:8px 18px;border-radius:8px;transition:background .15s;border:none;cursor:pointer}
        .nav-btn:hover{background:var(--gold2)}
        .nav-btn-out{color:#fff;border:1.5px solid rgba(255,255,255,.22);font-size:13.5px;font-weight:700;padding:7px 16px;border-radius:8px;transition:background .15s}
        .nav-btn-out:hover{background:rgba(255,255,255,.08)}
        .hamburger{display:none;width:36px;height:36px;border-radius:7px;border:none;background:rgba(255,255,255,.08);cursor:pointer;align-items:center;justify-content:center}
        .hamburger svg{width:18px;height:18px;color:#fff}
        .mob-nav{display:none;background:var(--navy3);border-top:1px solid rgba(255,255,255,.07);padding:14px 24px 18px}
        .mob-nav.open{display:block}
        .mob-nav a{display:block;color:#b8cfe0;font-size:14px;font-weight:600;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.06)}
        .mob-nav a:last-child{border:none}
        .mob-cta{margin-top:10px;display:block;text-align:center;background:var(--gold);color:var(--navy);font-weight:800;padding:11px;border-radius:9px}

        /* ── HERO ────────────────────────────────── */
        .hero{
            min-height:580px;display:flex;align-items:center;
            background:linear-gradient(135deg,rgba(8,18,30,.96) 0%,rgba(14,30,52,.85) 50%,rgba(8,18,30,.65) 100%),
                url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=80') center/cover no-repeat;
            color:#fff;position:relative;overflow:hidden;
        }
        .hero::after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at 75% 50%,rgba(217,130,5,.1),transparent 60%);pointer-events:none}
        .hero-wrap{max-width:1200px;margin:0 auto;padding:72px 24px 90px;position:relative;z-index:1;display:grid;grid-template-columns:1fr 380px;gap:56px;align-items:center}

        /* Left: headline */
        .hero-pill{display:inline-flex;align-items:center;gap:7px;padding:6px 13px;border-radius:50rem;border:1px solid rgba(246,189,87,.28);background:rgba(246,189,87,.08);color:var(--gold2);font-size:12px;font-weight:700;margin-bottom:20px}
        .hero-pill svg{width:12px;height:12px}
        .hero h1{font-size:clamp(2.2rem,4.8vw,3.8rem);font-weight:900;letter-spacing:-1.8px;line-height:1.08;margin-bottom:16px}
        .hero h1 em{font-style:normal;color:var(--gold2)}
        .hero-sub{font-size:15.5px;color:#b8cfe0;line-height:1.7;margin-bottom:28px;max-width:480px}
        .hero-btns{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:36px}
        .btn-primary{display:inline-flex;align-items:center;gap:7px;padding:13px 24px;border-radius:10px;background:var(--gold);color:var(--ink);font-weight:800;font-size:15px;border:none;cursor:pointer;transition:background .18s,transform .15s;box-shadow:0 6px 20px rgba(217,130,5,.3)}
        .btn-primary:hover{background:var(--gold2);transform:translateY(-2px)}
        .btn-outline{display:inline-flex;align-items:center;gap:7px;padding:12px 22px;border-radius:10px;border:1.5px solid rgba(255,255,255,.25);color:#fff;font-weight:700;font-size:15px;transition:background .15s}
        .btn-outline:hover{background:rgba(255,255,255,.08)}
        .hero-nums{display:flex;gap:24px;padding-top:28px;border-top:1px solid rgba(255,255,255,.1)}
        .hn-val{font-size:24px;font-weight:900;color:var(--gold2);letter-spacing:-.5px}
        .hn-lbl{font-size:12px;color:#8aaec4;font-weight:600;margin-top:2px}

        /* Right: login card */
        .login-card{background:rgba(255,255,255,.97);border-radius:18px;padding:28px;box-shadow:0 20px 56px rgba(0,0,0,.2)}
        .lc-head{text-align:center;margin-bottom:20px}
        .lc-logo{display:inline-flex;align-items:center;gap:8px;color:var(--navy);font-size:17px;font-weight:900;margin-bottom:10px}
        .lc-logo svg{width:28px;height:28px}
        .lc-logo span{color:var(--gold)}
        .lc-title{font-size:17px;font-weight:800;color:var(--navy);margin-bottom:3px}
        .lc-sub{font-size:12.5px;color:var(--muted)}
        .lc-flash{padding:10px 13px;border-radius:8px;font-size:13px;margin-bottom:14px}
        .lc-err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
        .lc-ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
        .lc-field{margin-bottom:13px}
        .lc-field label{display:block;font-size:12px;font-weight:700;color:#334155;margin-bottom:5px}
        .lc-field-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:5px}
        .lc-forget{font-size:11.5px;color:var(--gold);font-weight:700}
        .lc-forget:hover{text-decoration:underline}
        .lc-input{width:100%;height:44px;padding:0 13px;border:1.5px solid var(--border);border-radius:9px;outline:none;font:inherit;font-size:14px;color:var(--ink);background:#f8fafc;transition:border-color .15s}
        .lc-input:focus{border-color:var(--gold);background:#fff}
        .lc-input::placeholder{color:#9daab8}
        .lc-submit{width:100%;height:46px;border:none;border-radius:9px;background:var(--navy);color:#fff;font:800 15px Inter,Arial,sans-serif;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;transition:background .18s;margin-top:4px}
        .lc-submit:hover{background:var(--gold)}
        .lc-footer{text-align:center;margin-top:16px;padding-top:14px;border-top:1px solid #f0f4f8;font-size:13px;color:var(--muted)}
        .lc-footer a{color:var(--gold);font-weight:700}

        /* Logged-in state in hero */
        .hero-auth{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:24px}
        .ha-title{font-size:18px;font-weight:800;margin-bottom:8px}
        .ha-sub{font-size:14px;color:#9bbcd4;margin-bottom:20px}
        .ha-btn{display:flex;flex-direction:column;gap:9px}
        .ha-btn a{display:flex;align-items:center;gap:9px;padding:11px 14px;border-radius:9px;font-size:13.5px;font-weight:700;transition:background .15s}
        .ha-btn .ha-primary{background:var(--gold);color:var(--ink)}
        .ha-btn .ha-primary:hover{background:var(--gold2)}
        .ha-btn .ha-sec{background:rgba(255,255,255,.08);color:#c8dbe8;border:1px solid rgba(255,255,255,.12)}
        .ha-btn .ha-sec:hover{background:rgba(255,255,255,.14)}

        /* ── SEARCH ──────────────────────────────── */
        .search-band{background:var(--white);border-bottom:1px solid var(--border);box-shadow:0 4px 20px rgba(16,34,56,.08);position:relative;z-index:10}
        .search-inner{max-width:1200px;margin:0 auto;padding:18px 24px}
        .search-form{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end}
        .sf-lbl{display:block;font-size:11px;font-weight:700;color:var(--muted);margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em}
        .sf-inp{width:100%;height:44px;padding:0 13px;border:1.5px solid var(--border);border-radius:9px;outline:none;font:inherit;font-size:14px;background:#f8fafc;transition:border-color .15s}
        .sf-inp:focus{border-color:var(--gold);background:#fff}
        .sf-inp::placeholder{color:#9daab8}
        select.sf-inp{appearance:none;cursor:pointer;padding-right:32px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:14px}
        .sf-btn{height:44px;padding:0 20px;border-radius:9px;border:none;background:var(--navy);color:#fff;font:700 14px Inter,Arial,sans-serif;cursor:pointer;display:flex;align-items:center;gap:6px;white-space:nowrap;transition:background .15s}
        .sf-btn:hover{background:var(--gold)}

        /* ── LISTINGS ────────────────────────────── */
        .section{padding:60px 24px}
        .section-soft{background:var(--soft)}
        .wrap{max-width:1200px;margin:0 auto}
        .sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:36px;flex-wrap:wrap}
        .sec-title{font-size:clamp(1.6rem,2.8vw,2.2rem);font-weight:900;letter-spacing:-1px;color:var(--navy)}
        .sec-link{display:inline-flex;align-items:center;gap:5px;font-size:13.5px;font-weight:700;color:var(--gold);white-space:nowrap}
        .sec-link:hover{text-decoration:underline}

        .prop-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .prop-card{background:var(--white);border:1px solid var(--border);border-radius:16px;overflow:hidden;text-decoration:none;color:var(--ink);display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s}
        .prop-card:hover{box-shadow:0 12px 32px rgba(16,34,56,.1);transform:translateY(-3px)}
        .prop-img{position:relative;height:200px;background:linear-gradient(135deg,#dce3ed,#c8d4e8);overflow:hidden}
        .prop-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
        .prop-card:hover .prop-img img{transform:scale(1.04)}
        .prop-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;color:#9bacc0;font-size:12px}
        .prop-ph svg{width:36px;height:36px;opacity:.3}
        .prop-chip{position:absolute;bottom:10px;right:10px;padding:3px 9px;border-radius:50rem;background:rgba(16,34,56,.78);color:var(--gold2);font-size:10.5px;font-weight:700;backdrop-filter:blur(4px)}
        .prop-new{position:absolute;top:10px;left:10px;padding:3px 9px;border-radius:50rem;background:var(--gold);color:var(--ink);font-size:10.5px;font-weight:800}
        .prop-body{padding:16px 18px;flex:1;display:flex;flex-direction:column}
        .prop-name{font-size:15px;font-weight:800;color:var(--ink);margin-bottom:4px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical}
        .prop-loc{font-size:12.5px;color:var(--muted);display:flex;align-items:center;gap:3px;margin-bottom:10px}
        .prop-loc svg{width:12px;height:12px;flex:0 0 12px}
        .prop-feats{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:10px}
        .prop-feat{font-size:11.5px;color:var(--muted);background:var(--soft);border-radius:5px;padding:2px 7px}
        .prop-foot{display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:11px;border-top:1px solid var(--border)}
        .prop-price{font-size:17px;font-weight:900;color:var(--navy);letter-spacing:-.4px}
        .prop-price small{font-size:10.5px;font-weight:600;color:var(--muted);display:block}
        .prop-go{width:30px;height:30px;border-radius:50%;background:var(--navy);display:grid;place-items:center;transition:background .18s}
        .prop-card:hover .prop-go{background:var(--gold)}
        .prop-go svg{width:13px;height:13px;color:#fff}
        .prop-empty{text-align:center;padding:52px 24px;background:var(--white);border:1px dashed var(--border);border-radius:16px}
        .prop-empty .ei{font-size:48px;margin-bottom:12px}
        .prop-empty p{color:var(--muted);font-size:14px;margin-bottom:18px}

        /* ── FEATURES ────────────────────────────── */
        .feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .feat{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:24px;transition:box-shadow .2s}
        .feat:hover{box-shadow:0 8px 24px rgba(16,34,56,.07)}
        .feat-ic{width:46px;height:46px;border-radius:12px;background:var(--gold3);color:var(--gold);display:grid;place-items:center;margin-bottom:14px}
        .feat-ic svg{width:22px;height:22px}
        .feat h3{font-size:15px;font-weight:800;color:var(--navy);margin-bottom:7px}
        .feat p{font-size:13.5px;color:var(--muted);line-height:1.7}

        /* ── STEPS ───────────────────────────────── */
        .steps{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;counter-reset:steps}
        .step{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:24px;position:relative}
        .step-n{font-size:40px;font-weight:900;color:var(--border);line-height:1;margin-bottom:12px;letter-spacing:-2px}
        .step h3{font-size:15px;font-weight:800;color:var(--navy);margin-bottom:7px}
        .step p{font-size:13.5px;color:var(--muted);line-height:1.7}
        .step-arr{position:absolute;top:28px;right:-14px;width:28px;height:2px;background:var(--border)}

        /* ── FOOTER ──────────────────────────────── */
        .footer{background:#070f18;color:#7a8f9b;padding:48px 24px 28px}
        .footer-wrap{max-width:1200px;margin:0 auto}
        .footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:36px;margin-bottom:40px}
        .footer-brand{display:flex;align-items:center;gap:9px;color:#fff;font-size:18px;font-weight:900;margin-bottom:12px}
        .footer-brand span{color:var(--gold2)}
        .footer-brand svg{width:28px;height:28px}
        .footer-desc{font-size:13.5px;line-height:1.7;color:#566d7a;max-width:280px}
        .footer-col h4{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#fff;margin-bottom:14px}
        .footer-col a{display:block;font-size:13.5px;color:#566d7a;margin-bottom:8px;transition:color .15s}
        .footer-col a:hover{color:var(--gold2)}
        .footer-socials{display:flex;gap:8px;margin-top:16px}
        .soc{width:34px;height:34px;border-radius:8px;border:1px solid rgba(255,255,255,.1);display:grid;place-items:center;color:#566d7a;transition:background .15s,color .15s}
        .soc:hover{background:var(--gold);color:var(--navy);border-color:var(--gold)}
        .soc svg{width:15px;height:15px;fill:currentColor}
        .footer-bot{border-top:1px solid rgba(255,255,255,.07);padding-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;font-size:12.5px}
        .footer-bot a{color:var(--gold2)}

        /* ── RESPONSIVE ──────────────────────────── */
        @media(max-width:980px){
            .hero-wrap{grid-template-columns:1fr;gap:32px}
            .login-card,.hero-auth{max-width:420px}
            .prop-grid,.feat-grid,.steps,.footer-top{grid-template-columns:1fr 1fr}
            .search-form{grid-template-columns:1fr 1fr}
            .trust-row{grid-template-columns:1fr 1fr}
        }
        @media(max-width:680px){
            .nav-links{display:none} .hamburger{display:flex}
            .hero{min-height:auto}
            .hero-wrap{padding:48px 20px 56px;grid-template-columns:1fr}
            .login-card,.hero-auth{max-width:100%}
            .prop-grid,.feat-grid,.steps{grid-template-columns:1fr}
            .search-form{grid-template-columns:1fr;gap:8px}
            .footer-top{grid-template-columns:1fr}
            .section{padding:44px 20px}
        }
        @media(prefers-reduced-motion:reduce){*{transition:none!important}}
    </style>
</head>
<body>

{{-- ═══ NAVBAR ═══ --}}
<nav class="nav">
    <div class="nav-wrap">
        <a href="{{ route('home') }}" class="nav-brand">
            <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="41" stroke="url(#ng)" stroke-width="7"/>
                <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#ng)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs><linearGradient id="ng" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
            </svg>
            Panga<span>Nyumba</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('public.properties') }}" class="nav-link">Matangazo</a>
            <a href="#jinsi" class="nav-link">Jinsi Inavyofanya Kazi</a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-btn">Dashibodi →</a>
            @else
                <a href="{{ route('login') }}" class="nav-btn-out">Ingia</a>
                <a href="{{ route('register') }}" class="nav-btn">Jisajili Bure</a>
            @endauth
        </div>
        <button class="hamburger" id="ham" aria-label="Menyu" onclick="toggleMob()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
    </div>
    <div class="mob-nav" id="mob-nav">
        <a href="{{ route('public.properties') }}">Matangazo</a>
        <a href="#jinsi">Jinsi Inavyofanya Kazi</a>
        @auth
            <a href="{{ route('dashboard') }}" class="mob-cta">Dashibodi →</a>
        @else
            <a href="{{ route('login') }}">Ingia</a>
            <a href="{{ route('register') }}" class="mob-cta">Jisajili Bure</a>
        @endauth
    </div>
</nav>

{{-- ═══ HERO ═══ --}}
<section class="hero">
    <div class="hero-wrap">

        {{-- Left --}}
        <div>
            <div class="hero-pill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                Jukwaa la makazi Tanzania
            </div>
            <h1>Nyumba bora,<br><em>mahali pamoja.</em></h1>
            <p class="hero-sub">Tafuta, panga na simamia nyumba, viwanja na ofisi Tanzania kwa urahisi na usalama.</p>
            <div class="hero-btns">
                <a href="{{ route('public.properties') }}" class="btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Angalia Matangazo
                </a>
                @guest
                <a href="{{ route('register') }}" class="btn-outline">Tangaza Mali Yako</a>
                @endguest
            </div>
            <div class="hero-nums">
                <div><div class="hn-val">500+</div><div class="hn-lbl">Mali zilizotangazwa</div></div>
                <div><div class="hn-val">1,200+</div><div class="hn-lbl">Watumiaji</div></div>
                <div><div class="hn-val">9</div><div class="hn-lbl">Njia za malipo</div></div>
            </div>
        </div>

        {{-- Right: Login or Welcome --}}
        @guest
        <div class="login-card">
            <div class="lc-head">
                <div class="lc-logo">
                    <svg viewBox="0 0 100 100" fill="none" width="28" height="28"><circle cx="50" cy="50" r="41" stroke="url(#lcg)" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#lcg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="lcg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs></svg>
                    Panga<span>Nyumba</span>
                </div>
                <div class="lc-title">Ingia kwenye akaunti yako</div>
                <div class="lc-sub">Au <a href="{{ route('register') }}" style="color:var(--gold);font-weight:700">jisajili bure</a> ukiwa mpya</div>
            </div>

            @if(session('success'))
                <div class="lc-flash lc-ok">✅ {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="lc-flash lc-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" autocomplete="on">
                @csrf
                <div class="lc-field">
                    <label for="lc_email">Barua pepe</label>
                    <input type="email" id="lc_email" name="email" class="lc-input"
                        value="{{ old('email') }}" required autofocus autocomplete="email"
                        placeholder="mfano@barua.com">
                </div>
                <div class="lc-field">
                    <div class="lc-field-row">
                        <label for="lc_pass">Nenosiri</label>
                        <a href="{{ route('password.request') }}" class="lc-forget">Umesahau?</a>
                    </div>
                    <input type="password" id="lc_pass" name="password" class="lc-input"
                        required autocomplete="current-password" placeholder="••••••••">
                </div>
                <button type="submit" class="lc-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    Ingia
                </button>
            </form>
            <div class="lc-footer">
                Huna akaunti? <a href="{{ route('register') }}">Jisajili Bure →</a>
            </div>
        </div>
        @else
        <div class="hero-auth">
            <div class="ha-title">Karibu, {{ auth()->user()->name }}! 👋</div>
            <div class="ha-sub">Uko logged in. Endelea kusimamia mali, maombi na malipo yako.</div>
            <div class="ha-btn">
                <a href="{{ route('dashboard') }}" class="ha-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                    Nenda Dashibodini
                </a>
                <a href="{{ route('public.properties') }}" class="ha-sec">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Angalia Matangazo
                </a>
            </div>
        </div>
        @endguest
    </div>
</section>

{{-- ═══ SEARCH BAND ═══ --}}
<div class="search-band">
    <div class="search-inner">
        <form action="{{ route('public.properties') }}" method="GET" novalidate>
            <div class="search-form">
                <div>
                    <label class="sf-lbl" for="sf-s">Tafuta mali</label>
                    <input type="search" id="sf-s" name="search" class="sf-inp" value="{{ request('search') }}" placeholder="Eneo, jina au aina ya mali…">
                </div>
                <div>
                    <label class="sf-lbl" for="sf-t">Aina</label>
                    <select id="sf-t" name="category" class="sf-inp">
                        <option value="">Zote</option>
                        <option value="houses">Nyumba / Vyumba</option>
                        <option value="plots">Viwanja</option>
                    </select>
                </div>
                <div>
                    <label class="sf-lbl" for="sf-p">Bei ya juu</label>
                    <select id="sf-p" name="max_price" class="sf-inp">
                        <option value="">Bei yoyote</option>
                        <option value="150000">Hadi 150,000</option>
                        <option value="300000">Hadi 300,000</option>
                        <option value="500000">Hadi 500,000</option>
                        <option value="1000000">Hadi 1,000,000</option>
                    </select>
                </div>
                <div style="display:flex;align-items:flex-end">
                    <button type="submit" class="sf-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Tafuta
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ═══ LISTINGS ═══ --}}
<section class="section section-soft">
    <div class="wrap">
        <div class="sec-head">
            <h2 class="sec-title">Mali Zinazopatikana</h2>
            <a href="{{ route('public.properties') }}" class="sec-link">
                Zote →
            </a>
        </div>

        @if(isset($featuredProperties) && $featuredProperties->isNotEmpty())
        <div class="prop-grid">
            @foreach($featuredProperties as $property)
            <a href="{{ route('public.properties.show', $property) }}" class="prop-card">
                <div class="prop-img">
                    @if($property->primaryImage)
                        <img src="{{ asset('storage/'.$property->primaryImage->image_path) }}" alt="{{ $property->title }}" loading="lazy">
                    @else
                        <div class="prop-ph">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            Picha haijaongezwa
                        </div>
                    @endif
                    <span class="prop-chip">
                        @switch($property->property_type)
                            @case('house') 🏠 Nyumba @break @case('apartment') 🏢 Apt @break
                            @case('room') 🛏 Chumba @break @case('plot') 🌿 Kiwanja @break
                            @case('office') 💼 Ofisi @break @case('shop') 🏪 Duka @break
                            @default {{ ucfirst($property->property_type) }}
                        @endswitch
                    </span>
                    @if($property->created_at?->isAfter(now()->subDays(7)))
                        <span class="prop-new">Mpya</span>
                    @endif
                </div>
                <div class="prop-body">
                    <div class="prop-name">{{ $property->title }}</div>
                    <div class="prop-loc">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $property->location }}
                    </div>
                    @if($property->bedrooms !== null || $property->bathrooms !== null)
                    <div class="prop-feats">
                        @if($property->bedrooms !== null)<span class="prop-feat">🛏 {{ $property->bedrooms }}</span>@endif
                        @if($property->bathrooms !== null)<span class="prop-feat">🚿 {{ $property->bathrooms }}</span>@endif
                        @if($property->size_sqm ?? false)<span class="prop-feat">📐 {{ number_format($property->size_sqm) }}m²</span>@endif
                    </div>
                    @endif
                    <div class="prop-foot">
                        <div class="prop-price">
                            TZS {{ number_format((float)$property->price, 0, '.', ',') }}
                            <small>{{ $property->property_type === 'plot' ? 'bei jumla' : '/mwezi' }}</small>
                        </div>
                        <div class="prop-go">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="prop-empty">
            <div class="ei">🏚</div>
            <p>Matangazo yataonekana hapa. Kuwa wa kwanza kutangaza!</p>
            <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;gap:7px;padding:11px 20px;border-radius:9px;background:var(--navy);color:#fff;font:700 14px Inter,Arial,sans-serif">Tangaza Mali Yako</a>
        </div>
        @endif
    </div>
</section>

{{-- ═══ JINSI INAVYOFANYA KAZI ═══ --}}
<section class="section" id="jinsi">
    <div class="wrap">
        <div class="sec-head" style="justify-content:center;text-align:center;flex-direction:column;align-items:center">
            <h2 class="sec-title">Jinsi Inavyofanya Kazi</h2>
            <p style="color:var(--muted);font-size:14.5px;max-width:500px;margin-top:8px">Kutoka kutafuta hadi kupanga — hatua tatu tu.</p>
        </div>
        <div class="steps">
            <div class="step">
                <div class="step-n">01</div>
                <h3>Tafuta</h3>
                <p>Angalia matangazo bila kufungua akaunti. Chuja kwa eneo, bei na aina ya mali.</p>
                <div class="step-arr"></div>
            </div>
            <div class="step">
                <div class="step-n">02</div>
                <h3>Tuma Ombi</h3>
                <p>Jisajili bure na tuma ombi. Mmiliki atajibu kwa SMS na mfumo.</p>
                <div class="step-arr"></div>
            </div>
            <div class="step">
                <div class="step-n">03</div>
                <h3>Panga na Lipa</h3>
                <p>Lipa kodi kwa simu au benki. Pata mkataba rasmi wa PDF mara moja.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══ VIPENGELE ═══ --}}
<section class="section section-soft">
    <div class="wrap">
        <div class="sec-head" style="justify-content:center;text-align:center;flex-direction:column;align-items:center">
            <h2 class="sec-title">Kwa Nini PangaNyumba?</h2>
        </div>
        <div class="feat-grid">
            <div class="feat">
                <div class="feat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
                <h3>Njia 9 za Kulipa</h3>
                <p>M-Pesa, TigoPesa, Airtel, Selcom, Azam Pay, HaloPesa, T-Pesa, NMB Wallet na Benki.</p>
            </div>
            <div class="feat">
                <div class="feat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h3>Mkataba wa PDF</h3>
                <p>Mkataba rasmi unaoundwa otomatiki baada ya malipo kuthibitishwa.</p>
            </div>
            <div class="feat">
                <div class="feat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.84 12.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.75 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6"/></svg></div>
                <h3>SMS kwa Kila Hatua</h3>
                <p>Ombi, kukubaliwa, malipo — ujumbe wa SMS unatumwa mara moja.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══ FOOTER ═══ --}}
<footer class="footer">
    <div class="footer-wrap">
        <div class="footer-top">
            <div>
                <div class="footer-brand">
                    <svg viewBox="0 0 100 100" fill="none" width="28" height="28"><circle cx="50" cy="50" r="41" stroke="#f6bd57" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="#f6bd57" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Panga<span>Nyumba</span>
                </div>
                <p class="footer-desc">Jukwaa la makazi Tanzania. Tafuta, panga na simamia kwa urahisi.</p>
                <div class="footer-socials">
                    <a href="https://wa.me/255763495509" target="_blank" rel="noopener" class="soc" aria-label="WhatsApp"><svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg></a>
                    <a href="https://www.instagram.com/m.t.mwantex/" target="_blank" rel="noopener" class="soc" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5Zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5ZM17.75 6a1.25 1.25 0 1 1-1.25 1.25A1.25 1.25 0 0 1 17.75 6Z"/></svg></a>
                    <a href="https://x.com/MTMwantex" target="_blank" rel="noopener" class="soc" aria-label="X"><svg viewBox="0 0 24 24"><path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-7.4L5.6 22H2.5l7.24-8.28L2.1 2h6.4l4.42 6.77L18.9 2Zm-1.09 18h1.72L7.57 3.9H5.72L17.81 20Z"/></svg></a>
                    <a href="https://www.facebook.com/MTMwantex" target="_blank" rel="noopener" class="soc" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.03 1.79-4.7 4.53-4.7 1.31 0 2.69.24 2.69.24v2.97h-1.52c-1.49 0-1.96.93-1.96 1.89v2.26h3.34l-.53 3.49h-2.81V24C19.61 23.1 24 18.1 24 12.07Z"/></svg></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Mali</h4>
                <a href="{{ route('public.properties') }}">Matangazo</a>
                <a href="{{ route('public.properties', ['category' => 'houses']) }}">Nyumba / Vyumba</a>
                <a href="{{ route('public.properties', ['category' => 'plots']) }}">Viwanja</a>
            </div>
            <div class="footer-col">
                <h4>Akaunti</h4>
                <a href="{{ route('login') }}">Ingia</a>
                <a href="{{ route('register') }}">Jisajili Bure</a>
                <a href="{{ route('password.request') }}">Sahau Nenosiri</a>
            </div>
            <div class="footer-col">
                <h4>Msaada</h4>
                <a href="https://wa.me/255763495509" target="_blank" rel="noopener">WhatsApp: 0763 495 509</a>
                <a href="mailto:info@panganyumba.co.tz">info@panganyumba.co.tz</a>
            </div>
        </div>
        <div class="footer-bot">
            <span>© {{ date('Y') }} PangaNyumba. Haki zote zimehifadhiwa.</span>
            <span>Developed by <a href="https://wa.me/255763495509" target="_blank" rel="noopener">Mwantex</a> · Tanzania</span>
        </div>
    </div>
</footer>

<script>
function toggleMob(){
    var n=document.getElementById('mob-nav');
    n.classList.toggle('open');
}
</script>
<script>if('serviceWorker' in navigator && location.protocol==='https:'){window.addEventListener('load',function(){navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function(){});});}</script>
</body>
</html>
