@extends('layouts.app')
@section('title', 'Taarifa')
@section('page-title', 'Taarifa')

@push('styles')
<style>
    .ph{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:22px}
    .ph h1{font-size:20px;font-weight:800;margin:0 0 3px} .ph p{font-size:13px;color:var(--muted);margin:0}

    /* Summary strip */
    .nstrip{display:flex;align-items:center;gap:14px;padding:13px 16px;background:#fff;border:1px solid var(--border);border-radius:11px;margin-bottom:20px;flex-wrap:wrap}
    .nstrip-item{display:flex;align-items:center;gap:7px;font-size:13.5px}
    .ndot-new{width:9px;height:9px;border-radius:50%;background:#2563eb;flex:0 0 9px}
    .ndot-read{width:9px;height:9px;border-radius:50%;background:var(--border);flex:0 0 9px}
    .nstrip-sep{color:var(--border)}
    .nval{font-weight:800;color:var(--ink)}

    /* Cards */
    .nlist{display:flex;flex-direction:column;gap:9px}
    .ncard{background:#fff;border:1px solid var(--border);border-radius:13px;padding:16px 18px;transition:box-shadow .15s}
    .ncard.unread{border-left:3px solid #2563eb;border-color:#bfdbfe;background:#f8fbff}
    .ncard:hover{box-shadow:0 6px 18px rgba(16,34,56,.07)}
    .ncard-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:9px}
    .ncard-left{display:flex;align-items:center;gap:9px;flex:1;min-width:0}
    .nbullet{width:8px;height:8px;border-radius:50%;flex:0 0 8px;margin-top:3px}
    .nbullet.unread{background:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
    .nbullet.read{background:#d1dbe5}
    .ntitle{font-size:14px;font-weight:700;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .nbadge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:50rem;font-size:11px;font-weight:700;flex-shrink:0}
    .nbadge.unread{background:#dbeafe;color:#1d4ed8}
    .nbadge.read{background:var(--soft);color:var(--muted)}
    .ntime{font-size:11.5px;color:var(--muted);flex-shrink:0;white-space:nowrap}
    .nmsg{font-size:13.5px;line-height:1.65;color:var(--muted);margin:0 0 12px}
    .ncard.unread .nmsg{color:#334155}
    .nactions{display:flex;flex-wrap:wrap;gap:7px;align-items:center}

    /* Buttons */
    .btn{display:inline-flex;align-items:center;gap:5px;padding:7px 12px;border-radius:7px;border:none;font:700 12.5px Inter,Arial,sans-serif;cursor:pointer;text-decoration:none;transition:background .15s;white-space:nowrap}
    .btn svg{width:13px;height:13px}
    .btn-navy{background:var(--navy);color:#fff} .btn-navy:hover{background:var(--gold)}
    .btn-green{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0} .btn-green:hover{background:#d1fae5}
    .btn-out{background:#fff;color:var(--muted);border:1.5px solid var(--border)} .btn-out:hover{color:var(--ink);border-color:var(--navy)}
    .btn-del{background:#fef2f2;color:#991b1b;border:1px solid #fecaca} .btn-del:hover{background:#fecaca}
    .btn-mark{background:#f0fdf4;color:#166534;border:1.5px solid var(--navy)} .btn-mark:hover{background:var(--navy);color:#fff}

    .empty{text-align:center;padding:52px 24px;background:#fff;border:1px dashed var(--border);border-radius:14px}
    .empty-icon{font-size:48px;margin-bottom:12px}
    .empty h3{font-size:17px;font-weight:800;margin-bottom:7px}
    .empty p{color:var(--muted);font-size:13.5px}
    .pg{margin-top:20px;display:flex;justify-content:center}
</style>
@endpush

@section('content')
<div class="ph">
    <div>
        <h1>🔔 Taarifa</h1>
        <p>Taarifa zote muhimu za mfumo — {{ $notifications->total() }} jumla</p>
    </div>
    @if($unreadCount > 0)
    <form action="{{ route('notifications.read-all') }}" method="POST">
        @csrf @method('PUT')
        <button type="submit" class="btn btn-mark">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Weka zote zimesomwa
        </button>
    </form>
    @endif
</div>

<div class="nstrip">
    <div class="nstrip-item"><div class="ndot-new"></div><span class="nval">{{ $unreadCount }}</span> mpya</div>
    <span class="nstrip-sep">|</span>
    <div class="nstrip-item"><div class="ndot-read"></div><span class="nval">{{ $notifications->total() - $unreadCount }}</span> zilizosomwa</div>
    <span class="nstrip-sep">|</span>
    <div class="nstrip-item" style="color:var(--muted)">{{ $notifications->total() }} jumla</div>
</div>

@forelse($notifications as $notification)
@php
    $isUnread = $notification->isUnread();
    $url = match($notification->related_type) {
        \App\Models\RentalApplication::class => route('applications.show', $notification->related_id),
        \App\Models\Lease::class             => route('leases.show',       $notification->related_id),
        \App\Models\Payment::class           => route('payments.show',     $notification->related_id),
        \App\Models\MaintenanceRequest::class => route('maintenance.show', $notification->related_id),
        default => null,
    };
@endphp
<div class="nlist">
    <article class="ncard {{ $isUnread ? 'unread' : '' }}">
        <div class="ncard-top">
            <div class="ncard-left">
                <div class="nbullet {{ $isUnread ? 'unread' : 'read' }}"></div>
                <span class="ntitle">{{ $notification->title }}</span>
                <span class="nbadge {{ $isUnread ? 'unread' : 'read' }}">{{ $isUnread ? '● Mpya' : '✓ Imesomwa' }}</span>
            </div>
            <time class="ntime">{{ $notification->created_at?->diffForHumans() }}</time>
        </div>
        <p class="nmsg">{{ $notification->message }}</p>
        <div class="nactions">
            @if($url)
                <a href="{{ $url }}" class="btn btn-navy">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Angalia
                </a>
            @endif
            @if($isUnread)
                <form action="{{ route('notifications.read', $notification) }}" method="POST" style="display:inline">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Imesomwa
                    </button>
                </form>
            @endif
            <form action="{{ route('notifications.destroy', $notification) }}" method="POST" onsubmit="return confirm('Futa?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-del">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    Futa
                </button>
            </form>
            <span style="margin-left:auto;font-size:11.5px;color:var(--muted)">{{ $notification->created_at?->format('d M Y, H:i') }}</span>
        </div>
    </article>
</div>
@empty
<div class="empty">
    <div class="empty-icon">🔔</div>
    <h3>Hakuna Taarifa</h3>
    <p>Taarifa mpya za maombi, mikataba na malipo zitaonekana hapa.</p>
</div>
@endforelse

@if($notifications->hasPages())
    <div class="pg">{{ $notifications->links() }}</div>
@endif
@endsection
