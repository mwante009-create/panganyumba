@extends('layouts.app')
@section('title', 'Malipo')
@section('page-title', '💳 Maelezo ya Malipo')

@push('styles')
<style>
.status-strip{border-radius:14px;padding:22px 26px;margin-bottom:20px;display:flex;align-items:center;gap:14px}
        .status-strip.pending  {background:linear-gradient(110deg,#78350f,#92400e);color:#fff}
        .status-strip.paid     {background:linear-gradient(110deg,#14532d,#166534);color:#fff}
        .status-strip.failed   {background:linear-gradient(110deg,#7f1d1d,#991b1b);color:#fff}
        .status-strip.reversed {background:linear-gradient(110deg,#1e1b4b,#312e81);color:#fff}
        .ss-icon{font-size:36px;flex:0 0 50px}
        .ss-body h1{font-size:18px;font-weight:800;margin:0 0 3px}
        .ss-body p{font-size:13.5px;margin:0;opacity:.9;line-height:1.5}
        .ss-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:50rem;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);font-size:11.5px;font-weight:700;margin-top:8px}
        .alert{padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:16px;line-height:1.55}
        .alert-success{border:1px solid var(--success-bd);background:var(--success-bg);color:var(--success)}
        .alert-error{border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
        .amount-box{background:linear-gradient(110deg,var(--navy),#193e5f);color:#fff;border-radius:12px;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
        .ab-label{font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#9bbcd4;margin-bottom:4px}
        .ab-value{font-size:26px;font-weight:900;letter-spacing:-.5px}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
        .card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px}
        .card-full{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:18px}
        .card-title{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin:0 0 14px}
        .card-divider{border:none;border-top:1px solid var(--border);margin:12px 0}
        .dr{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:8px;font-size:14px}
        .dr:last-child{margin-bottom:0}
        .dr-label{color:var(--muted);font-weight:600}
        .dr-value{font-weight:700;text-align:right}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:9px;border:none;font:inherit;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:background .18s,transform .15s}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:15px;height:15px}
        .btn-success{background:#16a34a;color:#fff}.btn-success:hover{background:#15803d}
        .btn-danger{background:#dc2626;color:#fff}.btn-danger:hover{background:#b91c1c}
        .btn-warn{background:#d97706;color:#fff}.btn-warn:hover{background:#b45309}
        .btn-outline{background:#fff;color:var(--ink);border:1.5px solid var(--border)}.btn-outline:hover{border-color:var(--navy)}
        .actions-row{display:flex;flex-wrap:wrap;gap:10px}
        @media(max-width:580px){.grid-2{grid-template-columns:1fr}.page{padding:16px 16px 48px}}
</style>
@endpush

@section('content')
@if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div class="status-strip {{ $payment->status }}">
        <div class="ss-icon">
            @switch($payment->status)
                @case('paid') ✅ @break
                @case('pending') ⏳ @break
                @case('failed') ❌ @break
                @case('reversed') 🔄 @break
                @default 💳
            @endswitch
        </div>
        <div class="ss-body">
            <h1>
                @switch($payment->status)
                    @case('paid') Malipo Yamethibitishwa @break
                    @case('pending') Yanasubiri Uthibitisho @break
                    @case('failed') Hayakufanikiwa @break
                    @case('reversed') Yamerudishwa @break
                    @default Hali ya Malipo
                @endswitch
            </h1>
            <p>Malipo #{{ $payment->id }} &nbsp;·&nbsp; {{ $payment->payment_date?->format('d M Y') }}</p>
            <div class="ss-badge">{{ ucfirst(str_replace('_',' ',$payment->payment_for)) }}</div>
        </div>
    </div>

    <div class="amount-box">
        <div>
            <div class="ab-label">Kiasi</div>
            <div class="ab-value">TZS {{ number_format((float)$payment->amount,0,'.', ',') }}</div>
        </div>
        <div style="text-align:right">
            <div class="ab-label">Njia</div>
            <div style="font-size:16px;font-weight:800">
                @switch($payment->payment_method)
                    @case('bank') 🏦 Benki @break
                    @case('mobile_money') 📱 Simu @break
                    @case('cash') 💵 Taslimu @break
                    @case('card') 💳 Kadi @break
                    @default {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                @endswitch
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-title">📋 Maelezo</div>
            <div class="dr"><span class="dr-label">Malipo #</span><span class="dr-value">#{{ $payment->id }}</span></div>
            <div class="dr"><span class="dr-label">Lease</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->lease->lease_number ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Tarehe</span><span class="dr-value">{{ $payment->payment_date?->format('d M Y') }}</span></div>
            @if($payment->billing_month)<div class="dr"><span class="dr-label">Mwezi</span><span class="dr-value">{{ \Carbon\Carbon::parse($payment->billing_month.'-01')->translatedFormat('F Y') }}</span></div>@endif
            @if($payment->transaction_reference)<div class="card-divider"></div><div class="dr"><span class="dr-label">Reference</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->transaction_reference }}</span></div>@endif
            @if($payment->receipt_number)<div class="dr"><span class="dr-label">Risiti #</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->receipt_number }}</span></div>@endif
            @if($payment->paid_at)<div class="dr"><span class="dr-label">Imethibitishwa</span><span class="dr-value">{{ $payment->paid_at->format('d M Y, H:i') }}</span></div>@endif
        </div>
        <div class="card">
            <div class="card-title">👤 Wahusika</div>
            <div class="dr"><span class="dr-label">Mpangaji</span><span class="dr-value">{{ $payment->tenant->name ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Simu</span><span class="dr-value">{{ $payment->tenant->phone ?? '—' }}</span></div>
            <div class="card-divider"></div>
            <div class="dr"><span class="dr-label">Nyumba</span><span class="dr-value" style="font-size:13px">{{ $payment->lease->property->title ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Eneo</span><span class="dr-value" style="font-size:13px">{{ $payment->lease->property->location ?? '—' }}</span></div>
        </div>
    </div>

    @if($payment->notes)
    <div class="card-full"><div class="card-title">📝 Maelezo ya Ziada</div><p style="margin:0;font-size:14px;line-height:1.7">{{ $payment->notes }}</p></div>
    @endif

    @if($user->hasPermission('manage_payments'))
    <div class="card-full">
        <div class="card-title">⚡ Vitendo</div>
        <div class="actions-row">
            @if($payment->status === 'pending')
                <form method="POST" action="{{ route('payments.paid',$payment) }}" onsubmit="return confirm('Thibitisha malipo haya?')">@csrf @method('PUT')
                    <button type="submit" class="btn btn-success"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Thibitisha Malipo</button>
                </form>
                <form method="POST" action="{{ route('payments.failed',$payment) }}" onsubmit="return confirm('Weka kama yameshindwa?')">@csrf @method('PUT')
                    <button type="submit" class="btn btn-danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Yameshindwa</button>
                </form>
            @endif
            @if($payment->status === 'paid')
                <form method="POST" action="{{ route('payments.reverse',$payment) }}" onsubmit="return confirm('Rudisha malipo haya?')">@csrf @method('PUT')
                    <button type="submit" class="btn btn-warn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.54"/></svg>Rudisha Malipo</button>
                </form>
            @endif
        </div>
    </div>
    @endif

    <div class="actions-row">
        <a href="{{ route('payments.index') }}" class="btn btn-outline">← Malipo Yote</a>
        @if($payment->lease_id)
        <a href="{{ route('leases.show', $payment->lease_id) }}" class="btn btn-outline">Angalia Lease</a>
        @endif
    </div>
@endsection

