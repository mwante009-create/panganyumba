@extends('layouts.app')
@section('title', 'Ombi')
@section('page-title', 'Ombi')

@push('styles')
<style>
    /* ── Status Hero ── */
    .status-hero {
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }
    .status-hero.pending     { background: linear-gradient(110deg,#78350f,#92400e); color:#fff; }
    .status-hero.approved    { background: linear-gradient(110deg,#14532d,#166534); color:#fff; }
    .status-hero.rejected    { background: linear-gradient(110deg,#7f1d1d,#991b1b); color:#fff; }
    .status-hero.cancelled   { background: linear-gradient(110deg,#374151,#4b5563); color:#fff; }

    .sh-icon { font-size: 48px; flex: 0 0 64px; text-align: center; }
    .sh-body h1 { font-size: 22px; font-weight: 800; letter-spacing: -.4px; margin: 0 0 6px; }
    .sh-body p  { margin: 0; font-size: 15px; opacity: .88; line-height: 1.65; }
    .sh-badge {
        margin-top: 12px;
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px;
        border-radius: 50rem;
        border: 1px solid rgba(255,255,255,.3);
        background: rgba(255,255,255,.12);
        font-size: 13px; font-weight: 700;
    }

    /* ── Confirmation banner ── */
    .confirm-banner {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 18px 22px;
        border-radius: 14px;
        border: 1px solid var(--success-bd);
        background: var(--success-bg);
        color: var(--success);
        margin-bottom: 22px;
    }
    .confirm-banner .cb-icon { font-size: 32px; flex: 0 0 40px; }
    .confirm-banner h2 { font-size: 16px; font-weight: 800; margin: 0 0 4px; }
    .confirm-banner p { font-size: 14px; margin: 0; line-height: 1.6; }

    /* ── Cards ── */
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px; }
    .card { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
    .card-full { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 20px; margin-bottom: 18px; }
    .card-title { font-size: 14px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .1em; margin: 0 0 12px; }
    .card-divider { border: none; border-top: 1px solid var(--border); margin: 14px 0; }

    .info-row { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-bottom: 9px; }
    .info-row:last-child { margin-bottom: 0; }
    .ir-label { font-size: 13px; color: var(--muted); font-weight: 600; }
    .ir-value { font-size: 14px; font-weight: 700; color: var(--ink); text-align: right; }

    /* ── Timeline ── */
    .timeline { padding: 0; margin: 0; }
    .tl-step { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 18px; }
    .tl-step:last-child { margin-bottom: 0; }
    .tl-dot {
        flex: 0 0 32px; width: 32px; height: 32px;
        border-radius: 50%; display: grid; place-items: center;
        font-size: 14px; border: 2px solid var(--border);
    }
    .tl-dot.done  { background: var(--success); border-color: var(--success); color: #fff; }
    .tl-dot.curr  { background: var(--gold); border-color: var(--gold); color: #fff; }
    .tl-dot.wait  { background: #fff; color: var(--muted); }
    .tl-body h4 { font-size: 14px; font-weight: 700; margin: 0 0 2px; }
    .tl-body p  { font-size: 13px; color: var(--muted); margin: 0; line-height: 1.5; }
    .tl-connector { width: 2px; height: 20px; background: var(--border); margin: 0 15px; }
    .tl-connector.done { background: var(--success-bd); }

    /* ── Alert boxes ── */
    .alert { padding: 13px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; line-height: 1.55; }
    .alert-success { border: 1px solid var(--success-bd); background: var(--success-bg); color: var(--success); }
    .alert-error   { border: 1px solid var(--error-bd);   background: var(--error-bg);   color: var(--error); }
    .alert-info    { border: 1px solid #bfdbfe; background: #eff6ff; color: #1e40af; }
    .alert-warn    { border: 1px solid #fde68a; background: #fffbeb; color: #78350f; }

    /* ── Action buttons ── */
    .actions-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
    .btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 11px 18px; border-radius: 10px; border: none;
        font: inherit; font-size: 14px; font-weight: 700; cursor: pointer;
        text-decoration: none; transition: background .18s, transform .15s;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn svg { width: 16px; height: 16px; }
    .btn-primary { background: var(--navy); color: #fff; }
    .btn-primary:hover { background: var(--gold); }
    .btn-success { background: #16a34a; color: #fff; }
    .btn-success:hover { background: #15803d; }
    .btn-danger  { background: #dc2626; color: #fff; }
    .btn-danger:hover  { background: #b91c1c; }
    .btn-purple  { background: #7c3aed; color: #fff; }
    .btn-purple:hover  { background: #6d28d9; }
    .btn-outline { background: #fff; color: var(--ink); border: 1.5px solid var(--border); }
    .btn-outline:hover { border-color: var(--navy); background: var(--soft); }
    .btn-muted   { background: #f1f5f9; color: var(--muted); border: 1px solid var(--border); }
    .btn-muted:hover { background: #e2e8f0; color: var(--ink); }

    .owner-form { background: var(--soft); border: 1px solid var(--border); border-radius: 12px; padding: 18px; margin-top: 14px; }
    .owner-form h4 { font-size: 14px; font-weight: 800; margin: 0 0 10px; color: var(--ink); }
    .owner-form textarea {
        width: 100%; height: 90px; padding: 10px 12px;
        border: 1.5px solid var(--border); border-radius: 8px; outline: none;
        font: inherit; font-size: 14px; resize: vertical; background: #fff;
        transition: border-color .18s;
    }
    .owner-form textarea:focus { border-color: var(--gold); }
    .owner-form-actions { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }

    .review-box { background: var(--soft); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; margin-top: 10px; }
    .review-box-label { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .1em; margin-bottom: 6px; }
    .review-box-text { font-size: 14px; line-height: 1.65; color: var(--ink); }

    .sms-notice {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; border-radius: 10px;
        border: 1px solid #d1fae5; background: #ecfdf5;
        color: #065f46; font-size: 13.5px; font-weight: 600;
        margin-bottom: 18px;
    }
    .sms-notice span { font-size: 20px; }

    @media (max-width: 680px) {
        .grid-2 { grid-template-columns: 1fr; }
        .sh-icon { font-size: 36px; flex-basis: 44px; }
        .status-hero { flex-direction: column; gap: 12px; }
    }
</style>
@endpush

@section('content')
    {{-- ── Confirmation Banner (right after submission) ── --}}
    @if (session('success') && str_contains(session('success', ''), 'imetumwa'))
        <div class="confirm-banner" role="alert" aria-live="polite">
            <div class="cb-icon">🎉</div>
            <div>
                <h2>Ombi lako limepokelewa kikamilifu!</h2>
                <p>
                    Ombi lako la kupanga <strong>{{ $application->property->title ?? 'nyumba hii' }}</strong> limewasilishwa.
                    Utapokea <strong>ujumbe wa SMS</strong> kwenye namba yako ya simu
                    @if($application->tenant?->phone)
                        (<strong>{{ substr($application->tenant->phone, 0, 6) }}*****</strong>)
                    @endif
                    ukithibitisha kwamba ombi lako limefika salama.
                    Mmiliki ataangalia ombi lako na kukujibu hivi karibuni.
                </p>
            </div>
        </div>
    @endif

    {{-- SMS Notice for tenant --}}
    @if($user->hasRole('tenant') && $application->tenant_id === $user->id && $user->phone)
        <div class="sms-notice">
            <span>📱</span>
            Ujumbe wa SMS unatumwa kwenye: <strong>{{ substr($user->phone, 0, 7) }}*****</strong> kwa taarifa zote za ombi hili.
        </div>
    @endif

    {{-- ── Status Hero ── --}}
    <div class="status-hero {{ $application->status }}" role="region" aria-label="Hali ya ombi">
        <div class="sh-icon">
            @switch($application->status)
                @case('pending')  ⏳ @break
                @case('approved') ✅ @break
                @case('rejected') ❌ @break
                @case('cancelled') 🚫 @break
                @default ❓
            @endswitch
        </div>
        <div class="sh-body">
            <h1>
                @switch($application->status)
                    @case('pending')  Ombi Lako Linasubiri Jibu @break
                    @case('approved') Hongera! Ombi Lako Limekubaliwa! @break
                    @case('rejected') Ombi Lako Limekataliwa @break
                    @case('cancelled') Ombi Lililofutwa @break
                    @default Hali: {{ ucfirst($application->status) }}
                @endswitch
            </h1>
            <p>
                @switch($application->status)
                    @case('pending')
                        Ombi lako limewasilishwa na linasubiri mmiliki ataangalie. Utapata ujumbe wa SMS ukijulishwa jibu lake.
                        @break
                    @case('approved')
                        Mmiliki amekubali ombi lako. Hatua inayofuata ni kutiliana saini mkataba wa upangaji.
                        @break
                    @case('rejected')
                        Samahani, ombi lako halikukubaliwa wakati huu. Unaweza kutafuta nyumba nyingine kwenye PangaNyumba.
                        @break
                    @case('cancelled')
                        Ombi hili lilifutwa. Unaweza kutuma ombi jipya wakati wowote.
                        @break
                @endswitch
            </p>
            <div class="sh-badge">
                Ombi #{{ $application->id }} &nbsp;·&nbsp; {{ $application->applied_at?->format('d M Y, H:i') ?? $application->created_at?->format('d M Y, H:i') }}
            </div>
        </div>
    </div>

    {{-- ── Content Grid ── --}}
    <div class="grid-2">
        {{-- Property Info --}}
        <div class="card">
            <div class="card-title">🏠 Nyumba Iliyoombwa</div>
            <div class="info-row">
                <span class="ir-label">Jina</span>
                <span class="ir-value">{{ $application->property->title ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Eneo</span>
                <span class="ir-value">{{ $application->property->location ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Kodi (mwezi)</span>
                <span class="ir-value">TZS {{ number_format((float)($application->property->price ?? 0), 0, '.', ',') }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Aina</span>
                <span class="ir-value">{{ $application->property->property_type === 'plot' ? 'Kiwanja' : ucfirst($application->property->property_type ?? '—') }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Mmiliki</span>
                <span class="ir-value">{{ $application->property->owner->name ?? '—' }}</span>
            </div>
        </div>

        {{-- Applicant Info --}}
        <div class="card">
            <div class="card-title">👤 Taarifa za Mwombaji</div>
            <div class="info-row">
                <span class="ir-label">Jina</span>
                <span class="ir-value">{{ $application->tenant->name ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Barua pepe</span>
                <span class="ir-value" style="font-size:13px;word-break:break-all">{{ $application->tenant->email ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Simu</span>
                <span class="ir-value">
                    @if($application->tenant?->phone)
                        {{ $application->tenant->phone }}
                        <span style="font-size:11px;background:#dcfce7;color:#166534;border-radius:4px;padding:1px 6px;font-weight:700;margin-left:4px">✓ SMS</span>
                    @else
                        <span style="color:#dc2626">Haijasajiliwa</span>
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="ir-label">Tarehe ya ombi</span>
                <span class="ir-value">{{ $application->applied_at?->format('d M Y') ?? $application->created_at?->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="ir-label">Hali ya akaunti</span>
                <span class="ir-value" style="color:var(--success)">✓ Imeidhinishwa</span>
            </div>
        </div>
    </div>

    {{-- Review Notes --}}
    @if($application->review_notes && in_array($application->status, ['approved','rejected','cancelled']))
        <div class="card-full">
            <div class="card-title">💬 Ujumbe kutoka kwa Mmiliki</div>
            <div class="review-box">
                <div class="review-box-label">Maelezo ya uamuzi</div>
                <div class="review-box-text">{{ $application->review_notes }}</div>
            </div>
            @if($application->reviewed_at)
                <p style="font-size:12.5px;color:var(--muted);margin:10px 0 0">
                    Ilipitiwa tarehe: {{ $application->reviewed_at->format('d M Y, H:i') }}
                    @if($application->reviewer)
                        na {{ $application->reviewer->name }}
                    @endif
                </p>
            @endif
        </div>
    @endif

    {{-- Applicant message --}}
    @if($application->message)
        <div class="card-full">
            <div class="card-title">📝 Ujumbe wa Mwombaji</div>
            <div class="review-box">
                <div class="review-box-text">{{ $application->message }}</div>
            </div>
        </div>
    @endif

    {{-- Timeline / Progress --}}
    <div class="card-full">
        <div class="card-title">📋 Hatua za Ombi</div>
        <div class="timeline">
            <div class="tl-step">
                <div class="tl-dot done">✓</div>
                <div class="tl-body">
                    <h4>Ombi limetumwa</h4>
                    <p>{{ $application->applied_at?->format('d M Y, H:i') ?? $application->created_at?->format('d M Y, H:i') }} — Ujumbe wa SMS ulitumwa kwa mwombaji.</p>
                </div>
            </div>
            <div class="tl-connector done"></div>

            <div class="tl-step">
                <div class="tl-dot {{ in_array($application->status, ['approved','rejected','cancelled']) ? 'done' : 'curr' }}">
                    {{ in_array($application->status, ['approved','rejected','cancelled']) ? '✓' : '2' }}
                </div>
                <div class="tl-body">
                    <h4>Mmiliki anaangalia</h4>
                    @if($application->reviewed_at)
                        <p>Ilipitiwa: {{ $application->reviewed_at->format('d M Y, H:i') }}</p>
                    @else
                        <p>Bado linasubiri mapitio ya mmiliki. Utajulishwa kwa SMS.</p>
                    @endif
                </div>
            </div>
            <div class="tl-connector {{ $application->status === 'approved' ? 'done' : '' }}"></div>

            <div class="tl-step">
                <div class="tl-dot {{ $application->status === 'approved' ? 'done' : 'wait' }}">
                    {{ $application->status === 'approved' ? '✓' : '3' }}
                </div>
                <div class="tl-body">
                    <h4>Uamuzi wa mmiliki</h4>
                    @if($application->status === 'approved')
                        <p style="color:var(--success);font-weight:700">✅ Ombi limekubaliwa — Ujumbe wa SMS ulitumwa.</p>
                    @elseif($application->status === 'rejected')
                        <p style="color:var(--error);font-weight:700">❌ Ombi limekataliwa — Ujumbe wa SMS ulitumwa.</p>
                    @else
                        <p>Bado haujapatikana.</p>
                    @endif
                </div>
            </div>
            <div class="tl-connector {{ $application->status === 'approved' && $application->lease ? 'done' : '' }}"></div>

            <div class="tl-step">
                <div class="tl-dot {{ $application->lease ? 'done' : 'wait' }}">
                    {{ $application->lease ? '✓' : '4' }}
                </div>
                <div class="tl-body">
                    <h4>Kutiliana saini mkataba</h4>
                    @if($application->lease)
                        <p style="color:var(--success);font-weight:700">✅ Mkataba {{ $application->lease->lease_number }} umeundwa.</p>
                    @else
                        <p>Baada ya kukubaliwa, mmiliki atatengeneza mkataba wa upangaji.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Actions ═══ --}}
    <div class="card-full">
        <div class="card-title">⚡ Vitendo</div>

        @if ($user->hasRole('owner') && $application->status === 'pending')
            <p style="font-size:14px;color:var(--muted);margin-bottom:16px">
                Toa uamuzi wako kuhusu ombi hili. Mwombaji atajulishwa kwa <strong>SMS</strong> na arifa kwenye mfumo.
            </p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="owner-form">
                    <h4>✅ Kubali Ombi</h4>
                    <form method="POST" action="{{ route('applications.approve', $application) }}" onsubmit="return confirm('Una uhakika unataka kukubali ombi hili? Mwombaji atapokea SMS ya uthibitisho.')">
                        @csrf @method('PUT')
                        <textarea name="review_notes" rows="3" placeholder="Ujumbe kwa mwombaji (hiari): Mfano: Karibu! Wasiliana nasi kupanga tarehe ya kuingia."></textarea>
                        <div class="owner-form-actions">
                            <button type="submit" class="btn btn-success">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                Kubali na Tuma SMS
                            </button>
                        </div>
                    </form>
                </div>

                <div class="owner-form">
                    <h4>❌ Kataa Ombi</h4>
                    <form method="POST" action="{{ route('applications.reject', $application) }}" onsubmit="return confirm('Una uhakika unataka kukataa ombi hili?')">
                        @csrf @method('PUT')
                        <textarea name="review_notes" rows="3" placeholder="Sababu ya kukataa (hiari): Mfano: Nyumba imekwisha kupewa mpangaji mwingine."></textarea>
                        <div class="owner-form-actions">
                            <button type="submit" class="btn btn-danger">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Kataa Ombi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($user->hasRole('owner') && $application->status === 'approved')
            @if ($application->lease)
                <p style="font-size:14px;color:var(--muted);margin-bottom:14px">Mkataba umeundwa tayari kwa ombi hili.</p>
                <div class="actions-row">
                    <a href="{{ route('leases.show', $application->lease) }}" class="btn btn-purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Angalia Mkataba
                    </a>
                </div>
            @else
                <p style="font-size:14px;color:var(--muted);margin-bottom:14px">Ombi limekubaliwa. Sasa unaweza kuunda mkataba wa upangaji.</p>
                <div class="actions-row">
                    <a href="{{ route('leases.create', $application) }}" class="btn btn-purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                        Tengeneza Mkataba
                    </a>
                </div>
            @endif
        @endif

        @if ($user->hasRole('tenant') && $application->tenant_id === $user->id && $application->status === 'pending')
            <p style="font-size:14px;color:var(--muted);margin-bottom:14px">Ombi lako linasubiri. Unaweza kufuta ombi hili kama huhitaji tena.</p>
            <div class="actions-row">
                <form method="POST" action="{{ route('applications.cancel', $application) }}" onsubmit="return confirm('Una uhakika unataka kufuta ombi hili?')">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-muted">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        Futa Ombi
                    </button>
                </form>
            </div>
        @endif

        @if ($user->hasRole('tenant') && $application->tenant_id === $user->id && $application->status === 'approved' && $application->lease)
            <div class="actions-row">
                <a href="{{ route('leases.show', $application->lease) }}" class="btn btn-purple">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                    Angalia Mkataba Wangu
                </a>
            </div>
        @endif

        <div class="actions-row" style="margin-top:8px">
            <a href="{{ route('applications.index') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Maombi Yote
            </a>
            <a href="{{ route('public.properties') }}" class="btn btn-outline">
                🔍 Tafuta Nyumba Nyingine
            </a>
        </div>
    </div>
@endsection
