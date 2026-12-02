@extends('layouts.app')
@section('title', 'Lipa Ankara')
@section('page-title', '💳 Lipa Ankara')

@push('styles')
<style>
/* ── Topbar ──────────────────────────────────── */
        
        
        
        
        

        /* ── Layout ──────────────────────────────────── */
        
        .layout{display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start}

        /* ── Alerts ──────────────────────────────────── */
        .alert{margin-bottom:20px;padding:13px 16px;border-radius:10px;font-size:14px;line-height:1.55}
        .alert-error{border:1px solid var(--error-bd);background:var(--error-bg);color:var(--error)}
        .alert-warn{border:1px solid #fde68a;background:#fffbeb;color:#78350f}
        .alert-error ul{margin:4px 0 0;padding-left:16px}

        /* ── Cards ───────────────────────────────────── */
        .card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:20px}
        .card:last-child{margin-bottom:0}
        .card-title{font-size:14px;font-weight:800;color:var(--ink);margin:0 0 16px;display:flex;align-items:center;gap:9px}
        .card-title .ct-num{width:26px;height:26px;border-radius:50%;background:var(--navy);color:#fff;font-size:12px;font-weight:800;display:grid;place-items:center;flex:0 0 26px}
        .card-divider{border:none;border-top:1px solid var(--border);margin:16px 0}

        /* ── Amount input ────────────────────────────── */
        .amount-wrap{position:relative}
        .amount-prefix{position:absolute;left:16px;top:50%;transform:translateY(-50%);font-size:15px;font-weight:700;color:var(--muted);pointer-events:none}
        .amount-input{width:100%;height:64px;padding:0 16px 0 56px;border:2px solid var(--border);border-radius:12px;outline:none;background:#f8fafc;color:var(--ink);font:900 26px/1 Inter,Arial,sans-serif;letter-spacing:-.5px;transition:border-color .18s,box-shadow .18s}
        .amount-input:focus{border-color:var(--gold);background:#fff;box-shadow:0 0 0 4px rgba(217,130,5,.12)}
        .amount-hint{font-size:12.5px;color:var(--muted);margin-top:7px;display:flex;align-items:center;gap:8px}
        .amount-hint a{color:var(--gold);font-weight:700;text-decoration:none;cursor:pointer}

        /* ── Fields ──────────────────────────────────── */
        .field{margin-bottom:16px}
        .field label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px;letter-spacing:.02em}
        .field-err{font-size:12.5px;color:var(--error);margin-top:5px;display:block}
        .input{width:100%;height:46px;padding:0 13px;border:1.5px solid var(--border);border-radius:10px;outline:none;background:#f8fafc;color:var(--ink);font:inherit;font-size:14.5px;transition:border-color .18s,box-shadow .18s,background .18s}
        .input:focus{border-color:var(--gold);background:#fff;box-shadow:0 0 0 3px rgba(217,130,5,.12)}
        .input::placeholder{color:#9daab8}
        .input.is-invalid{border-color:#f87171}

        /* ── NETWORK SELECTOR ────────────────────────── */
        .net-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:6px}
        .net-card{position:relative}
        .net-card input[type=radio]{position:absolute;opacity:0;width:0;height:0}
        .net-card label{
            display:flex;flex-direction:column;align-items:center;gap:8px;
            padding:18px 10px;border:2px solid var(--border);border-radius:14px;
            cursor:pointer;transition:border-color .18s,background .18s,box-shadow .18s,transform .18s;
            text-align:center;
        }
        .net-card label:hover{border-color:#b0bccf;transform:translateY(-2px)}
        .net-card input:checked+label{border-color:var(--gold);background:var(--gold-pale);box-shadow:0 0 0 4px rgba(217,130,5,.1)}

        /* Network logo badges */
        .net-logo{
            width:56px;height:56px;border-radius:14px;display:grid;place-items:center;
            font-size:11px;font-weight:900;color:#fff;letter-spacing:.5px;line-height:1;text-align:center;
        }
        .net-name{font-size:12px;font-weight:800;color:var(--ink)}
        .net-sub{font-size:10.5px;color:var(--muted)}

        /* Network brand colors */
        .logo-vodacom{background:linear-gradient(135deg,#e60000,#c00)}
        .logo-tigo{background:linear-gradient(135deg,#1b4da4,#0a2d6e)}
        .logo-airtel{background:linear-gradient(135deg,#ed1c24,#b0181d)}
        .logo-halotel{background:linear-gradient(135deg,#ffc20e,#e6a800);color:#1a1a1a}
        .logo-selcom{background:linear-gradient(135deg,#ff6600,#cc4400)}
        .logo-azam{background:linear-gradient(135deg,#0066b3,#003d6b)}
        .logo-tpesa{background:linear-gradient(135deg,#333,#111)}
        .logo-nmb{background:linear-gradient(135deg,#006033,#003d1f)}
        .logo-bank{background:linear-gradient(135deg,#0a4d9c,#062d5a)}

        /* ── PAYMENT PANEL ───────────────────────────── */
        .panel{display:none}
        .panel.active{display:block;animation:fadeIn .3s ease}
        @keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

        /* Business number display */
        .biz-number-box{
            background:linear-gradient(110deg,var(--navy),#193e5f);color:#fff;
            border-radius:14px;padding:20px 24px;margin-bottom:18px;
        }
        .bn-label{font-size:11px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:#9bbcd4;margin-bottom:8px}
        .bn-number{font-family:monospace;font-size:30px;font-weight:900;color:var(--gold-light);letter-spacing:4px;margin-bottom:8px}
        .bn-copy{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:8px;padding:7px 16px;font-size:13px;font-weight:700;cursor:pointer;transition:background .18s}
        .bn-copy:hover{background:rgba(255,255,255,.22)}

        /* USSD dial button */
        .ussd-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:18px}
        .ussd-dial{display:inline-flex;align-items:center;gap:10px;background:var(--success);color:#fff;padding:12px 20px;border-radius:10px;font:700 14px Inter,Arial,sans-serif;text-decoration:none;transition:background .18s,transform .15s;box-shadow:0 6px 18px rgba(22,163,74,.25)}
        .ussd-dial:hover{background:#15803d;transform:translateY(-2px)}
        .ussd-dial .ud-code{font-family:monospace;font-size:16px;letter-spacing:1px}
        .ussd-hint{font-size:12.5px;color:var(--muted);line-height:1.6}

        /* Steps for each network */
        .steps-box{background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:16px 18px;margin-bottom:18px}
        .steps-box strong{display:block;font-size:13px;margin-bottom:8px;color:#1e3a5f}
        .steps-box ol{margin:0;padding-left:18px}
        .steps-box ol li{font-size:13.5px;line-height:1.75;margin-bottom:5px;color:#1e3a5f}

        /* ── PHONE CONFIRMATION ──────────────────────── */
        .confirm-box{
            background:var(--gold-pale);border:2px solid rgba(217,130,5,.2);border-radius:14px;padding:20px;margin-top:18px;
        }
        .confirm-title{font-size:14px;font-weight:800;color:var(--ink);margin-bottom:14px;display:flex;align-items:center;gap:8px}
        .phone-input-wrap{position:relative}
        .phone-prefix{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:15px;font-weight:700;color:var(--muted)}
        .phone-input{width:100%;height:52px;padding:0 14px 0 52px;border:2px solid var(--border);border-radius:11px;outline:none;background:#fff;font:700 18px Inter,Arial,sans-serif;color:var(--ink);transition:border-color .18s,box-shadow .18s}
        .phone-input:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(217,130,5,.12)}
        .phone-input::placeholder{color:#9daab8;font-weight:500}
        .phone-hint{font-size:12px;color:var(--muted);margin-top:6px}

        /* ── Submit ──────────────────────────────────── */
        .btn-submit{width:100%;height:54px;border:none;border-radius:12px;background:var(--success);color:#fff;font:800 16px Inter,Arial,sans-serif;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:9px;box-shadow:0 8px 22px rgba(22,163,74,.25);transition:background .2s,transform .18s}
        .btn-submit:hover{background:#15803d;transform:translateY(-2px)}
        .btn-submit:active{transform:translateY(0)}
        .btn-cancel{display:block;text-align:center;margin-top:13px;font-size:14px;color:var(--muted);font-weight:600;text-decoration:none}
        .btn-cancel:hover{color:var(--ink)}

        /* ── Invoice sidebar ─────────────────────────── */
        .inv-sidebar{background:linear-gradient(135deg,var(--navy),#193e5f);color:#fff;border-radius:16px;padding:24px;position:sticky;top:76px}
        .is-title{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:#9bbcd4;margin-bottom:16px}
        .is-row{display:flex;justify-content:space-between;gap:8px;margin-bottom:9px;font-size:13.5px}
        .is-label{color:#9bbcd4}
        .is-value{font-weight:700;color:#fff;text-align:right}
        .is-divider{border:none;border-top:1px solid rgba(255,255,255,.12);margin:12px 0}
        .is-balance-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#9bbcd4;margin-bottom:4px}
        .is-balance{font-size:28px;font-weight:900;color:var(--gold-light);letter-spacing:-.8px;margin-bottom:4px}
        .is-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:50rem;font-size:12px;font-weight:700}
        .is-badge.overdue{background:#fca5a5;color:#7f1d1d}
        .is-badge.partially_paid{background:#93c5fd;color:#1e3a5f}
        .is-badge.unpaid{background:var(--gold-light);color:#78350f}
        .security-note{display:flex;align-items:flex-start;gap:10px;padding:13px 15px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px;margin-top:14px;font-size:12.5px;color:#9bbcd4;line-height:1.55}
        .security-note svg{width:16px;height:16px;flex:0 0 16px;margin-top:1px;color:#9bbcd4}

        /* ── Amount summary in step 1 ─────────────────── */
        .pay-summary{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--soft);border:1px solid var(--border);border-radius:10px;margin-bottom:14px}
        .ps-label{font-size:13px;color:var(--muted);font-weight:600}
        .ps-value{font-size:18px;font-weight:900;color:var(--navy)}

        @media(max-width:900px){.layout{grid-template-columns:1fr}.inv-sidebar{position:static}.net-grid{grid-template-columns:repeat(3,1fr)}}
        @media(max-width:560px){.net-grid{grid-template-columns:repeat(2,1fr)}.page{padding:16px 16px 48px}}
</style>
@endpush

@section('content')
@if($errors->any())
        <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @if(session('error'))<div class="alert alert-error" role="alert">{{ session('error') }}</div>@endif
    @if(session('warning'))<div class="alert alert-warn" role="alert">{{ session('warning') }}</div>@endif

    <div class="layout">

        {{-- ═══ Left: Payment Form ═══ --}}
        <div>
            <section class="card" style="border-color:#86efac;background:#f0fdf4;margin-bottom:18px">
                <h2 class="card-title">Lipa moja kwa moja kwa simu</h2>
                <p>Utapokea ombi la USSD kwenye simu yako. Ingiza PIN yako, kisha subiri uthibitisho wa mtandao.</p>
                <form method="POST" action="{{ route('rent-payments.selcom', $rentInvoice) }}" style="display:grid;gap:10px">
                    @csrf
                    <label for="selcom_amount">Kiasi (TZS)</label>
                    <input class="input" id="selcom_amount" name="amount" type="number" min="1" max="{{ $availableBalance }}" step="1" value="{{ old('amount', (int) $availableBalance) }}" required>
                    <label for="selcom_phone">Namba ya simu ya pochi</label>
                    <input class="input" id="selcom_phone" name="payer_phone" type="tel" placeholder="07XXXXXXXX" value="{{ old('payer_phone', auth()->user()->phone ?? '') }}" required>
                    <button class="btn-submit" type="submit">Tuma ombi la malipo la USSD</button>
                </form>
            </section>
            <form method="POST" action="{{ route('rent-payments.store', $rentInvoice) }}" id="pay-form" novalidate>
                @csrf
                <input type="hidden" name="payment_method" id="pm_input" value="mobile_money">
                <input type="hidden" name="network_provider" id="net_provider" value="mpesa">
                @if($rentInvoice->contract_months)
                    <div class="alert alert-warn">
                        Hii ni ankara ya mkataba wa miezi {{ $rentInvoice->contract_months }}. Unaweza kulipa kwa awamu, lakini mkataba utapatikana baada ya jumla ya TZS {{ number_format((float) $rentInvoice->total_amount, 0, '.', ',') }} kuthibitishwa.
                    </div>
                @endif

                {{-- ── Step 1: Amount ── --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-num">1</div>
                        Kiasi cha Kulipa
                    </div>
                    <div class="amount-wrap">
                        <span class="amount-prefix">TZS</span>
                        <input type="number" id="amount" name="amount" class="amount-input"
                            min="0.01" max="{{ $availableBalance }}" step="0.01"
                            value="{{ old('amount', number_format($availableBalance, 0, '.', '')) }}"
                            placeholder="0" required inputmode="numeric">
                    </div>
                    <div class="amount-hint">
                        Kiasi kinachoweza kulipwa sasa: <strong>TZS {{ number_format($availableBalance, 0, '.', ',') }}</strong>
                        @if($pendingAmount > 0)<br><span style="color:var(--warn)">TZS {{ number_format($pendingAmount, 0, '.', ',') }} zinasubiri uthibitisho.</span>@endif
                        &nbsp;·&nbsp;
                        <a id="pay-full-link">Lipa kiasi chote</a>
                    </div>
                    <div class="card-divider"></div>
                    <div class="field">
                        <label for="payment_date">Tarehe ya Malipo</label>
                        <input type="date" id="payment_date" name="payment_date" class="input"
                            value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                    </div>
                </div>

                {{-- ── Step 2: Chagua Mtandao ── --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-num">2</div>
                        Chagua Mtandao wa Malipo
                    </div>

                    <div class="net-grid" role="radiogroup" aria-label="Chagua mtandao wa malipo">

                        {{-- Vodacom M-Pesa --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_mpesa" value="mpesa" checked>
                            <label for="net_mpesa">
                                <div class="net-logo logo-vodacom">M-PESA</div>
                                <div class="net-name">Vodacom</div>
                                <div class="net-sub">M-Pesa</div>
                            </label>
                        </div>

                        {{-- TigoPesa --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_tigo" value="tigo">
                            <label for="net_tigo">
                                <div class="net-logo logo-tigo">TIGO<br>PESA</div>
                                <div class="net-name">Tigo / MIC</div>
                                <div class="net-sub">TigoPesa</div>
                            </label>
                        </div>

                        {{-- Airtel Money --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_airtel" value="airtel">
                            <label for="net_airtel">
                                <div class="net-logo logo-airtel">AIRTEL<br>MONEY</div>
                                <div class="net-name">Airtel</div>
                                <div class="net-sub">Airtel Money</div>
                            </label>
                        </div>

                        {{-- Halotel HaloPesa --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_halo" value="halopesa">
                            <label for="net_halo">
                                <div class="net-logo logo-halotel">HALO<br>PESA</div>
                                <div class="net-name">Halotel</div>
                                <div class="net-sub">HaloPesa</div>
                            </label>
                        </div>

                        {{-- Selcom --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_selcom" value="selcom">
                            <label for="net_selcom">
                                <div class="net-logo logo-selcom">SEL<br>COM</div>
                                <div class="net-name">Selcom</div>
                                <div class="net-sub">Selcom Wallet</div>
                            </label>
                        </div>

                        {{-- Azam Pay --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_azam" value="azam">
                            <label for="net_azam">
                                <div class="net-logo logo-azam">AZAM<br>PAY</div>
                                <div class="net-name">Azam</div>
                                <div class="net-sub">Azam Pay</div>
                            </label>
                        </div>

                        {{-- TTCL T-Pesa --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_tpesa" value="ttcl">
                            <label for="net_tpesa">
                                <div class="net-logo logo-tpesa">T-<br>PESA</div>
                                <div class="net-name">TTCL</div>
                                <div class="net-sub">T-Pesa</div>
                            </label>
                        </div>

                        {{-- NMB Wallet --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_nmb" value="nmbwallet">
                            <label for="net_nmb">
                                <div class="net-logo logo-nmb">NMB<br>WALLET</div>
                                <div class="net-name">NMB Bank</div>
                                <div class="net-sub">NMB Wallet</div>
                            </label>
                        </div>

                        {{-- Benki --}}
                        <div class="net-card">
                            <input type="radio" name="_net_ui" id="net_bank" value="bank">
                            <label for="net_bank">
                                <div class="net-logo logo-bank">CRDB<br>BANK</div>
                                <div class="net-name">Benki</div>
                                <div class="net-sub">CRDB / NMB</div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- ── Step 3: Thibitisha na Lipa ── --}}
                <div class="card">
                    <div class="card-title">
                        <div class="ct-num">3</div>
                        <span id="step3-title">Thibitisha Malipo</span>
                    </div>

                    {{-- M-Pesa Panel --}}
                    <div class="panel active" id="panel-mpesa">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya Biashara ya M-Pesa</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="ussd-row">
                            <a href="tel:*150*00%23" class="ussd-dial">📞 <span class="ud-code">*150*00#</span> — Piga Sasa</a>
                        </div>
                        <div class="steps-box">
                            <strong>📱 Hatua za kulipa kwa M-Pesa (Vodacom)</strong>
                            <ol>
                                <li>Piga simu <code style="background:rgba(0,0,0,.08);padding:1px 5px;border-radius:3px">*150*00#</code> au fungua app ya M-Pesa</li>
                                <li>Chagua <strong>"Lipa Bili" → "Lipa Biashara"</strong></li>
                                <li>Ingiza namba ya biashara: <strong>255763495509</strong></li>
                                <li>Ingiza kiasi: <strong><span id="mpesa-amount-display">TZS {{ number_format($availableBalance, 0, '.', ',') }}</span></strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Thibitisha na PIN yako ya M-Pesa</li>
                            </ol>
                        </div>
                    </div>

                    {{-- TigoPesa Panel --}}
                    <div class="panel" id="panel-tigo">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya TigoPesa</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="ussd-row">
                            <a href="tel:*150*01%23" class="ussd-dial">📞 <span class="ud-code">*150*01#</span></a>
                        </div>
                        <div class="steps-box">
                            <strong>📱 Hatua za kulipa kwa TigoPesa</strong>
                            <ol>
                                <li>Piga simu <code style="background:rgba(0,0,0,.08);padding:1px 5px;border-radius:3px">*150*01#</code></li>
                                <li>Chagua <strong>"Malipo ya Bili" → "Lipa Biashara"</strong></li>
                                <li>Ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Ingiza kiasi na thibitisha na PIN</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Airtel Money Panel --}}
                    <div class="panel" id="panel-airtel">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya Airtel Money</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="ussd-row">
                            <a href="tel:*150*60%23" class="ussd-dial">📞 <span class="ud-code">*150*60#</span></a>
                        </div>
                        <div class="steps-box">
                            <strong>📱 Hatua za kulipa kwa Airtel Money</strong>
                            <ol>
                                <li>Piga simu <code style="background:rgba(0,0,0,.08);padding:1px 5px;border-radius:3px">*150*60#</code></li>
                                <li>Chagua <strong>"Lipa Bili" → "Lipa Biashara/Merchant"</strong></li>
                                <li>Ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Ingiza kiasi na thibitisha kwa PIN</li>
                            </ol>
                        </div>
                    </div>

                    {{-- HaloPesa Panel --}}
                    <div class="panel" id="panel-halopesa">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya HaloPesa</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="ussd-row">
                            <a href="tel:*150*88%23" class="ussd-dial">📞 <span class="ud-code">*150*88#</span></a>
                        </div>
                        <div class="steps-box">
                            <strong>📱 Hatua za kulipa kwa HaloPesa (Halotel)</strong>
                            <ol>
                                <li>Piga simu <code style="background:rgba(0,0,0,.08);padding:1px 5px;border-radius:3px">*150*88#</code></li>
                                <li>Chagua <strong>"Lipa Bili"</strong></li>
                                <li>Ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Thibitisha kwa PIN yako</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Selcom Panel --}}
                    <div class="panel" id="panel-selcom">
                        <div class="steps-box">
                            <strong>🟠 Hatua za kulipa kwa Selcom Wallet</strong>
                            <ol>
                                <li>Fungua app ya <strong>Selcom</strong> kwenye simu yako</li>
                                <li>Chagua <strong>"Lipa Bili" → "Biashara / Merchant"</strong></li>
                                <li>Tafuta au ingiza: <strong>PangaNyumba</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Ingiza kiasi na thibitisha kwa PIN yako</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Azam Pay Panel --}}
                    <div class="panel" id="panel-azam">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya Azam Pay</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="steps-box">
                            <strong>⚡ Hatua za kulipa kwa Azam Pay</strong>
                            <ol>
                                <li>Fungua app ya <strong>Azam Pay</strong> kwenye simu yako</li>
                                <li>Chagua <strong>"Pay Bill" → "Business Payment"</strong></li>
                                <li>Tafuta: <strong>PangaNyumba</strong> au ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Ingiza kiasi na thibitisha</li>
                            </ol>
                        </div>
                    </div>

                    {{-- T-Pesa Panel --}}
                    <div class="panel" id="panel-ttcl">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya T-Pesa</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="ussd-row">
                            <a href="tel:*152%23" class="ussd-dial">📞 <span class="ud-code">*152#</span></a>
                        </div>
                        <div class="steps-box">
                            <strong>⚫ Hatua za kulipa kwa T-Pesa (TTCL)</strong>
                            <ol>
                                <li>Piga simu <code style="background:rgba(0,0,0,.08);padding:1px 5px;border-radius:3px">*152#</code></li>
                                <li>Chagua <strong>"Malipo ya Bili"</strong></li>
                                <li>Ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Thibitisha kwa PIN</li>
                            </ol>
                        </div>
                    </div>

                    {{-- NMB Wallet Panel --}}
                    <div class="panel" id="panel-nmbwallet">
                        <div class="biz-number-box">
                            <div class="bn-label">Namba ya NMB Wallet</div>
                            <div class="bn-number">255763495509</div>
                            <button type="button" class="bn-copy" onclick="copyText('255763495509',this)">📋 Nakili Namba</button>
                        </div>
                        <div class="steps-box">
                            <strong>🏦 Hatua za kulipa kwa NMB Wallet</strong>
                            <ol>
                                <li>Fungua app ya <strong>NMB Mobile</strong></li>
                                <li>Chagua <strong>"Lipa Bili" → "Merchant Payment"</strong></li>
                                <li>Ingiza namba: <strong>255763495509</strong></li>
                                <li>Ingiza kumbukumbu: <strong>{{ $rentInvoice->invoice_number }}</strong></li>
                                <li>Thibitisha kwa PIN ya app</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Benki Panel --}}
                    <div class="panel" id="panel-bank">
                        <div class="steps-box" style="background:#eff6ff;border-color:#bfdbfe">
                            <strong>🏛 Taarifa za Akaunti ya Benki</strong>
                            <table style="width:100%;border-collapse:collapse;font-size:13.5px;margin-top:8px">
                                <tr><td style="padding:7px 0;color:var(--muted);font-weight:600;width:40%">Benki</td><td style="font-weight:700">CRDB Bank PLC</td></tr>
                                <tr><td style="padding:7px 0;color:var(--muted);font-weight:600">Jina la Akaunti</td><td style="font-weight:700">PangaNyumba Ltd</td></tr>
                                <tr><td style="padding:7px 0;color:var(--muted);font-weight:600">Namba ya Akaunti</td><td style="font-weight:700;font-family:monospace;letter-spacing:1px">01J1603720400</td></tr>
                                <tr><td style="padding:7px 0;color:var(--muted);font-weight:600">Tawi</td><td style="font-weight:700">Dar es Salaam (Kariakoo)</td></tr>
                                <tr><td style="padding:7px 0;color:var(--muted);font-weight:600">Swift Code</td><td style="font-weight:700;font-family:monospace">CORUTZTZ</td></tr>
                            </table>
                        </div>
                        <div class="alert alert-warn" style="margin-top:12px">
                            ⚠️ Andika kumbukumbu <strong>{{ $rentInvoice->invoice_number }}</strong> kwenye "Maelezo ya Uhamisho" ili malipo yako yatambuliwe.
                        </div>
                    </div>

                    {{-- ── PHONE CONFIRMATION ── --}}
                    <div class="confirm-box">
                        <div class="confirm-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.84 12.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.75 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17z"/></svg>
                            Thibitisha kwa Namba ya Simu
                        </div>
                        <div class="field" style="margin:0">
                            <label for="payer_phone">Ingiza namba yako ya simu uliyotoa malipo <span style="color:var(--error)">*</span></label>
                            <div class="phone-input-wrap">
                                <span class="phone-prefix">📱</span>
                                <input type="tel" id="payer_phone" name="payer_phone" class="phone-input"
                                    value="{{ old('payer_phone', auth()->user()->phone ?? '') }}"
                                    placeholder="0712 345 678"
                                    required
                                    pattern="^(\+255|0)[67][0-9]{8}$">
                            </div>
                            <div class="phone-hint">Mfumo utatumia namba hii kutuma uthibitisho wa malipo yako kwa SMS.</div>
                        </div>
                    </div>

                    {{-- ── Transaction Reference ── --}}
                    <div class="field" style="margin-top:16px">
                        <label for="txn_ref">Namba ya Risiti / Transaction ID <span style="color:var(--muted);font-weight:500">(baada ya kulipa)</span></label>
                        <input type="text" id="txn_ref" name="transaction_reference" class="input" required
                            placeholder="Mfano: SI241028.1234.A56789"
                            value="{{ old('transaction_reference') }}">
                        <div class="phone-hint">Ingiza namba ya risiti uliyopata kutoka SMS baada ya kulipa.</div>
                    </div>

                    {{-- ── Notes ── --}}
                    <div class="field">
                        <label for="notes">Maelezo ya Ziada (hiari)</label>
                        <textarea name="notes" id="notes" class="input" style="min-height:70px;padding-top:11px;resize:vertical" placeholder="Maelezo yoyote ya ziada…">{{ old('notes') }}</textarea>
                    </div>

                    <div class="alert alert-warn" style="margin-bottom:16px">
                        ℹ️ Baada ya kutuma ombi, litawekwa <strong>Linasubiri</strong>. Msimamizi atakagua muamala na kukutumia taarifa ya uthibitisho. Kwa ankara ya mkataba, fungua tena ukurasa wa mkataba baada ya jumla yote kulipwa na kuthibitishwa.
                    </div>

                    <button type="submit" class="btn-submit" id="submit-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span id="submit-label">Thibitisha Malipo</span>
                    </button>
                    <a href="{{ route('rent-invoices.show', $rentInvoice) }}" class="btn-cancel">Rudi kwa ankara bila kulipa</a>
                </div>
            </form>
        </div>

        {{-- ═══ Right: Invoice Summary ═══ --}}
        <aside>
            <div class="inv-sidebar">
                <div class="is-title">📋 Muhtasari wa Ankara</div>

                <div class="is-row"><span class="is-label">Ankara #</span><span class="is-value" style="font-family:monospace;font-size:13px">{{ $rentInvoice->invoice_number }}</span></div>
                <div class="is-row"><span class="is-label">Nyumba</span><span class="is-value" style="font-size:13px">{{ $rentInvoice->lease?->property?->title ?? '—' }}</span></div>
                <div class="is-row"><span class="is-label">Mwezi</span><span class="is-value">{{ $rentInvoice->billing_month ? \Carbon\Carbon::parse($rentInvoice->billing_month.'-01')->translatedFormat('F Y') : '—' }}</span></div>
                <div class="is-row"><span class="is-label">Mwisho</span><span class="is-value">{{ $rentInvoice->due_date?->format('d M Y') ?? '—' }}</span></div>

                <div class="is-divider"></div>

                <div class="is-row"><span class="is-label">Kodi</span><span class="is-value">TZS {{ number_format((float)$rentInvoice->rent_amount, 0, '.', ',') }}</span></div>
                @if((float)$rentInvoice->late_fee > 0)
                <div class="is-row"><span class="is-label">Faini</span><span class="is-value" style="color:#fca5a5">+ TZS {{ number_format((float)$rentInvoice->late_fee, 0, '.', ',') }}</span></div>
                @endif
                <div class="is-row"><span class="is-label">Jumla</span><span class="is-value">TZS {{ number_format((float)$rentInvoice->total_amount, 0, '.', ',') }}</span></div>
                <div class="is-row"><span class="is-label">Kilicholipwa</span><span class="is-value" style="color:#86efac">TZS {{ number_format((float)$rentInvoice->paid_amount, 0, '.', ',') }}</span></div>

                <div class="is-divider"></div>

                <div class="is-balance-label">Salio Linalobaki</div>
                <div class="is-balance">TZS {{ number_format($availableBalance, 0, '.', ',') }}</div>
                @if($pendingAmount > 0)<div style="font-size:12px;color:#fcd34d;margin-bottom:10px">TZS {{ number_format($pendingAmount, 0, '.', ',') }} zinasubiri uthibitisho.</div>@endif
                <span class="is-badge {{ $rentInvoice->status }}">
                    @switch($rentInvoice->status)
                        @case('overdue')        ⚠ Imechelewa @break
                        @case('partially_paid') ◑ Sehemu @break
                        @default                🕐 Haijalipwa
                    @endswitch
                </span>

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Malipo yako yanalindwa. Namba ya simu inatumika tu kwa uthibitisho wa SMS.</span>
                </div>
            </div>
        </aside>

    </div>
</main>

<script>
(function () {
    // ── Network → panel mapping ────────────────────────────────────────
    var netMap = {
        mpesa:     { pm: 'mobile_money', panel: 'panel-mpesa',    label: 'M-Pesa (Vodacom)',    refLabel: 'Transaction ID ya M-Pesa' },
        tigo:      { pm: 'mobile_money', panel: 'panel-tigo',     label: 'TigoPesa',             refLabel: 'Transaction ID ya TigoPesa' },
        airtel:    { pm: 'mobile_money', panel: 'panel-airtel',   label: 'Airtel Money',         refLabel: 'Transaction ID ya Airtel' },
        halopesa:  { pm: 'mobile_money', panel: 'panel-halopesa', label: 'HaloPesa (Halotel)',   refLabel: 'Transaction ID ya HaloPesa' },
        selcom:    { pm: 'mobile_money', panel: 'panel-selcom',   label: 'Selcom',               refLabel: 'Transaction ID ya Selcom' },
        azam:      { pm: 'mobile_money', panel: 'panel-azam',     label: 'Azam Pay',             refLabel: 'Transaction ID ya Azam Pay' },
        ttcl:      { pm: 'mobile_money', panel: 'panel-ttcl',     label: 'T-Pesa (TTCL)',       refLabel: 'Transaction ID ya T-Pesa' },
        nmbwallet: { pm: 'mobile_money', panel: 'panel-nmbwallet',label: 'NMB Wallet',           refLabel: 'Transaction ID ya NMB' },
        bank:      { pm: 'bank',         panel: 'panel-bank',     label: 'Benki (CRDB)',         refLabel: 'Namba ya Transaction ya Benki' },
    };

    var balance = parseFloat('{{ $availableBalance }}');

    // ── Switch panel ───────────────────────────────────────────────────
    function switchNetwork(key) {
        var cfg = netMap[key];
        if (!cfg) return;

        // Hide all panels
        document.querySelectorAll('.panel').forEach(function (p) { p.classList.remove('active'); });
        // Show target panel
        var target = document.getElementById(cfg.panel);
        if (target) target.classList.add('active');

        // Update hidden inputs
        document.getElementById('pm_input').value = cfg.pm;
        document.getElementById('net_provider').value = key;

        // Update step 3 title and submit label
        document.getElementById('step3-title').textContent = 'Thibitisha Malipo — ' + cfg.label;
        document.getElementById('submit-label').textContent = 'Thibitisha Malipo ya ' + cfg.label;

        // Update reference label
        var refInput = document.getElementById('txn_ref');
        if (refInput) refInput.placeholder = cfg.refLabel;

        // Sync transaction reference to hidden input
        syncRef();
    }

    function syncRef() { /* The visible field is submitted directly. */ }

    // Attach listeners to radio buttons
    document.querySelectorAll('input[name="_net_ui"]').forEach(function (radio) {
        radio.addEventListener('change', function () { switchNetwork(this.value); });
    });

    // Transaction ref input → hidden field
    var refInput = document.getElementById('txn_ref');
    if (refInput) {
        refInput.addEventListener('input', syncRef);
    }

    // ── Pay full balance link ───────────────────────────────────────────
    var payFullLink = document.getElementById('pay-full-link');
    if (payFullLink) {
        payFullLink.addEventListener('click', function (e) {
            e.preventDefault();
            var amountInput = document.getElementById('amount');
            if (amountInput) {
                amountInput.value = Math.round(balance);
                updateAmountDisplay();
            }
        });
    }

    // ── Update amount display in M-Pesa steps ───────────────────────────
    function updateAmountDisplay() {
        var amountInput = document.getElementById('amount');
        var display = document.getElementById('mpesa-amount-display');
        if (amountInput && display) {
            var val = parseInt(amountInput.value, 10) || 0;
            display.textContent = 'TZS ' + val.toLocaleString('sw-TZ');
        }
    }

    // Update amount display when amount changes
    var amountInput = document.getElementById('amount');
    if (amountInput) {
        amountInput.addEventListener('input', updateAmountDisplay);
    }

    // ── On form submit: ensure final_ref is synced ──────────────────────
    var form = document.getElementById('pay-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            // Validate phone number
            var phoneInput = document.getElementById('payer_phone');
            if (phoneInput && !phoneInput.value.trim()) {
                e.preventDefault();
                phoneInput.focus();
                phoneInput.style.borderColor = '#f87171';
                alert('Tafadhali ingiza namba yako ya simu ili kuthibitisha malipo.');
                return;
            }
            // Sync ref
            syncRef();
        });
    }

    // ── Copy helper ─────────────────────────────────────────────────────
    window.copyText = function (text, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(function () {
                var orig = btn.textContent;
                btn.textContent = '✅ Imenakiliswa!';
                setTimeout(function () { btn.textContent = orig; }, 2000);
            });
        } else {
            var ta = document.createElement('textarea');
            ta.value = text;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
    };

    // Init
    switchNetwork('mpesa');
})();
</script>
@endsection

