<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Matangazo ya nyumba, apartment, vyumba, ofisi na viwanja Tanzania — PangaNyumba.">
    <meta name="theme-color" content="#102238">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <title>Matangazo ya Mali — PangaNyumba</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--navy:#102238;--navy2:#193552;--gold:#d98205;--gold2:#f6bd57;--gold3:#fef3dc;--ink:#172033;--muted:#5a6880;--border:#dce3ed;--soft:#f4f7fb;--success:#166534;}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:Inter,"Instrument Sans","Segoe UI",system-ui,Arial,sans-serif;color:var(--ink);background:var(--soft);min-height:100vh;-webkit-font-smoothing:antialiased}

        /* ── Navbar ────────────────────────────────── */
        .navbar{background:var(--navy);position:sticky;top:0;z-index:50;border-bottom:1px solid rgba(255,255,255,.07)}
        .nav-inner{max-width:1240px;margin:0 auto;padding:0 24px;height:62px;display:flex;align-items:center;justify-content:space-between;gap:16px}
        .nav-brand{display:flex;align-items:center;gap:9px;text-decoration:none;color:#fff;font-size:20px;font-weight:900}
        .nav-brand svg{width:32px;height:32px} .nav-brand span{color:var(--gold2)}
        .nav-links{display:flex;align-items:center;gap:4px}
        .nav-link{color:#cdd8e8;font-size:13.5px;font-weight:600;padding:7px 12px;border-radius:7px;text-decoration:none;transition:background .18s,color .18s}
        .nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .nav-link.active{color:#fff}
        .nav-btn{background:var(--gold);color:var(--navy);font-size:13.5px;font-weight:800;padding:8px 18px;border-radius:8px;text-decoration:none;transition:background .18s;border:none;cursor:pointer}
        .nav-btn:hover{background:var(--gold2)}
        .nav-btn-out{color:#fff;border:1.5px solid rgba(255,255,255,.25);font-size:13.5px;font-weight:700;padding:7px 16px;border-radius:8px;text-decoration:none;transition:background .18s}
        .nav-btn-out:hover{background:rgba(255,255,255,.1)}

        /* ── Page hero ─────────────────────────────── */
        .page-hero{background:linear-gradient(120deg,var(--navy),var(--navy2));color:#fff;padding:40px 24px 60px}
        .ph-inner{max-width:1240px;margin:0 auto}
        .ph-breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;color:#9bbcd4;margin-bottom:16px}
        .ph-breadcrumb a{color:#9bbcd4;text-decoration:none} .ph-breadcrumb a:hover{color:#fff}
        .ph-breadcrumb svg{width:12px;height:12px}
        .ph-title{font-size:clamp(1.8rem,3.5vw,2.6rem);font-weight:900;letter-spacing:-1px;margin-bottom:8px}
        .ph-desc{font-size:15px;color:#9bbcd4;max-width:560px;line-height:1.7}

        /* ── Main layout ───────────────────────────── */
        .main-wrap{max-width:1240px;margin:0 auto;padding:28px 24px 64px}
        .layout{display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start}

        /* ── Sidebar filters ───────────────────────── */
        .sidebar{position:sticky;top:78px}
        .filter-card{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
        .fc-header{background:var(--navy);color:#fff;padding:14px 18px;font-size:13.5px;font-weight:800;display:flex;align-items:center;gap:8px}
        .fc-body{padding:18px}
        .fc-section{margin-bottom:20px}
        .fc-section:last-child{margin-bottom:0}
        .fc-label{font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:8px}
        .fc-input{width:100%;height:42px;padding:0 12px;border:1.5px solid var(--border);border-radius:9px;outline:none;background:#f8fafc;color:var(--ink);font:inherit;font-size:14px;transition:border-color .18s,box-shadow .18s}
        .fc-input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(217,130,5,.1);background:#fff}
        .fc-input::placeholder{color:#9daab8}
        select.fc-input{appearance:none;cursor:pointer;padding-right:32px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:15px}
        .price-row{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .fc-btn{width:100%;height:42px;border-radius:9px;border:none;font:700 14px Inter,Arial,sans-serif;cursor:pointer;transition:background .18s;display:flex;align-items:center;justify-content:center;gap:7px}
        .fc-btn-search{background:var(--navy);color:#fff;margin-bottom:8px} .fc-btn-search:hover{background:var(--gold)}
        .fc-btn-reset{background:#fff;color:var(--muted);border:1.5px solid var(--border)} .fc-btn-reset:hover{border-color:var(--navy);color:var(--navy)}

        /* Category pills (above grid) */
        .cat-pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
        .cat-pill{display:inline-flex;align-items:center;gap:5px;padding:8px 15px;border-radius:50rem;border:1.5px solid var(--border);background:#fff;color:var(--muted);font-size:13px;font-weight:700;text-decoration:none;transition:border-color .18s,background .18s,color .18s}
        .cat-pill:hover{border-color:var(--navy);color:var(--ink)}
        .cat-pill.active{background:var(--navy);border-color:var(--navy);color:#fff}

        /* Results header */
        .results-header{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        .results-count{font-size:14px;color:var(--muted)}
        .results-count strong{color:var(--ink)}
        .sort-wrap{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted)}
        .sort-wrap select{height:38px;padding:0 32px 0 10px;border:1.5px solid var(--border);border-radius:8px;background:#fff;font:600 13px Inter,Arial,sans-serif;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 8px center;background-size:14px;outline:none}

        /* ── Property grid ─────────────────────────── */
        .prop-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
        .prop-card{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden;text-decoration:none;color:var(--ink);display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s}
        .prop-card:hover{box-shadow:0 12px 32px rgba(16,34,56,.1);transform:translateY(-3px)}
        .prop-img{position:relative;height:190px;background:linear-gradient(135deg,#dce3ed,#c8d4e8);overflow:hidden}
        .prop-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
        .prop-card:hover .prop-img img{transform:scale(1.04)}
        .prop-img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;color:#9bacc0;font-size:12px}
        .prop-img-ph svg{width:36px;height:36px;opacity:.35}
        .prop-status{position:absolute;top:10px;left:10px;padding:3px 9px;border-radius:50rem;font-size:11px;font-weight:700}
        .prop-status.available{background:#dcfce7;color:#166534}
        .prop-status.rented{background:#fef3c7;color:#92400e}
        .prop-type{position:absolute;bottom:10px;right:10px;padding:3px 9px;border-radius:50rem;background:rgba(16,34,56,.78);color:var(--gold2);font-size:11px;font-weight:700;backdrop-filter:blur(4px)}
        .prop-body{padding:16px 18px;flex:1;display:flex;flex-direction:column}
        .prop-title{font-size:15px;font-weight:800;color:var(--ink);margin-bottom:4px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical}
        .prop-loc{font-size:12.5px;color:var(--muted);display:flex;align-items:center;gap:3px;margin-bottom:10px}
        .prop-loc svg{width:12px;height:12px;flex:0 0 12px}
        .prop-feats{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px}
        .prop-feat{font-size:11.5px;color:var(--muted);background:var(--soft);border-radius:5px;padding:2px 7px}
        .prop-footer{display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:12px;border-top:1px solid var(--border)}
        .prop-price{font-size:17px;font-weight:900;color:var(--navy);letter-spacing:-.4px}
        .prop-price small{font-size:11px;font-weight:600;color:var(--muted);display:block}
        .view-btn{display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;background:var(--navy);color:#fff;font-size:12.5px;font-weight:700;transition:background .18s}
        .prop-card:hover .view-btn{background:var(--gold)}

        /* ── Empty state ───────────────────────────── */
        .empty-state{text-align:center;padding:64px 24px;background:#fff;border:1px solid var(--border);border-radius:14px;grid-column:1/-1}
        .empty-state .ei{font-size:52px;margin-bottom:14px}
        .empty-state h3{font-size:18px;font-weight:800;margin-bottom:8px}
        .empty-state p{color:var(--muted);font-size:14px;margin-bottom:22px}
        .btn-primary{display:inline-flex;align-items:center;gap:7px;padding:11px 20px;border-radius:10px;background:var(--navy);color:#fff;font:700 14px Inter,Arial,sans-serif;text-decoration:none;transition:background .18s}
        .btn-primary:hover{background:var(--gold)}

        /* ── Pagination ────────────────────────────── */
        .pagination-wrap{margin-top:28px;display:flex;justify-content:center}

        @media(max-width:900px){.layout{grid-template-columns:1fr}.sidebar{position:static}.prop-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:580px){.prop-grid{grid-template-columns:1fr}.main-wrap{padding:20px 16px 48px}}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-brand">
            <svg viewBox="0 0 100 100" fill="none"><circle cx="50" cy="50" r="41" stroke="url(#pig)" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#pig)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="pig" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs></svg>
            Panga<span>Nyumba</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="nav-link">Mwanzo</a>
            <a href="{{ route('public.properties') }}" class="nav-link active">Matangazo</a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-btn">Dashibodi</a>
            @else
                <a href="{{ route('login') }}" class="nav-btn-out">Ingia</a>
                <a href="{{ route('register') }}" class="nav-btn">Jisajili</a>
            @endauth
        </div>
    </div>
</nav>

<div class="page-hero">
    <div class="ph-inner">
        <div class="ph-breadcrumb">
            <a href="{{ route('home') }}">Mwanzo</a>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Matangazo</span>
        </div>
        <h1 class="ph-title">Mali Zinazopatikana Tanzania</h1>
        <p class="ph-desc">Nyumba, vyumba, apartment, ofisi na viwanja — tafuta unachohitaji kwa urahisi na usalama.</p>
    </div>
</div>

<div class="main-wrap">
    <div class="layout">

        {{-- ═══ Sidebar Filters ═══ --}}
        <aside class="sidebar">
            <div class="filter-card">
                <div class="fc-header">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    Vichujio vya Utafutaji
                </div>
                <div class="fc-body">
                    <form method="GET" action="{{ route('public.properties') }}" novalidate>
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif

                        <div class="fc-section">
                            <div class="fc-label">Tafuta kwa jina au eneo</div>
                            <input type="search" name="search" class="fc-input" value="{{ request('search') }}" placeholder="Mbezi, Sinza, Kinondoni...">
                        </div>

                        <div class="fc-section">
                            <div class="fc-label">Aina ya mali</div>
                            <select name="property_type" class="fc-input">
                                <option value="">Aina zote</option>
                                <option value="house"     @selected(request('property_type')==='house')>🏠 Nyumba</option>
                                <option value="apartment" @selected(request('property_type')==='apartment')>🏢 Apartment</option>
                                <option value="room"      @selected(request('property_type')==='room')>🛏 Chumba</option>
                                <option value="office"    @selected(request('property_type')==='office')>💼 Ofisi</option>
                                <option value="shop"      @selected(request('property_type')==='shop')>🏪 Duka</option>
                                <option value="plot"      @selected(request('property_type')==='plot')>🌿 Kiwanja</option>
                            </select>
                        </div>

                        <div class="fc-section">
                            <div class="fc-label">Bei (TZS kwa mwezi)</div>
                            <div class="price-row">
                                <input type="number" name="min_price" class="fc-input" value="{{ request('min_price') }}" placeholder="Kidogo" min="0" style="font-size:13px">
                                <input type="number" name="max_price" class="fc-input" value="{{ request('max_price') }}" placeholder="Zaidi" min="0" style="font-size:13px">
                            </div>
                        </div>

                        <div class="fc-section">
                            <div class="fc-label">Vyumba vya kulala (angalau)</div>
                            <select name="bedrooms" class="fc-input">
                                <option value="">Yoyote</option>
                                @foreach([1,2,3,4,5] as $n)
                                    <option value="{{ $n }}" @selected(request('bedrooms')==(string)$n)>{{ $n }}+</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="fc-section">
                            <div class="fc-label">Panga matokeo kwa</div>
                            <select name="sort" class="fc-input">
                                <option value="newest"     @selected(request('sort','newest')==='newest')>Mpya zaidi kwanza</option>
                                <option value="price_low"  @selected(request('sort')==='price_low')>Bei: Ndogo → Kubwa</option>
                                <option value="price_high" @selected(request('sort')==='price_high')>Bei: Kubwa → Ndogo</option>
                            </select>
                        </div>

                        <button type="submit" class="fc-btn fc-btn-search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            Tafuta
                        </button>
                        @if(request()->hasAny(['search','property_type','min_price','max_price','bedrooms','sort']))
                            <a href="{{ route('public.properties') }}" class="fc-btn fc-btn-reset" style="display:flex">Futa vichujio</a>
                        @endif
                    </form>
                </div>
            </div>
        </aside>

        {{-- ═══ Results ═══ --}}
        <div>
            {{-- Category pills --}}
            <div class="cat-pills">
                <a href="{{ route('public.properties') }}" class="cat-pill {{ !request('category') ? 'active' : '' }}">
                    🏘 Mali Zote
                </a>
                <a href="{{ route('public.properties', ['category' => 'houses']) }}" class="cat-pill {{ request('category') === 'houses' ? 'active' : '' }}">
                    🏠 Nyumba / Vyumba
                </a>
                <a href="{{ route('public.properties', ['category' => 'plots']) }}" class="cat-pill {{ request('category') === 'plots' ? 'active' : '' }}">
                    🌿 Viwanja
                </a>
            </div>

            {{-- Results header --}}
            <div class="results-header">
                <p class="results-count">
                    Mali <strong>{{ $properties->total() }}</strong> zimepatikana
                    @if(request()->hasAny(['search','property_type','min_price','max_price','bedrooms']))
                        kwa vichujio vyako
                    @endif
                </p>
            </div>

            {{-- Grid --}}
            <div class="prop-grid">
                @forelse($properties as $property)
                <a href="{{ route('public.properties.show', $property) }}" class="prop-card">
                    <div class="prop-img">
                        @if($property->primaryImage)
                            <img src="{{ asset('storage/'.$property->primaryImage->image_path) }}" alt="{{ $property->title }}" loading="lazy">
                        @else
                            <div class="prop-img-ph">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                Picha haijapatikana
                            </div>
                        @endif
                        <span class="prop-status {{ $property->status }}">
                            @switch($property->status)
                                @case('available') ✅ Inapatikana @break
                                @case('rented') 🔑 Imepangwa @break
                                @default {{ ucfirst($property->status) }}
                            @endswitch
                        </span>
                        <span class="prop-type">
                            @switch($property->property_type)
                                @case('house') 🏠 Nyumba @break @case('apartment') 🏢 Apt @break
                                @case('room') 🛏 Chumba @break @case('office') 💼 Ofisi @break
                                @case('shop') 🏪 Duka @break @case('plot') 🌿 Kiwanja @break
                                @default {{ ucfirst($property->property_type) }}
                            @endswitch
                        </span>
                    </div>
                    <div class="prop-body">
                        <div class="prop-title">{{ $property->title }}</div>
                        <div class="prop-loc">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $property->location }}
                        </div>
                        @if($property->bedrooms !== null || $property->bathrooms !== null)
                        <div class="prop-feats">
                            @if($property->bedrooms !== null)<span class="prop-feat">🛏 {{ $property->bedrooms }} kulala</span>@endif
                            @if($property->bathrooms !== null)<span class="prop-feat">🚿 {{ $property->bathrooms }} kuoga</span>@endif
                            @if($property->size_sqm ?? false)<span class="prop-feat">📐 {{ number_format($property->size_sqm) }}m²</span>@endif
                        </div>
                        @endif
                        <div class="prop-footer">
                            <div class="prop-price">
                                TZS {{ number_format((float)$property->price, 0, '.', ',') }}
                                <small>{{ $property->property_type === 'plot' ? 'bei jumla' : 'kwa mwezi' }}</small>
                            </div>
                            <span class="view-btn">
                                Angalia
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="empty-state">
                    <div class="ei">🏚</div>
                    <h3>Hakuna Mali Inayolingana</h3>
                    <p>Jaribu kubadilisha au kufuta vichujio ili uone matangazo zaidi.</p>
                    <a href="{{ route('public.properties') }}" class="btn-primary">Angalia Mali Zote</a>
                </div>
                @endforelse
            </div>

            @if($properties->hasPages())
                <div class="pagination-wrap">{{ $properties->links() }}</div>
            @endif
        </div>

    </div>
</div>

<script>if('serviceWorker' in navigator && location.protocol==='https:'){window.addEventListener('load',function(){navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function(){});});}</script>
</body>
</html>
