@extends('layouts.app')
@section('title', 'Mali')
@section('page-title', '🏠 Maelezo ya Mali')

@push('styles')
<style>
/* ── Topbar ──────────────────────────────────── */
        
        
        
        
        
        

        /* ── Page layout ─────────────────────────────── */
        
        .layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }

        /* ── Alerts ──────────────────────────────────── */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 18px; line-height: 1.55; }
        .alert-success { border: 1px solid var(--success-bd); background: var(--success-bg); color: var(--success); }
        .alert-error   { border: 1px solid var(--error-bd);   background: var(--error-bg);   color: var(--error); }
        .alert-error ul { margin: 4px 0 0; padding-left: 18px; }

        /* ── Hero image ──────────────────────────────── */
        .hero-img { width: 100%; height: 420px; border-radius: 18px; object-fit: cover; display: block; margin-bottom: 22px; border: 1px solid var(--border); }
        .hero-placeholder { width: 100%; height: 300px; border-radius: 18px; border: 1px solid var(--border); background: linear-gradient(135deg,#dce3ed,#c8d4e8); display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 10px; color: #9bacc0; font-size: 14px; margin-bottom: 22px; }
        .hero-placeholder svg { width: 48px; height: 48px; opacity: .3; }

        /* ── Gallery thumbnails ──────────────────────── */
        .gallery-strip { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 4px; margin-bottom: 20px; scroll-snap-type: x mandatory; }
        .gallery-strip::-webkit-scrollbar { height: 4px; }
        .gallery-strip::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
        .gallery-thumb { flex: 0 0 96px; height: 72px; border-radius: 10px; object-fit: cover; border: 2px solid transparent; cursor: pointer; transition: border-color .18s, transform .15s; scroll-snap-align: start; }
        .gallery-thumb:hover, .gallery-thumb.active { border-color: var(--gold); transform: scale(1.03); }

        /* ── Cards ───────────────────────────────────── */
        .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 22px 24px; margin-bottom: 20px; }
        .card:last-child { margin-bottom: 0; }
        .card-title { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .12em; color: var(--muted); margin: 0 0 16px; }
        .card-divider { border: none; border-top: 1px solid var(--border); margin: 14px 0; }

        /* ── Property header ─────────────────────────── */
        .prop-header { margin-bottom: 20px; }
        .prop-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .prop-title { font-size: 26px; font-weight: 900; letter-spacing: -.5px; margin: 0 0 6px; }
        .prop-location { font-size: 15px; color: var(--muted); display: flex; align-items: center; gap: 5px; margin: 0; }
        .status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border-radius: 50rem; font-size: 13px; font-weight: 700; flex-shrink: 0; }
        .status-badge.available { background: #dcfce7; color: #166534; }
        .status-badge.rented    { background: #fef3c7; color: #92400e; }
        .status-badge.sold      { background: #fee2e2; color: #991b1b; }

        /* ── Stats grid ──────────────────────────────── */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat-box { background: var(--soft); border: 1px solid var(--border); border-radius: 12px; padding: 14px 16px; text-align: center; }
        .stat-icon { font-size: 20px; margin-bottom: 4px; }
        .stat-val { font-size: 18px; font-weight: 900; color: var(--navy); }
        .stat-lbl { font-size: 11px; color: var(--muted); font-weight: 600; margin-top: 2px; }

        /* ── Price card (sidebar) ────────────────────── */
        .price-card { background: linear-gradient(135deg, var(--navy), #193e5f); color: #fff; border-radius: 16px; padding: 24px; position: sticky; top: 20px; }
        .pc-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .15em; color: #9bbcd4; margin-bottom: 6px; }
        .pc-price { font-size: 32px; font-weight: 900; letter-spacing: -.8px; color: var(--gold-light); margin-bottom: 4px; }
        .pc-per { font-size: 13px; color: #9bbcd4; margin-bottom: 20px; }
        .pc-divider { border: none; border-top: 1px solid rgba(255,255,255,.12); margin: 16px 0; }
        .pc-row { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 9px; font-size: 13.5px; }
        .pc-row-label { color: #9bbcd4; }
        .pc-row-value { font-weight: 700; color: #fff; text-align: right; }

        /* ── Description ─────────────────────────────── */
        .desc-text { font-size: 15px; line-height: 1.8; color: var(--ink); white-space: pre-line; margin: 0; }

        /* ── Upload zone ─────────────────────────────── */
        .upload-zone { border: 2px dashed var(--border); border-radius: 12px; padding: 22px; background: var(--soft); text-align: center; }
        .upload-zone p { font-size: 14px; color: var(--muted); margin: 0 0 14px; }

        /* ── Image gallery management ────────────────── */
        .img-gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .img-item { background: var(--soft); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        .img-item img { width: 100%; height: 160px; object-fit: cover; display: block; }
        .img-item-
        .primary-chip { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; background: #dcfce7; color: #166534; border-radius: 50rem; font-size: 11.5px; font-weight: 700; margin-bottom: 8px; }
        .img-actions { display: flex; gap: 7px; flex-wrap: wrap; }

        /* ── Listing-type CTA ────────────────────────── */
        .listing-types { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .lt-item { display: flex; flex-direction: column; align-items: center; gap: 7px; padding: 16px 10px; border: 1.5px solid var(--border); border-radius: 12px; text-decoration: none; color: var(--ink); font-size: 13px; font-weight: 700; transition: border-color .18s, background .18s; text-align: center; }
        .lt-item span { font-size: 24px; }
        .lt-item:hover { border-color: var(--gold); background: var(--gold-pale); color: var(--navy); }

        /* ── Buttons ─────────────────────────────────── */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 10px; border: none; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; transition: background .18s, transform .15s; white-space: nowrap; }
        .btn:hover { transform: translateY(-1px); }
        .btn svg { width: 15px; height: 15px; }
        .btn-primary { background: var(--navy); color: #fff; } .btn-primary:hover { background: var(--gold); }
        .btn-gold    { background: var(--gold); color: #fff; } .btn-gold:hover { background: #b36a00; }
        .btn-success { background: #16a34a; color: #fff; }    .btn-success:hover { background: #15803d; }
        .btn-danger  { background: #dc2626; color: #fff; }    .btn-danger:hover  { background: #b91c1c; }
        .btn-warn    { background: #d97706; color: #fff; }    .btn-warn:hover    { background: #b45309; }
        .btn-outline { background: #fff; color: var(--ink); border: 1.5px solid var(--border); } .btn-outline:hover { border-color: var(--navy); }
        .btn-sm { padding: 7px 14px; font-size: 13px; }
        .actions-row { display: flex; flex-wrap: wrap; gap: 10px; }

        /* Apply CTA big button */
        .apply-btn {
            width: 100%; height: 52px; border: none; border-radius: 12px;
            background: #16a34a; color: #fff; font: inherit; font-size: 16px; font-weight: 800;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            text-decoration: none; transition: background .2s, transform .15s;
            box-shadow: 0 8px 22px rgba(22,163,74,.22);
        }
        .apply-btn:hover { background: #15803d; transform: translateY(-2px); }

        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
            .price-card { position: static; }
            .stats-grid { grid-template-columns: repeat(2,1fr); }
            .img-gallery-grid { grid-template-columns: repeat(2,1fr); }
            .listing-types { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 560px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .hero-img { height: 260px; }
            .page { padding: 16px 16px 48px; }
        }
</style>
@endpush

@section('content')
@if($errors->any())
        <div class="alert alert-error" role="alert">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="layout">

        {{-- ═══ Main column ═══ --}}
        <div>

            {{-- Hero image --}}
            @if($property->primaryImage)
                <img id="hero-img" src="{{ asset('storage/'.$property->primaryImage->image_path) }}" alt="{{ $property->title }}" class="hero-img">
            @else
                <div class="hero-placeholder">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    Picha Haijapatikana
                </div>
            @endif

            {{-- Thumbnails --}}
            @if($property->images->count() > 1)
            <div class="gallery-strip" role="list" aria-label="Picha zote za mali">
                @foreach($property->images as $img)
                    <img role="listitem" src="{{ asset('storage/'.$img->image_path) }}" alt="Picha {{ $loop->iteration }}"
                        class="gallery-thumb {{ $img->is_primary ? 'active' : '' }}"
                        onclick="document.getElementById('hero-img').src=this.src;document.querySelectorAll('.gallery-thumb').forEach(t=>t.classList.remove('active'));this.classList.add('active')">
                @endforeach
            </div>
            @endif

            {{-- Header --}}
            <div class="prop-header">
                <div class="prop-title-row">
                    <div>
                        <h1 class="prop-title">{{ $property->title }}</h1>
                        <p class="prop-location">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $property->location }}
                        </p>
                    </div>
                    <span class="status-badge {{ $property->status }}">
                        @switch($property->status)
                            @case('available') ✅ Inapatikana @break
                            @case('rented')    🔑 Imepangwa  @break
                            @case('sold')      🚫 Imeuzwa    @break
                        @endswitch
                    </span>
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
                    <div class="stat-lbl">Aina</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">🛏</div>
                    <div class="stat-val">{{ $property->bedrooms ?? '—' }}</div>
                    <div class="stat-lbl">Vyumba vya kulala</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">🚿</div>
                    <div class="stat-val">{{ $property->bathrooms ?? '—' }}</div>
                    <div class="stat-lbl">Vyumba vya kuoga</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">🖼</div>
                    <div class="stat-val">{{ $property->images->count() }}</div>
                    <div class="stat-lbl">Picha zilizopakiwa</div>
                </div>
            </div>

            {{-- Description --}}
            @if($property->description)
            <div class="card">
                <div class="card-title">📝 Maelezo ya Mali</div>
                <p class="desc-text">{{ $property->description }}</p>
            </div>
            @endif

            {{-- Image management (owner only) --}}
            @auth
            @if(auth()->id() === $property->owner_id && auth()->user()->hasPermission('edit_property'))
            <div class="card">
                <div class="card-title">🖼 Usimamizi wa Picha</div>

                {{-- Upload --}}
                <div class="upload-zone" style="margin-bottom:20px">
                    <p>Pakia picha mpya ya mali (jpg, png, webp — hadi 5MB)</p>
                    <form action="{{ route('properties.images.store', $property) }}" method="POST" enctype="multipart/form-data" style="display:inline-flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:center">
                        @csrf
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required
                            style="border:1.5px solid var(--border);border-radius:8px;padding:8px 12px;font:inherit;font-size:13px;background:#fff;cursor:pointer">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Pakia Picha
                        </button>
                    </form>
                </div>

                {{-- Gallery --}}
                @if($property->images->count())
                <div class="img-gallery-grid">
                    @foreach($property->images as $image)
                    <div class="img-item">
                        <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $property->title }}">
                        <div class="img-item-body">
                            @if($image->is_primary)
                                <div class="primary-chip">⭐ Picha Kuu</div>
                            @endif
                            <div class="img-actions">
                                @if(!$image->is_primary)
                                    <form action="{{ route('properties.images.primary', [$property, $image]) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm">Weka Kuu</button>
                                    </form>
                                @endif
                                <form action="{{ route('properties.images.destroy', [$property, $image]) }}" method="POST"
                                    onsubmit="return confirm('Futa picha hii?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Futa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                    <p style="color:var(--muted);font-size:14px;text-align:center;padding:20px 0">Hakuna picha zilizopakiwa bado.</p>
                @endif
            </div>
            @endif
            @endauth

            {{-- Add listing CTA (for owners/agents) --}}
            @auth
            @if(auth()->user()->hasPermission('create_property'))
            <div class="card">
                <div class="card-title">➕ Ongeza Tangazo Jipya</div>
                <p style="font-size:14px;color:var(--muted);margin:0 0 16px">Chagua aina ya mali unayotaka kutangaza.</p>
                <div class="listing-types">
                    <a href="{{ route('properties.create', ['property_type' => 'house']) }}" class="lt-item"><span>🏠</span>Nyumba</a>
                    <a href="{{ route('properties.create', ['property_type' => 'plot']) }}"  class="lt-item"><span>🌿</span>Kiwanja</a>
                    <a href="{{ route('properties.create', ['property_type' => 'office']) }}" class="lt-item"><span>💼</span>Ofisi</a>
                    <a href="{{ route('properties.create', ['property_type' => 'apartment']) }}" class="lt-item"><span>🏢</span>Apartment</a>
                </div>
            </div>
            @endif
            @endauth

        </div>

        {{-- ═══ Sidebar ═══ --}}
        <aside>
            <div class="price-card">
                <div class="pc-label">Bei ya Kodi</div>
                <div class="pc-price">TZS {{ number_format((float)$property->price, 0, '.', ',') }}</div>
                <div class="pc-per">@if($property->property_type !== 'plot') kwa mwezi @else bei ya jumla @endif</div>

                {{-- Apply CTA for tenant --}}
                @auth
                @if(auth()->user()->hasRole('tenant') && $property->status === 'available')
                    <a href="{{ route('applications.create', $property) }}" class="apply-btn" style="margin-bottom:14px">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Omba Kupanga Mali Hii
                    </a>
                    <a href="{{ route('applications.index') }}" style="display:block;text-align:center;font-size:13px;color:#9bbcd4;text-decoration:none;margin-bottom:10px">Fuatilia maombi yangu →</a>
                @elseif($property->status === 'rented')
                    <div style="width:100%;padding:14px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.15);border-radius:10px;text-align:center;color:#f6bd57;font-weight:700;font-size:14px;margin-bottom:14px">
                        🔑 Mali hii imekwishapangwa
                    </div>
                @elseif(!auth()->check())
                    <a href="{{ route('login') }}" class="apply-btn" style="margin-bottom:14px">
                        Ingia ili kuomba
                    </a>
                @endif
                @else
                    <a href="{{ route('login') }}" class="apply-btn" style="margin-bottom:14px">Ingia ili kuomba</a>
                @endauth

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
                <div class="pc-row">
                    <span class="pc-row-label">🛏 Kulala</span>
                    <span class="pc-row-value">{{ $property->bedrooms }}</span>
                </div>
                @endif
                @if($property->bathrooms !== null)
                <div class="pc-row">
                    <span class="pc-row-label">🚿 Kuoga</span>
                    <span class="pc-row-value">{{ $property->bathrooms }}</span>
                </div>
                @endif
                <div class="pc-row">
                    <span class="pc-row-label">📍 Eneo</span>
                    <span class="pc-row-value" style="font-size:13px">{{ $property->location }}</span>
                </div>
                <div class="pc-row">
                    <span class="pc-row-label">👤 Mmiliki</span>
                    <span class="pc-row-value">{{ $property->owner->name ?? '—' }}</span>
                </div>

                {{-- Owner: edit & delete actions --}}
                @auth
                @if(auth()->id() === $property->owner_id)
                <div class="pc-divider"></div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    @if(auth()->user()->hasPermission('edit_property'))
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-warn" style="justify-content:center">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Hariri Mali
                    </a>
                    @endif
                    @if(auth()->user()->hasPermission('delete_property'))
                    <form action="{{ route('properties.destroy', $property) }}" method="POST"
                        onsubmit="return confirm('Una uhakika unataka kufuta mali hii? Hatua hii haiwezi kurudishwa.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            Futa Mali
                        </button>
                    </form>
                    @endif
                </div>
                @endif
                @endauth
            </div>
        </aside>
    </div>
@endsection

