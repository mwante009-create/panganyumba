@extends('layouts.app')
@section('title', 'Mali Zangu')
@section('page-title', 'Mali Zangu')

@push('styles')
<style>
    /* ─── Page header ─────────────────────── */
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph-left h1{font-size:20px;font-weight:800;color:var(--ink);margin:0 0 3px}
    .ph-left p{font-size:13px;color:var(--muted);margin:0}

    /* ─── Stats strip ─────────────────────── */
    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px}
    .sc{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:11px}
    .sc-icon{width:38px;height:38px;border-radius:9px;display:grid;place-items:center;flex:0 0 38px}
    .sc-icon.n{background:rgba(16,34,56,.07);color:var(--navy)}
    .sc-icon.g{background:rgba(22,163,74,.09);color:#16a34a}
    .sc-icon.a{background:rgba(217,130,5,.09);color:var(--gold)}
    .sc-icon.r{background:rgba(220,38,38,.08);color:#dc2626}
    .sc-icon svg{width:18px;height:18px}
    .sc-val{font-size:20px;font-weight:900;color:var(--ink);letter-spacing:-.5px;line-height:1}
    .sc-lbl{font-size:11.5px;color:var(--muted);font-weight:600;margin-top:2px}

    /* ─── Filter bar ──────────────────────── */
    .fbar{background:#fff;border:1px solid var(--border);border-radius:12px;padding:16px 18px;margin-bottom:20px}
    .fg{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:10px;align-items:end}
    .fl{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:5px}
    .fi{width:100%;height:40px;padding:0 11px;border:1.5px solid var(--border);border-radius:8px;outline:none;background:#f8fafc;color:var(--ink);font:inherit;font-size:13.5px;transition:border-color .15s}
    .fi:focus{border-color:var(--gold);background:#fff}
    .fi::placeholder{color:#9daab8}
    select.fi{appearance:none;cursor:pointer;padding-right:28px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 9px center;background-size:14px}
    .fbtn{height:40px;padding:0 16px;border-radius:8px;border:none;background:var(--navy);color:#fff;font:700 13.5px Inter,Arial,sans-serif;cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;transition:background .15s}
    .fbtn:hover{background:var(--gold)}
    .fbtn svg{width:14px;height:14px}
    .fbtn-ghost{background:#fff;color:var(--muted);border:1.5px solid var(--border);} .fbtn-ghost:hover{color:var(--ink);border-color:var(--navy)}

    /* ─── Results info ────────────────────── */
    .rinfo{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;flex-wrap:wrap}
    .rcount{font-size:13px;color:var(--muted)}
    .rcount strong{color:var(--ink);font-weight:700}

    /* ─── Property grid ───────────────────── */
    .pgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
    .pcard{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden;text-decoration:none;color:var(--ink);display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s}
    .pcard:hover{box-shadow:0 10px 28px rgba(16,34,56,.09);transform:translateY(-3px)}
    .pimg{position:relative;height:180px;background:linear-gradient(135deg,#dce3ed,#c8d4e8);overflow:hidden}
    .pimg img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
    .pcard:hover .pimg img{transform:scale(1.05)}
    .pimg-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;color:#9bacc0}
    .pimg-ph svg{width:34px;height:34px;opacity:.3}
    .pimg-ph span{font-size:12px}
    .pchip{position:absolute;bottom:9px;right:9px;padding:3px 9px;border-radius:50rem;background:rgba(16,34,56,.78);color:var(--gold2);font-size:10.5px;font-weight:700;backdrop-filter:blur(4px)}
    .pstatus{position:absolute;top:9px;left:9px;padding:3px 9px;border-radius:50rem;font-size:10.5px;font-weight:700}
    .pstatus.available{background:#dcfce7;color:#166534}
    .pstatus.rented{background:#fef3c7;color:#92400e}
    .pstatus.sold{background:#fee2e2;color:#991b1b}
    .pbody{padding:14px 16px;flex:1;display:flex;flex-direction:column}
    .pname{font-size:14.5px;font-weight:800;color:var(--ink);margin-bottom:4px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical}
    .ploc{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:3px;margin-bottom:9px}
    .ploc svg{width:11px;height:11px;flex:0 0 11px}
    .pfeats{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:9px}
    .pfeat{font-size:11px;color:var(--muted);background:var(--soft);border-radius:5px;padding:2px 7px}
    .pfoot{display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:10px;border-top:1px solid var(--border)}
    .pprice{font-size:16px;font-weight:900;color:var(--navy);letter-spacing:-.4px}
    .pprice small{font-size:10px;font-weight:600;color:var(--muted);display:block}
    .pgo{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;color:var(--gold)}

    /* ─── Empty ───────────────────────────── */
    .empty{text-align:center;padding:52px 24px;background:#fff;border:1px solid var(--border);border-radius:14px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px;margin-bottom:20px}

    /* ─── Buttons ─────────────────────────── */
    .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:9px;border:none;font:700 13.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s,transform .12s;white-space:nowrap}
    .btn:hover{transform:translateY(-1px)}
    .btn svg{width:14px;height:14px}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}
    .btn-out{background:#fff;color:var(--ink);border:1.5px solid var(--border)} .btn-out:hover{border-color:var(--navy)}

    /* ─── Pagination ──────────────────────── */
    .pg{margin-top:24px;display:flex;justify-content:center}

    @media(max-width:900px){.pgrid{grid-template-columns:repeat(2,1fr)}.stats{grid-template-columns:repeat(2,1fr)}.fg{grid-template-columns:1fr 1fr}}
    @media(max-width:580px){.pgrid{grid-template-columns:1fr}.fg{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $allProps = $properties->getCollection();
    $totalAll  = $properties->total();
    $available = $allProps->where('status','available')->count();
    $rented    = $allProps->where('status','rented')->count();
    $sold      = $allProps->where('status','sold')->count();
@endphp

{{-- Page header --}}
<div class="ph">
    <div class="ph-left">
        <h1>Mali Zangu</h1>
        <p>Mali {{ $totalAll }} zilizotangazwa</p>
    </div>
    @permission('create_property')
    <a href="{{ route('properties.create') }}" class="btn btn-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Weka Tangazo
    </a>
    @endpermission
</div>

{{-- Stats --}}
<div class="stats">
    <div class="sc">
        <div class="sc-icon n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
        <div><div class="sc-val">{{ $totalAll }}</div><div class="sc-lbl">Mali Zote</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div><div class="sc-val">{{ $available }}</div><div class="sc-lbl">Zinapatikana</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><div class="sc-val">{{ $rented }}</div><div class="sc-lbl">Zimepangwa</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon r"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></div>
        <div><div class="sc-val">{{ $sold }}</div><div class="sc-lbl">Zimeuzwa</div></div>
    </div>
</div>

{{-- Filter --}}
<div class="fbar">
    <form method="GET" action="{{ route('properties.index') }}" novalidate>
        <div class="fg">
            <div>
                <label class="fl" for="fs">Tafuta</label>
                <input type="search" id="fs" name="search" class="fi" value="{{ request('search') }}" placeholder="Jina, eneo…">
            </div>
            <div>
                <label class="fl" for="ft">Aina</label>
                <select id="ft" name="property_type" class="fi">
                    <option value="">Zote</option>
                    <option value="house"     @selected(request('property_type')==='house')>Nyumba</option>
                    <option value="apartment" @selected(request('property_type')==='apartment')>Apartment</option>
                    <option value="room"      @selected(request('property_type')==='room')>Chumba</option>
                    <option value="office"    @selected(request('property_type')==='office')>Ofisi</option>
                    <option value="shop"      @selected(request('property_type')==='shop')>Duka</option>
                    <option value="plot"      @selected(request('property_type')==='plot')>Kiwanja</option>
                </select>
            </div>
            <div>
                <label class="fl" for="fst">Hali</label>
                <select id="fst" name="status" class="fi">
                    <option value="">Zote</option>
                    <option value="available" @selected(request('status')==='available')>Inapatikana</option>
                    <option value="rented"    @selected(request('status')==='rented')>Imepangwa</option>
                    <option value="sold"      @selected(request('status')==='sold')>Imeuzwa</option>
                </select>
            </div>
            <div>
                <label class="fl" for="fso">Panga</label>
                <select id="fso" name="sort" class="fi">
                    <option value="newest"     @selected(request('sort','newest')==='newest')>Mpya zaidi</option>
                    <option value="price_low"  @selected(request('sort')==='price_low')>Bei ↑</option>
                    <option value="price_high" @selected(request('sort')==='price_high')>Bei ↓</option>
                </select>
            </div>
            @if(request('mine'))<input type="hidden" name="mine" value="1">@endif
            <div style="display:flex;gap:7px">
                <button type="submit" class="fbtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Tafuta
                </button>
                @if(request()->hasAny(['search','property_type','status','sort']))
                    <a href="{{ route('properties.index') }}" class="fbtn fbtn-ghost" style="display:flex;align-items:center;text-decoration:none">✕</a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Results --}}
<div class="rinfo">
    <p class="rcount">Mali <strong>{{ $properties->total() }}</strong> zimepatikana</p>
</div>

@if($properties->count())
    <div class="pgrid">
        @foreach($properties as $property)
        <a href="{{ route('properties.show', $property) }}" class="pcard">
            <div class="pimg">
                @if($property->primaryImage)
                    <img src="{{ asset('storage/'.$property->primaryImage->image_path) }}" alt="{{ $property->title }}" loading="lazy">
                @else
                    <div class="pimg-ph">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        <span>Picha haijaongezwa</span>
                    </div>
                @endif
                <span class="pstatus {{ $property->status }}">
                    @switch($property->status)
                        @case('available') ✅ Inapatikana @break
                        @case('rented')    🔑 Imepangwa @break
                        @case('sold')      🚫 Imeuzwa @break
                    @endswitch
                </span>
                <span class="pchip">
                    @switch($property->property_type)
                        @case('house') 🏠 Nyumba @break @case('apartment') 🏢 Apt @break
                        @case('room') 🛏 Chumba @break @case('plot') 🌿 Kiwanja @break
                        @case('office') 💼 Ofisi @break @case('shop') 🏪 Duka @break
                        @default {{ ucfirst($property->property_type) }}
                    @endswitch
                </span>
            </div>
            <div class="pbody">
                <div class="pname">{{ $property->title }}</div>
                <div class="ploc">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $property->location }}
                </div>
                @if($property->bedrooms !== null || $property->bathrooms !== null)
                <div class="pfeats">
                    @if($property->bedrooms !== null)<span class="pfeat">🛏 {{ $property->bedrooms }}</span>@endif
                    @if($property->bathrooms !== null)<span class="pfeat">🚿 {{ $property->bathrooms }}</span>@endif
                    @if($property->size_sqm ?? false)<span class="pfeat">📐 {{ number_format($property->size_sqm) }}m²</span>@endif
                </div>
                @endif
                <div class="pfoot">
                    <div class="pprice">
                        TZS {{ number_format((float)$property->price, 0, '.', ',') }}
                        <small>{{ $property->property_type === 'plot' ? 'jumla' : '/mwezi' }}</small>
                    </div>
                    <span class="pgo">Angalia →</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @if($properties->hasPages())
        <div class="pg">{{ $properties->links() }}</div>
    @endif
@else
    <div class="empty">
        <div class="empty-icon">🏚</div>
        <h3>Hakuna Mali</h3>
        <p>Hakuna mali inayolingana na vichujio vyako.</p>
        @permission('create_property')
        <a href="{{ route('properties.create') }}" class="btn btn-navy">Weka Tangazo la Kwanza</a>
        @endpermission
    </div>
@endif
@endsection
