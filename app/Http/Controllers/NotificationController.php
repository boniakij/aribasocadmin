<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get user's notifications (for dropdown)
     */
    public function index(Request $request)
    {
        $unreadCount = $this->notificationService->getUnreadCount(Auth::id());

        if ($request->wantsJson()) {
            $notifications = $this->notificationService->getUserNotifications(
                Auth::id(),
                $request->get('limit', 10)
            );

            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount,
            ]);
        }

        $notifications = $this->notificationService->getUserNotificationsPaginated(
            Auth::id(),
            $request->get('limit', 10)
        );

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('status', 'Notification marked as read');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $count = $this->notificationService->markAllAsRead(Auth::id());

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count,
            ]);
        }

        return redirect()->back()->with('status', "{$count} notifications marked as read");
    }

    /**
     * Get unread count (for AJAX polling or initial page load)
     */
    public function unreadCount()
    {
        $count = $this->notificationService->getUnreadCount(Auth::id());

        return response()->json(['count' => $count]);
    }
}
