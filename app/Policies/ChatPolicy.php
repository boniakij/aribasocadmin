<?php

namespace App\Policies;

use App\Models\Chat\Conversation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChatPolicy
{
    use HandlesAuthorization;

    // View Conversation (Direct or Group)
    public function view(User $user, Conversation $conversation)
    {
        // Admin can see everything? Maybe strict participation is better.
        // For now: Must be a participant or Creator.
        // Public/Open channels? MVP is private groups.

        return $conversation->participants()->where('user_id', $user->id)->exists()
            || $conversation->created_by === $user->id
            || $user->hasRole('admin'); // Admin override
    }

    // Send Message
    public function sendMessage(User $user, Conversation $conversation)
    {
        // Must be a participant
        // Additional Roles: 'readonly' via Pivot?
        $participant = $conversation->participants()->where('user_id', $user->id)->first();

        if (!$participant && !$user->hasRole('admin')) {
            return false;
        }

        // Check if muted? (Optional)
        return true;
    }

    // Add Member
    public function addMember(User $user, Conversation $conversation)
    {
        // Managers, Admins, or Owner of the group
        if ($user->hasRole('admin'))
            return true;

        $participant = $conversation->participants()->where('user_id', $user->id)->first();

        if (!$participant)
            return false;

        return $participant->pivot->role === 'owner' || $participant->pivot->role === 'admin' || $user->hasRole('manager');
    }
}
