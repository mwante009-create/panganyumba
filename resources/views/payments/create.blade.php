@extends('layouts.app')
@section('title', 'Rekodi Malipo')
@section('page-title', '💳 Rekodi Malipo Mapya')

@push('styles')
<style>
/* ── Topbar ─────────────────────────────────── */
        
        
        
        
        
        

        /* ── Layout ─────────────────────────────────── */
        
        .page-title { font-size: 24px; font-weight: 800; letter-spacing: -.5px; margin: 0 0 6px; }
        .page-sub { color: var(--muted); font-size: 15px; margin: 0 0 28px; }

        /* ── Alert ───────────────────────────────────── */
        .alert { margin-bottom: 20px; padding: 13px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
        .alert-error { border: 1px solid var(--error-bd); background: var(--error-bg); color: var(--error); }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }
        .alert-info { border: 1px solid #bfdbfe; background: #eff6ff; color: #1d4ed8; }

        /* ── Cards ───────────────────────────────────── */
        .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        .card:last-child { margin-bottom: 0; }
        .card-title { font-size: 15px; font-weight: 800; color: var(--ink); margin: 0 0 18px; display: flex; align-items: center; gap: 10px; }
        .card-title .ct-icon { width: 34px; height: 34px; border-radius: 9px; background: rgba(16,34,56,.07); display: grid; place-items: center; color: var(--navy); flex: 0 0 34px; }
        .card-title .ct-icon svg { width: 17px; height: 17px; }
        .card-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }

        /* ── Fields ──────────────────────────────────── */
        .field { margin-bottom: 18px; }
        .field:last-child { margin-bottom: 0; }
        .field label { display: block; font-size: 13.5px; font-weight: 700; color: #334155; margin-bottom: 7px; }
        .field-hint { font-size: 12px; color: var(--muted); margin-top: 5px; line-height: 1.5; }
        .field-err  { font-size: 12.5px; color: var(--error); margin-top: 5px; display: block; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        /* ── Input ───────────────────────────────────── */
        .input {
            width: 100%; height: 48px; padding: 0 14px;
            border: 1.5px solid var(--border); border-radius: 10px; outline: none;
            background: #f8fafc; color: var(--ink); font: inherit; font-size: 14.5px;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .input:focus { border-color: var(--gold); background: #fff; box-shadow: 0 0 0 3.5px rgba(217,130,5,.14); }
        .input::placeholder { color: #9daab8; }
        .input.is-invalid { border-color: #f87171; }
        select.input { appearance: none; cursor: pointer; padding-right: 36px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7l5 5 5-5' stroke='%235a6880' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 12px center; background-size: 18px;
        }
        textarea.input { height: auto; min-height: 110px; padding-top: 12px; padding-bottom: 12px; resize: vertical; line-height: 1.6; }

        /* Amount input — larger */
        .amount-input { font-size: 22px; font-weight: 800; text-align: center; height: 60px; letter-spacing: .5px; }

        /* ── Method tabs ─────────────────────────────── */
        .method-tabs { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 6px; }
        .method-tab { position: relative; }
        .method-tab input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .method-tab label {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            padding: 13px 6px; border: 2px solid var(--border); border-radius: 12px;
            cursor: pointer; font-size: 12px; font-weight: 700; color: var(--muted);
            transition: border-color .18s, background .18s, color .18s; text-align: center;
        }
        .method-tab label .mt-icon { font-size: 20px; }
        .method-tab input:checked + label { border-color: var(--gold); background: var(--gold-pale); color: var(--navy); }
        .method-tab label:hover { border-color: #b0bccf; }

        /* ── Info box ────────────────────────────────── */
        .info-box { border-radius: 12px; padding: 14px 16px; margin-bottom: 16px; font-size: 14px; line-height: 1.65; }
        .info-box.blue  { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a5f; }
        .info-box.amber { background: #fffbeb; border: 1px solid #fde68a; color: #78350f; }
        .info-box strong { display: block; margin-bottom: 4px; }

        /* ── Submit ──────────────────────────────────── */
        .btn-submit {
            width: 100%; height: 52px; border: none; border-radius: 12px;
            background: var(--navy); color: #fff; font: inherit; font-size: 16px; font-weight: 700;
            cursor: pointer; box-shadow: 0 8px 22px rgba(16,34,56,.18);
            transition: background .2s, transform .18s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { background: var(--gold); transform: translateY(-2px); }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit svg { width: 18px; height: 18px; }

        .btn-cancel { display: inline-flex; align-items: center; gap: 6px; padding: 11px 18px; border-radius: 9px; border: 1.5px solid var(--border); background: #fff; color: var(--ink); font: inherit; font-size: 14px; font-weight: 700; text-decoration: none; transition: border-color .18s; }
        .btn-cancel:hover { border-color: var(--navy); }

        .form-actions { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 24px; }

        @media (max-width: 640px) {
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .method-tabs { grid-template-columns: repeat(3, 1fr); }
            .page { padding: 16px 16px 48px; }
        }
</style>
@endpush

@section('content')
<h1 class="page-title">💳 Rekodi Malipo Mapya</h1>
    <p class="page-sub">Jaza fomu hapa chini kurekodi malipo. Yataanza kama <strong>yanasubiri</strong> hadi yathibitishwe.</p>

    @if($errors->any())
        <div class="alert alert-error" role="alert" aria-live="polite">
            <strong>Tafadhali rekebisha:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('payments.store') }}" novalidate>
        @csrf

        {{-- ── Chagua Lease ── --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                Chagua Mkataba
            </div>
            <div class="field">
                <label for="lease_id">Mkataba (Lease) <span style="color:var(--error)">*</span></label>
                <select id="lease_id" name="lease_id" class="input @error('lease_id') is-invalid @enderror" required>
                    <option value="">— Chagua mkataba —</option>
                    @foreach($leases as $lease)
                        <option value="{{ $lease->id }}" @selected(old('lease_id') == $lease->id)>
                            {{ $lease->lease_number }} — {{ $lease->property->title ?? 'Nyumba' }} — {{ $lease->tenant->name ?? 'Mpangaji' }}
                        </option>
                    @endforeach
                </select>
                @error('lease_id') <span class="field-err">{{ $message }}</span> @enderror
                @if($leases->isEmpty())
                    <span class="field-hint">⚠ Hakuna mikataba inayoendelea. Mkataba lazima uwepo kwanza.</span>
                @endif
            </div>
        </div>

        {{-- ── Kiasi na Aina ── --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                Kiasi na Aina ya Malipo
            </div>
            <div class="row-2">
                <div class="field">
                    <label for="amount">Kiasi (TZS) <span style="color:var(--error)">*</span></label>
                    <input type="number" id="amount" name="amount" class="input amount-input @error('amount') is-invalid @enderror"
                        step="0.01" min="0.01"
                        value="{{ old('amount') }}"
                        placeholder="0"
                        required>
                    @error('amount') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="payment_for">Malipo ni kwa ajili ya <span style="color:var(--error)">*</span></label>
                    <select id="payment_for" name="payment_for" class="input @error('payment_for') is-invalid @enderror" required>
                        <option value="">— Chagua aina —</option>
                        <option value="rent"              @selected(old('payment_for') === 'rent')>🏠 Kodi ya Nyumba</option>
                        <option value="security_deposit"  @selected(old('payment_for') === 'security_deposit')>🔒 Amana ya Usalama</option>
                        <option value="late_fee"          @selected(old('payment_for') === 'late_fee')>⏰ Ada ya Kuchelewa</option>
                        <option value="other"             @selected(old('payment_for') === 'other')>📦 Nyingine</option>
                    </select>
                    @error('payment_for') <span class="field-err">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="row-2">
                <div class="field">
                    <label for="payment_date">Tarehe ya Malipo <span style="color:var(--error)">*</span></label>
                    <input type="date" id="payment_date" name="payment_date" class="input @error('payment_date') is-invalid @enderror"
                        value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                    @error('payment_date') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="billing_month">Mwezi wa Bili</label>
                    <input type="month" id="billing_month" name="billing_month" class="input @error('billing_month') is-invalid @enderror"
                        value="{{ old('billing_month', now()->format('Y-m')) }}">
                    @error('billing_month') <span class="field-err">{{ $message }}</span> @enderror
                    <span class="field-hint">Mwezi ambao malipo haya yanafunika.</span>
                </div>
            </div>
            <div class="row-2">
                <div class="field">
                    <label for="due_date">Tarehe ya Mwisho (Due Date)</label>
                    <input type="date" id="due_date" name="due_date" class="input @error('due_date') is-invalid @enderror"
                        value="{{ old('due_date') }}">
                    @error('due_date') <span class="field-err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- ── Njia ya Malipo ── --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
                Njia ya Malipo
            </div>
            <div class="method-tabs" role="radiogroup" aria-label="Chagua njia ya malipo">
                <div class="method-tab">
                    <input type="radio" name="payment_method" id="pm_bank"         value="bank"         @checked(old('payment_method','bank') === 'bank') required>
                    <label for="pm_bank"><span class="mt-icon">🏦</span>Benki</label>
                </div>
                <div class="method-tab">
                    <input type="radio" name="payment_method" id="pm_mobile_money" value="mobile_money" @checked(old('payment_method') === 'mobile_money')>
                    <label for="pm_mobile_money"><span class="mt-icon">📱</span>Simu</label>
                </div>
                <div class="method-tab">
                    <input type="radio" name="payment_method" id="pm_cash"         value="cash"         @checked(old('payment_method') === 'cash')>
                    <label for="pm_cash"><span class="mt-icon">💵</span>Nkunde</label>
                </div>
                <div class="method-tab">
                    <input type="radio" name="payment_method" id="pm_card"         value="card"         @checked(old('payment_method') === 'card')>
                    <label for="pm_card"><span class="mt-icon">💳</span>Kadi</label>
                </div>
                <div class="method-tab">
                    <input type="radio" name="payment_method" id="pm_other"        value="other"        @checked(old('payment_method') === 'other')>
                    <label for="pm_other"><span class="mt-icon">🔄</span>Nyingine</label>
                </div>
            </div>
            @error('payment_method') <span class="field-err">{{ $message }}</span> @enderror

            <div class="card-divider"></div>

            <div class="field">
                <label for="transaction_reference">Namba ya Risiti / Transaction Reference</label>
                <input type="text" id="transaction_reference" name="transaction_reference"
                    class="input @error('transaction_reference') is-invalid @enderror"
                    value="{{ old('transaction_reference') }}"
                    maxlength="255"
                    placeholder="Mfano: SI240115.1234.A12345 au TXN001234">
                @error('transaction_reference')
                    <span class="field-err">{{ $message }}</span>
                @else
                    <span class="field-hint">Namba ya pekee ya malipo kutoka benki, simu, au risiti ya kawaida.</span>
                @enderror
            </div>
        </div>

        {{-- ── Maelezo ── --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></div>
                Maelezo ya Ziada
            </div>
            <div class="field">
                <label for="notes">Maelezo (hiari)</label>
                <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror"
                    maxlength="2000"
                    placeholder="Andika chochote cha ziada kuhusu malipo haya…">{{ old('notes') }}</textarea>
                @error('notes') <span class="field-err">{{ $message }}</span> @enderror
            </div>

            <div class="info-box amber" style="margin-top:4px">
                ℹ️ Malipo yataanza kama <strong>Yanasubiri (Pending)</strong>. Msimamizi au Mmiliki atahitaji kuyathibitisha kabla ya kukamilika.
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit" style="flex:1;min-width:200px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                Hifadhi Malipo
            </button>
            <a href="{{ route('payments.index') }}" class="btn-cancel">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Rudi
            </a>
        </div>
    </form>
@endsection

