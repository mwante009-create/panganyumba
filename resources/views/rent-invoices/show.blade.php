@extends('layouts.app')
@section('title', 'Ankara')
@section('page-title', '🧾 Ankara')

@push('styles')
<style>
.layout{display:grid;grid-template-columns:1fr 340px;gap:22px;align-items:start}
        /* Status banner */
        .status-banner{border-radius:14px;padding:20px 24px;margin-bottom:22px;display:flex;align-items:center;gap:14px}
        .sb-paid       {background:linear-gradient(110deg,#14532d,#166534);color:#fff}
        .sb-unpaid     {background:linear-gradient(110deg,var(--navy),#193e5f);color:#fff}
        .sb-overdue    {background:linear-gradient(110deg,#7f1d1d,#991b1b);color:#fff}
        .sb-partially  {background:linear-gradient(110deg,#78350f,#92400e);color:#fff}
        .sb-icon{font-size:34px;flex:0 0 48px}
        .sb-body h1{font-size:18px;font-weight:800;margin:0 0 3px}
        .sb-body p{font-size:13.5px;margin:0;opacity:.9;line-height:1.5}
        .sb-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:50rem;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.1);font-size:11.5px;font-weight:700;margin-top:8px}
        /* Alerts */
        .alert{padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:16px;line-height:1.55}
        .alert-success{border:1px solid var(--success-bd);background:var(--success-bg);color:var(--success)}
        .alert-error{border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
        .alert-info{border:1px solid #bfdbfe;background:#eff6ff;color:#1e40af}
        /* Cards */
        .card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:18px}
        .card:last-child{margin-bottom:0}
        .card-title{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin:0 0 14px;display:flex;justify-content:space-between;align-items:center}
        .card-divider{border:none;border-top:1px solid var(--border);margin:12px 0}
        .dr{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:8px;font-size:14px}
        .dr:last-child{margin-bottom:0}
        .dr-label{color:var(--muted);font-weight:600}
        .dr-value{font-weight:700;text-align:right}
        /* CTA pay button */
        .pay-cta{background:linear-gradient(110deg,#14532d,#16a34a);border-radius:14px;padding:22px 22px;margin-bottom:18px;text-align:center}
        .pay-cta h3{color:#fff;font-size:17px;font-weight:800;margin:0 0 6px}
        .pay-cta p{color:#a7f3d0;font-size:13.5px;margin:0 0 16px;line-height:1.55}
        .pay-cta .balance-big{font-size:30px;font-weight:900;color:#fff;letter-spacing:-.5px;margin-bottom:14px}
        .pay-cta .balance-label{font-size:11px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:#6ee7b7;margin-bottom:6px}
        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:9px;border:none;font:inherit;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:background .18s,transform .15s;justify-content:center}
        .btn:hover{transform:translateY(-1px)}
        .btn svg{width:15px;height:15px}
        .btn-pay{width:100%;height:50px;background:#fff;color:#14532d;font-size:15px;font-weight:800;border-radius:10px}
        .btn-pay:hover{background:#f0fdf4;transform:translateY(-2px)}
        .btn-outline{background:#fff;color:var(--ink);border:1.5px solid var(--border)}.btn-outline:hover{border-color:var(--navy)}
        .btn-danger{background:#dc2626;color:#fff}.btn-danger:hover{background:#b91c1c}
        /* Payments table */
        .pay-list{display:flex;flex-direction:column;gap:8px}
        .pay-item{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border:1px solid var(--border);border-radius:10px;text-decoration:none;color:var(--ink);font-size:13.5px;transition:background .18s}
        .pay-item:hover{background:var(--soft)}
        .pi-left{display:flex;align-items:center;gap:10px}
        .pi-dot{width:8px;height:8px;border-radius:50%;flex:0 0 8px}
        .pi-dot.paid{background:#16a34a}
        .pi-dot.pending{background:#d97706}
        .pi-dot.failed{background:#dc2626}
        .pi-dot.reversed{background:#7c3aed}
        .pi-label{font-weight:700}
        .pi-sub{font-size:12px;color:var(--muted)}
        /* Right sidebar */
        .sidebar-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:20px;position:sticky;top:72px}
        .amount-row{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px;font-size:14px}
        .amount-row.total{font-size:16px;font-weight:800;border-top:1px solid var(--border);padding-top:10px;margin-top:10px}
        .amount-row .ar-label{color:var(--muted);font-weight:600}
        .amount-row .ar-value{font-weight:700}
        .ar-value.success{color:var(--success)}
        .ar-value.error{color:var(--error)}
        .progress-bar-wrap{background:#e5e9f0;border-radius:50rem;height:8px;overflow:hidden;margin:14px 0}
        .progress-bar-fill{height:100%;border-radius:50rem;background:linear-gradient(90deg,var(--gold),#16a34a);transition:width .5s}
        @media(max-width:820px){.layout{grid-template-columns:1fr}}
        @media(max-width:480px){.page{padding:16px 16px 48px}}
</style>
@endpush

@section('content')
@if(session('error'))<div class="alert alert-error" role="alert">{{ session('error') }}</div>@endif
    @if(session('info'))<div class="alert alert-info" role="alert">{{ session('info') }}</div>@endif
@if(session('warning'))<div class="alert alert-warn" role="status">{{ session('warning') }}</div>@endif

    {{-- Status banner --}}
    @php
        $sbClass = match($rentInvoice->status) {
            'paid'           => 'sb-paid',
            'overdue'        => 'sb-overdue',
            'partially_paid' => 'sb-partially',
            'cancelled'      => 'sb-overdue',
            default          => 'sb-unpaid',
        };
    @endphp
    <div class="status-banner {{ $sbClass }}">
        <div class="sb-icon">
            @switch($rentInvoice->status)
                @case('paid')           ✅ @break
                @case('overdue')        ⚠️ @break
                @case('partially_paid') ◑ @break
                @case('cancelled') 🚫 @break
                @default                🧾
            @endswitch
        </div>
        <div class="sb-body">
            <h1>
                @switch($rentInvoice->status)
                    @case('paid')           Ankara Imelipwa Kikamilifu @break
                    @case('overdue')        Ankara Imechelewa — Lipa Sasa @break
                    @case('partially_paid') Imelipwa Sehemu — Salio Linabaki @break
                    @case('cancelled')      Ankara Imefutwa @break
                    @default                Ankara Haijalipwa
                @endswitch
            </h1>
            <p>
                {{ $rentInvoice->invoice_number }} &nbsp;·&nbsp;
                @if($rentInvoice->billing_month)
                    {{ \Carbon\Carbon::parse($rentInvoice->billing_month.'-01')->translatedFormat('F Y') }}
                @endif
                @if($rentInvoice->due_date)
                    &nbsp;·&nbsp; Tarehe ya mwisho: {{ $rentInvoice->due_date->format('d M Y') }}
                @endif
            </p>
            <div class="sb-badge">{{ $rentInvoice->lease?->property?->title ?? '—' }}</div>
        </div>
    </div>

    <div class="layout">

        {{-- ═══ Left: Main content ═══ --}}
        <div>
            {{-- Invoice details --}}
            <div class="card">
                <div class="card-title">🧾 Maelezo ya Ankara</div>
                <div class="dr"><span class="dr-label">Namba ya Ankara</span><span class="dr-value" style="font-family:monospace">{{ $rentInvoice->invoice_number }}</span></div>
                <div class="dr"><span class="dr-label">Mwezi</span><span class="dr-value">
                    {{ $rentInvoice->billing_month ? \Carbon\Carbon::parse($rentInvoice->billing_month.'-01')->translatedFormat('F Y') : '—' }}
                </span></div>
                <div class="dr"><span class="dr-label">Tarehe ya Kutolewa</span><span class="dr-value">{{ $rentInvoice->issue_date?->format('d M Y') ?? '—' }}</span></div>
                <div class="dr"><span class="dr-label">Tarehe ya Mwisho</span><span class="dr-value" style="{{ $rentInvoice->isOverdue() && $rentInvoice->status !== 'paid' ? 'color:var(--error)' : '' }}">
                    {{ $rentInvoice->due_date?->format('d M Y') ?? '—' }}
                    @if($rentInvoice->isOverdue() && $rentInvoice->status !== 'paid')
                        <span style="font-size:11px;background:var(--error-bg);color:var(--error);padding:1px 6px;border-radius:4px;margin-left:4px">Imechelewa</span>
                    @endif
                </span></div>
                <div class="card-divider"></div>
                <div class="dr"><span class="dr-label">Mpangaji</span><span class="dr-value">{{ $rentInvoice->tenant?->name ?? '—' }}</span></div>
                <div class="dr"><span class="dr-label">Nyumba</span><span class="dr-value">{{ $rentInvoice->lease?->property?->title ?? '—' }}</span></div>
                <div class="dr"><span class="dr-label">Eneo</span><span class="dr-value">{{ $rentInvoice->lease?->property?->location ?? '—' }}</span></div>
                <div class="dr"><span class="dr-label">Lease #</span><span class="dr-value" style="font-family:monospace;font-size:12px">{{ $rentInvoice->lease?->lease_number ?? '—' }}</span></div>
                @if($rentInvoice->notes)
                    <div class="card-divider"></div>
                    <div style="font-size:14px;color:var(--muted);line-height:1.65">{{ $rentInvoice->notes }}</div>
                @endif
            </div>

            {{-- Payments list --}}
            <div class="card">
                <div class="card-title">
                    <span>💳 Malipo Yaliyofanywa</span>
                    <span style="font-weight:600;font-size:13px;text-transform:none;letter-spacing:0">{{ $rentInvoice->payments->count() }} malipo</span>
                </div>
                @if($rentInvoice->payments->isEmpty())
                    <div style="text-align:center;padding:20px 0;color:var(--muted);font-size:14px">
                        Hakuna malipo yaliyorekodiwa bado.
                    </div>
                @else
                    <div class="pay-list">
                        @foreach($rentInvoice->payments as $p)
                        <a href="{{ route('rent-payments.show', $p) }}" class="pay-item">
                            <div class="pi-left">
                                <div class="pi-dot {{ $p->status }}"></div>
                                <div>
                                    <div class="pi-label">TZS {{ number_format((float)$p->amount, 0, '.', ',') }}</div>
                                    <div class="pi-sub">
                                        {{ $p->payment_date?->format('d M Y') }}
                                        @if($p->transaction_reference)
                                            · Ref: {{ $p->transaction_reference }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px">
                                <span style="font-size:12px;font-weight:700;padding:3px 10px;border-radius:50rem;
                                    @switch($p->status) @case('paid') background:#dcfce7;color:#166534 @break @case('pending') background:#fef3c7;color:#92400e @break @default background:#fee2e2;color:#991b1b @endswitch">
                                    @switch($p->status)
                                        @case('paid')    ✓ Lililipwa @break
                                        @case('pending') ⏳ Linasubiri @break
                                        @case('failed')  ✗ Lilishindwa @break
                                        @default {{ ucfirst($p->status) }}
                                    @endswitch
                                </span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Admin: delete invoice --}}
            @permission('manage_payments')
            @if($rentInvoice->payments->isEmpty())
            <div class="card" style="border-color:var(--error-bd)">
                <div class="card-title" style="color:var(--error)">⚠️ Msimamizi — Futa Ankara</div>
                <form method="POST" action="{{ route('rent-invoices.destroy', $rentInvoice) }}" onsubmit="return confirm('Una uhakika unataka kufuta ankara hii? Hatua hii haiwezi kurudishwa.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Futa Ankara Hii</button>
                </form>
            </div>
            @endif
            @endpermission
        </div>

        {{-- ═══ Right: Summary & Pay CTA ═══ --}}
        <aside>
            @permission('create_payment')
            @if($availableBalance > 0 && $rentInvoice->status !== 'cancelled')
            <div class="pay-cta">
                <div class="pay-cta-label" style="font-size:11px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:#6ee7b7;margin-bottom:4px">Kiasi Kinachoweza Kulipwa</div>
                <div class="pay-cta .balance-big" style="font-size:32px;font-weight:900;color:#fff;letter-spacing:-.5px;margin-bottom:12px">
                    TZS {{ number_format($availableBalance, 0, '.', ',') }}
                </div>
                <p style="color:#a7f3d0;font-size:13.5px;margin:0 0 16px;line-height:1.55">Salio hili linazingatia malipo yaliyothibitishwa na maombi yanayosubiri uthibitisho.</p>
                <a href="{{ route('rent-payments.create', $rentInvoice) }}" class="btn btn-pay">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Lipa Sasa
                </a>
            </div>
            @elseif($pendingAmount > 0)
            <div class="pay-cta" style="background:linear-gradient(110deg,#78350f,#b45309)">
                <h3>Malipo yanasubiri uthibitisho</h3>
                <p>Ombi la TZS {{ number_format($pendingAmount, 0, '.', ',') }} limepokelewa. Subiri likaguliwe kabla ya kutuma malipo mengine.</p>
            </div>
            @elseif($rentInvoice->status === 'cancelled')
            <div class="pay-cta" style="background:linear-gradient(110deg,#7f1d1d,#991b1b)">
                <h3>Ankara hii imefutwa</h3><p>Huwezi kufanya malipo kwenye ankara hii. Wasiliana na msimamizi ikiwa unahitaji msaada.</p>
            </div>
            @endif
            @endpermission

            <div class="sidebar-card">
                <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin-bottom:14px">Muhtasari wa Malipo</div>

                <div class="amount-row">
                    <span class="ar-label">Kodi ya Mwezi</span>
                    <span class="ar-value">TZS {{ number_format((float)$rentInvoice->rent_amount, 0, '.', ',') }}</span>
                </div>
                @if((float)$rentInvoice->late_fee > 0)
                <div class="amount-row">
                    <span class="ar-label" style="color:var(--error)">Faini ya Kuchelewa</span>
                    <span class="ar-value" style="color:var(--error)">+ TZS {{ number_format((float)$rentInvoice->late_fee, 0, '.', ',') }}</span>
                </div>
                @endif
                <div class="amount-row total">
                    <span class="ar-label" style="color:var(--ink)">Jumla</span>
                    <span class="ar-value" style="color:var(--ink)">TZS {{ number_format((float)$rentInvoice->total_amount, 0, '.', ',') }}</span>
                </div>
                <div class="card-divider" style="margin:8px 0"></div>
                <div class="amount-row">
                    <span class="ar-label">Kilicholipwa</span>
                    <span class="ar-value success">TZS {{ number_format((float)$rentInvoice->paid_amount, 0, '.', ',') }}</span>
                </div>
                @if($pendingAmount > 0)
                <div class="amount-row">
                    <span class="ar-label">Kinachosubiri uthibitisho</span>
                    <span class="ar-value" style="color:#92400e">TZS {{ number_format($pendingAmount, 0, '.', ',') }}</span>
                </div>
                @endif
                <div class="amount-row">
                    <span class="ar-label">Salio</span>
                    <span class="ar-value {{ (float)$rentInvoice->balance > 0 ? 'error' : 'success' }}">
                        TZS {{ number_format((float)$rentInvoice->balance, 0, '.', ',') }}
                    </span>
                </div>

                {{-- Progress bar --}}
                @php
                    $pct = $rentInvoice->total_amount > 0
                        ? min(100, round(($rentInvoice->paid_amount / $rentInvoice->total_amount) * 100))
                        : 0;
                @endphp
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:{{ $pct }}%"></div>
                </div>
                <div style="font-size:12px;color:var(--muted);text-align:center">{{ $pct }}% imelipwa</div>

                <div class="card-divider"></div>
                <a href="{{ route('rent-invoices.index') }}" class="btn btn-outline" style="width:100%">← Ankara Zote</a>
                @if($rentInvoice->lease)
                <a href="{{ route('leases.show', $rentInvoice->lease_id) }}" class="btn btn-outline" style="width:100%;margin-top:8px">Angalia Lease</a>
                @endif
            </div>
        </aside>
    </div>
@endsection

