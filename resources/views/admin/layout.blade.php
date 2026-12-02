<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · PangaNyumba</title>

    <style>
        :root {
            --navy:#102238;
            --navy-2:#173a5a;
            --gold:#d98205;
            --ink:#172033;
            --muted:#667085;
            --line:#e4e9ef;
            --surface:#fff;
            --bg:#f4f7fa;
            --green:#15803d;
            --red:#b42318;
            --amber:#a15c00;
            --blue:#1d4ed8;
        }

        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body {
            margin:0;
            min-width:320px;
            color:var(--ink);
            background:var(--bg);
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif;
        }
        a { color:inherit; }
        button,input,select,textarea { font:inherit; }

        .admin-shell { min-height:100vh; }
        .topbar {
            position:sticky;
            top:0;
            z-index:30;
            background:rgba(16,34,56,.97);
            color:#fff;
            border-bottom:1px solid rgba(255,255,255,.08);
            box-shadow:0 8px 24px rgba(16,34,56,.12);
        }
        .topbar-inner {
            width:min(1480px,calc(100% - 32px));
            margin:auto;
            min-height:68px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
        }
        .brand {
            display:inline-flex;
            align-items:center;
            gap:10px;
            color:#fff;
            text-decoration:none;
            font-size:21px;
            font-weight:800;
            letter-spacing:-.4px;
            white-space:nowrap;
        }
        .brand span { color:#f6bd57; }
        .brand-mark {
            width:34px;
            height:34px;
            flex:0 0 34px;
        }
        .top-actions { display:flex; align-items:center; gap:8px; }
        .top-actions a,.top-actions button {
            color:#e8f0f7;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.1);
            border-radius:9px;
            padding:8px 11px;
            text-decoration:none;
            cursor:pointer;
        }
        .top-actions a:hover,.top-actions button:hover { background:rgba(255,255,255,.14); }

        .nav-wrap {
            background:#fff;
            border-bottom:1px solid var(--line);
        }
        .nav {
            width:min(1480px,calc(100% - 32px));
            margin:auto;
            display:flex;
            flex-wrap:wrap;
            gap:7px;
            padding:10px 0;
        }
        .nav a {
            color:#344054;
            text-decoration:none;
            padding:8px 11px;
            border-radius:8px;
            font-size:13px;
            font-weight:700;
        }
        .nav a:hover,.nav a.active { background:#fff3dc; color:#9a5700; }

        .container,.container-fluid {
            width:min(1480px,calc(100% - 32px));
            margin:0 auto;
            padding:28px 0 50px;
        }
        .page-head {
            display:flex;
            align-items:flex-end;
            justify-content:space-between;
            gap:18px;
            margin-bottom:22px;
        }
        .page-head h2 { margin:0 0 6px; font-size:30px; letter-spacing:-.7px; }
        .eyebrow {
            margin:0 0 7px;
            color:#b66700;
            font-size:11px;
            font-weight:800;
            letter-spacing:.14em;
            text-transform:uppercase;
        }
        .muted { color:var(--muted); }
        h1,h2,h3,h4 { color:var(--ink); }
        h3 { margin:0 0 5px; }
        .card {
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:15px;
            box-shadow:0 5px 18px rgba(16,34,56,.055);
            padding:22px;
            margin-bottom:18px;
        }
        .card-body { padding:0; }
        .card-header {
            margin:-22px -22px 20px;
            padding:17px 22px;
            border-bottom:1px solid var(--line);
            background:#fff;
            border-radius:15px 15px 0 0;
        }
        .card-footer {
            margin:20px -22px -22px;
            padding:16px 22px;
            border-top:1px solid var(--line);
            background:#fbfcfd;
            border-radius:0 0 15px 15px;
        }
        .card-title-row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:15px;
            margin-bottom:18px;
        }

        .stat-grid {
            display:grid;
            grid-template-columns:repeat(5,minmax(0,1fr));
            gap:13px;
            margin-bottom:18px;
        }
        .stat-card {
            min-height:115px;
            padding:18px;
            border:1px solid var(--line);
            border-radius:14px;
            background:#fff;
            box-shadow:0 5px 18px rgba(16,34,56,.045);
        }
        .stat-label { display:block;color:var(--muted);font-size:13px;font-weight:650; }
        .stat-value { display:block;margin-top:10px;font-size:28px;letter-spacing:-.6px; }
        .stat-value.success,.text-success { color:var(--green)!important; }
        .stat-value.warning,.text-warning { color:var(--amber)!important; }
        .text-danger { color:var(--red)!important; }
        .text-center { text-align:center!important; }

        .grid { display:grid; gap:18px; }
        .grid-2 { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .row { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:16px; }
        .col-md-2,.col-md-3,.col-md-4,.col-md-5,.col-md-6,.col-md-7,.col-md-8,.col-12 { grid-column:span 12; }
        .align-items-center { align-items:center; }
        .align-items-end { align-items:end; }
        .justify-content-between { justify-content:space-between; }
        .d-flex { display:flex; }
        .d-inline { display:inline; }
        .flex-wrap { flex-wrap:wrap; }
        .gap-2 { gap:8px; }
        .h-100 { height:100%; }

        .money-grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px; }
        .metric-box {
            padding:17px;
            border:1px solid var(--line);
            border-radius:12px;
            background:#fbfcfd;
        }
        .metric-box span { display:block;font-size:13px; }
        .metric-box strong { display:block;margin-top:7px;font-size:21px; }

        .quick-actions { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px; }
        .quick-action {
            padding:12px;
            border:1px solid var(--line);
            border-radius:10px;
            background:#fbfcfd;
            color:#344054;
            text-decoration:none;
            font-size:13px;
            font-weight:750;
        }
        .quick-action:hover { border-color:#f0c26b;background:#fff9ef;color:#9a5700; }

        .field { margin-bottom:16px; }
        .field label,.form-label { display:block;margin-bottom:7px;font-size:13px;font-weight:750;color:#344054; }
        input,select,textarea,.form-control,.form-select {
            width:100%;
            min-height:44px;
            padding:10px 12px;
            border:1px solid #d5dce5;
            border-radius:9px;
            outline:none;
            background:#fff;
            color:var(--ink);
        }
        input:focus,select:focus,textarea:focus {
            border-color:#d98205;
            box-shadow:0 0 0 3px rgba(217,130,5,.12);
        }
        textarea { min-height:100px;resize:vertical; }
        input[type=checkbox],input[type=radio] { width:auto;min-height:auto; }
        .form-card { max-width:980px; }

        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            min-height:40px;
            padding:9px 13px;
            border:1px solid transparent;
            border-radius:9px;
            text-decoration:none;
            cursor:pointer;
            font-size:13px;
            font-weight:750;
            white-space:nowrap;
        }
        .btn-sm { min-height:34px;padding:7px 10px;font-size:12px; }
        .primary,.btn-primary { background:var(--navy);color:#fff; }
        .primary:hover,.btn-primary:hover { background:#173a5a; }
        .btn-secondary { background:#eef2f6;color:#344054;border-color:#dce2e9; }
        .btn-success { background:#15803d;color:#fff; }
        .btn-danger,.danger { background:#b42318;color:#fff; }
        .btn-warning,.warning { background:#b66700;color:#fff; }
        .btn-outline-primary { background:#fff;color:#1d4ed8;border-color:#b9cdf9; }
        .actions { display:flex;flex-wrap:wrap;align-items:center;gap:7px; }
        button.btn { border:0; }

        .alert {
            padding:13px 15px;
            border-radius:10px;
            margin-bottom:18px;
            border:1px solid transparent;
        }
        .alert-success,.success { background:#ecfdf3;color:#166534;border-color:#b7ebca; }
        .alert-danger,.error { background:#fef3f2;color:#b42318;border-color:#f6c7c3; }
        .alert-warning { background:#fffaeb;color:#92400e;border-color:#f5dda0; }
        .alert-info { background:#eff8ff;color:#175cd3;border-color:#bfdbfe; }

        .badge {
            display:inline-flex;
            align-items:center;
            min-height:24px;
            padding:4px 9px;
            border-radius:999px;
            background:#eef2f6;
            color:#475467;
            font-size:11px;
            font-weight:800;
        }
        .green,.bg-success { background:#dcfce7;color:#166534; }
        .red,.bg-danger { background:#fee2e2;color:#991b1b; }
        .blue,.bg-primary { background:#dbeafe;color:#1e40af; }
        .yellow,.bg-warning { background:#fef3c7;color:#92400e; }
        .bg-secondary { background:#eef2f6;color:#475467; }
        .bg-info { background:#e0f2fe;color:#075985; }
        .bg-dark { background:#172033;color:#fff; }
        .bg-light { background:#f8fafc;color:#344054; }

        .table-wrap,.table-responsive { width:100%;overflow-x:auto; }
        table {
            width:100%;
            min-width:720px;
            border-collapse:separate;
            border-spacing:0;
        }
        th,td {
            padding:12px 13px;
            border-bottom:1px solid #edf0f3;
            text-align:left;
            vertical-align:middle;
        }
        th {
            background:#f8fafc;
            color:#475467;
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.05em;
        }
        tbody tr:hover { background:#fbfcfd; }
        .table-bordered th,.table-bordered td { border-right:1px solid #edf0f3; }
        .table-bordered th:last-child,.table-bordered td:last-child { border-right:0; }
        .table-dark th { background:#172033;color:#fff; }
        .table-hover tbody tr:hover { background:#fbfcfd; }
        .table { margin-bottom:0; }
        .table-responsive { border-radius:10px; }

        .pagination { margin-top:18px; }
        .pagination nav { display:flex;justify-content:center; }
        .pagination ul { display:flex;flex-wrap:wrap;gap:5px;list-style:none;margin:0;padding:0; }
        .pagination li a,.pagination li span {
            display:inline-flex;align-items:center;justify-content:center;
            min-width:36px;height:36px;padding:0 9px;
            border:1px solid #dce2e9;border-radius:8px;
            background:#fff;color:#344054;text-decoration:none;font-size:13px;
        }
        .pagination li.active span { background:var(--navy);color:#fff;border-color:var(--navy); }
        .pagination li.disabled span { color:#98a2b3;background:#f8fafc; }

        .permission-grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px; }
        .check-card {
            display:flex;
            align-items:flex-start;
            gap:10px;
            padding:12px;
            border:1px solid var(--line);
            border-radius:10px;
            background:#fbfcfd;
        }
        .check-card strong,.check-card small { display:block; }
        .check-card small { margin-top:3px;color:var(--muted); }

        .text-muted { color:var(--muted)!important; }
        .small { font-size:12px; }
        .fw-bold { font-weight:750; }
        .p-0 { padding:0!important; }
        .p-3 { padding:14px!important; }
        .py-4 { padding-top:28px;padding-bottom:28px; }
        .py-5 { padding-top:45px;padding-bottom:45px; }
        .mb-0 { margin-bottom:0!important; }
        .mb-1 { margin-bottom:5px!important; }
        .mb-2 { margin-bottom:8px!important; }
        .mb-3 { margin-bottom:14px!important; }
        .mb-4 { margin-bottom:22px!important; }
        .mt-2 { margin-top:8px!important; }
        .mt-3 { margin-top:14px!important; }
        .mt-4 { margin-top:22px!important; }
        .ms-2 { margin-left:8px!important; }
        .rounded { border-radius:9px; }
        .border { border:1px solid var(--line); }
        .shadow-sm { box-shadow:0 5px 18px rgba(16,34,56,.055); }
        .border-0 { border:0!important; }

        .empty-state {
            padding:48px 20px;
            text-align:center;
            color:var(--muted);
        }

        @media (min-width:700px) {
            .col-md-2 { grid-column:span 2; }
            .col-md-3 { grid-column:span 3; }
            .col-md-4 { grid-column:span 4; }
            .col-md-5 { grid-column:span 5; }
            .col-md-6 { grid-column:span 6; }
            .col-md-7 { grid-column:span 7; }
            .col-md-8 { grid-column:span 8; }
        }
        @media (max-width:980px) {
            .stat-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
            .quick-actions { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }
        @media (max-width:720px) {
            .topbar-inner,.nav,.container,.container-fluid { width:min(100% - 24px,1480px); }
            .topbar-inner { min-height:60px; }
            .top-actions a:first-child { display:none; }
            .nav { gap:5px;overflow-x:auto;flex-wrap:nowrap; }
            .nav a { flex:0 0 auto; }
            .page-head { align-items:flex-start;flex-direction:column; }
            .page-head h2 { font-size:25px; }
            .stat-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .grid-2 { grid-template-columns:1fr; }
            .money-grid,.permission-grid { grid-template-columns:1fr; }
            .row { grid-template-columns:1fr; }
            .col-md-2,.col-md-3,.col-md-4,.col-md-5,.col-md-6,.col-md-7,.col-md-8,.col-12 { grid-column:span 1; }
            .card { padding:17px; }
            .card-header { margin:-17px -17px 17px;padding:14px 17px; }
            .card-footer { margin:17px -17px -17px;padding:14px 17px; }
        }
        @media (max-width:430px) {
            .stat-grid { grid-template-columns:1fr; }
            .quick-actions { grid-template-columns:1fr; }
            .brand { font-size:18px; }
            .brand-mark { width:30px;height:30px; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <svg class="brand-mark" viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <circle cx="50" cy="50" r="41" stroke="#F6BD57" stroke-width="7"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72" stroke="#F6BD57" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Panga<span>Nyumba</span>
            </a>
            <div class="top-actions">
                <a href="{{ route('public.properties') }}" target="_blank" rel="noopener">Tovuti ya Umma</a>
                <a href="{{ route('notifications.index') }}">Taarifa</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Toka</button>
                </form>
            </div>
        </div>
    </header>

    <nav class="nav" aria-label="Admin navigation">
        <a href="{{ route('admin.dashboard') }}">Dashibodi</a>
        <a href="{{ route('admin.users') }}">Watumiaji</a>
        <a href="{{ route('admin.properties') }}">Mali</a>
        <a href="{{ route('admin.applications') }}">Maombi</a>
        <a href="{{ route('admin.leases') }}">Mikataba</a>
        <a href="{{ route('admin.payments') }}">Malipo</a>
        <a href="{{ route('rent-invoices.index') }}">Ankara</a>
        <a href="{{ route('reports.index') }}">Ripoti</a>
        <a href="{{ route('roles.index') }}">Madaraja</a>
        <a href="{{ route('permissions.index') }}">Ruhusa</a>
        <a href="{{ route('admin.audit-logs') }}">Kumbukumbu</a>
        <a href="{{ route('admin.settings') }}">Mipangilio</a>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Tafadhali rekebisha yafuatayo:</strong>
                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    <x-mwantex-footer />
</div>
</body>
</html>
