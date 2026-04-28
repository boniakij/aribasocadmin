<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TicketPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view tickets');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('view tickets');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('SOC_ADMIN') || $user->hasRole('L1_ANALYST');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        // Admins and Managers can always update
        if ($user->hasRole(['SOC_ADMIN', 'SOC_MANAGER'])) {
            return true;
        }

        // Analysts can update if assigned to them or unassigned
        return $ticket->assigned_to === null || $ticket->assigned_to === $user->id;
    }

    public function escalate(User $user, Ticket $ticket): bool
    {
        // L1 can escalate to L2
        if ($user->hasRole('L1_ANALYST') && $ticket->escalation_level === 'l1') {
            return true;
        }
        // L2 can escalate to L3
        if ($user->hasRole('L2_ANALYST') && $ticket->escalation_level === 'l2') {
            return true;
        }

        return $user->hasRole(['SOC_ADMIN', 'SOC_MANAGER']);
    }

    public function resolve(User $user, Ticket $ticket): bool
    {
        return $user->hasRole(['SOC_ADMIN', 'SOC_MANAGER', 'L3_ANALYST']);
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return $user->hasRole(['SOC_ADMIN', 'SOC_MANAGER', 'L3_ANALYST']);
    }
}
