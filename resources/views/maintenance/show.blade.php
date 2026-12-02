@extends('layouts.app')
@section('title', 'Ombi la matengenezo')
@section('page-title', 'Maelezo ya matengenezo')

@section('content')
@php
    $labels = ['open' => 'Jipya', 'in_progress' => 'Linaendelea', 'resolved' => 'Limetatuliwa', 'cancelled' => 'Limefutwa'];
    $canManage = auth()->user()->hasAnyRole(['admin', 'property_manager']) || (auth()->user()->hasRole('owner') && (int) $maintenanceRequest->lease?->property?->owner_id === (int) auth()->id());
@endphp
<style>.detail{max-width:760px;margin:auto;padding:24px;background:#fff;border:1px solid var(--border);border-radius:15px}.detail h1{font-size:22px;color:var(--navy);margin:10px 0}.detail p{line-height:1.7;color:#334155}.muted{color:var(--muted);font-size:13px}.badge{display:inline-block;padding:5px 10px;border-radius:20px;background:#eff6ff;color:#1e40af;font-size:12px;font-weight:800}.section{margin-top:22px;padding-top:18px;border-top:1px solid var(--border)}.field{margin:12px 0}.field label{display:block;font-size:13px;font-weight:700;margin-bottom:5px}.field select,.field textarea{width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font:inherit}.field textarea{min-height:100px}.btn-main{border:0;border-radius:8px;padding:10px 15px;background:var(--navy);color:#fff;font:inherit;font-weight:700;cursor:pointer}.response{padding:14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;white-space:pre-line}</style>
<article class="detail">
    <a class="muted" href="{{ route('maintenance.index') }}">← Maombi yote</a>
    <h1>{{ $maintenanceRequest->subject }}</h1>
    <span class="badge">{{ $labels[$maintenanceRequest->status] ?? $maintenanceRequest->status }}</span>
    <p class="muted" style="margin:10px 0 14px">{{ $maintenanceRequest->lease?->property?->title }} · {{ $maintenanceRequest->lease?->property?->location }} · {{ $maintenanceRequest->created_at?->format('d/m/Y H:i') }}</p>
    <p>{{ $maintenanceRequest->description }}</p>
    <p class="muted" style="margin-top:10px">Uharaka: {{ $maintenanceRequest->priority === 'urgent' ? 'Haraka' : ($maintenanceRequest->priority === 'low' ? 'Si ya haraka' : 'Kawaida') }}@if($canManage) · Mpangaji: {{ $maintenanceRequest->tenant?->name }}@endif</p>
    @if($maintenanceRequest->owner_response)<div class="section"><h2 style="font-size:16px;margin-bottom:9px">Jibu la mmiliki/msimamizi</h2><div class="response">{{ $maintenanceRequest->owner_response }}</div>@if($maintenanceRequest->resolved_at)<p class="muted" style="margin-top:8px">Limetatuliwa {{ $maintenanceRequest->resolved_at->format('d/m/Y H:i') }}</p>@endif</div>@endif
    @if($canManage && in_array($maintenanceRequest->status, ['open', 'in_progress'], true))
    <form class="section" method="POST" action="{{ route('maintenance.update', $maintenanceRequest) }}">@csrf @method('PUT')<h2 style="font-size:16px">Sasisha hatua</h2><div class="field"><label for="status">Hali</label><select id="status" name="status"><option value="in_progress" @selected($maintenanceRequest->status === 'in_progress')>Ninaanza kulishughulikia</option><option value="resolved">Tatizo limetatuliwa</option></select></div><div class="field"><label for="owner_response">Ujumbe kwa mpangaji</label><textarea id="owner_response" name="owner_response" maxlength="5000" placeholder="Eleza hatua iliyochukuliwa au lini fundi atafika…">{{ old('owner_response', $maintenanceRequest->owner_response) }}</textarea></div><button class="btn-main" type="submit">Hifadhi taarifa</button></form>
    @elseif(auth()->user()->hasRole('tenant') && $maintenanceRequest->status === 'open')
    <form class="section" method="POST" action="{{ route('maintenance.cancel', $maintenanceRequest) }}" onsubmit="return confirm('Una uhakika unataka kufuta ombi hili?')">@csrf @method('PUT')<button class="btn-main" type="submit">Futa ombi</button></form>
    @endif
</article>
@endsection
