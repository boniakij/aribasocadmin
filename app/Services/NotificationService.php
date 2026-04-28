<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * Create a notification for a user
     */
    public function create(
        User|int $user,
        string $type,
        string $title,
        string $message,
        ?array $data = null,
        ?string $link = null
    ): Notification {
        $userId = $user instanceof User ? $user->id : $user;

        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'link' => $link,
        ]);
    }

    /**
     * Create notification for multiple users
     */
    public function createForUsers(
        array $userIds,
        string $type,
        string $title,
        string $message,
        ?array $data = null,
        ?string $link = null
    ): void {
        foreach ($userIds as $userId) {
            $this->create($userId, $type, $title, $message, $data, $link);
        }
    }

    /**
     * Get user's notifications
     */
    public function getUserNotifications(int $userId, int $limit = 10): Collection
    {
        return Notification::where('user_id', $userId)
            ->recent()
            ->limit($limit)
            ->get();
    }

    /**
     * Get user's notifications (Paginated)
     */
    public function getUserNotificationsPaginated(int $userId, int $perPage = 10)
    {
        return Notification::where('user_id', $userId)
            ->recent()
            ->paginate($perPage);
    }

    /**
     * Get unread count for user
     */
    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->unread()
            ->count();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId): bool
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        return false;
    }

    /**
     * Mark all user notifications as read
     */
    public function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->unread()
            ->update(['read_at' => now()]);
    }

    /**
     * Delete old read notifications
     */
    public function cleanupOldNotifications(int $daysOld = 30): int
    {
        return Notification::read()
            ->where('created_at', '<', now()->subDays($daysOld))
            ->delete();
    }

    // Notification Type Helpers

    public function notifyAlertCreated(User $user, $alert): Notification
    {
        return $this->create(
            $user,
            'alert_created',
            'New Alert Received',
            "Alert from {$alert->agent_name}: {$alert->description}",
            ['alert_id' => $alert->id, 'severity' => $alert->severity],
            route('alerts.all')
        );
    }

    public function notifyTicketAssigned(User $user, $ticket): Notification
    {
        return $this->create(
            $user,
            'ticket_assigned',
            'Ticket Assigned to You',
            "Ticket #{$ticket->ticket_no}: {$ticket->title}",
            ['ticket_id' => $ticket->id, 'severity' => $ticket->severity],
            route('operations.tickets.show', $ticket->id)
        );
    }

    public function notifySLABreach(User $user, $ticket): Notification
    {
        return $this->create(
            $user,
            'sla_breach',
            'SLA Breach Warning',
            "Ticket #{$ticket->ticket_no} has breached SLA deadline",
            ['ticket_id' => $ticket->id],
            route('operations.tickets.show', $ticket->id)
        );
    }

    public function notifyTicketUpdated(User $user, $ticket, string $action): Notification
    {
        return $this->create(
            $user,
            'ticket_updated',
            'Ticket Updated',
            "Ticket #{$ticket->ticket_no} status changed to: {$action}",
            ['ticket_id' => $ticket->id, 'action' => $action],
            route('operations.tickets.show', $ticket->id)
        );
    }
}
