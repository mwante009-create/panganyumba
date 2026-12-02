<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mkataba wa Upangaji {{ $lease->lease_number }} — PangaNyumba</title>
    <style>
        /* ── Base ────────────────────────────────────────────── */
        *{box-sizing:border-box}
        body{margin:0;background:#e8edf2;color:#172033;font-family:Georgia,"Times New Roman",serif;font-size:15px;line-height:1.75}
        a{color:#102238}

        /* ── Action bar (hidden on print) ── */
        .action-bar{background:#102238;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
        .action-bar-left{display:flex;align-items:center;gap:10px;text-decoration:none;color:#fff;font-family:Inter,Arial,sans-serif;font-size:16px;font-weight:800}
        .action-bar-left svg{width:30px;height:30px}
        .action-bar-left span{color:#f6bd57}
        .action-bar-right{display:flex;gap:10px}
        .ab-btn{padding:9px 18px;border-radius:8px;font:700 13.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:background .18s}
        .ab-btn-back{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff}
        .ab-btn-back:hover{background:rgba(255,255,255,.2)}
        .ab-btn-print{background:#d98205;border:1px solid #d98205;color:#fff}
        .ab-btn-print:hover{background:#b36a00}

        /* ── Page (A4-ish) ── */
        .contract-page{max-width:820px;margin:24px auto;background:#fff;padding:58px 68px 68px;box-shadow:0 4px 30px rgba(0,0,0,.13);position:relative}

        /* ── Watermark seal ── */
        .watermark-seal{
            position:absolute;
            top:50%;left:50%;
            transform:translate(-50%,-50%) rotate(-30deg);
            opacity:.045;
            pointer-events:none;
            z-index:0;
            font-family:Georgia,serif;
            text-align:center;
        }
        .watermark-seal svg{width:400px;height:400px}

        /* All content above watermark */
        .contract-content{position:relative;z-index:1}

        /* ── Header ── */
        .contract-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:36px;padding-bottom:20px;border-bottom:2px solid #102238}
        .header-brand{display:flex;align-items:center;gap:12px}
        .brand-name{font-family:Inter,Arial,sans-serif;font-size:26px;font-weight:900;color:#102238;letter-spacing:-.5px;line-height:1}
        .brand-name span{color:#d97706}
        .brand-tag{font-family:Inter,Arial,sans-serif;font-size:11px;color:#5a6880;margin-top:3px;letter-spacing:.05em}
        .header-meta{text-align:right;font-family:Inter,Arial,sans-serif;font-size:12px;color:#5a6880;line-height:1.7}
        .header-meta strong{color:#102238;font-size:13px}

        /* ── Document title ── */
        .doc-title{text-align:center;margin:0 0 6px;font-size:22px;font-weight:900;text-transform:uppercase;letter-spacing:1px;color:#102238}
        .doc-subtitle{text-align:center;margin:0 0 30px;font-size:13px;color:#5a6880;font-family:Inter,Arial,sans-serif}

        /* ── Section headings ── */
        h2.sec{font-family:Inter,Arial,sans-serif;font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:.15em;color:#102238;margin:28px 0 10px;padding:8px 12px;background:#f4f7fb;border-left:3px solid #d98205;border-radius:0 6px 6px 0}

        /* ── Parties box ── */
        .parties-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:0 0 24px}
        .party-box{border:1px solid #dce3ed;border-radius:10px;padding:16px 18px;background:#f8fafc}
        .party-role{font-family:Inter,Arial,sans-serif;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#d98205;margin:0 0 6px}
        .party-name{font-size:17px;font-weight:700;color:#102238;margin:0 0 4px}
        .party-detail{font-family:Inter,Arial,sans-serif;font-size:12.5px;color:#5a6880;line-height:1.65;margin:0}

        /* ── Main details table ── */
        .details-table{width:100%;border-collapse:collapse;font-family:Inter,Arial,sans-serif;font-size:13.5px;margin:0 0 24px}
        .details-table tr:nth-child(even) td{background:#f8fafc}
        .details-table td{padding:10px 14px;border:1px solid #dce3ed}
        .details-table td:first-child{width:38%;font-weight:700;color:#334155;background:#f4f7fb}
        .details-table td:last-child{font-weight:600;color:#172033}
        .highlight-row td{background:#fffbf0!important;border-color:#f6bd57!important}
        .highlight-row td:first-child{background:#fff3dc!important}

        /* ── Clause paragraphs ── */
        p.clause{font-size:14.5px;line-height:1.85;margin:0 0 14px;text-align:justify}
        p.clause strong{color:#102238}
        ol.clause-list{padding-left:22px;margin:0 0 16px}
        ol.clause-list li{font-size:14px;line-height:1.8;margin-bottom:8px}

        /* ── Payment summary box ── */
        .payment-summary{border:1px solid #dce3ed;border-radius:10px;overflow:hidden;margin-bottom:24px}
        .ps-header{background:#102238;color:#fff;padding:10px 16px;font-family:Inter,Arial,sans-serif;font-size:13px;font-weight:800}
        .ps-row{display:flex;justify-content:space-between;padding:9px 16px;border-bottom:1px solid #dce3ed;font-family:Inter,Arial,sans-serif;font-size:13.5px}
        .ps-row:last-child{border-bottom:0}
        .ps-row.total{background:#f4f7fb;font-weight:800;font-size:15px;color:#102238}
        .ps-row.paid{color:#166534}

        /* ── Official Seal ── */
        .seal-section{margin:36px 0 28px;display:flex;flex-direction:column;align-items:center;gap:10px}
        .official-seal{
            width:160px;height:160px;
            border-radius:50%;
            border:6px solid #102238;
            display:flex;flex-direction:column;align-items:center;justify-content:center;
            background:linear-gradient(145deg,#f0f4f8,#fff);
            position:relative;
            overflow:hidden;
        }
        .official-seal::before{
            content:"";
            position:absolute;inset:8px;
            border-radius:50%;
            border:2px dashed #d98205;
        }
        .seal-inner{position:relative;text-align:center;z-index:1}
        .seal-logo{width:52px;height:52px}
        .seal-text-top{font-family:Inter,Arial,sans-serif;font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.18em;color:#102238;margin:6px 0 2px}
        .seal-text-mid{font-family:Georgia,serif;font-size:13px;font-weight:700;color:#d97706;letter-spacing:1px}
        .seal-text-bot{font-family:Inter,Arial,sans-serif;font-size:8px;color:#5a6880;letter-spacing:.1em;text-transform:uppercase;margin-top:2px}
        .seal-verified{
            display:inline-flex;align-items:center;gap:6px;
            background:#f0fdf4;border:1px solid #bbf7d0;
            color:#166534;font-family:Inter,Arial,sans-serif;font-size:12px;font-weight:700;
            padding:6px 14px;border-radius:50rem;
        }
        .seal-code{font-family:"Courier New",monospace;font-size:11px;color:#5a6880}

        /* ── Signatures ── */
        .signatures{display:grid;grid-template-columns:1fr 1fr;gap:48px;margin-top:44px;padding-top:24px;border-top:1px solid #dce3ed}
        .sig-block{font-family:Inter,Arial,sans-serif}
        .sig-line{border-top:1.5px solid #172033;padding-top:10px;margin-top:52px}
        .sig-name{font-size:14px;font-weight:800;color:#172033}
        .sig-role{font-size:12px;color:#5a6880;margin-top:2px}
        .sig-date-line{font-size:12px;color:#5a6880;margin-top:12px}
        .sig-date-line span{border-bottom:1px solid #9daab8;display:inline-block;min-width:120px}

        /* ── Footer ── */
        .contract-footer{margin-top:40px;padding-top:16px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;font-family:Inter,Arial,sans-serif;font-size:11px;color:#9daab8}

        /* ── Print styles ── */
        @media print{
            body{background:#fff}
            .action-bar{display:none}
            .contract-page{margin:0;box-shadow:none;padding:40px 52px 56px}
            @page{size:A4;margin:0}
        }
        @media(max-width:700px){
            .contract-page{padding:32px 28px}
            .contract-header{flex-direction:column;gap:12px}
            .header-meta{text-align:left}
            .parties-grid{grid-template-columns:1fr}
            .signatures{grid-template-columns:1fr;gap:28px}
        }
    </style>
</head>
<body>

{{-- Action Bar (hidden on print) --}}
<div class="action-bar">
    <a href="{{ route('dashboard') }}" class="action-bar-left">
        <svg viewBox="0 0 100 100" fill="none">
            <circle cx="50" cy="50" r="41" stroke="url(#cg)" stroke-width="7"/>
            <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#cg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            <defs><linearGradient id="cg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
        </svg>
        Panga<span>Nyumba</span>
    </a>
    <div class="action-bar-right">
        <a href="{{ route('leases.show', $lease) }}" class="ab-btn ab-btn-back">
            ← Rudi kwenye Lease
        </a>
        <button onclick="window.print()" class="ab-btn ab-btn-print">
            🖨 Chapisha / Hifadhi PDF
        </button>
    </div>
</div>

{{-- Contract Document --}}
<div class="contract-page">

    {{-- Watermark Seal (decorative background) --}}
    <div class="watermark-seal" aria-hidden="true">
        <svg viewBox="0 0 200 200" fill="none">
            <circle cx="100" cy="100" r="92" stroke="#102238" stroke-width="4"/>
            <circle cx="100" cy="100" r="80" stroke="#d97706" stroke-width="2" stroke-dasharray="8 6"/>
            <path d="M40 106L100 50L160 106M55 98V148H145V98M82 148V122H118V148M90 84H110V100H90V84Z" stroke="#102238" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <div class="contract-content">

        {{-- Header --}}
        <div class="contract-header">
            <div class="header-brand">
                <svg viewBox="0 0 100 100" fill="none" style="width:54px;height:54px">
                    <circle cx="50" cy="50" r="41" stroke="url(#hg)" stroke-width="7"/>
                    <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#hg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs><linearGradient id="hg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
                </svg>
                <div>
                    <div class="brand-name">Panga<span>Nyumba</span></div>
                    <div class="brand-tag">Jukwaa la Makazi Kidijitali · Tanzania</div>
                </div>
            </div>
            <div class="header-meta">
                <div><strong>Namba ya Mkataba</strong></div>
                <div style="font-family:monospace;font-size:13px;color:#102238;font-weight:700">{{ $lease->lease_number }}</div>
                <div style="margin-top:6px"><strong>Tarehe ya Kutolewa</strong></div>
                <div>{{ now()->format('d F Y') }}</div>
                <div style="margin-top:6px"><strong>Aina ya Hati</strong></div>
                <div>Mkataba wa Upangaji wa Nyumba</div>
            </div>
        </div>

        {{-- Title --}}
        <h1 class="doc-title">Mkataba wa Upangaji wa Nyumba</h1>
        <p class="doc-subtitle">
            Hati hii ni makubaliano ya kisheria baina ya pande zifuatazo zilizoandikwa hapa chini,
            kwa miezi <strong>{{ $months }}</strong>, kuanzia <strong>{{ $contractStartDate->format('d F Y') }}</strong>.
        </p>

        {{-- Parties --}}
        <h2 class="sec">Pande Zinazohusika</h2>
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-role">Mwenye Nyumba (Landlord)</div>
                <div class="party-name">{{ $lease->property->owner->name ?? 'Haijatamkwa' }}</div>
                <p class="party-detail">
                    Barua pepe: {{ $lease->property->owner->email ?? '—' }}<br>
                    Simu: {{ $lease->property->owner->phone ?? '—' }}<br>
                    Hali: Mmiliki aliyesajiliwa kwenye PangaNyumba
                </p>
            </div>
            <div class="party-box">
                <div class="party-role">Mpangaji (Tenant)</div>
                <div class="party-name">{{ $lease->tenant->name }}</div>
                <p class="party-detail">
                    Barua pepe: {{ $lease->tenant->email }}<br>
                    Simu: {{ $lease->tenant->phone ?? '—' }}<br>
                    Hali: Mpangaji aliyesajiliwa kwenye PangaNyumba
                </p>
            </div>
        </div>

        {{-- Property & Lease Details --}}
        <h2 class="sec">Maelezo ya Nyumba na Mkataba</h2>
        <table class="details-table">
            <tr><td>Jina la Nyumba</td><td>{{ $lease->property->title }}</td></tr>
            <tr><td>Eneo / Anwani</td><td>{{ $lease->property->location }}</td></tr>
            @if($lease->property->property_type)
            <tr><td>Aina ya Mali</td><td>{{ $lease->property->property_type === 'plot' ? 'Kiwanja' : ucfirst($lease->property->property_type) }}</td></tr>
            @endif
            @if($lease->property->bedrooms)
            <tr><td>Vyumba vya kulala</td><td>{{ $lease->property->bedrooms }}</td></tr>
            @endif
            <tr><td>Namba ya Lease</td><td style="font-family:monospace">{{ $lease->lease_number }}</td></tr>
            <tr class="highlight-row"><td>Muda wa Mkataba huu</td><td><strong>Miezi {{ $months }}</strong></td></tr>
            <tr><td>Tarehe ya Kuanza</td><td><strong>{{ $contractStartDate->format('d F Y') }}</strong></td></tr>
            <tr><td>Tarehe ya Kumalizika</td><td><strong>{{ $contractEndDate->format('d F Y') }}</strong></td></tr>
            <tr class="highlight-row"><td>Kodi ya Kila Mwezi</td><td><strong>TZS {{ number_format((float)$lease->monthly_rent, 0, '.', ',') }}</strong></td></tr>
            @if($lease->security_deposit > 0)
            <tr><td>Amana ya Usalama</td><td>TZS {{ number_format((float)$lease->security_deposit, 0, '.', ',') }}</td></tr>
            @endif
        </table>

        {{-- Payment Summary --}}
        <h2 class="sec">Muhtasari wa Malipo ya Mkataba huu</h2>
        <div class="payment-summary">
            <div class="ps-header">Malipo ya Miezi {{ $months }} — Kodi Iliyothibitishwa</div>
            <div class="ps-row">
                <span>Kodi ya mwezi (TZS {{ number_format((float)$lease->monthly_rent, 0, '.', ',') }}) × miezi {{ $months }}</span>
                <span>TZS {{ number_format((float)$requiredAmount, 0, '.', ',') }}</span>
            </div>
            <div class="ps-row paid">
                <span>✓ Kilicholipwa na kuthibitishwa</span>
                <span>TZS {{ number_format($paidRent, 0, '.', ',') }}</span>
            </div>
            <div class="ps-row">
                <span>Salio la kulipa</span>
                <span>TZS {{ number_format($balanceAmount, 0, '.', ',') }}</span>
            </div>
            <div class="ps-row total">
                <span>Jumla ya Mkataba huu</span>
                <span>TZS {{ number_format((float)$requiredAmount, 0, '.', ',') }}</span>
            </div>
        </div>

        {{-- Terms --}}
        <h2 class="sec">Masharti na Makubaliano ya Mkataba</h2>

        <p class="clause"><strong>Ibara ya 1 — Kusudi la Upangaji:</strong> Mpangaji ataitumia nyumba/chombo kilichotajwa hapo juu kwa makazi ya kawaida na halisi peke yake. Haruhuswi kutumia mali hii kwa biashara, viwanda, au shughuli zozote za kibiashara bila idhini ya maandishi kutoka kwa Mwenye Nyumba.</p>

        <p class="clause"><strong>Ibara ya 2 — Malipo ya Kodi:</strong> Mpangaji amelipa na mfumo umethibitisha jumla ya thamani ya mkataba huu: TZS <strong>{{ number_format($paidRent, 0, '.', ',') }}</strong>. Kodi ya kawaida ni TZS <strong>{{ number_format((float)$lease->monthly_rent, 0, '.', ',') }}</strong> kwa mwezi. Malipo yamefanywa kupitia mfumo wa PangaNyumba kwa ankara ya muda huu wa mkataba.</p>

        <p class="clause"><strong>Ibara ya 3 — Utunzaji wa Mali:</strong> Mpangaji ataitunza mali hiyo vizuri na kuirejesha katika hali nzuri mwishoni mwa mkataba. Uharibifu wowote unaosababishwa na Mpangaji utajaza gharama zake.</p>

        <p class="clause"><strong>Ibara ya 4 — Marekebisho:</strong> Mpangaji haruhusiwi kubadilisha muundo, rangi, au mfumo wowote wa mali bila idhini ya maandishi ya Mwenye Nyumba.</p>

        <p class="clause"><strong>Ibara ya 5 — Kuacha Mali:</strong> Inahitajika kutoa notisi ya maandishi wiki nne (4) kabla ya kuacha mali. Kukosekana kwa notisi kutasababisha Mpangaji kupoteza sehemu ya amana yake.</p>

        <p class="clause"><strong>Ibara ya 6 — Usiri na Usalama:</strong> Pande zote mbili zinakubali kulinda taarifa za kibinafsi kama inavyotakiwa na sheria ya Tanzania ya ulinzi wa taarifa binafsi.</p>

        @if($lease->terms)
            <h2 class="sec">Masharti ya Ziada Yaliyokubaliwa</h2>
            <p class="clause">{!! nl2br(e($lease->terms)) !!}</p>
        @endif

        <h2 class="sec">Makubaliano ya Kisheria</h2>
        <p class="clause">Mkataba huu umefanywa kwa hiari na ridhaa ya pande zote mbili. Utakuwa na nguvu ya kisheria mara tu utakapopigiwa saini na pande zote. Mzozo wowote utatuliwa kwa mazungumzo ya amani kwanza, na kama isipowezekana, utawasilishwa mahakamani kulingana na sheria za Jamhuri ya Muungano wa Tanzania.</p>

        {{-- Official Seal --}}
        <div class="seal-section">
            <div class="official-seal" aria-label="Mhuri rasmi wa PangaNyumba">
                <div class="seal-inner">
                    <svg class="seal-logo" viewBox="0 0 100 100" fill="none">
                        <circle cx="50" cy="50" r="41" stroke="url(#sg)" stroke-width="7"/>
                        <path d="M22 53L50 27L78 53M31 49V72H69V49M43 72V57H57V72M46 43H54V51H46V43Z" stroke="url(#sg)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                        <defs><linearGradient id="sg" x1="14" y1="12" x2="86" y2="88" gradientUnits="userSpaceOnUse"><stop stop-color="#FCD34D"/><stop offset=".5" stop-color="#D97706"/><stop offset="1" stop-color="#92400E"/></linearGradient></defs>
                    </svg>
                    <div class="seal-text-top">PangaNyumba</div>
                    <div class="seal-text-mid">HATI HALISI</div>
                    <div class="seal-text-bot">{{ now()->format('Y') }} · Tanzania</div>
                </div>
            </div>
            <div class="seal-verified">
                ✓ Imethibitishwa na mfumo wa PangaNyumba
            </div>
            <div class="seal-code">
                Namba ya uthibitisho: PN-{{ strtoupper(substr(md5($lease->lease_number . now()->format('Y')), 0, 16)) }}
            </div>
        </div>

        {{-- Signatures --}}
        <h2 class="sec">Sahihi za Pande Zote</h2>
        <div class="signatures">
            <div class="sig-block">
                <div style="font-size:13px;color:#5a6880;margin-bottom:8px">Mwenye Nyumba / Landlord</div>
                <div class="sig-line">
                    <div class="sig-name">{{ $lease->property->owner->name ?? 'Haijatamkwa' }}</div>
                    <div class="sig-role">Mwenye Nyumba Aliyesajiliwa</div>
                </div>
                <div class="sig-date-line">Tarehe: <span>&nbsp;</span></div>
            </div>
            <div class="sig-block">
                <div style="font-size:13px;color:#5a6880;margin-bottom:8px">Mpangaji / Tenant</div>
                <div class="sig-line">
                    <div class="sig-name">{{ $lease->tenant->name }}</div>
                    <div class="sig-role">Mpangaji Aliyesajiliwa</div>
                </div>
                <div class="sig-date-line">Tarehe: <span>&nbsp;</span></div>
            </div>
        </div>

        {{-- Witness --}}
        <div style="margin-top:30px;padding:16px 18px;border:1px solid #dce3ed;border-radius:10px;font-family:Inter,Arial,sans-serif">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#5a6880;margin-bottom:10px">Shahidi / Witness (hiari)</div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
                <div>
                    <div style="font-size:12px;color:#5a6880;margin-bottom:24px">Jina la Shahidi</div>
                    <div style="border-top:1px solid #172033;padding-top:6px;font-size:12px;color:#9daab8">Sahihi</div>
                </div>
                <div>
                    <div style="font-size:12px;color:#5a6880;margin-bottom:24px">Namba ya Kitambulisho</div>
                    <div style="border-top:1px solid #172033;padding-top:6px;font-size:12px;color:#9daab8">Nambari</div>
                </div>
                <div>
                    <div style="font-size:12px;color:#5a6880;margin-bottom:24px">Tarehe</div>
                    <div style="border-top:1px solid #172033;padding-top:6px;font-size:12px;color:#9daab8">dd/mm/yyyy</div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="contract-footer">
            <span>© {{ now()->year }} PangaNyumba · Jukwaa la Makazi Kidijitali Tanzania</span>
            <span>Developed by Mwantex · <a href="https://wa.me/255763495509">+255 763 495 509</a></span>
            <span>{{ $lease->lease_number }} · Uk. 1 ya 1</span>
        </div>

    </div>{{-- /contract-content --}}
</div>{{-- /contract-page --}}

</body>
</html>
