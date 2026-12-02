@extends('layouts.app')
@section('title', 'Malipo')
@section('page-title', 'Malipo')

@push('styles')
<style>
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph h1{font-size:20px;font-weight:800;margin:0 0 3px} .ph p{font-size:13px;color:var(--muted);margin:0}

    .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px}
    .sc{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:11px}
    .sc-icon{width:38px;height:38px;border-radius:9px;display:grid;place-items:center;flex:0 0 38px}
    .sc-icon.n{background:rgba(16,34,56,.07);color:var(--navy)}
    .sc-icon.g{background:rgba(22,163,74,.09);color:#16a34a}
    .sc-icon.a{background:rgba(217,130,5,.09);color:var(--gold)}
    .sc-icon.r{background:rgba(220,38,38,.08);color:#dc2626}
    .sc-icon svg{width:18px;height:18px}
    .sc-val{font-size:18px;font-weight:900;color:var(--ink);letter-spacing:-.5px;line-height:1}
    .sc-lbl{font-size:11.5px;color:var(--muted);font-weight:600;margin-top:2px}

    .tcard{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    .tover{overflow-x:auto}
    table{width:100%;border-collapse:collapse;min-width:720px}
    thead tr{background:#f8fafc}
    th{padding:11px 15px;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);text-align:left;border-bottom:1px solid var(--border);white-space:nowrap}
    td{padding:12px 15px;font-size:13.5px;border-bottom:1px solid #f1f4f8;vertical-align:middle}
    tbody tr:last-child td{border-bottom:none}
    tbody tr:hover td{background:#fafbfd}

    .pbadge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50rem;font-size:11.5px;font-weight:700;white-space:nowrap}
    .pbadge.paid{background:#dcfce7;color:#166534}
    .pbadge.pending{background:#fef3c7;color:#92400e}
    .pbadge.failed{background:#fee2e2;color:#991b1b}
    .pbadge.reversed{background:#ede9fe;color:#5b21b6}

    .amt{font-weight:800;font-variant-numeric:tabular-nums}
    .cur{font-size:10.5px;font-weight:600;color:var(--muted);margin-right:2px}

    .methcell{display:flex;align-items:center;gap:5px}

    .btn{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:7px;border:none;font:700 12.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}
    .btn-out{background:#fff;color:var(--ink);border:1.5px solid var(--border)} .btn-out:hover{border-color:var(--navy)}

    .empty{text-align:center;padding:52px 24px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px;margin-bottom:20px}
    .pg{padding:14px 18px;border-top:1px solid var(--border);display:flex;justify-content:center}

    @media(max-width:720px){.stats{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
@php
    $all    = $payments->getCollection();
    $paid   = $all->where('status','paid')->sum('amount');
    $pend   = $all->where('status','pending')->count();
    $failed = $all->where('status','failed')->count();
@endphp

<div class="ph">
    <div>
        <h1>💳 Malipo</h1>
        <p>Historia yote ya malipo — {{ $payments->total() }} rekodi</p>
    </div>
    @permission('create_payment')
    <a href="{{ route('payments.create') }}" class="btn btn-out" style="padding:9px 14px;border-radius:8px;font-size:13px">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Rekodi Malipo
    </a>
    @endpermission
</div>

<div class="stats">
    <div class="sc">
        <div class="sc-icon n"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><div class="sc-val">{{ $payments->total() }}</div><div class="sc-lbl">Jumla</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div><div class="sc-val" style="font-size:14px">TZS {{ number_format((float)$paid, 0, '.', ',') }}</div><div class="sc-lbl">Yaliyothibitishwa</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon a"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div><div class="sc-val" style="{{ $pend > 0 ? 'color:#d97706' : '' }}">{{ $pend }}</div><div class="sc-lbl">Yanasubiri</div></div>
    </div>
    <div class="sc">
        <div class="sc-icon r"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
        <div><div class="sc-val">{{ $failed }}</div><div class="sc-lbl">Yaliyoshindwa</div></div>
    </div>
</div>

<div class="tcard">
    <div class="tover">
        @if($payments->count())
        <table>
            <thead>
                <tr>
                    <th>Tarehe</th>
                    <th>Mkataba</th>
                    <th>Mpangaji</th>
                    <th>Aina</th>
                    <th>Kiasi</th>
                    <th>Njia</th>
                    <th>Hali</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $p)
                <tr>
                    <td style="font-size:12.5px;color:var(--muted)">{{ $p->payment_date?->format('d M Y') }}</td>
                    <td><code style="font-size:11.5px;background:#f1f4f8;padding:2px 6px;border-radius:4px">{{ $p->lease->lease_number ?? '—' }}</code></td>
                    <td>
                        <div style="font-weight:700">{{ $p->tenant->name ?? '—' }}</div>
                    </td>
                    <td style="font-size:12.5px">
                        @switch($p->payment_for)
                            @case('rent') Kodi @break
                            @case('security_deposit') Amana @break
                            @case('late_fee') Faini @break
                            @default Nyingine
                        @endswitch
                    </td>
                    <td class="amt"><span class="cur">TZS</span>{{ number_format((float)$p->amount, 0, '.', ',') }}</td>
                    <td>
                        <div class="methcell">
                            @switch($p->payment_method)
                                @case('bank') 🏦 Benki @break
                                @case('mobile_money') 📱 Simu @break
                                @case('cash') 💵 Nkunde @break
                                @case('card') 💳 Kadi @break
                                @default {{ ucfirst(str_replace('_',' ',$p->payment_method)) }}
                            @endswitch
                        </div>
                    </td>
                    <td>
                        @switch($p->status)
                            @case('paid') <span class="pbadge paid">✓ Imethibitishwa</span> @break
                            @case('pending') <span class="pbadge pending">⏳ Inasubiri</span> @break
                            @case('failed') <span class="pbadge failed">✗ Ilishindwa</span> @break
                            @case('reversed') <span class="pbadge reversed">↩ Ilirudishwa</span> @break
                        @endswitch
                    </td>
                    <td><a href="{{ route('payments.show', $p) }}" class="btn btn-out">Angalia</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($payments->hasPages())<div class="pg">{{ $payments->links() }}</div>@endif
        @else
        <div class="empty">
            <div class="empty-icon">💳</div>
            <h3>Hakuna Malipo</h3>
            <p>Malipo yote yataonekana hapa baada ya kuingizwa kwenye mfumo.</p>
            @permission('create_payment')
            <a href="{{ route('payments.create') }}" class="btn btn-navy" style="padding:9px 16px;border-radius:8px;font-size:13px">Rekodi Malipo</a>
            @endpermission
        </div>
        @endif
    </div>
</div>
@endsection
