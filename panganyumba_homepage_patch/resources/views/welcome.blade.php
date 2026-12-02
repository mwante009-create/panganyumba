<!doctype html>
<html lang="sw">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PangaNyumba ni jukwaa la kutafuta na kutangaza nyumba, vyumba, apartment na viwanja Tanzania.">
    <meta name="theme-color" content="#102238">
    <title>PangaNyumba | Tafuta Makazi na Viwanja Tanzania</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://images.unsplash.com">
    <style>
        :root{--pn-navy:#102238;--pn-blue:#193e5f;--pn-gold:#e39a22;--pn-gold-dark:#bd7410;--pn-ink:#172536;--pn-muted:#687789;--pn-soft:#f4f7fa}
        html{scroll-behavior:smooth}body{font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--pn-ink);background:#fff}
        a{text-decoration:none}.navbar{background:var(--pn-navy)}.navbar-brand{font-size:1.55rem;font-weight:850;letter-spacing:-.7px;color:#fff!important}.navbar-brand span{color:#ffc766}
        .navbar .nav-link{color:#e7edf4;font-weight:600}.navbar .nav-link:hover{color:#ffc766}.btn-pn{background:var(--pn-gold);border-color:var(--pn-gold);color:#172536;font-weight:750}.btn-pn:hover{background:var(--pn-gold-dark);border-color:var(--pn-gold-dark);color:#fff}.btn-outline-light{font-weight:700}
        .hero{position:relative;min-height:620px;display:flex;align-items:center;color:#fff;background:linear-gradient(90deg,rgba(7,21,36,.94),rgba(7,21,36,.73) 52%,rgba(7,21,36,.25)),url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85') center/cover no-repeat}
        .hero:before{content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(8,25,42,.22),transparent 50%)}.hero-content{position:relative;z-index:1;padding-top:5rem;padding-bottom:7rem}.hero-kicker{display:inline-flex;align-items:center;gap:.55rem;padding:.55rem .9rem;border:1px solid rgba(255,255,255,.25);border-radius:50rem;background:rgba(255,255,255,.1);font-size:.82rem;font-weight:700;color:#ffe0a8}.hero h1{max-width:780px;font-size:clamp(2.5rem,5.6vw,4.6rem);font-weight:850;letter-spacing:-2px;line-height:1.06;margin:1.35rem 0}.hero p.lead{max-width:650px;color:#e1e9f1;line-height:1.8;font-size:1.08rem}.hero-search{position:relative;z-index:3;margin-top:-65px}.search-card{background:#fff;border:1px solid #e8edf2;border-radius:1.2rem;padding:1.4rem;box-shadow:0 18px 55px rgba(16,34,56,.15)}.form-label{font-size:.82rem;font-weight:750;color:#425267}.form-control,.form-select{min-height:49px;border-color:#dce3ea}.form-control:focus,.form-select:focus{border-color:var(--pn-gold);box-shadow:0 0 0 .2rem rgba(227,154,34,.15)}
        .section-pad{padding:5.3rem 0}.section-soft{background:var(--pn-soft)}.eyebrow{color:var(--pn-gold-dark);font-weight:850;text-transform:uppercase;letter-spacing:1.7px;font-size:.75rem}.section-title{font-size:clamp(1.9rem,3.5vw,2.7rem);font-weight:850;letter-spacing:-1px;color:var(--pn-navy)}.section-intro{color:var(--pn-muted);line-height:1.8;max-width:690px}.property-card{height:100%;border:1px solid #e6ebf0;border-radius:1rem;overflow:hidden;background:#fff;transition:transform .2s,box-shadow .2s}.property-card:hover{transform:translateY(-5px);box-shadow:0 15px 35px rgba(16,34,56,.1)}.property-photo{height:220px;width:100%;object-fit:cover;background:#e8eef4}.property-placeholder{height:220px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e9eff5,#dce6ef);color:#8292a3;font-size:2.8rem}.property-card .card-body{padding:1.2rem}.property-type{display:inline-block;background:#fff3dd;color:#88510b;border-radius:50rem;padding:.35rem .7rem;font-size:.72rem;font-weight:800}.property-title{font-size:1.12rem;font-weight:800;color:var(--pn-navy);margin:.8rem 0 .35rem}.property-location{color:var(--pn-muted);font-size:.86rem}.property-price{font-size:1.18rem;font-weight:850;color:var(--pn-navy)}.property-price small{font-size:.72rem;color:var(--pn-muted);font-weight:600}.feature-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#fff0d7;color:#9a5d0c;font-size:1.45rem}.feature-card{height:100%;padding:1.65rem;border:1px solid #e7edf2;border-radius:1rem;background:#fff}.feature-card h3{font-size:1.08rem;font-weight:800;color:var(--pn-navy);margin:1.1rem 0 .6rem}.feature-card p{color:var(--pn-muted);line-height:1.75;margin:0}.step-number{font-size:2rem;font-weight:900;color:var(--pn-gold)}.step-card{height:100%;padding:1.5rem;border:1px solid #e6ebf0;border-radius:1rem;background:#fff}.step-card h3{font-size:1.05rem;font-weight:800;color:var(--pn-navy)}.step-card p{color:var(--pn-muted);line-height:1.75;margin:0}.trust-band{background:var(--pn-navy);color:#fff;border-radius:1.3rem;padding:2.5rem}.trust-band p{color:#d5e0ea;line-height:1.8}.cta-section{background:linear-gradient(120deg,#102238,#1d496d);color:#fff}.cta-section p{color:#d9e4ed;max-width:650px;margin:1rem auto 1.5rem;line-height:1.8}.footer{background:#091522;color:#c1ccd7}.footer a{color:#ffc766}.footer small{color:#9eacba}.empty-listings{border:1px dashed #cbd5df;border-radius:1rem;background:#fff;padding:2.5rem;color:var(--pn-muted)}
        @media(max-width:767.98px){.hero{min-height:570px;background-position:58% center}.hero-content{padding-top:4rem;padding-bottom:6rem}.hero h1{letter-spacing:-1.2px}.hero-search{margin-top:-48px}.section-pad{padding:4rem 0}.search-card{padding:1rem}.property-photo,.property-placeholder{height:205px}}
        @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*:before,*:after{transition:none!important}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container py-2">
        <a class="navbar-brand" href="{{ route('home') }}">Panga<span>Nyumba</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Fungua menyu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Mwanzo</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.properties') }}">Matangazo</a></li>
                <li class="nav-item"><a class="nav-link" href="#huduma">Huduma</a></li>
                <li class="nav-item"><a class="nav-link" href="#kuhusu">Kuhusu</a></li>
                @auth
                    <li class="nav-item ms-lg-2"><a class="btn btn-pn px-3" href="{{ route('dashboard') }}">Akaunti yangu <i class="bi bi-arrow-right ms-1"></i></a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingia</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-pn px-3" href="{{ route('register') }}">Jisajili</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    <header class="hero">
        <div class="container hero-content">
            <span class="hero-kicker"><i class="bi bi-house-check-fill"></i> Jukwaa la nyumba na viwanja Tanzania</span>
            <h1>Nyumba unayoitafuta, <span style="color:#ffc766">kwa urahisi zaidi.</span></h1>
            <p class="lead">Tafuta nyumba, vyumba, apartment na viwanja kwa eneo na bei unayopendelea. Pata taarifa muhimu za matangazo na wasiliana na watoa huduma kupitia sehemu moja.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a class="btn btn-pn btn-lg px-4" href="{{ route('public.properties') }}">Tafuta mali <i class="bi bi-arrow-right ms-2"></i></a>
                <a class="btn btn-outline-light btn-lg px-4" href="{{ route('register') }}">Tangaza mali yako</a>
            </div>
        </div>
    </header>

    <section class="hero-search" aria-label="Tafuta matangazo">
        <div class="container">
            <div class="search-card">
                <div class="d-flex align-items-center gap-2 mb-3"><i class="bi bi-search text-warning fs-5"></i><h2 class="h5 fw-bold mb-0">Anza kutafuta property</h2></div>
                <form action="{{ route('public.properties') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="home-search">Eneo au jina la property</label>
                        <input class="form-control" id="home-search" type="search" name="search" value="{{ request('search') }}" placeholder="Mfano: Mbezi, Sinza, nyumba ya vyumba viwili">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label" for="home-category">Aina ya mali</label>
                        <select class="form-select" id="home-category" name="category">
                            <option value="">Aina zote</option>
                            <option value="houses">Nyumba na vyumba</option>
                            <option value="plots">Viwanja</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-grid"><button class="btn btn-pn btn-lg" type="submit"><i class="bi bi-search me-2"></i>Tafuta sasa</button></div>
                </form>
                <div class="small text-secondary mt-3"><i class="bi bi-info-circle me-1"></i> Unaweza kuchunguza matangazo ya umma bila kufungua akaunti.</div>
            </div>
        </div>
    </section>

    <section class="section-pad section-soft" id="matangazo">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div><div class="eyebrow mb-2">Matangazo mapya</div><h2 class="section-title mb-2">Gundua mali zilizowekwa</h2><p class="section-intro mb-0">Angalia baadhi ya nyumba na viwanja vilivyowekwa kwenye PangaNyumba. Fungua tangazo ili kuona taarifa zake zaidi.</p></div>
                <a class="btn btn-outline-dark fw-bold" href="{{ route('public.properties') }}">Matangazo yote <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            @if(isset($featuredProperties) && $featuredProperties->isNotEmpty())
                <div class="row g-4">
                    @foreach($featuredProperties as $property)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="property-card">
                                @if($property->primaryImage && $property->primaryImage->image_path)
                                    <img class="property-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($property->primaryImage->image_path) }}" alt="Picha ya {{ $property->title }}" loading="lazy">
                                @else
                                    <div class="property-placeholder"><i class="bi bi-house-door"></i></div>
                                @endif
                                <div class="card-body">
                                    <span class="property-type">{{ $property->property_type === 'plot' ? 'Kiwanja' : ucfirst($property->property_type) }}</span>
                                    <h3 class="property-title">{{ $property->title }}</h3>
                                    <div class="property-location"><i class="bi bi-geo-alt me-1"></i>{{ $property->location }}</div>
                                    <div class="d-flex justify-content-between align-items-center gap-2 mt-4">
                                        <div class="property-price">TZS {{ number_format((float)$property->price, 0) }}<small class="d-block">Bei iliyotangazwa</small></div>
                                        <a class="btn btn-sm btn-outline-dark fw-bold" href="{{ route('public.properties.show', $property) }}">Maelezo <i class="bi bi-arrow-up-right ms-1"></i></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-listings text-center"><i class="bi bi-houses fs-1 d-block mb-3"></i><h3 class="h5 fw-bold text-dark">Matangazo yataonekana hapa</h3><p class="mb-3">Kwa sasa hakuna tangazo linalopatikana kwa umma. Tafadhali tembelea tena baadaye.</p><a class="btn btn-pn" href="{{ route('public.properties') }}">Fungua matangazo</a></div>
            @endif
        </div>
    </section>

    <section class="section-pad" id="huduma">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:720px"><div class="eyebrow mb-2">Kwa nini PangaNyumba?</div><h2 class="section-title">Taarifa bora zinasaidia kufanya uamuzi bora</h2><p class="section-intro mx-auto">Tunajenga jukwaa linalorahisisha upatikanaji wa taarifa za mali na kuunganisha wanaotafuta na wanaotangaza.</p></div>
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-search"></i></div><h3>Tafuta na chuja</h3><p>Tafuta matangazo kwa maneno na maeneo, kisha tumia aina za mali kuchagua matangazo yanayokufaa.</p></div></div>
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-images"></i></div><h3>Picha na maelezo</h3><p>Chunguza picha, bei, eneo na maelezo yanayowekwa na mtangazaji kabla ya kuwasiliana naye.</p></div></div>
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-patch-check"></i></div><h3>Uwazi na tahadhari</h3><p>Tunalenga kuimarisha uaminifu kupitia taratibu za ukaguzi, taarifa za watangazaji na kuripoti matangazo yenye mashaka.</p></div></div>
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div><h3>Mawasiliano</h3><p>Wanaotafuta mali wanaweza kufuata hatua za mawasiliano na maombi zinazopatikana kwenye mfumo.</p></div></div>
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-building"></i></div><h3>Usimamizi wa matangazo</h3><p>Wamiliki na mawakala walioidhinishwa wanaweza kusimamia taarifa za mali zao kupitia akaunti zao.</p></div></div>
                <div class="col-12 col-md-6 col-lg-4"><div class="feature-card"><div class="feature-icon"><i class="bi bi-phone"></i></div><h3>Rahisi kutumia</h3><p>Muonekano unaojibadilisha kulingana na simu, tablet na kompyuta ili taarifa zipatikane kwa urahisi.</p></div></div>
            </div>
        </div>
    </section>

    <section class="section-pad section-soft" id="kuhusu">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6"><img class="img-fluid rounded-4 shadow" src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85" alt="Muonekano wa nyumba ya kisasa" loading="lazy"></div>
                <div class="col-lg-6"><div class="eyebrow mb-2">Kuhusu PangaNyumba</div><h2 class="section-title">Tunataka kurahisisha safari ya kupata makazi.</h2><p class="section-intro">PangaNyumba ni mradi wa mfumo wa kidijitali unaolenga kuwaunganisha wanaotafuta nyumba, vyumba na viwanja na wamiliki au mawakala walioidhinishwa.</p><p class="text-secondary lh-lg">Lengo letu ni kupunguza muda na gharama za kutafuta mali, kuboresha upatikanaji wa taarifa, na kusaidia watoa huduma kusimamia matangazo yao kwa njia iliyo wazi zaidi.</p><div class="d-flex flex-wrap gap-3 mt-4"><a class="btn btn-pn px-4" href="{{ route('public.properties') }}">Chunguza matangazo</a><a class="btn btn-outline-dark fw-bold px-4" href="{{ route('register') }}">Fungua akaunti</a></div></div>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5"><div class="eyebrow mb-2">Hatua rahisi</div><h2 class="section-title">Jinsi ya kutumia PangaNyumba</h2><p class="section-intro mx-auto">Unaweza kuanza kuchunguza matangazo, kisha kuingia kwenye akaunti unapohitaji huduma zinazohitaji usajili.</p></div>
            <div class="row g-4">
                <div class="col-md-4"><div class="step-card"><div class="step-number">01</div><h3 class="mt-3">Tafuta</h3><p>Chagua matangazo na tafuta kwa eneo au aina ya mali unayohitaji.</p></div></div>
                <div class="col-md-4"><div class="step-card"><div class="step-number">02</div><h3 class="mt-3">Kagua taarifa</h3><p>Soma maelezo, angalia picha, bei na eneo la tangazo kabla ya kufanya uamuzi.</p></div></div>
                <div class="col-md-4"><div class="step-card"><div class="step-number">03</div><h3 class="mt-3">Wasiliana au omba</h3><p>Ingia au jisajili ili kuendelea na maombi na huduma nyingine zinazotolewa na mfumo.</p></div></div>
            </div>
        </div>
    </section>

    <section class="section-pad pt-0">
        <div class="container"><div class="trust-band row align-items-center g-4"><div class="col-lg-8"><div class="eyebrow mb-2" style="color:#ffc766">Dhamira yetu</div><h2 class="h2 fw-bold">Taarifa za mali ziwe rahisi kupatikana na kulinganishwa.</h2><p class="mb-0 mt-2">PangaNyumba inalenga kuleta pamoja wanaotafuta, wamiliki na mawakala katika jukwaa moja linaloweza kupanuliwa kwa mahitaji ya Tanzania.</p></div><div class="col-lg-4 text-lg-end"><a class="btn btn-pn btn-lg px-4" href="{{ route('public.properties') }}">Anza hapa <i class="bi bi-arrow-right ms-2"></i></a></div></div></div>
    </section>

    <section class="cta-section text-center py-5"><div class="container py-3"><h2 class="display-6 fw-bold">Tayari kuanza kutafuta?</h2><p>Chunguza matangazo yaliyopo au fungua akaunti ili kutumia huduma za PangaNyumba.</p><div class="d-flex flex-wrap justify-content-center gap-3"><a class="btn btn-pn btn-lg px-4" href="{{ route('public.properties') }}">Tafuta mali</a><a class="btn btn-outline-light btn-lg px-4" href="{{ route('register') }}">Jisajili sasa</a></div></div></section>
</main>

<footer class="footer py-4"><div class="container text-center"><a class="navbar-brand d-inline-block mb-2" href="{{ route('home') }}">Panga<span>Nyumba</span></a><div class="small mb-2">Nyumba sahihi. Eneo sahihi. Maisha bora.</div><div class="small mb-3">&copy; {{ date('Y') }} PangaNyumba. Haki zote zimehifadhiwa.</div><small>Developed by Mwantex</small><div class="mt-2 small"><a href="https://www.instagram.com/m.t.mwantex/" target="_blank" rel="noopener noreferrer">Instagram</a> · <a href="https://www.facebook.com/MTMwantex" target="_blank" rel="noopener noreferrer">Facebook</a> · <a href="https://x.com/MTMwantex" target="_blank" rel="noopener noreferrer">X</a> · <a href="https://www.linkedin.com/in/m-t-mwantex" target="_blank" rel="noopener noreferrer">LinkedIn</a> · <a href="https://www.tiktok.com/@m.t.mwantex" target="_blank" rel="noopener noreferrer">TikTok</a></div></div></footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
