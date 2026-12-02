@extends('layouts.app')
@section('title', 'Tengeneza Mkataba')
@section('page-title', 'Tengeneza Mkataba')

@push('styles')
<style>
    .layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    .page-title { font-size: 24px; font-weight: 800; letter-spacing: -.5px; margin: 0 0 6px; }
    .page-sub { color: var(--muted); font-size: 15px; margin: 0 0 28px; }

    .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 24px; margin-bottom: 20px; }
    .card:last-child { margin-bottom: 0; }
    .card-title { font-size: 15px; font-weight: 800; color: var(--ink); margin: 0 0 18px; display: flex; align-items: center; gap: 10px; }
    .card-title .ct-icon { width: 34px; height: 34px; border-radius: 9px; background: rgba(16,34,56,.07); display: grid; place-items: center; color: var(--navy); flex: 0 0 34px; }
    .card-title .ct-icon svg { width: 17px; height: 17px; }
    .card-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }

    .summary-card { background: linear-gradient(135deg, var(--navy), #193e5f); color: #fff; border-radius: 16px; padding: 24px; position: sticky; top: 16px; }
    .sc-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .15em; color: #9bbcd4; margin-bottom: 4px; }
    .sc-value { font-size: 15px; font-weight: 800; color: #fff; margin-bottom: 14px; line-height: 1.4; }
    .sc-divider { border: none; border-top: 1px solid rgba(255,255,255,.12); margin: 14px 0; }
    .sc-badge { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 50rem; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #f6bd57; font-size: 12px; font-weight: 700; margin-top: 6px; }

    .alert { margin-bottom: 20px; padding: 13px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
    .alert-error { border: 1px solid var(--error-bd); background: var(--error-bg); color: var(--error); }
    .alert-error ul { margin: 4px 0 0; padding-left: 16px; }

    .field { margin-bottom: 18px; }
    .field:last-child { margin-bottom: 0; }
    .field label { display: block; font-size: 13.5px; font-weight: 700; color: #334155; margin-bottom: 7px; }
    .field-hint { font-size: 12px; color: var(--muted); margin-top: 5px; line-height: 1.5; }
    .field-err  { font-size: 12.5px; color: var(--error); margin-top: 5px; display: block; }
    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    .input {
        width: 100%; height: 48px; padding: 0 14px;
        border: 1.5px solid var(--border); border-radius: 10px; outline: none;
        background: #f8fafc; color: var(--ink); font: inherit; font-size: 14.5px;
        transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .input:focus { border-color: var(--gold); background: #fff; box-shadow: 0 0 0 3.5px rgba(217,130,5,.14); }
    .input::placeholder { color: #9daab8; }
    .input.is-invalid { border-color: #f87171; }
    textarea.input { height: auto; min-height: 120px; padding-top: 12px; padding-bottom: 12px; resize: vertical; line-height: 1.65; }

    .info-box { border-radius: 12px; padding: 14px 16px; margin-bottom: 0; font-size: 14px; line-height: 1.65; }
    .info-box.green { background: var(--success-bg); border: 1px solid var(--success-bd); color: #14532d; }
    .info-box.amber { background: #fffbeb; border: 1px solid #fde68a; color: #78350f; }
    .info-box strong { display: block; margin-bottom: 3px; font-size: 13px; }

    .btn-submit {
        width: 100%; height: 52px; border: none; border-radius: 12px;
        background: var(--success); color: #fff; font: inherit; font-size: 16px; font-weight: 700;
        cursor: pointer; box-shadow: 0 8px 22px rgba(22,163,74,.2);
        transition: background .2s, transform .18s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-submit:hover { background: #15803d; transform: translateY(-2px); }
    .btn-submit:active { transform: translateY(0); }

    .btn-cancel { display: inline-flex; align-items: center; gap: 6px; padding: 11px 18px; border-radius: 9px; border: 1.5px solid var(--border); background: #fff; color: var(--ink); font: inherit; font-size: 14px; font-weight: 700; text-decoration: none; transition: border-color .18s; }
    .btn-cancel:hover { border-color: var(--navy); }

    .form-actions { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 6px; }

    .dr { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 6px; font-size: 13.5px; }
    .dr-label { color: #9bbcd4; font-weight: 600; }
    .dr-value { font-weight: 700; color: #fff; text-align: right; }

    @media (max-width: 760px) {
        .layout { grid-template-columns: 1fr; }
        .summary-card { position: static; }
        .row-2 { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <h1 class="page-title">📋 Tengeneza Mkataba Mpya</h1>
    <p class="page-sub">Jaza masharti ya mkataba wa upangaji kwa mpangaji aliyekubaliwa.</p>

    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Tafadhali rekebisha:</strong>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="layout">

        {{-- ═══ Form ═══ --}}
        <div>
            <form method="POST" action="{{ route('leases.store', $application) }}" novalidate>
                @csrf

                {{-- Tarehe za Mkataba --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                        Muda wa Mkataba
                    </div>
                    <div class="row-2">
                        <div class="field">
                            <label for="start_date">Tarehe ya Kuanza <span style="color:var(--error)">*</span></label>
                            <input type="date" id="start_date" name="start_date"
                                class="input @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                required>
                            @error('start_date') <span class="field-err">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label for="end_date">Tarehe ya Kumalizika <span style="color:var(--error)">*</span></label>
                            <input type="date" id="end_date" name="end_date"
                                class="input @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', now()->addYear()->format('Y-m-d')) }}"
                                required>
                            @error('end_date') <span class="field-err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="info-box amber" style="margin-top:6px">
                        📅 Mkataba utakuwa hai tangu tarehe ya kuanza hadi tarehe ya kumalizika. Unaweza kuongeza muda baadaye ikiwa inahitajika.
                    </div>
                </div>

                {{-- Fedha --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                        Kodi na Amana
                    </div>
                    <div class="row-2">
                        <div class="field">
                            <label for="monthly_rent">Kodi ya Kila Mwezi (TZS) <span style="color:var(--error)">*</span></label>
                            <input type="number" id="monthly_rent" name="monthly_rent"
                                class="input @error('monthly_rent') is-invalid @enderror"
                                style="font-size:20px;font-weight:800;text-align:center;height:58px"
                                step="0.01" min="0.01"
                                value="{{ old('monthly_rent', $application->property->price ?? '') }}"
                                placeholder="0"
                                required>
                            @error('monthly_rent') <span class="field-err">{{ $message }}</span> @enderror
                            <span class="field-hint">Kiasi kinachopangwa kulipwa kila mwezi.</span>
                        </div>
                        <div class="field">
                            <label for="security_deposit">Amana ya Usalama (TZS)</label>
                            <input type="number" id="security_deposit" name="security_deposit"
                                class="input @error('security_deposit') is-invalid @enderror"
                                style="font-size:18px;font-weight:700;text-align:center;height:58px"
                                step="0.01" min="0"
                                value="{{ old('security_deposit', 0) }}"
                                placeholder="0">
                            @error('security_deposit') <span class="field-err">{{ $message }}</span> @enderror
                            <span class="field-hint">Amana inayolipwa mara moja (inaweza kuwa 0).</span>
                        </div>
                    </div>
                </div>

                {{-- Masharti --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></div>
                        Masharti ya Mkataba
                    </div>
                    <div class="field">
                        <label for="terms">Masharti Maalum (hiari)</label>
                        <textarea id="terms" name="terms"
                            class="input @error('terms') is-invalid @enderror"
                            maxlength="10000"
                            placeholder="Andika masharti maalum ya mkataba huu, kama vile:&#10;• Marufuku ya wanyama&#10;• Mwenyeji anawajibika kwa matengenezo madogo&#10;• Miezi miwili ya onyo kabla ya kuacha...">{{ old('terms') }}</textarea>
                        @error('terms') <span class="field-err">{{ $message }}</span> @enderror
                        <span class="field-hint">Masharti haya yataonekana kwenye mkataba unaochapishwa.</span>
                    </div>

                    <div class="card-divider"></div>

                    <div class="info-box green">
                        <strong>ℹ️ Baada ya kutengenezwa kwa mkataba:</strong>
                        Mpangaji atapata ujumbe wa SMS wa arifa. Mkataba utaanza mara moja na unaweza kuonekana kwenye ukurasa wa Mikataba.
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit" style="flex:1;min-width:200px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        Tengeneza Mkataba
                    </button>
                    <a href="{{ route('applications.show', $application) }}" class="btn-cancel">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        Rudi
                    </a>
                </div>
            </form>
        </div>

        {{-- ═══ Summary sidebar ═══ --}}
        <aside>
            <div class="summary-card">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:#9bbcd4;margin-bottom:16px">
                    📋 Muhtasari wa Ombi
                </div>

                <div class="dr">
                    <span class="dr-label">🏠 Nyumba</span>
                </div>
                <div style="font-size:16px;font-weight:800;color:#fff;margin-bottom:4px">{{ $application->property->title }}</div>
                <div style="font-size:13px;color:#9bbcd4;margin-bottom:14px">📍 {{ $application->property->location }}</div>

                <div class="sc-divider"></div>

                <div class="dr">
                    <span class="dr-label">👤 Mpangaji</span>
                    <span class="dr-value">{{ $application->tenant->name }}</span>
                </div>
                <div class="dr">
                    <span class="dr-label">📧 Barua pepe</span>
                    <span class="dr-value" style="font-size:12px;word-break:break-all">{{ $application->tenant->email }}</span>
                </div>
                @if($application->tenant->phone)
                <div class="dr">
                    <span class="dr-label">📱 Simu</span>
                    <span class="dr-value">{{ $application->tenant->phone }}</span>
                </div>
                @endif

                <div class="sc-divider"></div>

                @if($application->property->price)
                <div class="dr">
                    <span class="dr-label">💰 Bei ya Kodi</span>
                    <span class="dr-value">TZS {{ number_format((float)$application->property->price, 0, '.', ',') }}</span>
                </div>
                @endif
                <div class="dr">
                    <span class="dr-label">📌 Hali ya Ombi</span>
                </div>
                <span class="sc-badge">✓ Imekubaliwa</span>

                <div class="sc-divider"></div>

                <div style="background:rgba(246,189,87,.12);border:1px solid rgba(246,189,87,.25);border-radius:10px;padding:12px 14px;font-size:13px;color:#f6bd57;line-height:1.6">
                    ⚠️ Baada ya kuthibitisha, mkataba huu <strong>hauwezi kufutwa</strong> — unaweza tu kukomesha kwa sababu maalum.
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    var startInput = document.getElementById('start_date');
    var endInput   = document.getElementById('end_date');
    startInput?.addEventListener('change', function () {
        if (!endInput.value) {
            var d = new Date(this.value);
            d.setFullYear(d.getFullYear() + 1);
            endInput.value = d.toISOString().split('T')[0];
        }
    });
</script>
@endpush
