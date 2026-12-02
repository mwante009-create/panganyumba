@extends('layouts.app')

@section('title', 'Dashibodi')
@section('page-title', 'Dashibodi')

@push('styles')
<style>
    /* ── Welcome banner ─────────────────────────────── */
    .welcome-banner{
        background:linear-gradient(110deg,#102238,#193e5f);
        border-radius:16px;padding:24px 28px;color:#fff;
        display:flex;align-items:center;justify-content:space-between;
        gap:16px;margin-bottom:24px;flex-wrap:wrap;
    }
    .wb-left .wb-eyebrow{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:#9bbcd4;margin-bottom:6px}
    .wb-left .wb-title{font-size:clamp(18px,2.5vw,24px);font-weight:900;letter-spacing:-.4px;margin-bottom:4px}
    .wb-left .wb-sub{color:#9bbcd4;font-size:13.5px;line-height:1.6}
    .wb-role-badge{
        flex-shrink:0;padding:12px 20px;border-radius:12px;
        background:rgba(246,189,87,.12);border:1px solid rgba(246,189,87,.25);
        text-align:center;min-width:140px;
    }
    .wb-role-badge .rbg-icon{font-size:28px;margin-bottom:4px}
    .wb-role-badge .rbg-name{font-size:13px;font-weight:800;color:#f6bd57;line-height:1.3}

    /* ── Stats grid ─────────────────────────────── */
    .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
    .stat-card{
        background:#fff;border:1px solid var(--border);border-radius:14px;
        padding:18px 20px;display:flex;align-items:center;gap:14px;
        text-decoration:none;color:var(--ink);
        transition:box-shadow .2s,transform .2s;
    }
    .stat-card:hover{box-shadow:0 8px 24px rgba(16,34,56,.08);transform:translateY(-2px)}
    .stat-icon{width:46px;height:46px;border-radius:12px;display:grid;place-items:center;flex:0 0 46px}
    .stat-icon.navy {background:rgba(16,34,56,.08); color:#102238}
    .stat-icon.gold  {background:rgba(217,130,5,.1);  color:#d98205}
    .stat-icon.green {background:rgba(22,163,74,.1);  color:#16a34a}
    .stat-icon.red   {background:rgba(220,38,38,.1);  color:#dc2626}
    .stat-icon.blue  {background:rgba(37,99,235,.1);  color:#2563eb}
    .stat-icon.purple{background:rgba(124,58,237,.1); color:#7c3aed}
    .stat-icon svg{width:22px;height:22px}
    .stat-label{font-size:12px;color:var(--muted);font-weight:600;margin-bottom:3px}
    .stat-value{font-size:24px;font-weight:900;color:var(--ink);letter-spacing:-.5px;line-height:1}
    .stat-sub{font-size:11.5px;color:var(--muted);margin-top:2px}

    /* ── Content grid ───────────────────────────── */
    .content-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .content-grid.three{grid-template-columns:1fr 1fr 1fr}
    .span2{grid-column:span 2}

    /* ── Panel card ─────────────────────────────── */
    .panel{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    .panel-head{padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .panel-title{font-size:13.5px;font-weight:800;color:var(--ink)}
    .panel-link{font-size:12px;font-weight:700;color:#d98205;text-decoration:none}
    .panel-link:hover{text-decoration:underline}
    .panel-body{padding:14px 18px}
    .panel-empty{padding:24px;text-align:center;color:var(--muted);font-size:13.5px}

    /* ── Application rows ───────────────────────── */
    .app-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f4f8;gap:10px}
    .app-row:last-child{border-bottom:none}
    .app-row-left{display:flex;align-items:center;gap:10px;min-width:0}
    .app-dot{width:8px;height:8px;border-radius:50%;flex:0 0 8px}
    .app-dot.pending{background:#d97706} .app-dot.approved{background:#16a34a}
    .app-dot.rejected{background:#dc2626} .app-dot.cancelled{background:#9daab8}
    .app-title{font-size:13.5px;font-weight:700;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}
    .app-sub{font-size:12px;color:var(--muted)}
    .app-badge{font-size:11px;font-weight:700;padding:2px 8px;border-radius:50rem;flex-shrink:0}
    .app-badge.pending{background:#fef3c7;color:#92400e}
    .app-badge.approved{background:#dcfce7;color:#166534}
    .app-badge.rejected{background:#fee2e2;color:#991b1b}
    .app-badge.cancelled{background:#f1f5f9;color:#5a6880}

    /* ── Property rows ──────────────────────────── */
    .prop-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f1f4f8;text-decoration:none;color:var(--ink)}
    .prop-row:last-child{border-bottom:none}
    .prop-row:hover{color:#d98205}
    .prop-thumb{width:40px;height:40px;border-radius:8px;object-fit:cover;flex:0 0 40px;background:var(--soft)}
    .prop-name{font-size:13.5px;font-weight:700;flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .prop-loc{font-size:12px;color:var(--muted)}
    .prop-price{font-size:12.5px;font-weight:800;color:#102238;white-space:nowrap}

    /* ── Invoice rows ───────────────────────────── */
    .inv-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f4f8;gap:10px;text-decoration:none;color:var(--ink)}
    .inv-row:last-child{border-bottom:none}
    .inv-row:hover{color:#d98205}
    .inv-status-dot{width:8px;height:8px;border-radius:50%;flex:0 0 8px}
    .inv-status-dot.unpaid{background:#d97706}
    .inv-status-dot.overdue{background:#dc2626}
    .inv-status-dot.partially_paid{background:#2563eb}
    .inv-info .inv-num{font-size:13px;font-weight:700}
    .inv-info .inv-prop{font-size:11.5px;color:var(--muted)}
    .inv-amount{font-size:13.5px;font-weight:800;color:#dc2626;white-space:nowrap}

    /* ── Quick actions ──────────────────────────── */
    .quick-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .qa{display:flex;align-items:center;gap:10px;padding:12px 14px;border:1px solid var(--border);border-radius:11px;text-decoration:none;color:var(--ink);font-size:13.5px;font-weight:600;transition:background .18s,border-color .18s,transform .15s}
    .qa:hover{background:var(--soft);border-color:#d98205;transform:translateX(2px)}
    .qa svg{width:16px;height:16px;color:var(--muted);flex:0 0 16px}
    .qa:hover svg{color:#d98205}

    @media(max-width:1000px){.stats-grid{grid-template-columns:1fr 1fr}}
    @media(max-width:720px){.content-grid,.content-grid.three{grid-template-columns:1fr}.span2{grid-column:span 1}.stats-grid{grid-template-columns:1fr 1fr}}
    @media(max-width:480px){.stats-grid{grid-template-columns:1fr 1fr}.quick-actions{grid-template-columns:1fr}}
</style>
@endpush

@section('content')

{{-- ═══ WELCOME BANNER ═══ --}}
<div class="welcome-banner">
    <div class="wb-left">
        <div class="wb-eyebrow">PangaNyumba · {{ now()->format('d M Y') }}</div>
        <div class="wb-title">Karibu, {{ $user->name }}! 👋</div>
        <div class="wb-sub">
            @if($user->hasRole('tenant'))      Angalia mali, maombi na ankara zako za kodi.
            @elseif($user->hasRole('owner'))   Simamia mali, maombi na mapato ya kodi yako.
            @elseif($user->hasRole('agent'))   Simamia mali na maombi ya wateja wako.
            @elseif($user->hasRole('admin'))   Simamia mfumo mzima wa PangaNyumba.
            @else                              Karibu kwenye PangaNyumba.
            @endif
        </div>
    </div>
    <div class="wb-role-badge">
        <div class="rbg-icon">
            @if($user->hasRole('tenant'))      🔑
            @elseif($user->hasRole('owner'))   🏠
            @elseif($user->hasRole('agent'))   🤝
            @elseif($user->hasRole('property_manager')) 🏢
            @elseif($user->hasRole('admin'))   ⚙️
            @else                              👤
            @endif
        </div>
        <div class="rbg-name">
            @if($user->hasRole('tenant'))      Mpangaji
            @elseif($user->hasRole('owner'))   Mmiliki
            @elseif($user->hasRole('agent'))   Wakala
            @elseif($user->hasRole('property_manager')) Msimamizi Mali
            @elseif($user->hasRole('admin'))   Msimamizi
            @else                              Mtumiaji
            @endif
        </div>
    </div>
</div>

{{-- ═══ STATS ═══ --}}

@if($user->hasRole('tenant'))
{{-- TENANT STATS --}}
<div class="stats-grid">
    <a href="{{ route('public.properties') }}" class="stat-card">
        <div class="stat-icon navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
        <div><div class="stat-label">Mali Zinapatikana</div><div class="stat-value">{{ $stats['available_properties'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('applications.index') }}" class="stat-card">
        <div class="stat-icon gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div><div class="stat-label">Maombi Yangu</div><div class="stat-value">{{ $stats['my_applications'] ?? 0 }}</div><div class="stat-sub">{{ $stats['pending_applications'] ?? 0 }} yanasubiri</div></div>
    </a>
    <a href="{{ route('leases.index') }}" class="stat-card">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div><div class="stat-label">Mikataba Hai</div><div class="stat-value">{{ $stats['active_leases'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('rent-invoices.index') }}" class="stat-card">
        <div class="stat-icon {{ ($stats['pending_invoices'] ?? 0) > 0 ? 'red' : 'navy' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
        <div><div class="stat-label">Ankara za Kulipa</div><div class="stat-value" style="{{ ($stats['pending_invoices'] ?? 0) > 0 ? 'color:#dc2626' : '' }}">{{ $stats['pending_invoices'] ?? 0 }}</div></div>
    </a>
</div>

@elseif($user->hasRole('owner'))
{{-- OWNER STATS --}}
<div class="stats-grid">
    <a href="{{ route('properties.index') }}" class="stat-card">
        <div class="stat-icon navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
        <div><div class="stat-label">Mali Zangu</div><div class="stat-value">{{ $stats['total_properties'] ?? 0 }}</div><div class="stat-sub">{{ $stats['available_properties'] ?? 0 }} zinapatikana</div></div>
    </a>
    <a href="{{ route('properties.index') }}" class="stat-card">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div><div class="stat-label">Zimepangwa</div><div class="stat-value">{{ $stats['rented_properties'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('applications.index') }}" class="stat-card">
        <div class="stat-icon {{ ($stats['pending_applications'] ?? 0) > 0 ? 'gold' : 'navy' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div>
        <div><div class="stat-label">Maombi Mapya</div><div class="stat-value" style="{{ ($stats['pending_applications'] ?? 0) > 0 ? 'color:#d97706' : '' }}">{{ $stats['pending_applications'] ?? 0 }}</div><div class="stat-sub">yanasubiri jibu</div></div>
    </a>
    <div class="stat-card">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><div class="stat-label">Mapato Mwezi Huu</div><div class="stat-value" style="font-size:16px">TZS {{ number_format((float)($stats['monthly_income'] ?? 0), 0, '.', ',') }}</div></div>
    </div>
</div>

@elseif($user->hasRole('admin'))
{{-- ADMIN STATS --}}
<div class="stats-grid">
    <a href="{{ route('admin.users') }}" class="stat-card">
        <div class="stat-icon navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div><div class="stat-label">Watumiaji Wote</div><div class="stat-value">{{ $stats['total_users'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('admin.properties') }}" class="stat-card">
        <div class="stat-icon gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
        <div><div class="stat-label">Mali Zote</div><div class="stat-value">{{ $stats['total_properties'] ?? 0 }}</div><div class="stat-sub">{{ $stats['available_properties'] ?? 0 }} zinapatikana</div></div>
    </a>
    <a href="{{ route('admin.applications') }}" class="stat-card">
        <div class="stat-icon {{ ($stats['pending_applications'] ?? 0) > 0 ? 'red' : 'green' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div>
        <div><div class="stat-label">Maombi Yanayosubiri</div><div class="stat-value" style="{{ ($stats['pending_applications'] ?? 0) > 0 ? 'color:#dc2626' : '' }}">{{ $stats['pending_applications'] ?? 0 }}</div></div>
    </a>
    <div class="stat-card">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><div class="stat-label">Mapato Mwezi Huu</div><div class="stat-value" style="font-size:16px">TZS {{ number_format((float)($stats['monthly_revenue'] ?? 0), 0, '.', ',') }}</div></div>
    </div>
</div>

@else
{{-- AGENT / PROPERTY MANAGER --}}
<div class="stats-grid">
    <a href="{{ route('properties.index') }}" class="stat-card">
        <div class="stat-icon navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
        <div><div class="stat-label">Mali Zote</div><div class="stat-value">{{ $stats['total_properties'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('properties.index') }}" class="stat-card">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/></svg></div>
        <div><div class="stat-label">Zinapatikana</div><div class="stat-value">{{ $stats['available_properties'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('applications.index') }}" class="stat-card">
        <div class="stat-icon gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div>
        <div><div class="stat-label">Maombi Yanayosubiri</div><div class="stat-value">{{ $stats['pending_applications'] ?? 0 }}</div></div>
    </a>
    <a href="{{ route('leases.index') }}" class="stat-card">
        <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div><div class="stat-label">Mikataba Hai</div><div class="stat-value">{{ $stats['active_leases'] ?? $stats['rented_properties'] ?? 0 }}</div></div>
    </a>
</div>
@endif

{{-- ═══ CONTENT PANELS ═══ --}}
<div class="content-grid">

    {{-- ── Recent Applications ── --}}
    @if($recentApplications->count())
    <div class="panel">
        <div class="panel-head">
            <span class="panel-title">
                @if($user->hasRole('tenant')) 📄 Maombi Yangu ya Hivi Karibuni
                @else                         📄 Maombi Yanayosubiri Jibu
                @endif
            </span>
            <a href="{{ route('applications.index') }}" class="panel-link">Yote →</a>
        </div>
        <div class="panel-body">
            @foreach($recentApplications as $app)
            <div class="app-row">
                <div class="app-row-left">
                    <div class="app-dot {{ $app->status }}"></div>
                    <div>
                        <div class="app-title">{{ $app->property->title ?? '—' }}</div>
                        <div class="app-sub">
                            @if($user->hasRole('tenant')) {{ $app->property->location ?? '—' }}
                            @else {{ $app->tenant->name ?? '—' }}
                            @endif
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="app-badge {{ $app->status }}">
                        @switch($app->status) @case('pending') ⏳ Inasubiri @break @case('approved') ✅ Imekubaliwa @break @case('rejected') ❌ Imekataliwa @break @default {{ ucfirst($app->status) }} @endswitch
                    </span>
                    <a href="{{ route('applications.show', $app) }}" style="font-size:12px;font-weight:700;color:#d98205;text-decoration:none">→</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Pending Invoices (Tenant) ── --}}
    @if($user->hasRole('tenant') && $pendingInvoices->count())
    <div class="panel">
        <div class="panel-head">
            <span class="panel-title">🧾 Ankara za Kulipa</span>
            <a href="{{ route('rent-invoices.index') }}" class="panel-link">Zote →</a>
        </div>
        <div class="panel-body">
            @foreach($pendingInvoices as $inv)
            <a href="{{ route('rent-invoices.show', $inv) }}" class="inv-row">
                <div style="display:flex;align-items:center;gap:10px;min-width:0">
                    <div class="inv-status-dot {{ $inv->status }}"></div>
                    <div class="inv-info">
                        <div class="inv-num">{{ $inv->invoice_number }}</div>
                        <div class="inv-prop">{{ $inv->lease?->property?->title ?? '—' }} · {{ $inv->billing_month ? \Carbon\Carbon::parse($inv->billing_month.'-01')->translatedFormat('M Y') : '—' }}</div>
                    </div>
                </div>
                <div class="inv-amount">TZS {{ number_format((float)$inv->balance, 0, '.', ',') }}</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Recent Properties ── --}}
    @if($recentProperties->count())
    <div class="panel">
        <div class="panel-head">
            <span class="panel-title">🏠 Mali za Hivi Karibuni</span>
            <a href="{{ route('properties.index') }}" class="panel-link">Zote →</a>
        </div>
        <div class="panel-body">
            @foreach($recentProperties as $prop)
            <a href="{{ route('properties.show', $prop) }}" class="prop-row">
                @if($prop->primaryImage)
                    <img src="{{ asset('storage/'.$prop->primaryImage->image_path) }}" alt="" class="prop-thumb" loading="lazy">
                @else
                    <div class="prop-thumb" style="display:grid;place-items:center;font-size:16px">🏠</div>
                @endif
                <div style="flex:1;min-width:0">
                    <div class="prop-name">{{ $prop->title }}</div>
                    <div class="prop-loc">📍 {{ $prop->location }}</div>
                </div>
                <div class="prop-price">TZS {{ number_format((float)$prop->price, 0, '.', ',') }}</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Quick Actions ── --}}
    <div class="panel">
        <div class="panel-head">
            <span class="panel-title">⚡ Vitendo vya Haraka</span>
        </div>
        <div class="panel-body">
            <div class="quick-actions">
                <a href="{{ route('public.properties') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Tafuta Mali
                </a>
                @permission('create_property')
                <a href="{{ route('properties.create') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Weka Tangazo
                </a>
                @endpermission
                <a href="{{ route('applications.index') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                    Angalia Maombi
                </a>
                <a href="{{ route('leases.index') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Mikataba
                </a>
                @permission('view_payments')
                <a href="{{ route('rent-invoices.index') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Ankara za Kodi
                </a>
                <a href="{{ route('payments.index') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Historia Malipo
                </a>
                @endpermission
                <a href="{{ route('notifications.index') }}" class="qa">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
                    Taarifa
                </a>
                @if($user->hasRole('admin'))
                <a href="{{ route('admin.dashboard') }}" class="qa" style="border-color:rgba(217,130,5,.3);background:rgba(217,130,5,.04)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    Paneli ya Admin
                </a>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
