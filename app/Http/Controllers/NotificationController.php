<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $notifications = Notification::query()
            ->where('user_id', $userId)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $unreadCount = Notification::query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markRead(
        Request $request,
        Notification $notification
    ): RedirectResponse {
        $this->authorizeNotification($request, $notification);

        $this->notificationService->markAsRead($notification);

        return back()->with(
            'success',
            'Notification imewekwa kama imesomwa.'
        );
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $this->notificationService->markAllAsRead(
            $request->user()
        );

        return back()->with(
            'success',
            'Notifications zote zimewekwa kama zimesomwa.'
        );
    }

    public function destroy(
        Request $request,
        Notification $notification
    ): RedirectResponse {
        $this->authorizeNotification($request, $notification);

        $notification->delete();

        return back()->with(
            'success',
            'Notification imefutwa.'
        );
    }

    private function authorizeNotification(
        Request $request,
        Notification $notification
    ): void {
        abort_unless(
            (int) $notification->user_id === (int) $request->user()->id,
            403
        );
    }
}
