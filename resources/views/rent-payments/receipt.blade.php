<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risiti {{ $payment->receipt_number }} — PangaNyumba</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#e8edf2;color:#172033;font-family:Inter,"Instrument Sans",Arial,sans-serif;font-size:14px}

        /* Action bar */
        .action-bar{background:#102238;padding:12px 20px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
        .ab-brand{display:flex;align-items:center;gap:9px;text-decoration:none;color:#fff;font-size:18px;font-weight:800}
        .ab-brand svg{width:28px;height:28px}
        .ab-brand span{color:#f6bd57}
        .ab-actions{display:flex;gap:8px}
        .ab-btn{padding:8px 16px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none;border:none;display:inline-flex;align-items:center;gap:5px}
        .ab-btn-back{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff}
        .ab-btn-print{background:#d98205;color:#fff}

        /* Receipt page */
        .receipt-page{max-width:620px;margin:24px auto;background:#fff;box-shadow:0 4px 30px rgba(0,0,0,.12)}

        /* Header */
        .receipt-header{background:linear-gradient(135deg,#102238,#193e5f);padding:32px 36px;color:#fff;text-align:center}
        .rh-logo{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:14px}
        .rh-logo svg{width:38px;height:38px}
        .rh-brand{font-size:22px;font-weight:900;letter-spacing:-.4px}
        .rh-brand span{color:#f6bd57}
        .rh-type{font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#9bbcd4;margin-bottom:10px}
        .rh-receipt-num{font-family:"Courier New",monospace;font-size:18px;font-weight:800;color:#fff;letter-spacing:2px;background:rgba(255,255,255,.1);display:inline-block;padding:8px 16px;border-radius:8px}

        /* Status stamp */
        .paid-stamp{
            background:#f0fdf4;border:2px solid #bbf7d0;
            color:#166534;font-weight:800;font-size:13px;
            display:inline-flex;align-items:center;gap:6px;
            padding:7px 16px;border-radius:50rem;
            margin-top:12px;
        }

        /* Body */
        .receipt-body{padding:28px 32px}

        /* Parties */
        .parties-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:22px}
        .party-box{background:#f4f7fb;border:1px solid #dce3ed;border-radius:10px;padding:14px 16px}
        .party-role{font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#d98205;margin-bottom:4px}
        .party-name{font-size:15px;font-weight:800;color:#102238;margin-bottom:2px}
        .party-detail{font-size:12px;color:#5a6880;line-height:1.6}

        /* Details table */
        .details{width:100%;border-collapse:collapse;font-size:13.5px}
        .details tr:last-child td{border-bottom:none}
        .details td{padding:9px 12px;border-bottom:1px solid #f0f4f8}
        .details td:first-child{color:#5a6880;font-weight:600;width:42%}
        .details td:last-child{font-weight:700;color:#172033}

        /* Amount box */
        .amount-box{background:linear-gradient(110deg,#102238,#193e5f);color:#fff;border-radius:12px;padding:18px 20px;margin:20px 0;display:flex;justify-content:space-between;align-items:center}
        .amount-label{font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#9bbcd4;margin-bottom:4px}
        .amount-value{font-size:28px;font-weight:900;letter-spacing:-.5px}

        /* QR-like seal */
        .seal-row{display:flex;align-items:center;justify-content:space-between;padding:16px 0;border-top:1px solid #e8edf2;margin-top:18px}
        .seal-box{display:flex;align-items:center;justify-content:center;width:72px;height:72px;border:2px solid #dce3ed;border-radius:10px;background:#f8fafc}
        .seal-box svg{width:48px;height:48px}
        .seal-info{flex:1;padding:0 16px}
        .seal-title{font-size:12px;font-weight:800;color:#5a6880;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px}
        .seal-code{font-family:"Courier New",monospace;font-size:11px;color:#102238;font-weight:700}
        .seal-note{font-size:11px;color:#9daab8;margin-top:3px}

        /* Footer */
        .receipt-footer{background:#f8fafc;border-top:1px solid #e8edf2;padding:14px 32px;display:flex;justify-content:space-between;align-items:center;font-size:11.5px;color:#9daab8}

        @media print{
            body{background:#fff}
            .action-bar{display:none}
            .receipt-page{margin:0;box-shadow:none}
            @page{size:A5;margin:0}
        }
        @media(max-width:520px){
            .receipt-body{padding:20px}
            .parties-row{grid-template-columns:1fr}
            .receipt-header{padding:24px 20px}
        }
    </style>
</head>
<body>

{{-- Action bar --}}
<div class="action-bar">
    <a href="{{ route('dashboard') }}" class="ab-brand">
        <svg viewBox="0 0 100 100" fill="none"><circle cx="50" cy="50" r="41" stroke="url(#rg)" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#rg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="rg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs></svg>
        Panga<span>Nyumba</span>
    </a>
    <div class="ab-actions">
        <a href="{{ route('rent-payments.show', $payment) }}" class="ab-btn ab-btn-back">← Rudi</a>
        <button onclick="window.print()" class="ab-btn ab-btn-print">🖨 Chapisha Risiti</button>
    </div>
</div>

{{-- Receipt --}}
<div class="receipt-page">

    {{-- Header --}}
    <div class="receipt-header">
        <div class="rh-logo">
            <svg viewBox="0 0 100 100" fill="none"><circle cx="50" cy="50" r="41" stroke="#f6bd57" stroke-width="7"/><path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="#f6bd57" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <div class="rh-brand">Panga<span>Nyumba</span></div>
        </div>
        <div class="rh-type">Risiti ya Malipo ya Kodi</div>
        <div class="rh-receipt-num">{{ $payment->receipt_number }}</div>
        <div>
            <span class="paid-stamp">✓ Malipo Yamethibitishwa</span>
        </div>
    </div>

    {{-- Body --}}
    <div class="receipt-body">

        {{-- Parties --}}
        <div class="parties-row">
            <div class="party-box">
                <div class="party-role">Mpangaji</div>
                <div class="party-name">{{ $payment->tenant?->name ?? '—' }}</div>
                <div class="party-detail">
                    {{ $payment->tenant?->email ?? '' }}<br>
                    {{ $payment->tenant?->phone ?? '' }}
                </div>
            </div>
            <div class="party-box">
                <div class="party-role">Nyumba</div>
                <div class="party-name">{{ $payment->lease?->property?->title ?? '—' }}</div>
                <div class="party-detail">
                    {{ $payment->lease?->property?->location ?? '' }}
                </div>
            </div>
        </div>

        {{-- Amount --}}
        <div class="amount-box">
            <div>
                <div class="amount-label">Kiasi Kilicholipwa</div>
                <div class="amount-value">TZS {{ number_format((float)$payment->amount, 0, '.', ',') }}</div>
            </div>
            <div style="text-align:right">
                <div class="amount-label">Tarehe ya Malipo</div>
                <div style="font-size:15px;font-weight:800">{{ $payment->payment_date?->format('d M Y') ?? $payment->paid_at?->format('d M Y') ?? '—' }}</div>
            </div>
        </div>

        {{-- Details table --}}
        <table class="details">
            <tr><td>Namba ya Risiti</td><td style="font-family:monospace">{{ $payment->receipt_number }}</td></tr>
            <tr><td>Ankara #</td><td>{{ $payment->rentInvoice?->invoice_number ?? '—' }}</td></tr>
            <tr><td>Mwezi wa Kodi</td><td>
                @if($payment->billing_month)
                    {{ \Carbon\Carbon::parse($payment->billing_month . '-01')->translatedFormat('F Y') }}
                @else —
                @endif
            </td></tr>
            <tr><td>Njia ya Malipo</td><td>
                @switch($payment->payment_method)
                    @case('bank')         🏦 Benki @break
                    @case('mobile_money') 📱 Mtandao wa Simu @break
                    @case('cash')         💵 Nkunde @break
                    @case('card')         💳 Kadi @break
                    @default {{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}
                @endswitch
            </td></tr>
            @if($payment->transaction_reference)
            <tr><td>Reference ya Malipo</td><td style="font-family:monospace;font-size:12px">{{ $payment->transaction_reference }}</td></tr>
            @endif
            @if($payment->gateway_transaction_id)
            <tr><td>Namba ya muamala wa mtandao</td><td style="font-family:monospace;font-size:12px">{{ $payment->gateway_transaction_id }}</td></tr>
            @endif
            @if($payment->gateway_reference)
            <tr><td>Selcom reference</td><td style="font-family:monospace;font-size:12px">{{ $payment->gateway_reference }}</td></tr>
            @endif
            <tr><td>Imethibitishwa tarehe</td><td>{{ $payment->paid_at?->format('d M Y, H:i') ?? '—' }}</td></tr>
            <tr><td>Lease #</td><td style="font-family:monospace;font-size:12px">{{ $payment->lease?->lease_number ?? '—' }}</td></tr>
        </table>

        {{-- Seal --}}
        <div class="seal-row">
            <div class="seal-box" aria-hidden="true">
                <svg viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="41" stroke="#d98205" stroke-width="5"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="#d98205" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="seal-info">
                <div class="seal-title">Imethibitishwa na PangaNyumba</div>
                <div class="seal-code">{{ 'PN-' . strtoupper(substr(md5($payment->receipt_number . $payment->id), 0, 16)) }}</div>
                <div class="seal-note">Risiti hii ni halali na imetolewa kwa mfumo wa PangaNyumba.</div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="receipt-footer">
        <span>© {{ now()->year }} PangaNyumba · Tanzania</span>
        <span>Developed by Mwantex</span>
        <span>{{ $payment->receipt_number }}</span>
    </div>
</div>

</body>
</html>
