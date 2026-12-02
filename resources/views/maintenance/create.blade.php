@extends('layouts.app')
@section('title', 'Ripoti tatizo la nyumba')
@section('page-title', 'Ripoti matengenezo')

@section('content')
<style>.form-card{max-width:680px;margin:auto;padding:24px;background:#fff;border:1px solid var(--border);border-radius:15px}.form-card h1{font-size:21px;color:var(--navy);margin-bottom:6px}.form-card>p{font-size:13px;color:var(--muted);margin-bottom:20px}.field{margin-bottom:16px}.field label{display:block;font-size:13px;font-weight:700;margin-bottom:6px}.field input,.field textarea,.field select{width:100%;padding:11px 12px;border:1px solid var(--border);border-radius:9px;font:inherit;font-size:14px;background:#fff}.field textarea{min-height:130px;resize:vertical}.field small{display:block;color:var(--muted);margin-top:5px;font-size:11px}.error{color:#b91c1c;font-size:12px;margin-top:4px}.actions{display:flex;gap:10px;flex-wrap:wrap}.btn-main{border:0;border-radius:9px;padding:11px 16px;background:var(--navy);color:#fff;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}.btn-quiet{padding:11px 16px;color:var(--muted);text-decoration:none}</style>
<form class="form-card" method="POST" action="{{ route('maintenance.store') }}">
    @csrf
    <h1>Ripoti tatizo la nyumba</h1>
    <p>Eleza tatizo kwa uwazi ili mmiliki aweze kupanga matengenezo.</p>
    <div class="field"><label for="lease_id">Nyumba unayopangisha</label><select name="lease_id" id="lease_id" required><option value="">Chagua nyumba</option>@foreach($leases as $lease)<option value="{{ $lease->id }}" @selected(old('lease_id') == $lease->id)>{{ $lease->property?->title }} — {{ $lease->property?->location }}</option>@endforeach</select>@error('lease_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="subject">Tatizo ni nini?</label><input id="subject" name="subject" maxlength="160" value="{{ old('subject') }}" placeholder="Mfano: Bomba la maji linavuja" required>@error('subject')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="description">Maelezo</label><textarea id="description" name="description" maxlength="5000" placeholder="Eleza lilipo tatizo na muda lilipoanza…" required>{{ old('description') }}</textarea><small>Usiweke taarifa nyeti kama nywila au namba za siri.</small>@error('description')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="priority">Uharaka</label><select id="priority" name="priority" required><option value="low" @selected(old('priority') === 'low')>Si la haraka</option><option value="normal" @selected(old('priority', 'normal') === 'normal')>Kawaida</option><option value="urgent" @selected(old('priority') === 'urgent')>Haraka — linaathiri usalama au matumizi muhimu</option></select>@error('priority')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="actions"><button class="btn-main" type="submit">Tuma ombi</button><a class="btn-quiet" href="{{ route('maintenance.index') }}">Ghairi</a></div>
</form>
@if($leases->isEmpty())<div class="form-card" style="margin-top:14px;color:var(--muted)">Huna mkataba hai uliounganishwa na akaunti hii. Wasiliana na msimamizi ili akague taarifa za mkataba wako.</div>@endif
@endsection
