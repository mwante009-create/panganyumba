@extends('layouts.app')
@section('title', 'Malipo')
@section('page-title', '💳 Hali ya Malipo')

@push('styles')
<style>
.status-strip{border-radius:14px;padding:22px 26px;margin-bottom:22px;display:flex;align-items:center;gap:16px}
        .status-strip.pending  {background:linear-gradient(110deg,#78350f,#92400e);color:#fff}
        .status-strip.paid     {background:linear-gradient(110deg,#14532d,#166534);color:#fff}
        .status-strip.failed   {background:linear-gradient(110deg,#7f1d1d,#991b1b);color:#fff}
        .status-strip.reversed {background:linear-gradient(110deg,#1e1b4b,#312e81);color:#fff}
        .ss-icon{font-size:38px;flex:0 0 50px}
        .ss-body h1{font-size:19px;font-weight:800;margin:0 0 4px}
        .ss-body p{font-size:14px;margin:0;opacity:.88;line-height:1.5}
        .ss-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:50rem;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);font-size:12px;font-weight:700;margin-top:8px}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
        .card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px}
        .card-full{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:18px}
        .card-title{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin:0 0 14px}
        .card-divider{border:none;border-top:1px solid var(--border);margin:12px 0}
        .dr{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:8px;font-size:14px}
        .dr:last-child{margin-bottom:0}
        .dr-label{color:var(--muted);font-weight:600}
        .dr-value{font-weight:700;text-align:right}
        .amount-box{background:linear-gradient(110deg,var(--navy),#193e5f);color:#fff;border-radius:12px;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
        .ab-label{font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#9bbcd4;margin-bottom:4px}
        .ab-value{font-size:26px;font-weight:900;letter-spacing:-.5px}
        .method-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:50rem;background:var(--soft);border:1px solid var(--border);font-size:13px;font-weight:700;color:var(--ink)}
        .alert{padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:16px;line-height:1.55}
        .alert-success{border:1px solid var(--success-bd);background:var(--success-bg);color:var(--success)}
        .alert-error{border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
        .alert-info{border:1px solid #bfdbfe;background:#eff6ff;color:#1e40af}
        .actions-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:4px}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:9px;border:none;font:inherit;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:background .18s,transform .15s}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:15px;height:15px}
        .btn-success{background:#16a34a;color:#fff}.btn-success:hover{background:#15803d}
        .btn-danger{background:#dc2626;color:#fff}.btn-danger:hover{background:#b91c1c}
        .btn-warn{background:#d97706;color:#fff}.btn-warn:hover{background:#b45309}
        .btn-purple{background:#7c3aed;color:#fff}.btn-purple:hover{background:#6d28d9}
        .btn-outline{background:#fff;color:var(--ink);border:1.5px solid var(--border)}.btn-outline:hover{border-color:var(--navy)}
        .sms-confirm{display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;background:#ecfdf5;border:1px solid #d1fae5;color:#065f46;font-size:13px;font-weight:600;margin-bottom:14px}
        @media(max-width:640px){.grid-2{grid-template-columns:1fr}.page{padding:16px 16px 48px}}
</style>
@endpush

@section('content')
@if(session('error'))<div class="alert alert-error" role="alert">{{ session('error') }}</div>@endif

    {{-- Status strip --}}
    <div class="status-strip {{ $payment->status }}">
        <div class="ss-icon">
            @switch($payment->status)
                @case('paid')     ✅ @break
                @case('pending')  ⏳ @break
                @case('failed')   ❌ @break
                @case('reversed') 🔄 @break
            @endswitch
        </div>
        <div class="ss-body">
            <h1>
                @switch($payment->status)
                    @case('paid')     Malipo Yamethibitishwa @break
                    @case('pending')  Malipo Yanasubiri Uthibitisho @break
                    @case('failed')   Malipo Hayakufanikiwa @break
                    @case('reversed') Malipo Yamerudishwa @break
                @endswitch
            </h1>
            <p>
                @switch($payment->status)
                    @case('paid')     Malipo yamepokelewa na kuthibitishwa. Risiti ipo tayari. @break
                    @case('pending')  Ombi la malipo limewasilishwa na linasubiri kuthibitishwa na msimamizi. Utapata SMS ukithibitishwa. @break
                    @case('failed')   Malipo hayakufanikiwa. Wasiliana na msimamizi. @break
                    @case('reversed') Malipo haya yamerudishwa. Ankara imeathiriwa. @break
                @endswitch
            </p>
            <div class="ss-badge">Malipo #{{ $payment->id }}</div>
        </div>
    </div>

    {{-- SMS note for paid payments --}}
    @if($payment->status === 'paid' && $payment->tenant?->phone)
        <div class="sms-confirm">
            📱 Ujumbe wa SMS wa uthibitisho ulitumwa kwa: <strong>{{ substr($payment->tenant->phone, 0, 7) }}*****</strong>
        </div>
    @endif

    {{-- Amount highlight --}}
    <div class="amount-box">
        <div>
            <div class="ab-label">Kiasi cha Malipo</div>
            <div class="ab-value">TZS {{ number_format((float)$payment->amount, 0, '.', ',') }}</div>
        </div>
        <div style="text-align:right">
            <div class="ab-label">Njia ya Malipo</div>
            <span class="method-badge" style="color:#fff;background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.2)">
                @switch($payment->payment_method)
                    @case('bank')         🏦 Benki @break
                    @case('mobile_money') 📱 Simu @break
                    @case('cash')         💵 Nkunde @break
                    @case('card')         💳 Kadi @break
                    @default {{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}
                @endswitch
            </span>
        </div>
    </div>

    <div class="grid-2">
        {{-- Payment details --}}
        <div class="card">
            <div class="card-title">📋 Maelezo ya Malipo</div>
            <div class="dr"><span class="dr-label">Namba ya Malipo</span><span class="dr-value">#{{ $payment->id }}</span></div>
            <div class="dr"><span class="dr-label">Ankara #</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->rentInvoice?->invoice_number ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Mwezi wa Kodi</span><span class="dr-value">
                @if($payment->billing_month)
                    {{ \Carbon\Carbon::parse($payment->billing_month.'-01')->translatedFormat('F Y') }}
                @else —
                @endif
            </span></div>
            <div class="dr"><span class="dr-label">Tarehe ya Malipo</span><span class="dr-value">{{ $payment->payment_date?->format('d M Y') ?? '—' }}</span></div>
            @if($payment->paid_at)
            <div class="dr"><span class="dr-label">Imethibitishwa</span><span class="dr-value">{{ $payment->paid_at->format('d M Y, H:i') }}</span></div>
            @endif
            @if($payment->transaction_reference)
            <div class="card-divider"></div>
            <div class="dr"><span class="dr-label">Reference</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->transaction_reference }}</span></div>
            @endif
            @if($payment->gateway_transaction_id)
            <div class="dr"><span class="dr-label">Namba ya muamala wa mtandao</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->gateway_transaction_id }}</span></div>
            @endif
            @if($payment->gateway_reference)
            <div class="dr"><span class="dr-label">Selcom reference</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->gateway_reference }}</span></div>
            @endif
            @if($payment->receipt_number)
            <div class="dr"><span class="dr-label">Risiti #</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->receipt_number }}</span></div>
            @endif
        </div>

        {{-- Parties --}}
        <div class="card">
            <div class="card-title">👤 Wahusika</div>
            <div class="dr"><span class="dr-label">Mpangaji</span><span class="dr-value">{{ $payment->tenant?->name ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Simu</span><span class="dr-value">{{ $payment->tenant?->phone ?? '—' }}</span></div>
            <div class="card-divider"></div>
            <div class="dr"><span class="dr-label">Nyumba</span><span class="dr-value" style="font-size:13px">{{ $payment->lease?->property?->title ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Eneo</span><span class="dr-value" style="font-size:13px">{{ $payment->lease?->property?->location ?? '—' }}</span></div>
            <div class="dr"><span class="dr-label">Lease #</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $payment->lease?->lease_number ?? '—' }}</span></div>
        </div>
    </div>

    @if($payment->notes)
    <div class="card-full">
        <div class="card-title">📝 Maelezo ya Ziada</div>
        <p style="margin:0;font-size:14px;line-height:1.7;color:var(--ink)">{{ $payment->notes }}</p>
    </div>
    @endif

    {{-- Admin actions --}}
    @if(auth()->user()->hasAnyRole(['admin','property_manager']))
    <div class="card-full">
        <div class="card-title">⚡ Vitendo vya Msimamizi</div>
        <div class="actions-row">
            @if($payment->status === 'pending')
                <form method="POST" action="{{ route('rent-payments.mark-paid', $payment) }}" onsubmit="return confirm('Thibitisha malipo haya? Mpangaji atapata SMS.')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Thibitisha Malipo + Tuma SMS
                    </button>
                </form>
                <form method="POST" action="{{ route('rent-payments.mark-failed', $payment) }}" onsubmit="return confirm('Weka hali ya malipo kuwa yameshindwa?')">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Malipo Yameshindwa
                    </button>
                </form>
            @elseif($payment->status === 'paid')
                <form method="POST" action="{{ route('rent-payments.reverse', $payment) }}" onsubmit="return confirm('Una uhakika unataka kurudisha malipo haya?')">
                    @csrf
                    <button type="submit" class="btn btn-warn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.54"/></svg>
                        Rudisha Malipo
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endif

    {{-- Receipt link --}}
    @if($payment->status === 'paid')
    <div class="card-full" style="background:linear-gradient(110deg,#f0fdf4,#ecfdf5);border-color:var(--success-bd)">
        <div class="actions-row" style="margin:0">
            <a href="{{ route('rent-payments.receipt', $payment) }}" class="btn btn-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Pakua Risiti ya Malipo
            </a>
            <a href="{{ route('leases.show', $payment->lease_id) }}" class="btn btn-outline">
                Angalia Lease
            </a>
            @if($payment->rentInvoice?->contract_months && $payment->rentInvoice?->status === 'paid')
            <a href="{{ route('leases.contract', ['lease' => $payment->lease_id, 'months' => $payment->rentInvoice->contract_months]) }}" class="btn btn-primary">
                Endelea na Mkataba
            </a>
            @endif
        </div>
    </div>
    @endif
@endsection

