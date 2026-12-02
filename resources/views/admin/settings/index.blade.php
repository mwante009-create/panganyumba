@extends('admin.layout')
@section('title','Settings')
@section('heading','System Settings')
@section('content')
<div class="card">
<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf
@method('PUT')
@foreach($settings as $setting)
<div class="field">
<label>{{ ucfirst(str_replace('_',' ',$setting->key)) }}</label>
@if($setting->type === 'boolean')
<select name="settings[{{ $setting->key }}]">
<option value="1" @selected((string)$setting->value === '1')>Enabled / Yes</option>
<option value="0" @selected((string)$setting->value === '0')>Disabled / No</option>
</select>
@else
<input name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}">
@endif
@if($setting->description)<small class="muted">{{ $setting->description }}</small>@endif
</div>
@endforeach
<button class="btn primary" type="submit">Save Settings</button>
</form>
</div>
@endsection
