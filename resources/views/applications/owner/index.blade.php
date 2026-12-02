@extends('layouts.app')
@section('title', 'Maombi ya Mali Zangu')
@section('page-title', 'Maombi ya Mali Zangu')

@push('styles')
<style>
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph h1{font-size:20px;font-weight:800;margin:0 0 3px} .ph p{font-size:13px;color:var(--muted);margin:0}

    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px}
    .sc{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:11px}
    .sc-icon{width:38px;height:38px;border-radius:9px;display:grid;place-items:center;flex:0 0 38px}
    .sc-icon.n{background:rgba(16,34,56,.07);color:var(--navy)}
    .sc-icon.a{background:rgba(217,130,5,.09);color:var(--gold)}
    .sc-icon.g{background:rgba(22,163,74,.09);color:#16a34a}
    .sc-icon.r{background:rgba(220,38,38,.08);color:#dc2626}
    .sc-icon svg{width:18px;height:18px}
    .sc-val{font-size:20px;font-weight:900;color:var(--ink);letter-spacing:-.5px;line-height:1}
    .sc-lbl{font-size:11.5px;color:var(--muted);font-weight:600;margin-top:2px}

    /* Table */
    .tcard{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    .tover{overflow-x:auto}
    table{width:100%;border-collapse:collapse;min-width:680px}
    thead tr{background:#f8fafc}
    th{padding:11px 15px;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);text-align:left;border-bottom:1px solid var(--border);white-space:nowrap}
    td{padding:13px 15px;font-size:13.5px;border-bottom:1px solid #f1f4f8;vertical-align:middle}
    tbody tr:last-child td{border-bottom:none}
    tbody tr:hover td{background:#fafbfd}

    .abadge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50rem;font-size:11.5px;font-weight:700;white-space:nowrap}
    .abadge.pending{background:#fef3c7;color:#92400e}
    .abadge.approved{background:#dcfce7;color:#166534}
    .abadge.rejected{background:#fee2e2;color:#991b1b}
    .abadge.cancelled{background:#f1f5f9;color:var(--muted)}

    .btn{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:7px;border:none;font:700 12.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}

    .empty{text-align:center;padding:52px 24px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px}
    .pg{padding:14px 18px;border-top:1px solid var(--border);display:flex;justify-content:center}

    @media(max-width:720px){.stats{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
@php
    $all    = $applications->getCollection();
    $pend   = $all->where('status','pending')->count();
    $appr   = $all->where('status','approved')->count();
    $rej    = $all->where('status','rejected')->count();
@endphp

<div class="ph">
    <div>
        <h1>📋 Maombi ya Mali Zangu</h1>
        <p>Maombi {{ $applications->total() }} kutoka kwa wapangaji</p>
    </div>
    <a href="{{ route('properties.index') }}" style="display:inline-flex;align-items:center;gap:5px;padding:9px 14px;border-radius:8px;border:1.5px solid var(--border);background:#fff;color:var(--ink);font:700 13px Inter,Arial,sans-serif;text-decoration:none">
        Mali Zangu →
    </a>
</div>

<div class="stats">
    <div class="sc">
        <div class="sc-icon n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></div>
        <div><div class="sc-val">{{ $applications->total() }}</div><div class="sc-lbl">Jumla</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div><div class="sc-val" style="{{ $pend > 0 ? 'color:#d97706' : '' }}">{{ $pend }}</div><div class="sc-lbl">Zinasubiri</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div><div class="sc-val">{{ $appr }}</div><div class="sc-lbl">Zilizokubaliwa</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon r"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
        <div><div class="sc-val">{{ $rej }}</div><div class="sc-lbl">Zilizokataliwa</div></div>
    </div>
</div>

<div class="tcard">
    <div class="tover">
        @if($applications->count())
        <table>
            <thead>
                <tr>
                    <th>Mali</th>
                    <th>Mwombaji</th>
                    <th>Simu</th>
                    <th>Hali</th>
                    <th>Tarehe</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>
                        <div style="font-weight:700;font-size:14px">{{ $app->property->title ?? '—' }}</div>
                        <div style="font-size:11.5px;color:var(--muted)">📍 {{ $app->property->location ?? '—' }}</div>
                    </td>
                    <td>
                        <div style="font-weight:700">{{ $app->tenant->name ?? '—' }}</div>
                        <div style="font-size:11.5px;color:var(--muted)">{{ $app->tenant->email ?? '' }}</div>
                    </td>
                    <td style="font-size:13px">{{ $app->tenant->phone ?? '—' }}</td>
                    <td>
                        @switch($app->status)
                            @case('pending')   <span class="abadge pending">⏳ Inasubiri</span> @break
                            @case('approved')  <span class="abadge approved">✅ Imekubaliwa</span> @break
                            @case('rejected')  <span class="abadge rejected">❌ Imekataliwa</span> @break
                            @case('cancelled') <span class="abadge cancelled">🚫 Imefutwa</span> @break
                        @endswitch
                    </td>
                    <td style="font-size:12.5px;color:var(--muted)">{{ $app->applied_at?->format('d M Y') ?? $app->created_at?->format('d M Y') }}</td>
                    <td><a href="{{ route('applications.show', $app) }}" class="btn btn-navy">Angalia</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($applications->hasPages())
            <div class="pg">{{ $applications->links() }}</div>
        @endif
        @else
        <div class="empty">
            <div class="empty-icon">📭</div>
            <h3>Hakuna Maombi Bado</h3>
            <p>Maombi kutoka kwa wapangaji wa mali zako yataonekana hapa.</p>
        </div>
        @endif
    </div>
</div>
@endsection
