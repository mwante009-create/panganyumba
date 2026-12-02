@extends('layouts.app')
@section('title', 'Mikataba')
@section('page-title', 'Mikataba')

@push('styles')
<style>
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph h1{font-size:20px;font-weight:800;margin:0 0 3px}
    .ph p{font-size:13px;color:var(--muted);margin:0}

    /* Stats */
    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px}
    .sc{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:11px}
    .sc-icon{width:38px;height:38px;border-radius:9px;display:grid;place-items:center;flex:0 0 38px}
    .sc-icon.g{background:rgba(22,163,74,.09);color:#16a34a}
    .sc-icon.a{background:rgba(217,130,5,.09);color:var(--gold)}
    .sc-icon.r{background:rgba(220,38,38,.08);color:#dc2626}
    .sc-icon svg{width:18px;height:18px}
    .sc-val{font-size:20px;font-weight:900;color:var(--ink);letter-spacing:-.5px;line-height:1}
    .sc-lbl{font-size:11.5px;color:var(--muted);font-weight:600;margin-top:2px}

    /* Cards */
    .lease-list{display:flex;flex-direction:column;gap:11px}
    .lcard{background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;text-decoration:none;color:var(--ink);transition:box-shadow .18s,transform .15s;position:relative;overflow:hidden}
    .lcard::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px}
    .lcard.active::before{background:#16a34a}
    .lcard.expired::before{background:var(--gold)}
    .lcard.terminated::before{background:#dc2626}
    .lcard:hover{box-shadow:0 8px 24px rgba(16,34,56,.08);transform:translateY(-2px)}
    .lcard-left{display:flex;align-items:center;gap:14px;flex:1;min-width:0;padding-left:8px}
    .ldot{width:10px;height:10px;border-radius:50%;flex:0 0 10px}
    .ldot.active{background:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.15)}
    .ldot.expired{background:var(--gold);box-shadow:0 0 0 3px rgba(217,130,5,.15)}
    .ldot.terminated{background:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
    .linfo{min-width:0}
    .lprop{font-size:15px;font-weight:800;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px}
    .lmeta{font-size:12px;color:var(--muted);display:flex;flex-wrap:wrap;gap:8px}
    .lcard-right{display:flex;align-items:center;gap:14px;flex-shrink:0}
    .lprice{text-align:right}
    .lprice-val{font-size:15px;font-weight:900;color:var(--navy)}
    .lprice-lbl{font-size:10.5px;font-weight:600;color:var(--muted)}
    .lbadge{padding:4px 10px;border-radius:50rem;font-size:11.5px;font-weight:700}
    .lbadge.active{background:#dcfce7;color:#166534}
    .lbadge.expired{background:#fef3c7;color:#92400e}
    .lbadge.terminated{background:#fee2e2;color:#991b1b}

    /* Empty */
    .empty{text-align:center;padding:52px 24px;background:#fff;border:1px dashed var(--border);border-radius:14px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px;margin-bottom:20px}

    .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:9px;border:none;font:700 13.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s}
    .btn svg{width:14px;height:14px}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}
    .btn-out{background:#fff;color:var(--ink);border:1.5px solid var(--border)} .btn-out:hover{border-color:var(--navy)}

    .pg{margin-top:22px;display:flex;justify-content:center}

    @media(max-width:640px){.lcard-right{display:none}.stats{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
@php
    $allL  = $leases->getCollection();
    $active = $allL->where('status','active')->count();
    $exp    = $allL->where('status','expired')->count();
    $term   = $allL->where('status','terminated')->count();
@endphp

<div class="ph">
    <div>
        <h1>📋 Mikataba</h1>
        <p>Mikataba {{ $leases->total() }} — upangaji wako wote</p>
    </div>
    <a href="{{ route('public.properties') }}" class="btn btn-out">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Tafuta Mali
    </a>
</div>

<div class="stats">
    <div class="sc">
        <div class="sc-icon g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div><div class="sc-val">{{ $active }}</div><div class="sc-lbl">Inayoendelea</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div><div class="sc-val">{{ $exp }}</div><div class="sc-lbl">Imekwisha</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon r"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
        <div><div class="sc-val">{{ $term }}</div><div class="sc-lbl">Imefutwa</div></div>
    </div>
</div>

@if($leases->isEmpty())
    <div class="empty">
        <div class="empty-icon">📋</div>
        <h3>Hakuna Mikataba</h3>
        <p>Baada ya ombi lako kukubaliwa, mkataba utaonekana hapa.</p>
        <a href="{{ route('applications.index') }}" class="btn btn-navy">Angalia Maombi Yangu</a>
    </div>
@else
    <div class="lease-list">
        @foreach($leases as $lease)
        <a href="{{ route('leases.show', $lease) }}" class="lcard {{ $lease->status }}">
            <div class="lcard-left">
                <div class="ldot {{ $lease->status }}"></div>
                <div class="linfo">
                    <div class="lprop">{{ $lease->property->title ?? '—' }}</div>
                    <div class="lmeta">
                        <span>📍 {{ $lease->property->location ?? '—' }}</span>
                        <span>📅 {{ $lease->start_date?->format('d M Y') }} – {{ $lease->end_date?->format('d M Y') }}</span>
                        <span>🔖 {{ $lease->lease_number }}</span>
                    </div>
                </div>
            </div>
            <div class="lcard-right">
                <div class="lprice">
                    <div class="lprice-val">TZS {{ number_format((float)$lease->monthly_rent, 0, '.', ',') }}</div>
                    <div class="lprice-lbl">/mwezi</div>
                </div>
                <span class="lbadge {{ $lease->status }}">
                    @switch($lease->status)
                        @case('active')     ✓ Inaendelea @break
                        @case('expired')    ⏰ Imekwisha @break
                        @case('terminated') ✗ Imefutwa @break
                    @endswitch
                </span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        @endforeach
    </div>
    @if($leases->hasPages())<div class="pg">{{ $leases->links() }}</div>@endif
@endif
@endsection
