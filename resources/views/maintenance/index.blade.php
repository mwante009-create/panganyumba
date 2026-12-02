@extends('layouts.app')
@section('title', 'Matengenezo')
@section('page-title', 'Matengenezo')

@section('content')
<style>
    .mh{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:20px}.mh h1{font-size:22px;color:var(--navy)}.mh p{color:var(--muted);font-size:13px;margin-top:4px}.btn-main{display:inline-flex;align-items:center;justify-content:center;padding:10px 15px;border-radius:9px;background:var(--navy);color:#fff;text-decoration:none;font-weight:700;font-size:13px}.mr-list{display:grid;gap:12px}.mr-card{display:block;padding:17px;background:#fff;border:1px solid var(--border);border-radius:13px;text-decoration:none;color:inherit}.mr-card:hover{border-color:var(--gold);box-shadow:0 7px 22px #10223810}.mr-top{display:flex;justify-content:space-between;gap:10px;align-items:center}.mr-title{font-weight:800;color:var(--navy)}.mr-meta{font-size:12px;color:var(--muted);margin-top:7px}.mr-desc{font-size:13px;line-height:1.6;margin-top:9px;color:#334155}.pill{display:inline-block;padding:4px 9px;border-radius:30px;background:#eff6ff;color:#1e40af;font-size:11px;font-weight:800}.pill.urgent{background:#fef2f2;color:#991b1b}.empty{padding:40px 20px;background:#fff;border:1px dashed var(--border);border-radius:14px;text-align:center}.empty p{color:var(--muted);margin:8px 0 16px}
</style>
<div class="mh"><div><h1>🔧 Matengenezo ya nyumba</h1><p>Ripoti tatizo na ufuatilie hatua zinazochukuliwa.</p></div>
@if(auth()->user()->hasRole('tenant'))<a class="btn-main" href="{{ route('maintenance.create') }}">+ Ripoti tatizo</a>@endif
</div>
<div class="mr-list">
@forelse($requests as $item)
    <a class="mr-card" href="{{ route('maintenance.show', $item) }}">
        <div class="mr-top"><span class="mr-title">{{ $item->subject }}</span><span class="pill {{ $item->priority === 'urgent' ? 'urgent' : '' }}">{{ $item->status === 'open' ? 'JIPYA' : ($item->status === 'in_progress' ? 'LINAENDELEA' : ($item->status === 'resolved' ? 'LIMETATULIWA' : 'LIMEFUTWA')) }}</span></div>
        <div class="mr-meta">{{ $item->lease?->property?->title }} · {{ $item->lease?->property?->location }} · {{ $item->created_at?->format('d/m/Y H:i') }} @if(!auth()->user()->hasRole('tenant')) · {{ $item->tenant?->name }} @endif</div>
        <p class="mr-desc">{{ \Illuminate\Support\Str::limit($item->description, 190) }}</p>
    </a>
@empty
    <div class="empty"><strong>Hakuna maombi ya matengenezo bado.</strong><p>Ukiwa na tatizo la nyumba, ripoti hapa ili mmiliki alifuatilie.</p>@if(auth()->user()->hasRole('tenant'))<a class="btn-main" href="{{ route('maintenance.create') }}">Ripoti tatizo</a>@endif</div>
@endforelse
</div>
<div style="margin-top:18px">{{ $requests->links() }}</div>
@endsection
