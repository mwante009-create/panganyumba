@extends('layouts.app')
@section('title', 'Ankara za Kodi')
@section('page-title', '🧾 Ankara za Kodi')

@push('styles')
<style>
.page-header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:24px;flex-wrap:wrap}
        .page-title{font-size:22px;font-weight:800;letter-spacing:-.5px;margin:0}
        .page-sub{font-size:14px;color:var(--muted);margin:4px 0 0}
        .alert{padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:18px}
        .alert-success{border:1px solid #bbf7d0;background:var(--success-bg);color:var(--success)}
        .alert-error{border:1px solid #fecaca;background:#fef2f2;color:#991b1b}
        /* Stats */
        .stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px}
        .stat-card{background:#fff;border:1px solid var(--border);border-radius:12px;padding:16px 18px}
        .sc-label{font-size:12px;font-weight:600;color:var(--muted);margin-bottom:4px}
        .sc-value{font-size:20px;font-weight:900;color:var(--navy)}
        .sc-value.danger{color:#dc2626}
        .sc-value.success{color:var(--success)}
        /* Invoice cards */
        .invoice-list{display:flex;flex-direction:column;gap:12px}
        .inv-card{background:#fff;border:1px solid var(--border);border-radius:13px;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:14px;text-decoration:none;color:var(--ink);transition:box-shadow .18s,transform .15s}
        .inv-card:hover{box-shadow:0 6px 20px rgba(16,34,56,.09);transform:translateY(-1px)}
        .inv-card.overdue{border-left:4px solid #dc2626}
        .inv-card.paid{border-left:4px solid var(--success)}
        .inv-left{display:flex;align-items:center;gap:14px;flex:1;min-width:0}
        .inv-icon{width:42px;height:42px;border-radius:10px;display:grid;place-items:center;font-size:20px;flex:0 0 42px}
        .inv-icon.paid{background:#dcfce7}
        .inv-icon.unpaid{background:#fef3c7}
        .inv-icon.overdue{background:#fee2e2}
        .inv-icon.partially_paid{background:#eff6ff}
        .inv-info{min-width:0}
        .inv-num{font-size:14px;font-weight:800;margin-bottom:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .inv-sub{font-size:12.5px;color:var(--muted);display:flex;flex-wrap:wrap;gap:6px}
        .inv-right{display:flex;align-items:center;gap:14px;flex-shrink:0}
        .inv-amount{text-align:right}
        .inv-total{font-size:15px;font-weight:900;color:var(--navy)}
        .inv-balance{font-size:12px;color:var(--muted)}
        .inv-balance.danger{color:#dc2626;font-weight:700}
        .inv-badge{padding:4px 11px;border-radius:50rem;font-size:12px;font-weight:700;white-space:nowrap}
        .inv-badge.paid{background:#dcfce7;color:#166534}
        .inv-badge.unpaid{background:#fef3c7;color:#92400e}
        .inv-badge.overdue{background:#fee2e2;color:#991b1b}
        .inv-badge.partially_paid{background:#eff6ff;color:#1e40af}
        /* Pay button on card */
        .pay-now-btn{padding:8px 14px;border-radius:8px;background:#166534;color:#fff;font-size:12.5px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .18s}
        .pay-now-btn:hover{background:#15803d}
        /* Empty */
        .empty-state{background:#fff;border:1px dashed var(--border);border-radius:14px;padding:48px 24px;text-align:center}
        .empty-state p{color:var(--muted);font-size:15px;margin:8px 0 20px}
        /* Buttons */
        .btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:9px;border:none;font:inherit;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:background .18s}
        .btn-primary{background:var(--navy);color:#fff}.btn-primary:hover{background:var(--gold)}
        .btn-outline{background:#fff;color:var(--ink);border:1.5px solid var(--border)}.btn-outline:hover{border-color:var(--navy)}
        .pagination-wrap{margin-top:22px;display:flex;justify-content:center}
        @media(max-width:820px){.stats-row{grid-template-columns:1fr 1fr}}
        @media(max-width:560px){.stats-row{grid-template-columns:1fr 1fr}.inv-right{display:none}.inv-card{padding:14px 16px}.page{padding:16px 16px 48px}}
</style>
@endpush

@section('content')
@if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div class="page-header">
        <div>
            <h1 class="page-title">🧾 Ankara za Kodi</h1>
            <p class="page-sub">Ankara zako zote za malipo ya kodi — {{ $invoices->total() }} jumla</p>
        </div>
        @permission('manage_payments')
        <a href="{{ route('rent-invoices.create') }}" class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tengeneza Ankara
        </a>
        @endpermission
    </div>

    {{-- Stats summary --}}
    @php
        $allInvoices = $invoices->getCollection();
        $totalPaid    = $allInvoices->where('status','paid')->count();
        $totalUnpaid  = $allInvoices->where('status','unpaid')->count();
        $totalOverdue = $allInvoices->where('status','overdue')->count();
        $totalPartial = $allInvoices->where('status','partially_paid')->count();
    @endphp
    <div class="stats-row">
        <div class="stat-card">
            <div class="sc-label">Ankara Zote (ukurasa huu)</div>
            <div class="sc-value">{{ $allInvoices->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="sc-label">Zilizolipwa</div>
            <div class="sc-value success">{{ $totalPaid }}</div>
        </div>
        <div class="stat-card">
            <div class="sc-label">Zimechelewa</div>
            <div class="sc-value danger">{{ $totalOverdue }}</div>
        </div>
        <div class="stat-card">
            <div class="sc-label">Zinasubiri</div>
            <div class="sc-value">{{ $totalUnpaid + $totalPartial }}</div>
        </div>
    </div>

    @if($invoices->isEmpty())
        <div class="empty-state">
            <div style="font-size:48px;margin-bottom:12px">🧾</div>
            <h3 style="margin:0;font-size:18px;font-weight:800">Hakuna ankara kwa sasa</h3>
            <p>Ankara za kodi zitaonekana hapa zinapoundwa na msimamizi.</p>
            <a href="{{ route('leases.index') }}" class="btn btn-primary">Angalia Mikataba Yangu</a>
        </div>
    @else
        <div class="invoice-list">
            @foreach($invoices as $inv)
            @php $iOverdue = $inv->status === 'overdue'; @endphp
            <div style="position:relative">
                <a href="{{ route('rent-invoices.show', $inv) }}" class="inv-card {{ $inv->status }}">
                    <div class="inv-left">
                        <div class="inv-icon {{ $inv->status }}">
                            @switch($inv->status)
                                @case('paid')           ✅ @break
                                @case('overdue')        ⚠️ @break
                                @case('partially_paid') ◑ @break
                                @default                🧾
                            @endswitch
                        </div>
                        <div class="inv-info">
                            <div class="inv-num">{{ $inv->invoice_number }}</div>
                            <div class="inv-sub">
                                <span>📅 {{ $inv->billing_month ? \Carbon\Carbon::parse($inv->billing_month.'-01')->translatedFormat('M Y') : '—' }}</span>
                                <span>🏠 {{ $inv->lease?->property?->title ?? '—' }}</span>
                                @if($inv->due_date)<span>Mwisho: {{ $inv->due_date->format('d M Y') }}</span>@endif
                            </div>
                        </div>
                    </div>
                    <div class="inv-right">
                        <div class="inv-amount">
                            <div class="inv-total">TZS {{ number_format((float)$inv->total_amount, 0, '.', ',') }}</div>
                            @if((float)$inv->balance > 0)
                                <div class="inv-balance {{ $iOverdue ? 'danger' : '' }}">
                                    Salio: TZS {{ number_format((float)$inv->balance, 0, '.', ',') }}
                                </div>
                            @endif
                        </div>
                        <span class="inv-badge {{ $inv->status }}">
                            @switch($inv->status)
                                @case('paid')           ✓ Imelipwa @break
                                @case('overdue')        ⚠ Imechelewa @break
                                @case('partially_paid') ◑ Sehemu @break
                                @default                🕐 Haijalipwa
                            @endswitch
                        </span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
                    </div>
                </a>
                @if((float)$inv->balance > 0)
                <a href="{{ route('rent-payments.create', $inv) }}"
                   class="pay-now-btn"
                   style="position:absolute;right:56px;top:50%;transform:translateY(-50%);z-index:1"
                   onclick="event.stopPropagation()">
                   💳 Lipa
                </a>
                @endif
            </div>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $invoices->links() }}
        </div>
    @endif
@endsection

