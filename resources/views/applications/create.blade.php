@extends('layouts.app')
@section('title', 'Tuma Ombi')
@section('page-title', '📋 Tuma Ombi')

@push('styles')
<style>
.page-heading { font-size: 22px; font-weight: 800; letter-spacing: -.5px; margin: 0 0 4px; }
        .page-sub { color: var(--muted); font-size: 14.5px; margin: 0 0 26px; }

        .layout { display: grid; grid-template-columns: 1fr 300px; gap: 22px; align-items: start; }

        .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 24px; margin-bottom: 18px; }
        .card:last-child { margin-bottom: 0; }
        .card-title { font-size: 15px; font-weight: 800; color: var(--ink); margin: 0 0 14px; display: flex; align-items: center; gap: 8px; }
        .card-icon { width: 30px; height: 30px; border-radius: 8px; background: rgba(16,34,56,.08); display: grid; place-items: center; color: var(--navy); }
        .card-icon svg { width: 16px; height: 16px; }
        .card-divider { border: none; border-top: 1px solid var(--border); margin: 14px 0; }

        /* Property summary */
        .prop-type { display: inline-block; background: #fff3dd; color: #88510b; border-radius: 50rem; padding: 3px 10px; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .prop-name { font-size: 18px; font-weight: 800; color: var(--ink); margin: 0 0 4px; }
        .prop-loc { font-size: 13.5px; color: var(--muted); margin: 0 0 12px; }
        .prop-price { font-size: 22px; font-weight: 800; color: var(--navy); }
        .prop-price small { font-size: 12px; color: var(--muted); font-weight: 600; }
        .prop-attrs { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .prop-attr { display: flex; align-items: center; gap: 5px; font-size: 12.5px; font-weight: 600; color: var(--muted); background: var(--soft); border: 1px solid var(--border); border-radius: 7px; padding: 5px 10px; }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 18px; }
        .alert-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }

        /* Field */
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13.5px; font-weight: 700; color: #334155; margin-bottom: 7px; }
        .input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1.5px solid var(--border); border-radius: 10px; outline: none;
            background: #f8fafc; color: var(--ink); font: inherit; font-size: 14.5px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input:focus { border-color: var(--gold); background: #fff; box-shadow: 0 0 0 3.5px rgba(217,130,5,.14); }
        textarea.input { height: 110px; padding: 12px 14px; resize: vertical; }

        /* Checklist */
        .checklist { list-style: none; padding: 0; margin: 0 0 18px; }
        .checklist li { display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; border-radius: 8px; margin-bottom: 6px; background: var(--soft); border: 1px solid var(--border); font-size: 14px; line-height: 1.55; }
        .checklist li .ci { flex: 0 0 20px; margin-top: 1px; font-size: 15px; }

        /* Confirm checkbox */
        .confirm-wrap {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 16px 18px;
            border: 2px solid var(--border); border-radius: 12px;
            background: #fff; cursor: pointer;
            transition: border-color .18s, background .18s;
            margin-bottom: 18px;
        }
        .confirm-wrap:has(input:checked) { border-color: var(--gold); background: var(--gold-pale); }
        .confirm-wrap input { flex: 0 0 18px; margin-top: 2px; accent-color: var(--gold); width: 18px; height: 18px; cursor: pointer; }
        .confirm-text { font-size: 14px; color: var(--ink); line-height: 1.65; }
        .confirm-text strong { color: var(--navy); }

        /* Submit */
        .btn-submit {
            width: 100%; height: 52px;
            border: none; border-radius: 12px;
            background: var(--navy); color: #fff;
            font: inherit; font-size: 16px; font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(16,34,56,.18);
            transition: background .2s, transform .18s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { background: var(--gold); transform: translateY(-2px); }
        .btn-submit:disabled { background: #9daab8; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-cancel { display: block; text-align: center; margin-top: 12px; font-size: 14px; color: var(--muted); font-weight: 600; text-decoration: none; }
        .btn-cancel:hover { color: var(--ink); }

        /* Steps */
        .progress-steps { margin-bottom: 24px; }
        .ps-track { display: flex; align-items: center; gap: 0; }
        .ps-step { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .ps-circle { width: 32px; height: 32px; border-radius: 50%; border: 2px solid var(--border); display: grid; place-items: center; font-size: 13px; font-weight: 800; background: #fff; color: var(--muted); }
        .ps-step.done   .ps-circle { background: var(--success); border-color: var(--success); color: #fff; }
        .ps-step.active .ps-circle { background: var(--gold); border-color: var(--gold); color: #fff; }
        .ps-label { font-size: 11.5px; font-weight: 600; color: var(--muted); text-align: center; }
        .ps-step.active .ps-label { color: var(--ink); }
        .ps-line { flex: 2; height: 2px; background: var(--border); margin: -16px 0 16px; }
        .ps-line.done { background: var(--success); }

        @media (max-width: 780px) {
            .layout { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .page { padding: 16px 16px 48px; }
            .progress-steps { display: none; }
        }
</style>
@endpush

@section('content')
<h1 class="page-heading">Tuma Ombi la Kupanga</h1>
    <p class="page-sub">Jaza fomu hii ili kutuma ombi lako. Utapata ujumbe wa SMS mara ombi lako litakapopokelewa.</p>

    {{-- Progress --}}
    <div class="progress-steps">
        <div class="ps-track">
            <div class="ps-step done"><div class="ps-circle">✓</div><span class="ps-label">Tazama tangazo</span></div>
            <div class="ps-line done"></div>
            <div class="ps-step active"><div class="ps-circle">2</div><span class="ps-label">Tuma ombi</span></div>
            <div class="ps-line"></div>
            <div class="ps-step"><div class="ps-circle">3</div><span class="ps-label">Subiri jibu</span></div>
            <div class="ps-line"></div>
            <div class="ps-step"><div class="ps-circle">4</div><span class="ps-label">Mkataba</span></div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="layout">
        {{-- Left: Form --}}
        <div>
            <form method="POST" action="{{ route('applications.store', $property) }}" id="app-form" novalidate>
                @csrf

                {{-- Message --}}
                <div class="card">
                    <div class="card-title">
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                        Ujumbe wako kwa mmiliki (hiari)
                    </div>
                    <div class="field">
                        <label for="message">Jitambulishe na eleza mahitaji yako</label>
                        <textarea id="message" name="message" class="input" placeholder="Mfano: Ninatafuta nyumba ya kuishi na familia yangu ya watu 4. Nina kazi ya kudumu na naweza kulipa kodi mapema kila mwezi. Naomba kuongea nawe kuhusu maelekezo ya ziada…">{{ old('message') }}</textarea>
                        <span style="font-size:12px;color:var(--muted)">Ujumbe mzuri huongeza nafasi ya ombi lako kukubaliwa.</span>
                    </div>
                </div>

                {{-- Checklist --}}
                <div class="card">
                    <div class="card-title">
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                        Kabla ya kutuma ombi lako
                    </div>
                    <ul class="checklist">
                        <li><span class="ci">✅</span> Nimesoma maelezo yote ya nyumba hii na nakubaliana nayo.</li>
                        <li><span class="ci">✅</span> Namba yangu ya simu iliyosajiliwa itapokea ujumbe wa SMS wa uthibitisho.</li>
                        <li><span class="ci">✅</span> Ninaelewa kwamba ombi linaweza kukubaliwa au kukataliwa na mmiliki.</li>
                        <li><span class="ci">✅</span> Taarifa zote nilizotoa wakati wa usajili ni za kweli na sahihi.</li>
                    </ul>

                    <label class="confirm-wrap" for="confirmation">
                        <input type="checkbox" id="confirmation" name="confirmation" value="1" required {{ old('confirmation') ? 'checked' : '' }}>
                        <span class="confirm-text">
                            Ninathibitisha kwamba nimesoma na kukubali masharti yote ya PangaNyumba, na taarifa zangu ni sahihi.
                            Ninakubali kutumwa <strong>ujumbe wa SMS</strong> kwenye namba yangu ya simu iliyosajiliwa.
                        </span>
                    </label>

                    <button type="submit" class="btn-submit" id="submit-btn" disabled>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Tuma Ombi Langu Sasa
                    </button>
                    <a href="{{ route('public.properties.show', $property) }}" class="btn-cancel">Rudi kwa tangazo bila kutuma</a>
                </div>
            </form>
        </div>

        {{-- Right: Property summary --}}
        <aside>
            <div class="card" style="position:sticky;top:16px">
                <div class="card-title">
                    <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
                    Muhtasari wa Nyumba
                </div>
                <span class="prop-type">
                    {{ $property->property_type === 'plot' ? '🌿 Kiwanja' : '🏠 ' . ucfirst($property->property_type) }}
                </span>
                <h2 class="prop-name">{{ $property->title }}</h2>
                <p class="prop-loc">📍 {{ $property->location }}</p>
                <div class="prop-price">TZS {{ number_format((float)$property->price, 0, '.', ',') }}<small>/mwezi</small></div>
                <hr class="card-divider">
                <div class="prop-attrs">
                    @if($property->bedrooms)
                        <span class="prop-attr">🛏 {{ $property->bedrooms }} chumba</span>
                    @endif
                    @if($property->bathrooms)
                        <span class="prop-attr">🚿 {{ $property->bathrooms }} bafu</span>
                    @endif
                    @if($property->size_sqm)
                        <span class="prop-attr">📐 {{ $property->size_sqm }} m²</span>
                    @endif
                </div>
                <hr class="card-divider">
                <div style="font-size:13px;color:var(--muted)">
                    <strong style="color:var(--ink);display:block;margin-bottom:4px">Mmiliki</strong>
                    {{ $property->owner->name ?? '—' }}
                </div>
            </div>
        </aside>
    </div>
</main>

<script>
    // Enable submit only when checkbox is checked
    var chk = document.getElementById('confirmation');
    var btn = document.getElementById('submit-btn');
    function syncBtn() {
        btn.disabled = !chk.checked;
        btn.style.opacity = chk.checked ? '1' : '0.55';
    }
    chk.addEventListener('change', syncBtn);
    syncBtn();
</script>
@endsection

