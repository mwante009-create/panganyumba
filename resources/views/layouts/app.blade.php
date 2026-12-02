<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#102238">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="PangaNyumba">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon.svg') }}">
    <title>@yield('title', 'PangaNyumba') — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --navy:    #102238;
            --navy2:   #0d1c2e;
            --navy3:   #142b45;
            --gold:    #d98205;
            --gold2:   #f6bd57;
            --ink:     #172033;
            --muted:   #5a6880;
            --border:  #dce3ed;
            --soft:    #f4f7fb;
            --success: #166534;
            --success-bg:#f0fdf4;
            --success-bd:#bbf7d0;
            --error:   #991b1b;
            --error-bg:#fef2f2;
            --error-bd:#fecaca;
            --warn-bd: #fde68a;
            --warn-bg: #fffbeb;
            --warn:    #78350f;
            --sidebar-w:240px;
            --top-h:   56px;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:Inter,"Instrument Sans","Segoe UI",system-ui,Arial,sans-serif;color:var(--ink);background:var(--soft);min-height:100vh;-webkit-font-smoothing:antialiased}

        /* ── SHELL ─────────────────────────────── */
        .app-shell{display:flex;min-height:100vh}

        /* ── SIDEBAR ───────────────────────────── */
        .sidebar{
            position:fixed;top:0;left:0;bottom:0;width:var(--sidebar-w);
            background:var(--navy2);display:flex;flex-direction:column;
            z-index:200;transition:transform .25s cubic-bezier(.4,0,.2,1);
            overflow:hidden;
        }

        /* Brand */
        .sb-brand{
            display:flex;align-items:center;gap:10px;
            padding:16px 18px 14px;border-bottom:1px solid rgba(255,255,255,.07);
            text-decoration:none;flex-shrink:0;
        }
        .sb-brand svg{width:34px;height:34px;flex:0 0 34px}
        .sb-brand-name{font-size:17px;font-weight:900;color:#fff;letter-spacing:-.4px;line-height:1}
        .sb-brand-name span{color:var(--gold2)}
        .sb-brand-sub{font-size:9.5px;color:#4d6a7e;font-weight:600;letter-spacing:.1em;text-transform:uppercase;margin-top:2px}

        /* User card */
        .sb-user{
            display:flex;align-items:center;gap:10px;
            margin:12px 14px;padding:10px 12px;
            background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);
            border-radius:10px;flex-shrink:0;min-width:0;
        }
        .sb-user-avatar{
            width:34px;height:34px;border-radius:50%;flex:0 0 34px;
            background:linear-gradient(135deg,var(--gold),#b36a00);
            display:grid;place-items:center;
            color:#fff;font-size:14px;font-weight:800;
        }
        .sb-user-info{min-width:0}
        .sb-user-name{font-size:12.5px;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .sb-user-role{font-size:10.5px;color:#6a8599;margin-top:1px}

        /* Nav */
        .sb-nav{flex:1;overflow-y:auto;padding:8px 10px 16px;scrollbar-width:none}
        .sb-nav::-webkit-scrollbar{display:none}

        .sb-group{margin-bottom:4px}
        .sb-group-label{
            font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.18em;
            color:#2e4a5c;padding:14px 10px 5px;display:block;
        }
        .sb-item{
            display:flex;align-items:center;gap:9px;
            padding:8px 10px;border-radius:8px;
            color:#7a9ab0;font-size:13px;font-weight:600;
            text-decoration:none;transition:background .15s,color .15s;
            margin-bottom:1px;position:relative;white-space:nowrap;
        }
        .sb-item:hover{background:rgba(255,255,255,.06);color:#c8dbe8}
        .sb-item.active{background:rgba(217,130,5,.12);color:var(--gold2)}
        .sb-item.active::before{
            content:"";position:absolute;left:0;top:5px;bottom:5px;
            width:3px;border-radius:0 2px 2px 0;background:var(--gold);
        }
        .sb-item svg{width:16px;height:16px;flex:0 0 16px;opacity:.65}
        .sb-item.active svg,.sb-item:hover svg{opacity:1}
        .sb-count{
            margin-left:auto;min-width:18px;height:18px;padding:0 5px;
            border-radius:50rem;background:var(--gold);color:#0d1c2e;
            font-size:9.5px;font-weight:800;display:grid;place-items:center;
        }

        /* Bottom: logout */
        .sb-foot{padding:10px;border-top:1px solid rgba(255,255,255,.06);flex-shrink:0}
        .sb-logout{
            display:flex;align-items:center;gap:9px;width:100%;
            padding:9px 10px;border-radius:8px;border:none;cursor:pointer;
            background:transparent;color:#566d7e;font-size:13px;font-weight:600;
            transition:background .15s,color .15s;
        }
        .sb-logout:hover{background:rgba(239,68,68,.12);color:#fca5a5}
        .sb-logout svg{width:16px;height:16px;opacity:.65}
        .sb-logout:hover svg{opacity:1}

        /* ── MAIN AREA ─────────────────────────── */
        .main-area{flex:1;margin-left:var(--sidebar-w);display:flex;flex-direction:column;min-height:100vh;transition:margin-left .25s cubic-bezier(.4,0,.2,1)}

        /* ── TOPBAR ────────────────────────────── */
        .topbar{
            position:sticky;top:0;z-index:100;
            height:var(--top-h);background:#fff;
            border-bottom:1px solid var(--border);
            display:flex;align-items:center;padding:0 20px;gap:10px;
            box-shadow:0 1px 2px rgba(16,34,56,.05);flex-shrink:0;
        }
        .tb-hamburger{
            width:34px;height:34px;border-radius:8px;border:none;
            background:transparent;cursor:pointer;
            display:none;align-items:center;justify-content:center;
            color:var(--muted);transition:background .15s;
        }
        .tb-hamburger:hover{background:var(--soft)}
        .tb-hamburger svg{width:18px;height:18px}

        /* Breadcrumb style page title */
        .tb-title{
            flex:1;min-width:0;
            font-size:14px;font-weight:700;color:var(--ink);
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
        }
        .tb-title .tb-parent{color:var(--muted);font-weight:500}
        .tb-title .tb-sep{color:var(--border);margin:0 5px}

        .tb-actions{display:flex;align-items:center;gap:6px}

        /* Notification button */
        .tb-bell{
            position:relative;width:36px;height:36px;border-radius:9px;
            border:1px solid var(--border);background:#fff;
            display:grid;place-items:center;cursor:pointer;
            text-decoration:none;color:var(--muted);
            transition:background .15s,border-color .15s;
        }
        .tb-bell:hover{background:var(--soft);border-color:var(--navy);color:var(--navy)}
        .tb-bell svg{width:17px;height:17px}
        .tb-bell-dot{
            position:absolute;top:5px;right:5px;
            width:7px;height:7px;border-radius:50%;
            background:#ef4444;border:1.5px solid #fff;
        }

        /* User chip */
        .tb-user{
            display:flex;align-items:center;gap:8px;
            padding:4px 12px 4px 4px;border-radius:50rem;
            border:1px solid var(--border);background:#fff;
            text-decoration:none;transition:background .15s,border-color .15s;
        }
        .tb-user:hover{background:var(--soft);border-color:var(--navy)}
        .tb-avatar{
            width:28px;height:28px;border-radius:50%;flex:0 0 28px;
            background:linear-gradient(135deg,var(--navy),#193e5f);
            display:grid;place-items:center;
            color:var(--gold2);font-size:11px;font-weight:800;
        }
        .tb-name{font-size:12.5px;font-weight:700;color:var(--ink)}
        .tb-role{font-size:10.5px;color:var(--muted)}

        /* ── PAGE CONTENT ──────────────────────── */
        .page-content{flex:1;padding:24px 24px 52px}

        /* Flashes */
        .flashes{margin-bottom:18px;display:flex;flex-direction:column;gap:8px}
        .fl{
            display:flex;align-items:flex-start;gap:10px;
            padding:12px 15px;border-radius:10px;font-size:13.5px;line-height:1.5;
        }
        .fl svg{width:16px;height:16px;flex:0 0 16px;margin-top:1px}
        .fl-ok{border:1px solid var(--success-bd);background:var(--success-bg);color:var(--success)}
        .fl-err{border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
        .fl-inf{border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8}
        .fl-wrn{border:1px solid var(--warn-bd);background:var(--warn-bg);color:var(--warn)}

        /* ── MOBILE ────────────────────────────── */
        .sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:199;backdrop-filter:blur(2px)}

        .mobile-nav{display:none}
        .pwa-install{display:none;border:1px solid rgba(217,130,5,.35);background:#fff8eb;color:#713f12;padding:10px 14px;border-radius:10px;font:inherit;font-weight:700;font-size:13px;cursor:pointer}
        .pwa-install.is-visible{display:inline-flex;align-items:center;gap:8px}
        .offline-banner{display:none;padding:10px 14px;background:#fff8eb;color:#713f12;font-size:13px;text-align:center}
        .offline-banner.is-visible{display:block}

        @media(max-width:880px){
            .sidebar{transform:translateX(-100%)}
            .sidebar.open{transform:translateX(0)}
            .sb-overlay.open{display:block}
            .main-area{margin-left:0}
            .tb-hamburger{display:flex}
            .page-content{padding:18px 16px 44px}
            .page-content{padding-bottom:calc(82px + env(safe-area-inset-bottom))}
            .mobile-nav{position:fixed;z-index:150;left:0;right:0;bottom:0;display:grid;grid-template-columns:repeat(5,1fr);gap:4px;padding:8px 8px calc(8px + env(safe-area-inset-bottom));background:rgba(255,255,255,.97);border-top:1px solid var(--border);box-shadow:0 -5px 20px rgba(16,34,56,.08);backdrop-filter:blur(12px)}
            .mobile-nav a{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;min-height:48px;color:var(--muted);text-decoration:none;font-size:10px;font-weight:700;border-radius:10px}
            .mobile-nav a.active{color:var(--gold);background:#fff8eb}
            .mobile-nav svg{width:20px;height:20px}
        }
        @media(max-width:440px){.tb-name,.tb-role{display:none}}
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">

{{-- ══ SIDEBAR ══════════════════════════════════ --}}
<aside class="sidebar" id="sidebar" aria-label="Menyu kuu">

    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="sb-brand">
        <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
            <circle cx="50" cy="50" r="41" stroke="url(#sl)" stroke-width="7"/>
            <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#sl)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            <defs><linearGradient id="sl" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
        </svg>
        <div>
            <div class="sb-brand-name">Panga<span>Nyumba</span></div>
            <div class="sb-brand-sub">Makazi · Tanzania</div>
        </div>
    </a>

    {{-- User --}}
    @php
        $authUser  = auth()->user();
        $authRoles = $authUser->roles;
        $firstRole = $authRoles->first()?->name ?? 'mtumiaji';
        $roleLabel = match($firstRole) {
            'admin'            => 'Msimamizi',
            'property_manager' => 'Msimamizi Mali',
            'owner'            => 'Mmiliki',
            'agent'            => 'Wakala',
            'tenant'           => 'Mpangaji',
            default            => ucfirst($firstRole),
        };
        $roleIcon = match($firstRole) {
            'admin'            => '⚙',
            'property_manager' => '🏢',
            'owner'            => '🏠',
            'agent'            => '🤝',
            'tenant'           => '🔑',
            default            => '👤',
        };
        $notifCount = $authUser->notifications()->whereNull('read_at')->count();
    @endphp
    <div class="sb-user">
        <div class="sb-user-avatar">{{ strtoupper(substr($authUser->name, 0, 1)) }}</div>
        <div class="sb-user-info">
            <div class="sb-user-name">{{ $authUser->name }}</div>
            <div class="sb-user-role">{{ $roleIcon }} {{ $roleLabel }}</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sb-nav" aria-label="Menyu ya mfumo">

        {{-- ── HOME ── --}}
        <div class="sb-group">
            <a href="{{ route('dashboard') }}" class="sb-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                Dashibodi
            </a>
        </div>

        {{-- ── MALI ── --}}
        <div class="sb-group">
            <span class="sb-group-label">Mali</span>
            <a href="{{ route('public.properties') }}" class="sb-item {{ request()->routeIs('public.properties*') ? 'active' : '' }}" @if(request()->routeIs('public.properties*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Tafuta Mali
            </a>
            @permission('view_properties')
            <a href="{{ route('properties.index') }}" class="sb-item {{ request()->routeIs('properties.index','properties.show','properties.edit') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Mali Zangu
            </a>
            @endpermission
            @permission('create_property')
            <a href="{{ route('properties.create') }}" class="sb-item {{ request()->routeIs('properties.create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Weka Tangazo
            </a>
            @endpermission
        </div>

        {{-- ── UPANGAJI ── --}}
        <div class="sb-group">
            <span class="sb-group-label">Upangaji</span>
            <a href="{{ route('applications.index') }}" class="sb-item {{ request()->routeIs('applications.*') ? 'active' : '' }}" @if(request()->routeIs('applications.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Maombi
            </a>
            <a href="{{ route('leases.index') }}" class="sb-item {{ request()->routeIs('leases.*') ? 'active' : '' }}" @if(request()->routeIs('leases.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Mikataba
            </a>
            <a href="{{ route('maintenance.index') }}" class="sb-item {{ request()->routeIs('maintenance.*') ? 'active' : '' }}" @if(request()->routeIs('maintenance.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 12l-2-2z"/></svg>
                Matengenezo
            </a>
        </div>

        {{-- ── FEDHA ── --}}
        @permission('view_payments')
        <div class="sb-group">
            <span class="sb-group-label">Fedha</span>
            <a href="{{ route('rent-invoices.index') }}" class="sb-item {{ request()->routeIs('rent-invoices.*') ? 'active' : '' }}" @if(request()->routeIs('rent-invoices.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Ankara
            </a>
            <a href="{{ route('payments.index') }}" class="sb-item {{ request()->routeIs('payments.*','rent-payments.*') ? 'active' : '' }}" @if(request()->routeIs('payments.*','rent-payments.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Malipo
            </a>
        </div>
        @endpermission

        {{-- ── MENGINE ── --}}
        <div class="sb-group">
            <span class="sb-group-label">Mengine</span>
            <a href="{{ route('notifications.index') }}" class="sb-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                Taarifa
                @if($notifCount > 0)
                    <span class="sb-count">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                @endif
            </a>
            @if($firstRole === 'admin' || $firstRole === 'property_manager')
            @if($firstRole === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.42 1.42M4.93 4.93l1.42 1.42M4.93 19.07l1.42-1.42M19.07 19.07l-1.42-1.42M12 2v2M12 20v2M2 12h2M20 12h2"/></svg>
                Paneli ya Admin
            </a>
            @endif
            @permission('view_reports')
            <a href="{{ route('reports.index') }}" class="sb-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Ripoti
            </a>
            @endpermission
            @endif
        </div>

    </nav>

    {{-- Logout --}}
    <div class="sb-foot">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sb-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Ondoka
            </button>
        </form>
    </div>
</aside>

<div class="sb-overlay" id="sb-overlay" onclick="closeSidebar()"></div>

{{-- ══ MAIN AREA ══════════════════════════════════ --}}
<div class="main-area">

    {{-- TOPBAR --}}
    <header class="topbar">
        <button class="tb-hamburger" id="sb-toggle" aria-label="Menyu" onclick="toggleSidebar()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <div class="tb-title">@yield('page-title', 'Dashibodi')</div>

        <div class="tb-actions">
            <button class="pwa-install" id="pwa-install" type="button">⬇ Sakinisha app</button>
            <a href="{{ route('notifications.index') }}" class="tb-bell" aria-label="Taarifa">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                @if($notifCount > 0)<div class="tb-bell-dot"></div>@endif
            </a>
            <a href="{{ route('dashboard') }}" class="tb-user">
                <div class="tb-avatar">{{ strtoupper(substr($authUser->name, 0, 1)) }}</div>
                <div>
                    <div class="tb-name">{{ $authUser->name }}</div>
                    <div class="tb-role">{{ $roleLabel }}</div>
                </div>
            </a>
        </div>
    </header>

    <div class="offline-banner" id="offline-banner" role="status">Huna intaneti kwa sasa. Unganisha tena ili kuona taarifa mpya na kufanya malipo.</div>

    {{-- Content --}}
    <main class="page-content">
        @if(session('success') || session('error') || session('info') || session('warning') || session('warn'))
        <div class="flashes" role="status" aria-live="polite">
            @if(session('success'))
            <div class="fl fl-ok">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="fl fl-err">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            @endif
            @if(session('info'))
            <div class="fl fl-inf">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('info') }}
            </div>
            @endif
            @if(session('warning') || session('warn'))
            <div class="fl fl-wrn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                {{ session('warning') ?? session('warn') }}
            </div>
            @endif
        </div>
        @endif

        @yield('content')
    </main>
    <footer style="padding:0 24px 16px;color:var(--muted);font-size:11px;text-align:center">
        © {{ date('Y') }} PangaNyumba · Developed by Mwantex
    </footer>
</div>
</div>

<nav class="mobile-nav" aria-label="Menyu ya haraka">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>Nyumbani</a>
    <a href="{{ route('public.properties') }}" class="{{ request()->routeIs('public.properties*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>Tafuta</a>
    <a href="{{ route('applications.index') }}" class="{{ request()->routeIs('applications.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>Maombi</a>
    <a href="{{ route('maintenance.index') }}" class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L14 12l-2-2z"/></svg>Matengenezo</a>
    <a href="{{ route('rent-invoices.index') }}" class="{{ request()->routeIs('rent-invoices.*','rent-payments.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 10h20M7 15h3"/></svg>Ankara</a>
</nav>

<script>
function toggleSidebar(){
    var s=document.getElementById('sidebar'),o=document.getElementById('sb-overlay');
    var open=s.classList.toggle('open');
    o.classList.toggle('open',open);
    document.body.style.overflow=open?'hidden':'';
    document.getElementById('sb-toggle').setAttribute('aria-expanded',open);
}
function closeSidebar(){
    var s=document.getElementById('sidebar'),o=document.getElementById('sb-overlay');
    s.classList.remove('open');o.classList.remove('open');
    document.body.style.overflow='';
    document.getElementById('sb-toggle').setAttribute('aria-expanded','false');
}
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeSidebar();});
if ('serviceWorker' in navigator && location.protocol === 'https:') {
    window.addEventListener('load', function(){ navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function(){}); });
}
var installButton=document.getElementById('pwa-install'),installPrompt=null;
window.addEventListener('beforeinstallprompt',function(event){event.preventDefault();installPrompt=event;installButton.classList.add('is-visible');});
installButton.addEventListener('click',async function(){if(!installPrompt)return;installPrompt.prompt();await installPrompt.userChoice;installPrompt=null;installButton.classList.remove('is-visible');});
window.addEventListener('appinstalled',function(){installButton.classList.remove('is-visible');});
function updateNetworkStatus(){document.getElementById('offline-banner').classList.toggle('is-visible',!navigator.onLine);}
window.addEventListener('online',updateNetworkStatus);window.addEventListener('offline',updateNetworkStatus);updateNetworkStatus();
</script>
@stack('scripts')
</body>
</html>
