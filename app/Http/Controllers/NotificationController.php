<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        $this->ensureOwnedByAuthenticatedUser($request, $notification);

        $notification->markAsRead();
        $url = $notification->data['url'] ?? route('notifications.index');

        return redirect($url);
    }

    public function markAsRead(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        $this->ensureOwnedByAuthenticatedUser($request, $notification);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        $this->ensureOwnedByAuthenticatedUser($request, $notification);
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }

    private function ensureOwnedByAuthenticatedUser(Request $request, DatabaseNotification $notification): void
    {
        if ((int) $notification->notifiable_id !== (int) $request->user()->id
            || $notification->notifiable_type !== $request->user()->getMorphClass()) {
            abort(403);
        }
    }
}
