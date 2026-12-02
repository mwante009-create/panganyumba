@extends('layouts.app')
@section('title', 'Mkataba')
@section('page-title', 'Mkataba')

@push('styles')
<style>
    /* ── Status hero ─────────────────────────────── */
    .status-hero{border-radius:16px;padding:24px 28px;margin-bottom:22px;display:flex;align-items:center;gap:16px}
    .status-hero.active    {background:linear-gradient(110deg,#14532d,#166534);color:#fff}
    .status-hero.expired   {background:linear-gradient(110deg,#78350f,#92400e);color:#fff}
    .status-hero.terminated{background:linear-gradient(110deg,#7f1d1d,#991b1b);color:#fff}
    .sh-icon{font-size:40px;flex:0 0 54px}
    .sh-body h1{font-size:20px;font-weight:800;margin:0 0 4px}
    .sh-body p{font-size:14px;margin:0;opacity:.88;line-height:1.55}
    .sh-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:50rem;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);font-size:12px;font-weight:700;margin-top:8px}

    /* ── Alerts ─────────────────────────────────── */
    .alert{padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:16px;line-height:1.55}
    .alert-success{border:1px solid var(--success-bd);background:var(--success-bg);color:var(--success)}
    .alert-error  {border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
    .alert-info   {border:1px solid #bfdbfe;background:#eff6ff;color:#1e40af}
    .alert-warn   {border:1px solid #fde68a;background:#fffbeb;color:#78350f}
    .alert-error ul{margin:4px 0 0;padding-left:16px}

    /* ── Grid & Cards ───────────────────────────── */
    .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px}
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
    .card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px}
    .card-full{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:18px}
    .card-title{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin:0 0 14px;display:flex;align-items:center;justify-content:space-between}
    .card-divider{border:none;border-top:1px solid var(--border);margin:12px 0}
    .dr{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:8px;font-size:14px}
    .dr:last-child{margin-bottom:0}
    .dr-label{color:var(--muted);font-weight:600;flex-shrink:0}
    .dr-value{font-weight:700;text-align:right}

    /* ── Stat cards ─────────────────────────────── */
    .stat-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px}
    .stat-label{font-size:12px;color:var(--muted);font-weight:600;margin-bottom:4px}
    .stat-value{font-size:22px;font-weight:900;color:var(--navy);letter-spacing:-.5px}

    /* ── Contract Calculator ── */
    .contract-calculator{
        background:linear-gradient(135deg,var(--navy) 0%,#193e5f 100%);
        border-radius:18px;padding:26px 28px;margin-bottom:18px;color:#fff;
    }
    .cc-title{font-size:18px;font-weight:900;margin:0 0 4px;letter-spacing:-.3px}
    .cc-subtitle{font-size:13.5px;color:#9bbcd4;margin:0 0 22px;line-height:1.5}

    .cc-months{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
    .cc-month{position:relative}
    .cc-month input[type=radio]{position:absolute;opacity:0;width:0;height:0}
    .cc-month label{
        display:flex;flex-direction:column;align-items:center;padding:16px 12px;
        border:2px solid rgba(255,255,255,.15);border-radius:12px;cursor:pointer;
        transition:border-color .18s,background .18s;text-align:center;gap:4px;
    }
    .cc-month label .m-num{font-size:26px;font-weight:900;color:#fff;line-height:1}
    .cc-month label .m-lbl{font-size:11.5px;font-weight:700;color:#9bbcd4;text-transform:uppercase;letter-spacing:.08em}
    .cc-month label .m-total{font-size:13px;font-weight:800;color:var(--gold-light);margin-top:4px}
    .cc-month input:checked + label{border-color:var(--gold-light);background:rgba(246,189,87,.12)}
    .cc-month label:hover{border-color:rgba(255,255,255,.35);background:rgba(255,255,255,.06)}

    .cc-breakdown{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:16px 18px;margin-bottom:18px}
    .cc-row{display:flex;justify-content:space-between;align-items:center;font-size:13.5px;margin-bottom:9px}
    .cc-row:last-child{margin-bottom:0}
    .cc-row-label{color:#9bbcd4}
    .cc-row-value{font-weight:700;color:#fff}
    .cc-divider{border:none;border-top:1px solid rgba(255,255,255,.12);margin:10px 0}
    .cc-total-row{display:flex;justify-content:space-between;align-items:center}
    .cc-total-label{font-size:14px;font-weight:700;color:#fff}
    .cc-total-value{font-size:24px;font-weight:900;color:var(--gold-light);letter-spacing:-.5px}

    .cc-progress-wrap{margin-bottom:16px}
    .cc-progress-labels{display:flex;justify-content:space-between;font-size:12px;color:#9bbcd4;margin-bottom:6px}
    .cc-progress-bar{height:8px;border-radius:4px;background:rgba(255,255,255,.12);overflow:hidden}
    .cc-progress-fill{height:100%;border-radius:4px;background:var(--gold-light);transition:width .4s}
    .cc-progress-status{font-size:12.5px;margin-top:6px;font-weight:700}
    .cc-progress-status.enough{color:#86efac}
    .cc-progress-status.short{color:#fca5a5}

    .cc-btn{
        width:100%;height:52px;border:none;border-radius:12px;
        font:700 16px Inter,Arial,sans-serif;cursor:pointer;
        display:flex;align-items:center;justify-content:center;gap:9px;
        transition:background .2s,transform .18s;
    }
    .cc-btn:hover{transform:translateY(-2px)}
    .cc-btn.ready{background:var(--gold);color:#fff;box-shadow:0 8px 22px rgba(217,130,5,.28)}
    .cc-btn.ready:hover{background:#b36a00}
    .cc-btn.pay-first{background:#16a34a;color:#fff;box-shadow:0 8px 22px rgba(22,163,74,.22)}
    .cc-btn.pay-first:hover{background:#15803d}
    .cc-btn.disabled{background:rgba(255,255,255,.12);color:rgba(255,255,255,.4);cursor:not-allowed;pointer-events:none}
    .cc-btn:disabled{opacity:.65;cursor:not-allowed}
    .cc-custom-error{display:none;color:#fecaca;font-size:12px;margin-top:6px}

    /* ── Payment rows ───────────────────────────── */
    .payment-row{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border:1px solid var(--border);border-radius:10px;margin-bottom:8px;font-size:13.5px;text-decoration:none;color:var(--ink);transition:background .18s}
    .payment-row:hover{background:var(--soft)}
    .pr-left{display:flex;align-items:center;gap:10px}
    .pr-dot{width:8px;height:8px;border-radius:50%;flex:0 0 8px}
    .pr-dot.paid{background:#16a34a} .pr-dot.pending{background:#d97706}
    .pr-dot.failed{background:#dc2626} .pr-dot.reversed{background:#7c3aed}

    /* ── Action forms ───────────────────────────── */
    .action-form-card{background:var(--soft);border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:14px}
    .action-form-card h4{font-size:14px;font-weight:800;margin:0 0 10px;color:var(--ink)}
    .afc-input{width:100%;height:44px;padding:0 12px;border:1.5px solid var(--border);border-radius:8px;outline:none;font:inherit;font-size:14px;background:#fff;transition:border-color .18s}
    .afc-input:focus{border-color:var(--gold)}
    .afc-textarea{width:100%;min-height:85px;padding:10px 12px;border:1.5px solid var(--border);border-radius:8px;outline:none;font:inherit;font-size:14px;background:#fff;resize:vertical;transition:border-color .18s;margin-top:6px}
    .afc-textarea:focus{border-color:var(--gold)}

    /* ── Buttons ────────────────────────────────── */
    .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:9px;border:none;font:inherit;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:background .18s,transform .15s}
    .btn:hover{transform:translateY(-1px)}
    .btn svg{width:15px;height:15px}
    .btn-primary{background:var(--navy);color:#fff} .btn-primary:hover{background:var(--gold)}
    .btn-success{background:#16a34a;color:#fff} .btn-success:hover{background:#15803d}
    .btn-danger{background:#dc2626;color:#fff}  .btn-danger:hover{background:#b91c1c}
    .btn-gold{background:var(--gold);color:#fff}    .btn-gold:hover{background:#b36a00}
    .btn-purple{background:#7c3aed;color:#fff}  .btn-purple:hover{background:#6d28d9}
    .btn-outline{background:#fff;color:var(--ink);border:1.5px solid var(--border)} .btn-outline:hover{border-color:var(--navy)}
    .actions-row{display:flex;flex-wrap:wrap;gap:10px}

    @media(max-width:820px){.grid-3{grid-template-columns:1fr 1fr}.cc-months{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:560px){.grid-3,.grid-2{grid-template-columns:1fr}.cc-months{grid-template-columns:1fr 1fr 1fr}}
</style>
@endpush

@section('content')
    @if($errors->any())<div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

    {{-- Status hero --}}
    <div class="status-hero {{ $lease->status }}">
        <div class="sh-icon">
            @switch($lease->status)
                @case('active') 📋 @break
                @case('expired') 📅 @break
                @case('terminated') 🚫 @break
                @default 📄
            @endswitch
        </div>
        <div class="sh-body">
            <h1>
                @switch($lease->status)
                    @case('active') Mkataba Unaoendelea @break
                    @case('expired') Mkataba Umekwisha Muda @break
                    @case('terminated') Mkataba Uliofutwa @break
                    @default Mkataba
                @endswitch
            </h1>
            <p>Namba: {{ $lease->lease_number }} &nbsp;·&nbsp; {{ $lease->start_date?->format('d M Y') }} → {{ $lease->end_date?->format('d M Y') }}</p>
            <div class="sh-badge">Kodi: TZS {{ number_format((float)$lease->monthly_rent, 0, '.', ',') }}/mwezi</div>
        </div>
    </div>

    {{-- Stats --}}
    @php
        $paidTotal   = (float) $lease->payments->where('status','paid')->sum('amount');
        $pendingCount = $lease->payments->where('status','pending')->count();
        $daysLeft     = $lease->end_date?->diffInDays(now(), false);
    @endphp
    <div class="grid-3">
        <div class="stat-card">
            <div class="stat-label">Malipo Yaliyothibitishwa</div>
            <div class="stat-value" style="font-size:17px">TZS {{ number_format($paidTotal, 0, '.', ',') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Malipo Yanayosubiri</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Muda Uliobaki</div>
            <div class="stat-value" style="font-size:16px">
                @if($lease->status === 'active' && $lease->end_date?->isFuture())
                    {{ $lease->end_date->diffInDays(now()) }} siku
                @elseif($lease->status === 'expired')
                    <span style="color:var(--error)">Imekwisha</span>
                @else
                    <span style="color:var(--error)">Imefutwa</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Details grid --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-title">🏠 Nyumba</div>
            <div class="dr"><span class="dr-label">Jina</span><span class="dr-value">{{ $lease->property->title ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Eneo</span><span class="dr-value">{{ $lease->property->location ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Mmiliki</span><span class="dr-value">{{ $lease->property->owner->name ?? '—' }}</span></div>
            <div class="card-divider"></div>
            <div class="dr"><span class="dr-label">Kuanza</span><span class="dr-value">{{ $lease->start_date?->format('d M Y') }}</span></div>
            <div class="dr"><span class="dr-label">Kumalizika</span><span class="dr-value">{{ $lease->end_date?->format('d M Y') }}</span></div>
            @if($lease->security_deposit > 0)
            <div class="dr"><span class="dr-label">Amana</span><span class="dr-value">TZS {{ number_format((float)$lease->security_deposit, 0, '.', ',') }}</span></div>
            @endif
        </div>
        <div class="card">
            <div class="card-title">👤 Mpangaji</div>
            <div class="dr"><span class="dr-label">Jina</span><span class="dr-value">{{ $lease->tenant->name ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Barua pepe</span><span class="dr-value" style="font-size:12.5px;word-break:break-all">{{ $lease->tenant->email ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Simu</span><span class="dr-value">
                {{ $lease->tenant->phone ?? '—' }}
                @if($lease->tenant?->phone)<span style="font-size:10px;background:#dcfce7;color:#166534;border-radius:4px;padding:1px 5px;font-weight:700;margin-left:4px">SMS ✓</span>@endif
            </span></div>
        </div>
    </div>

    @if($lease->terms)
    <div class="card-full">
        <div class="card-title">📝 Masharti ya Mkataba</div>
        <p style="font-size:14px;line-height:1.8;margin:0">{!! nl2br(e($lease->terms)) !!}</p>
    </div>
    @endif

    @if($lease->termination_reason)
    <div class="card-full" style="border-color:#fecaca">
        <div class="card-title" style="color:var(--error)">🚫 Sababu ya Kufutwa</div>
        <p style="font-size:14px;line-height:1.8;margin:0">{!! nl2br(e($lease->termination_reason)) !!}</p>
        @if($lease->terminated_at)<p style="font-size:12px;color:var(--muted);margin:8px 0 0">Ilifutwa: {{ $lease->terminated_at->format('d M Y, H:i') }}</p>@endif
    </div>
    @endif

    {{-- Ankara za kodi --}}
    <div class="card-full" style="background:linear-gradient(110deg,#f0fdf4,#f8fff9);border-color:#bbf7d0">
        <div class="card-title" style="color:var(--success)">
            <span>🧾 Ankara za Kodi</span>
            <a href="{{ route('rent-invoices.index') }}" style="font-size:12px;font-weight:700;color:var(--gold);text-decoration:none;text-transform:none;letter-spacing:0">Ankara zote →</a>
        </div>
        <p style="font-size:14px;color:var(--muted);margin:0 0 14px">Angalia ankara za kodi na ulipe moja kwa moja bila kusubiri.</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('rent-invoices.index') }}" class="btn btn-success">🧾 Angalia Ankara Zangu</a>
            <a href="{{ route('rent-invoices.index') }}" class="btn btn-outline">💳 Lipa Ankara</a>
        </div>
    </div>

    {{-- Recent payments --}}
    @if($lease->payments->count())
    <div class="card-full">
        <div class="card-title">
            <span>💳 Malipo ya Hivi Karibuni</span>
            <a href="{{ route('payments.index') }}" style="font-size:12px;font-weight:700;color:var(--gold);text-decoration:none">Malipo yote →</a>
        </div>
        @foreach($lease->payments->take(5) as $p)
        @php
            $pStatusBg = match($p->status) {
                'paid'    => 'background:#dcfce7;color:#166534',
                'pending' => 'background:#fef3c7;color:#92400e',
                'failed'  => 'background:#fee2e2;color:#991b1b',
                default   => 'background:#ede9fe;color:#5b21b6',
            };
            $pStatusLabel = match($p->status) {
                'paid'    => '✓ Lililipwa',
                'pending' => '⏳ Linasubiri',
                'failed'  => '✗ Lilishindwa',
                default   => ucfirst($p->status),
            };
        @endphp
        <a href="{{ route('rent-payments.show', $p) }}" class="payment-row">
            <div class="pr-left">
                <div class="pr-dot {{ $p->status }}"></div>
                <div>
                    <div style="font-weight:700">TZS {{ number_format((float)$p->amount, 0, '.', ',') }}</div>
                    <div style="font-size:12px;color:var(--muted)">{{ $p->payment_date?->format('d M Y') }}@if($p->billing_month) · {{ \Carbon\Carbon::parse($p->billing_month.'-01')->translatedFormat('M Y') }}@endif</div>
                </div>
            </div>
            <span style="font-size:12px;font-weight:700;padding:3px 10px;border-radius:50rem;{{ $pStatusBg }}">
                {{ $pStatusLabel }}
            </span>
        </a>
        @endforeach
    </div>
    @endif

    {{-- ════ CONTRACT CALCULATOR ════ --}}
    @if($lease->status === 'active')
    <div class="contract-calculator" id="contract-section">
        <p class="cc-title">📄 Pata Mkataba wa Upangaji</p>
        <p class="cc-subtitle">
            Chagua muda wa mkataba. Mfumo utahesabu kodi ya mwezi × miezi, kisha utatengeneza ankara unayoweza kulipa kwa awamu. Mkataba hutolewa baada ya jumla kuthibitishwa.
        </p>

        @php
            $monthlyRent = (float) $lease->monthly_rent;
        @endphp

        {{-- Month selector --}}
        <div class="cc-months" role="radiogroup" aria-label="Chagua muda wa mkataba">
            @foreach([3, 4, 6] as $m)
            <div class="cc-month">
                <input type="radio" name="cc_months" id="cc_m{{ $m }}" value="{{ $m }}" {{ $m === 3 ? 'checked' : '' }}>
                <label for="cc_m{{ $m }}">
                    <span class="m-num">{{ $m }}</span>
                    <span class="m-lbl">{{ $m === 1 ? 'mwezi' : 'miezi' }}</span>
                    <span class="m-total">TZS {{ number_format($monthlyRent * $m, 0, '.', ',') }}</span>
                </label>
            </div>
            @endforeach
        </div>
        <div class="field" style="margin-bottom:18px">
            <label for="cc_custom_months" style="color:#fff">Au weka muda wako (miezi 1–24)</label>
            <input type="number" id="cc_custom_months" class="afc-input" min="1" max="24" step="1" placeholder="Mfano: 12" aria-describedby="cc-custom-error">
            <span class="cc-custom-error" id="cc-custom-error" role="alert"></span>
        </div>

        {{-- Live breakdown --}}
        <div class="cc-breakdown">
            <div class="cc-row">
                <span class="cc-row-label">Kodi ya mwezi</span>
                <span class="cc-row-value">TZS {{ number_format($monthlyRent, 0, '.', ',') }}</span>
            </div>
            <div class="cc-row">
                <span class="cc-row-label">× Miezi iliyochaguliwa</span>
                <span class="cc-row-value" id="cc-months-val">3</span>
            </div>
            <div class="cc-divider"></div>
            <div class="cc-total-row">
                <span class="cc-total-label">💰 Jumla inayohitajika</span>
                <span class="cc-total-value" id="cc-required">TZS {{ number_format($monthlyRent * 3, 0, '.', ',') }}</span>
            </div>
        </div>

        {{-- Progress --}}
        <div class="cc-progress-wrap">
            <div class="cc-progress-labels">
                <span>Kodi ya mwezi: TZS {{ number_format($monthlyRent, 0, '.', ',') }}</span>
                <span id="cc-needed-label">Jumla itawekwa kwenye ankara</span>
            </div>
            <div class="cc-progress-bar">
                <div class="cc-progress-fill" id="cc-progress-fill" style="width:0%"></div>
            </div>
            <div class="cc-progress-status short" id="cc-status-msg">Tengeneza ankara, kisha lipa jumla yake kwa awamu au mara moja.</div>
        </div>

        {{-- Hidden form for submitting --}}
        <form method="POST" action="{{ route('leases.contract-invoice', $lease) }}" id="contract-form">
            @csrf
            <input type="hidden" name="months" id="cc-months-input" value="3">
            <button type="submit" class="cc-btn" id="cc-action-btn"
                data-monthly="{{ $monthlyRent }}"
                data-lease="{{ $lease->id }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span id="cc-btn-text">Tengeneza Ankara ya Miezi 3</span>
            </button>
        </form>
    </div>

    {{-- Owner/manager management actions --}}
    @if($user->hasRole('owner') || $user->hasAnyRole(['admin','property_manager']))
    <div class="card-full">
        <div class="card-title">⚙️ Vitendo vya Msimamizi / Mmiliki</div>
        <div class="grid-2">
            <div class="action-form-card">
                <h4>🔄 Ongeza Muda wa Mkataba</h4>
                <form method="POST" action="{{ route('leases.renew', $lease) }}" onsubmit="return confirm('Ongeza muda wa mkataba huu?')">
                    @csrf @method('PUT')
                    <label class="afc-label" style="display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:5px" for="new_end_date">Tarehe mpya ya kumalizika</label>
                    <input type="date" id="new_end_date" name="new_end_date" class="afc-input" required min="{{ $lease->end_date?->addDay()->format('Y-m-d') }}">
                    <div style="margin-top:10px">
                        <button type="submit" class="btn btn-success">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.49-3.54"/></svg>
                            Ongeza Muda
                        </button>
                    </div>
                </form>
            </div>
            <div class="action-form-card">
                <h4>🚫 Funga Mkataba (Terminate)</h4>
                <form method="POST" action="{{ route('leases.terminate', $lease) }}" onsubmit="return confirm('Una uhakika unataka kufunga mkataba huu? Hatua hii haiwezi kurudishwa.')">
                    @csrf @method('PUT')
                    <label style="display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:5px" for="termination_reason">Sababu ya kufunga</label>
                    <textarea id="termination_reason" name="termination_reason" class="afc-textarea" required placeholder="Elezea sababu ya kufunga mkataba huu..."></textarea>
                    <div style="margin-top:10px">
                        <button type="submit" class="btn btn-danger">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Funga Mkataba
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @endif {{-- end if active --}}

    <div class="actions-row">
        <a href="{{ route('leases.index') }}" class="btn btn-outline">← Mikataba Yote</a>
        @if($lease->application)
        <a href="{{ route('applications.show', $lease->application) }}" class="btn btn-outline">Angalia Ombi la Awali</a>
        @endif
    </div>
@endsection

@push('scripts')
@if($lease->status === 'active')
<script>
(function () {
    var monthly = parseFloat(document.getElementById('cc-action-btn').dataset.monthly);
    var customMonths = document.getElementById('cc_custom_months');
    var actionButton = document.getElementById('cc-action-btn');
    var statusMessage = document.getElementById('cc-status-msg');
    var customError = document.getElementById('cc-custom-error');

    function fmt(n) {
        return 'TZS ' + Math.round(n).toLocaleString('sw-TZ');
    }

    function showCustomError(message) {
        customMonths.setCustomValidity(message);
        customError.textContent = message;
        customError.style.display = message ? 'block' : 'none';
        actionButton.disabled = Boolean(message);
        if (message) {
            statusMessage.textContent = message;
            statusMessage.className = 'cc-progress-status short';
        }
    }

    function update(months) {
        var required = monthly * months;

        showCustomError('');
        document.getElementById('cc-months-val').textContent    = months;
        document.getElementById('cc-months-input').value        = months;
        document.getElementById('cc-required').textContent      = fmt(required);
        document.getElementById('cc-needed-label').textContent  = 'Jumla ya ankara: ' + fmt(required);
        document.getElementById('cc-progress-fill').style.width = '0%';

        var statusEl  = document.getElementById('cc-status-msg');
        var btnEl     = document.getElementById('cc-action-btn');
        var btnTextEl = document.getElementById('cc-btn-text');

        statusEl.textContent = 'Ankara ya ' + fmt(required) + ' itatengenezwa. Unaweza kulipa kwa awamu; mkataba utatoka baada ya jumla kuthibitishwa.';
        statusEl.className = 'cc-progress-status short';
        btnEl.className = 'cc-btn ready';
        btnTextEl.textContent = 'Tengeneza Ankara ya Miezi ' + months;
    }

    document.querySelectorAll('input[name="cc_months"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.getElementById('cc_custom_months').value = '';
            update(parseInt(this.value, 10));
        });
    });

    customMonths.addEventListener('input', function () {
        var months = Number(this.value);
        if (this.value === '') {
            showCustomError('Weka idadi ya miezi au chagua mojawapo ya chaguo hapo juu.');
        } else if (Number.isInteger(months) && months >= 1 && months <= 24) {
            document.querySelectorAll('input[name="cc_months"]').forEach(function (radio) {
                radio.checked = false;
            });
            update(months);
        } else {
            showCustomError('Weka idadi kamili ya miezi kati ya 1 na 24.');
        }
    });

    document.getElementById('contract-form').addEventListener('submit', function (event) {
        var selectedMonths = document.querySelector('input[name="cc_months"]:checked');
        if (customMonths.value !== '') {
            var months = Number(customMonths.value);
            if (!Number.isInteger(months) || months < 1 || months > 24) {
                event.preventDefault();
                showCustomError('Weka idadi kamili ya miezi kati ya 1 na 24.');
                customMonths.focus();
                return;
            }

            update(months);
        } else if (!selectedMonths) {
            event.preventDefault();
            showCustomError('Chagua muda wa mkataba kabla ya kuendelea.');
            customMonths.focus();
        }
    });

    update(3);
})();
</script>
@endif
@endpush
