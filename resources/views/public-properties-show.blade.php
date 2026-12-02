<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102238">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <meta name="description" content="{{ $property->title }} — {{ $property->location }} | PangaNyumba">
    <title>{{ $property->title }} | PangaNyumba</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

    <style>
        :root{--navy:#102238;--navy2:#193552;--gold:#d98205;--gold2:#f6bd57;--gold3:#fef3dc;--ink:#172033;--muted:#5a6880;--border:#dce3ed;--soft:#f4f7fb;--success:#166534;--success-bg:#f0fdf4;--success-bd:#bbf7d0;}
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
        .nav-btn{background:var(--gold);color:var(--navy);font-size:13.5px;font-weight:800;padding:8px 18px;border-radius:8px;text-decoration:none;transition:background .18s}
        .nav-btn:hover{background:var(--gold2)}
        .nav-btn-out{color:#fff;border:1.5px solid rgba(255,255,255,.25);font-size:13.5px;font-weight:700;padding:7px 16px;border-radius:8px;text-decoration:none;transition:background .18s}
        .nav-btn-out:hover{background:rgba(255,255,255,.1)}

        /* ── Layout ────────────────────────────────── */
        .page{max-width:1140px;margin:0 auto;padding:24px 24px 64px}
        .breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted);margin-bottom:18px}
        .breadcrumb a{color:var(--muted);text-decoration:none} .breadcrumb a:hover{color:var(--navy)}
        .breadcrumb svg{width:12px;height:12px}

        .layout{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start}

        /* ── Cards ─────────────────────────────────── */
        .card{background:#fff;border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:20px}
        .card:last-child{margin-bottom:0}

        /* ── Gallery ───────────────────────────────── */
        .gallery-main{position:relative;height:440px;background:linear-gradient(135deg,#dce3ed,#c8d4e8);overflow:hidden}
        .gallery-main img{width:100%;height:100%;object-fit:cover;display:block}
        .gallery-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:#9bacc0;font-size:14px}
        .gallery-ph svg{width:48px;height:48px;opacity:.3}
        .gallery-badge{position:absolute;top:14px;left:14px;padding:5px 13px;border-radius:50rem;background:#dcfce7;color:#166534;font-size:12px;font-weight:800;backdrop-filter:blur(4px)}
        .gallery-type{position:absolute;bottom:14px;right:14px;padding:5px 13px;border-radius:50rem;background:rgba(16,34,56,.78);color:var(--gold2);font-size:12px;font-weight:700;backdrop-filter:blur(4px)}

        .thumbs{display:flex;gap:8px;overflow-x:auto;padding:10px 14px;scroll-snap-type:x mandatory}
        .thumbs::-webkit-scrollbar{height:4px} .thumbs::-webkit-scrollbar-thumb{background:var(--border);border-radius:2px}
        .thumb{flex:0 0 88px;height:66px;border-radius:8px;object-fit:cover;border:2px solid transparent;cursor:pointer;scroll-snap-align:start;transition:border-color .18s,transform .15s}
        .thumb:hover,.thumb.active{border-color:var(--gold);transform:scale(1.03)}

        /* ── Property header ───────────────────────── */
        .prop-header{padding:24px 28px 0}
        .prop-title{font-size:26px;font-weight:900;letter-spacing:-.6px;color:var(--ink);margin-bottom:6px}
        .prop-loc{font-size:15px;color:var(--muted);display:flex;align-items:center;gap:5px;margin-bottom:0}
        .prop-loc svg{width:14px;height:14px;flex:0 0 14px}

        /* ── Stats grid ────────────────────────────── */
        .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;padding:20px 28px}
        .stat-box{text-align:center;background:var(--soft);border:1px solid var(--border);border-radius:10px;padding:14px 10px}
        .stat-icon{font-size:18px;margin-bottom:3px}
        .stat-val{font-size:16px;font-weight:900;color:var(--navy)}
        .stat-lbl{font-size:11px;color:var(--muted);font-weight:600;margin-top:1px}

        /* ── Description ───────────────────────────── */
        .desc-section{padding:0 28px 24px}
        .desc-title{font-size:15px;font-weight:800;color:var(--navy);margin-bottom:10px}
        .desc-text{font-size:14.5px;line-height:1.85;color:#334155;white-space:pre-line}

        /* ── Map ───────────────────────────────────── */
        .map-section{padding:0 28px 24px}
        .map-title{font-size:15px;font-weight:800;color:var(--navy);margin-bottom:12px}
        #property-map{width:100%;height:320px;border:1px solid var(--border);border-radius:12px;background:#edf1f5;z-index:1}
        .map-note{font-size:13px;color:var(--muted);margin-top:10px;line-height:1.6}
        .map-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
        .map-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:9px;font-size:13px;font-weight:700;text-decoration:none;transition:background .18s}
        .map-btn-navy{background:var(--navy);color:#fff} .map-btn-navy:hover{background:var(--gold)}
        .map-btn-gold{background:var(--gold);color:var(--ink)} .map-btn-gold:hover{background:var(--gold2)}

        /* ── Sidebar ──────────────────────────────── */
        .sidebar{position:sticky;top:78px}
        .price-card{background:linear-gradient(135deg,var(--navy),#193e5f);color:#fff;border-radius:16px;padding:24px;margin-bottom:16px}
        .pc-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:#9bbcd4;margin-bottom:6px}
        .pc-price{font-size:30px;font-weight:900;color:var(--gold2);letter-spacing:-.6px;margin-bottom:4px}
        .pc-per{font-size:13px;color:#9bbcd4;margin-bottom:18px}
        .pc-divider{border:none;border-top:1px solid rgba(255,255,255,.12);margin:14px 0}
        .pc-row{display:flex;justify-content:space-between;gap:8px;margin-bottom:8px;font-size:13.5px}
        .pc-row-label{color:#9bbcd4}
        .pc-row-value{font-weight:700;color:#fff;text-align:right}

        /* Apply CTA */
        .apply-btn{
            width:100%;height:52px;border:none;border-radius:12px;
            font:800 16px Inter,Arial,sans-serif;cursor:pointer;
            display:flex;align-items:center;justify-content:center;gap:8px;
            transition:background .2s,transform .18s;
            box-shadow:0 8px 22px rgba(22,163,74,.22);
            margin-bottom:12px;text-decoration:none;
        }
        .apply-btn.green{background:#16a34a;color:#fff} .apply-btn.green:hover{background:#15803d;transform:translateY(-2px)}
        .apply-btn.gold{background:var(--gold);color:var(--ink)} .apply-btn.gold:hover{background:var(--gold2);transform:translateY(-2px)}
        .apply-btn.navy{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2)} .apply-btn.navy:hover{background:rgba(255,255,255,.18)}

        .security-note{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px;font-size:12.5px;color:#9bbcd4;line-height:1.55;margin-top:12px}
        .security-note svg{width:16px;height:16px;flex:0 0 16px;margin-top:1px}

        @media(max-width:900px){.layout{grid-template-columns:1fr}.sidebar{position:static}.stats-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:560px){.gallery-main{height:280px}.stats-grid{grid-template-columns:1fr 1fr}.page{padding:16px 16px 48px}.prop-header{padding:20px 20px 0}.desc-section,.map-section{padding-left:20px;padding-right:20px}}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-brand">
            <svg viewBox="0 0 100 100" fill="none"><circle cx="50" cy="50" r="41" stroke="url(#psg)" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#psg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="psg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs></svg>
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

<main class="page">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Mwanzo</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        <a href="{{ route('public.properties') }}">Matangazo</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        <span>{{ $property->title }}</span>
    </div>

    <div class="layout">

        {{-- ═══ Left: Property Details ═══ --}}
        <div>
            {{-- Gallery --}}
            <div class="card">
                <div class="gallery-main">
                    @php
                        $propertyImages = $property->images ?? collect();
                        $mainImage = $property->primaryImage ?? $propertyImages->first();
                    @endphp

                    @if($mainImage && $mainImage->image_path)
                        <img id="main-img" src="{{ asset('storage/'.$mainImage->image_path) }}" alt="{{ $property->title }}"
                             onerror="this.style.display='none';document.getElementById('img-err').style.display='flex'">
                        <div id="img-err" class="gallery-ph" style="display:none">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            Picha haikuweza kufunguka
                        </div>
                    @else
                        <div class="gallery-ph">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <strong>Hakuna picha iliyowekwa</strong>
                            <span>Mali hii bado haina picha iliyounganishwa.</span>
                        </div>
                    @endif

                    <span class="gallery-badge">✅ Inapatikana</span>
                    <span class="gallery-type">
                        @switch($property->property_type)
                            @case('house') 🏠 Nyumba @break @case('apartment') 🏢 Apartment @break
                            @case('room') 🛏 Chumba @break @case('office') 💼 Ofisi @break
                            @case('shop') 🏪 Duka @break @case('plot') 🌿 Kiwanja @break
                            @default {{ ucfirst($property->property_type) }}
                        @endswitch
                    </span>
                </div>

                @if($propertyImages->count() > 1)
                <div class="thumbs" role="list" aria-label="Picha zote za mali">
                    @foreach($propertyImages as $img)
                        @if($img->image_path)
                        <img role="listitem" src="{{ asset('storage/'.$img->image_path) }}" alt="Picha {{ $loop->iteration }}"
                             class="thumb {{ $mainImage && $mainImage->id === $img->id ? 'active' : '' }}"
                             onclick="changeMainImage(this, '{{ asset('storage/'.$img->image_path) }}')"
                             loading="lazy">
                        @endif
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Header --}}
            <div class="card">
                <div class="prop-header">
                    <h1 class="prop-title">{{ $property->title }}</h1>
                    <div class="prop-loc">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $property->location }}
                    </div>
                </div>

                {{-- Stats --}}
                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-icon">
                            @switch($property->property_type)
                                @case('house') 🏠 @break @case('apartment') 🏢 @break
                                @case('room') 🛏 @break @case('office') 💼 @break
                                @case('shop') 🏪 @break @case('plot') 🌿 @break
                                @default 🏗
                            @endswitch
                        </div>
                        <div class="stat-val">
                            @switch($property->property_type)
                                @case('house') Nyumba @break @case('apartment') Apartment @break
                                @case('room') Chumba @break @case('office') Ofisi @break
                                @case('shop') Duka @break @case('plot') Kiwanja @break
                                @default {{ ucfirst($property->property_type) }}
                            @endswitch
                        </div>
                        <div class="stat-lbl">Aina ya mali</div>
                    </div>
                    @if($property->bedrooms !== null)
                    <div class="stat-box">
                        <div class="stat-icon">🛏</div>
                        <div class="stat-val">{{ $property->bedrooms }}</div>
                        <div class="stat-lbl">Vyumba kulala</div>
                    </div>
                    @endif
                    @if($property->bathrooms !== null)
                    <div class="stat-box">
                        <div class="stat-icon">🚿</div>
                        <div class="stat-val">{{ $property->bathrooms }}</div>
                        <div class="stat-lbl">Vyumba kuoga</div>
                    </div>
                    @endif
                    @if($property->size_sqm ?? false)
                    <div class="stat-box">
                        <div class="stat-icon">📐</div>
                        <div class="stat-val">{{ number_format($property->size_sqm) }}</div>
                        <div class="stat-lbl">m² ukubwa</div>
                    </div>
                    @endif
                </div>

                {{-- Description --}}
                @if($property->description)
                <div class="desc-section">
                    <div class="desc-title">📝 Maelezo ya Mali</div>
                    <p class="desc-text">{{ $property->description }}</p>
                </div>
                @endif

                {{-- Map --}}
                <div class="map-section">
                    <div class="map-title">📍 Mahali ilipo</div>
                    @if($property->latitude !== null && $property->longitude !== null)
                        <div id="property-map"></div>
                        <p class="map-note">Alama inaonyesha eneo lililohifadhiwa kwenye tangazo. Hakikisha mmiliki ameweka eneo sahihi.</p>
                        <div class="map-actions">
                            <a class="map-btn map-btn-navy" target="_blank" rel="noopener noreferrer"
                               href="https://www.google.com/maps/dir/?api=1&destination={{ $property->latitude }},{{ $property->longitude }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                Pata maelekezo
                            </a>
                            <a class="map-btn map-btn-gold" target="_blank" rel="noopener noreferrer"
                               href="https://www.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}">
                                Fungua Google Maps
                            </a>
                        </div>
                    @else
                        <p class="map-note">Ramani haipatikani kwa saba coordinates za eneo hili hazijawekwa. Eneo lililoandikwa: <strong>{{ $property->location }}</strong>.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══ Right: Sidebar ═══ --}}
        <aside>
            <div class="price-card">
                <div class="pc-label">Bei</div>
                <div class="pc-price">TZS {{ number_format((float)$property->price, 0, '.', ',') }}</div>
                <div class="pc-per">{{ $property->property_type === 'plot' ? 'bei ya jumla' : 'kwa mwezi' }}</div>

                <div class="pc-divider"></div>

                <div class="pc-row">
                    <span class="pc-row-label">Aina</span>
                    <span class="pc-row-value">
                        @switch($property->property_type)
                            @case('house') Nyumba @break @case('apartment') Apartment @break
                            @case('room') Chumba @break @case('office') Ofisi @break
                            @case('shop') Duka @break @case('plot') Kiwanja @break
                            @default {{ ucfirst($property->property_type) }}
                        @endswitch
                    </span>
                </div>
                @if($property->bedrooms !== null)
                <div class="pc-row"><span class="pc-row-label">🛏 Kulala</span><span class="pc-row-value">{{ $property->bedrooms }}</span></div>
                @endif
                @if($property->bathrooms !== null)
                <div class="pc-row"><span class="pc-row-label">🚿 Kuoga</span><span class="pc-row-value">{{ $property->bathrooms }}</span></div>
                @endif
                @if($property->size_sqm ?? false)
                <div class="pc-row"><span class="pc-row-label">📐 Ukubwa</span><span class="pc-row-value">{{ number_format($property->size_sqm) }} m²</span></div>
                @endif
                <div class="pc-row"><span class="pc-row-label">📍 Eneo</span><span class="pc-row-value" style="font-size:13px">{{ $property->location }}</span></div>

                <div class="pc-divider"></div>

                @auth
                    @if(auth()->user()->hasRole('tenant') && $property->status === 'available')
                        <a href="{{ route('applications.create', $property) }}" class="apply-btn green">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Omba Kupanga Mali Hii
                        </a>
                        <a href="{{ route('applications.index') }}" class="apply-btn navy">
                            Fuatilia Maombi Yangu →
                        </a>
                    @else
                        <div style="text-align:center;padding:14px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.15);border-radius:10px;color:var(--gold2);font-weight:700;font-size:14px;margin-bottom:10px">
                            {{ $property->status === 'rented' ? '🔑 Mali hii imekwishapangwa' : 'Huduma hii inapatikana kwa wapangaji' }}
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="apply-btn green">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                        Ingia ili Kuomba
                    </a>
                    <a href="{{ route('register') }}" class="apply-btn gold">
                        Jisajili Bure
                    </a>
                @endauth

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Taarifa za mmiliki zinalindwa. Unawasiliana kupitia mfumo salama wa PangaNyumba.</span>
                </div>
            </div>
        </aside>

    </div>
</main>

<script>
function changeMainImage(thumb, url) {
    var main = document.getElementById('main-img');
    if (!main) return;
    main.src = url;
    main.style.display = 'block';
    var err = document.getElementById('img-err');
    if (err) err.style.display = 'none';
    document.querySelectorAll('.thumb').forEach(function(t){ t.classList.remove('active'); });
    thumb.classList.add('active');
}
</script>

@if($property->latitude !== null && $property->longitude !== null)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(function(){
    var lat = Number(@json($property->latitude));
    var lng = Number(@json($property->longitude));
    if (Number.isFinite(lat) && Number.isFinite(lng)) {
        var map = L.map('property-map').setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(@json($property->title)).openPopup();
    }
})();
</script>
@endif

<script>if('serviceWorker' in navigator && location.protocol==='https:'){window.addEventListener('load',function(){navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function(){});});}</script>
</body>
</html>
