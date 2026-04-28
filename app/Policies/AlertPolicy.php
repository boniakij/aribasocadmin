<?php

namespace App\Policies;

use App\Models\Alert;
use App\Models\User;

class AlertPolicy
{
    /**
     * Determine if the user can view any alerts
     */
    public function viewAny(User $user): bool
    {
        // Manager and Admin can view all alerts
        return $user->hasAnyRole(['Admin', 'Manager', 'SOC_MANAGER', 'SUPERVISOR']);
    }

    /**
     * Determine if the user can view the alert
     */
    public function view(User $user, Alert $alert): bool
    {
        // L1 can only view alerts assigned to them
        if ($user->hasRole('L1_ANALYST') || $user->hasRole('L1_Analyst')) {
            return $alert->assigned_to === $user->id;
        }

        // Manager, L2, Admin can view all
        return true;
    }

    /**
     * Determine if the user can assign alerts
     */
    public function assign(User $user): bool
    {
        // Only Manager and Admin can assign
        return $user->hasAnyRole(['Admin', 'Manager', 'SOC_MANAGER', 'SUPERVISOR']);
    }

    /**
     * Determine if the user can create tickets from alerts
     */
    public function createTicket(User $user): bool
    {
        // Manager, L2, and Admin can create tickets
        return $user->hasAnyRole(['Admin', 'Manager', 'SOC_MANAGER', 'SUPERVISOR', 'L2_ANALYST', 'L2_Analyst']);
    }
}
