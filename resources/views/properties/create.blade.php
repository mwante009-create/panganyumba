@extends('layouts.app')
@section('title', 'Weka Tangazo')
@section('page-title', '➕ Weka Tangazo Jipya')

@push('styles')
<style>
.container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
        }

        .header { margin-bottom: 25px; }

        .header a {
            color: #2563eb;
            text-decoration: none;
        }

        .header h1 {
            margin: 15px 0 5px;
            font-size: 30px;
        }

        .header p { color: #6b7280; }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea { resize: vertical; }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .save-button, .cancel-button, .map-button {
            display: inline-block;
            padding: 13px 20px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .save-button {
            background: #2563eb;
            color: white;
        }

        .save-button:hover { background: #1d4ed8; }

        .cancel-button {
            background: #e5e7eb;
            color: #1f2937;
        }

        .map-button {
            background: #102238;
            color: white;
            margin: 0 0 12px;
        }

        .error-box {
            background: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success-box {
            background: #dcfce7;
            border: 1px solid #22c55e;
            color: #166534;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .map-help {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 12px;
        }

        #property-map {
            width: 100%;
            height: 380px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            z-index: 1;
        }

        .coordinates {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 12px;
        }

        .coordinates input {
            background: #f9fafb;
        }

        .map-error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 8px;
        }

        @media(max-width: 600px) {
            .container { width: 94%; margin: 20px auto; }
            .card { padding: 18px; }
            #property-map { height: 320px; }
            .coordinates { grid-template-columns: 1fr; }
        }
</style>
@endpush

@section('content')
<div class="container">
    <div class="header">
        <a href="{{ route('properties.index') }}">← Rudi kwenye mali</a>
        <h1>Weka Tangazo Jipya</h1>
        <p>Jaza taarifa sahihi za nyumba, chumba, biashara au kiwanja. Sehemu zenye alama ya * zinahitajika.</p>
    </div>

    @if ($errors->any())
        <div class="error-box" role="alert">
            <strong>Tafadhali rekebisha taarifa zifuatazo:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if(auth()->user()->hasAnyRole(['admin', 'property_manager', 'agent']))
                <div class="form-group">
                    <label for="owner_id">Mmiliki wa mali *</label>
                    <select id="owner_id" name="owner_id" required>
                        <option value="">— Chagua mmiliki —</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" @selected((string) old('owner_id') === (string) $owner->id)>
                                {{ $owner->name }} — {{ $owner->email }}
                            </option>
                        @endforeach
                    </select>
                    <small>Unaweka tangazo kwa niaba ya mmiliki aliyeidhinishwa.</small>
                </div>
            @endif

            <div class="form-group">
                <label for="title">Jina la tangazo *</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" placeholder="Mfano: Nyumba ya vyumba 3, Mbezi Beach" required>
            </div>

            <div class="form-group">
                <label for="description">Maelezo</label>
                <textarea id="description" name="description" rows="5" maxlength="10000" placeholder="Eleza mazingira, huduma na masharti muhimu…">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="location">Eneo *</label>
                <input id="location" name="location" type="text" value="{{ old('location') }}" maxlength="255" placeholder="Mfano: Sinza, Dar es Salaam" required>
            </div>

            <div class="coordinates">
                <div class="form-group"><label for="latitude">Latitude</label><input id="latitude" name="latitude" type="number" step="0.0000001" min="-90" max="90" value="{{ old('latitude') }}" placeholder="Hiari"></div>
                <div class="form-group"><label for="longitude">Longitude</label><input id="longitude" name="longitude" type="number" step="0.0000001" min="-180" max="180" value="{{ old('longitude') }}" placeholder="Hiari"></div>
            </div>

            <div class="coordinates">
                <div class="form-group"><label for="price">Bei kwa mwezi / bei ya kuuza (TZS) *</label><input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price') }}" required></div>
                <div class="form-group">
                    <label for="property_type">Aina ya mali *</label>
                    <select id="property_type" name="property_type" required>
                        <option value="">— Chagua aina —</option>
                        @foreach(['house' => 'Nyumba', 'apartment' => 'Apartment', 'room' => 'Chumba', 'office' => 'Ofisi', 'shop' => 'Duka', 'plot' => 'Kiwanja'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('property_type', $propertyType) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="coordinates">
                <div class="form-group"><label for="bedrooms">Vyumba vya kulala</label><input id="bedrooms" name="bedrooms" type="number" min="0" max="50" value="{{ old('bedrooms') }}"></div>
                <div class="form-group"><label for="bathrooms">Bafu / choo</label><input id="bathrooms" name="bathrooms" type="number" min="0" max="50" value="{{ old('bathrooms') }}"></div>
            </div>
            <div class="form-group"><label for="size_sqm">Ukubwa (m²)</label><input id="size_sqm" name="size_sqm" type="number" min="0" value="{{ old('size_sqm') }}"></div>

            <div class="form-group">
                <label for="images">Picha za tangazo</label>
                <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                <small>Weka hadi picha 10 (JPG, PNG au WebP), kila moja hadi 5MB. Picha ya kwanza itakuwa kuu.</small>
            </div>

            @if(auth()->user()->hasRole('admin'))
                <div class="form-group">
                    <label for="status">Hali ya mali *</label>
                    <select id="status" name="status"><option value="available" @selected(old('status', 'available') === 'available')>Inapatikana</option><option value="rented" @selected(old('status') === 'rented')>Imepangishwa</option><option value="sold" @selected(old('status') === 'sold')>Imeuzwa</option></select>
                </div>
            @else
                <input type="hidden" name="status" value="available">
            @endif

            <div class="buttons">
                <button type="submit" class="save-button">Hifadhi Tangazo</button>
                <a href="{{ route('properties.index') }}" class="cancel-button">Ghairi</a>
            </div>
        </form>
    </div>
</div>
@endsection

