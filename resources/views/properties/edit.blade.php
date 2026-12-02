@extends('layouts.app')
@section('title', 'Hariri Mali')
@section('page-title', '✏️ Hariri Mali')

@push('styles')
<style>
/* ── Topbar ──────────────────────────────────── */
        
        
        
        
        
        

        /* ── Layout ──────────────────────────────────── */
        
        .page-title { font-size: 24px; font-weight: 800; letter-spacing: -.5px; margin: 0 0 6px; }
        .page-sub { color: var(--muted); font-size: 15px; margin: 0 0 28px; }

        /* ── Alert ───────────────────────────────────── */
        .alert { margin-bottom: 20px; padding: 13px 16px; border-radius: 10px; font-size: 14px; line-height: 1.55; }
        .alert-error { border: 1px solid var(--error-bd); background: var(--error-bg); color: var(--error); }
        .alert-error ul { margin: 4px 0 0; padding-left: 16px; }

        /* ── Cards ───────────────────────────────────── */
        .card { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 24px; margin-bottom: 20px; }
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
        textarea.input { height: auto; min-height: 130px; padding-top: 13px; padding-bottom: 13px; resize: vertical; line-height: 1.65; }

        /* ── Buttons ─────────────────────────────────── */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 10px; border: none; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; transition: background .18s, transform .15s; }
        .btn:hover { transform: translateY(-1px); }
        .btn-submit { width: 100%; height: 52px; border: none; border-radius: 12px; background: var(--navy); color: #fff; font: inherit; font-size: 16px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 8px 22px rgba(16,34,56,.18); transition: background .2s, transform .18s; }
        .btn-submit:hover { background: var(--gold); transform: translateY(-2px); }
        .btn-cancel { display: inline-flex; align-items: center; gap: 6px; padding: 11px 18px; border-radius: 10px; border: 1.5px solid var(--border); background: #fff; color: var(--ink); font: inherit; font-size: 14px; font-weight: 700; text-decoration: none; transition: border-color .18s; }
        .btn-cancel:hover { border-color: var(--navy); }
        .form-actions { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 6px; }

        @media (max-width: 640px) {
            .row-2, .row-3 { grid-template-columns: 1fr; }
            .page { padding: 16px 16px 48px; }
        }
</style>
@endpush

@section('content')
<h1 class="page-title">✏️ Hariri Mali</h1>
    <p class="page-sub">Badilisha taarifa za <strong>{{ $property->title }}</strong>.</p>

    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Tafadhali rekebisha:</strong>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('properties.update', $property) }}" novalidate>
        @csrf
        @method('PUT')

        {{-- Taarifa za msingi --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                Taarifa za Msingi
            </div>
            <div class="field">
                <label for="title">Jina la Mali <span style="color:var(--error)">*</span></label>
                <input type="text" id="title" name="title" class="input @error('title') is-invalid @enderror"
                    value="{{ old('title', $property->title) }}" required maxlength="255" placeholder="Mfano: Nyumba nzuri ya vyumba 3 Kinondoni">
                @error('title') <span class="field-err">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="location">Eneo / Mtaa <span style="color:var(--error)">*</span></label>
                <input type="text" id="location" name="location" class="input @error('location') is-invalid @enderror"
                    value="{{ old('location', $property->location) }}" required maxlength="255" placeholder="Mfano: Kinondoni, Dar es Salaam">
                @error('location') <span class="field-err">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="description">Maelezo ya Mali</label>
                <textarea id="description" name="description" class="input @error('description') is-invalid @enderror"
                    placeholder="Elezea mali hii kwa kina — hali yake, vitu vilivyomo, vifaa vilivyopo, karibu na nini, n.k.">{{ old('description', $property->description) }}</textarea>
                @error('description') <span class="field-err">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Aina na Bei --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                Aina, Bei na Hali
            </div>
            <div class="row-3">
                <div class="field">
                    <label for="property_type">Aina ya Mali <span style="color:var(--error)">*</span></label>
                    <select id="property_type" name="property_type" class="input @error('property_type') is-invalid @enderror" required>
                        <option value="house"     @selected(old('property_type',$property->property_type)==='house')>🏠 Nyumba</option>
                        <option value="apartment" @selected(old('property_type',$property->property_type)==='apartment')>🏢 Apartment</option>
                        <option value="room"      @selected(old('property_type',$property->property_type)==='room')>🛏 Chumba</option>
                        <option value="office"    @selected(old('property_type',$property->property_type)==='office')>💼 Ofisi</option>
                        <option value="shop"      @selected(old('property_type',$property->property_type)==='shop')>🏪 Duka</option>
                        <option value="plot"      @selected(old('property_type',$property->property_type)==='plot')>🌿 Kiwanja</option>
                    </select>
                    @error('property_type') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="price">Bei (TZS) <span style="color:var(--error)">*</span></label>
                    <input type="number" id="price" name="price" class="input @error('price') is-invalid @enderror"
                        style="font-size:18px;font-weight:800"
                        value="{{ old('price', $property->price) }}" min="0" step="0.01" required placeholder="0">
                    @error('price') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="status">Hali ya Mali <span style="color:var(--error)">*</span></label>
                    <select id="status" name="status" class="input @error('status') is-invalid @enderror" required>
                        <option value="available" @selected(old('status',$property->status)==='available')>✅ Inapatikana</option>
                        <option value="rented"    @selected(old('status',$property->status)==='rented')>🔑 Imepangwa</option>
                        <option value="sold"      @selected(old('status',$property->status)==='sold')>🚫 Imeuzwa</option>
                    </select>
                    @error('status') <span class="field-err">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Vipengele --}}
        <div class="card">
            <div class="card-title">
                <div class="ct-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/><line x1="15" y1="3" x2="15" y2="21"/></svg></div>
                Vipengele vya Mali
            </div>
            <div class="row-3">
                <div class="field">
                    <label for="bedrooms">Vyumba vya kulala</label>
                    <input type="number" id="bedrooms" name="bedrooms" class="input @error('bedrooms') is-invalid @enderror"
                        value="{{ old('bedrooms', $property->bedrooms) }}" min="0" placeholder="0">
                    @error('bedrooms') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="bathrooms">Vyumba vya kuogea</label>
                    <input type="number" id="bathrooms" name="bathrooms" class="input @error('bathrooms') is-invalid @enderror"
                        value="{{ old('bathrooms', $property->bathrooms) }}" min="0" placeholder="0">
                    @error('bathrooms') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                @if(in_array($property->property_type ?? '', ['house','apartment','office']))
                <div class="field">
                    <label for="size_sqm">Ukubwa (m²)</label>
                    <input type="number" id="size_sqm" name="size_sqm" class="input"
                        value="{{ old('size_sqm', $property->size_sqm ?? '') }}" min="0" placeholder="m²">
                </div>
                @endif
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit" style="flex:1;min-width:200px">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                Hifadhi Mabadiliko
            </button>
            <a href="{{ route('properties.show', $property) }}" class="btn-cancel">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Rudi
            </a>
        </div>
    </form>
@endsection

