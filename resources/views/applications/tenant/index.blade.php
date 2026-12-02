@extends('layouts.app')
@section('title', 'Maombi Yangu')
@section('page-title', 'Maombi Yangu')

@push('styles')
<style>
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph h1{font-size:20px;font-weight:800;margin:0 0 3px}
    .ph p{font-size:13px;color:var(--muted);margin:0}

    /* Status tabs */
    .stabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap}
    .stab{display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;border:1.5px solid var(--border);background:#fff;color:var(--muted);transition:all .15s;text-decoration:none}
    .stab:hover{border-color:var(--navy);color:var(--ink)}
    .stab.active{background:var(--navy);color:#fff;border-color:var(--navy)}

    /* Cards */
    .app-list{display:flex;flex-direction:column;gap:11px}
    .acard{background:#fff;border:1px solid var(--border);border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;transition:box-shadow .18s,transform .15s;position:relative}
    .acard:hover{box-shadow:0 8px 24px rgba(16,34,56,.08);transform:translateY(-1px)}
    .acard.pending{border-left:3px solid #d97706}
    .acard.approved{border-left:3px solid #16a34a}
    .acard.rejected,.acard.cancelled{border-left:3px solid #dc2626}
    .adot{width:10px;height:10px;border-radius:50%;flex:0 0 10px}
    .adot.pending{background:#d97706}
    .adot.approved{background:#16a34a}
    .adot.rejected,.adot.cancelled{background:#dc2626}
    .ainfo{flex:1;min-width:0}
    .aprop{font-size:15px;font-weight:800;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px}
    .ameta{font-size:12px;color:var(--muted);display:flex;flex-wrap:wrap;gap:8px}
    .aright{display:flex;align-items:center;gap:10px;flex-shrink:0}
    .abadge{padding:4px 10px;border-radius:50rem;font-size:11.5px;font-weight:700}
    .abadge.pending{background:#fef3c7;color:#92400e}
    .abadge.approved{background:#dcfce7;color:#166534}
    .abadge.rejected{background:#fee2e2;color:#991b1b}
    .abadge.cancelled{background:#f1f5f9;color:var(--muted)}

    /* Buttons */
    .btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;border:none;font:700 13px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s;white-space:nowrap}
    .btn svg{width:13px;height:13px}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}
    .btn-out{background:#fff;color:var(--ink);border:1.5px solid var(--border)} .btn-out:hover{border-color:var(--navy)}
    .btn-red{background:#fee2e2;color:#991b1b;border:1px solid #fecaca} .btn-red:hover{background:#fecaca}

    .empty{text-align:center;padding:52px 24px;background:#fff;border:1px dashed var(--border);border-radius:14px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px;margin-bottom:20px}
    .pg{margin-top:22px;display:flex;justify-content:center}

    @media(max-width:640px){.aright{flex-wrap:wrap}}
</style>
@endpush

@section('content')
<div class="ph">
    <div>
        <h1>📄 Maombi Yangu</h1>
        <p>Maombi {{ $applications->total() }} yote ya upangaji</p>
    </div>
    <a href="{{ route('public.properties') }}" class="btn btn-navy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Tafuta Mali
    </a>
</div>

@forelse($applications as $application)
<div class="app-list">
    <div class="acard {{ $application->status }}">
        <div class="adot {{ $application->status }}"></div>
        <div class="ainfo">
            <div class="aprop">{{ $application->property->title ?? '—' }}</div>
            <div class="ameta">
                <span>📍 {{ $application->property->location ?? '—' }}</span>
                <span>💰 TZS {{ number_format((float)($application->property->price ?? 0), 0, '.', ',') }}/mwezi</span>
                <span>📅 {{ $application->applied_at?->format('d M Y') ?? $application->created_at?->format('d M Y') }}</span>
            </div>
        </div>
        <div class="aright">
            @switch($application->status)
                @case('pending')   <span class="abadge pending">⏳ Inasubiri</span> @break
                @case('approved')  <span class="abadge approved">✅ Imekubaliwa</span> @break
                @case('rejected')  <span class="abadge rejected">❌ Imekataliwa</span> @break
                @case('cancelled') <span class="abadge cancelled">🚫 Imefutwa</span> @break
            @endswitch
            <a href="{{ route('applications.show', $application) }}" class="btn btn-out">Angalia</a>
            @if($application->status === 'pending')
                <form method="POST" action="{{ route('applications.cancel', $application) }}" onsubmit="return confirm('Futa ombi hili?')">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-red">Futa</button>
                </form>
            @endif
            @if($application->status === 'approved' && $application->lease)
                <a href="{{ route('leases.show', $application->lease) }}" class="btn btn-navy">📋 Mkataba</a>
            @endif
        </div>
    </div>
</div>
@empty
<div class="empty">
    <div class="empty-icon">📭</div>
    <h3>Hakuna Maombi Bado</h3>
    <p>Tafuta mali unayoipenda kisha tuma ombi la upangaji — ni haraka na rahisi.</p>
    <a href="{{ route('public.properties') }}" class="btn btn-navy">Tafuta Mali Sasa</a>
</div>
@endforelse

@if($applications->hasPages())<div class="pg">{{ $applications->links() }}</div>@endif
@endsection
