<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - PangaNyumba</title>
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#f4f6f9;color:#222}
        .container{width:94%;max-width:1450px;margin:25px auto}.header,.card{background:#fff;border-radius:12px;padding:22px;box-shadow:0 4px 15px rgba(0,0,0,.07);margin-bottom:18px}
        h1,h2{margin-top:0}.header p{color:#666}.nav{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}.nav a,.btn{display:inline-block;text-decoration:none;border:0;border-radius:7px;padding:9px 13px;cursor:pointer;font-size:14px}
        .nav a,.primary{background:#2563eb;color:#fff}.success{background:#dcfce7;color:#166534;padding:11px;border-radius:7px;margin-bottom:12px}.error{background:#fee2e2;color:#991b1b;padding:11px;border-radius:7px;margin-bottom:12px}
        .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field{margin-bottom:12px}.field label{display:block;font-weight:bold;margin-bottom:5px}
        input,select,textarea{width:100%;padding:10px;border:1px solid #d1d5db;border-radius:7px;background:#fff}textarea{min-height:90px}
        .table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:850px}th,td{padding:11px;border-bottom:1px solid #e5e7eb;text-align:left;vertical-align:top}th{background:#f8fafc}
        .badge{display:inline-block;padding:4px 8px;border-radius:20px;font-size:12px;font-weight:bold;background:#e5e7eb}.green{background:#dcfce7;color:#166534}.red{background:#fee2e2;color:#991b1b}.blue{background:#dbeafe;color:#1e40af}.yellow{background:#fef3c7;color:#92400e}
        .actions{display:flex;flex-wrap:wrap;gap:6px}.danger{background:#dc2626;color:#fff}.warning{background:#f59e0b;color:#fff}.success-btn{background:#16a34a;color:#fff}.muted{color:#666}.pagination{margin-top:15px}
        @media(max-width:800px){.grid{grid-template-columns:1fr}.container{width:96%}}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>@yield('heading', 'Admin Management')</h1>
        <p>PangaNyumba System Administration</p>
        <div class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.properties') }}">Properties</a>
            <a href="{{ route('admin.applications') }}">Applications</a>
            <a href="{{ route('admin.leases') }}">Leases</a>
            <a href="{{ route('admin.payments') }}">Payments</a>
            <a href="{{ route('admin.audit-logs') }}">Audit Logs</a>
            <a href="{{ route('admin.settings') }}">Settings</a>
        </div>
    </div>
    @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</div>
</body>
</html>
