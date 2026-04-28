<?php

namespace App\Policies;

use App\Models\Agent;
use App\Models\User;

class AgentPolicy
{
    /**
     * Determine if the user can view any agents
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view agents
        return true;
    }

    /**
     * Determine if the user can view the agent
     */
    public function view(User $user, Agent $agent): bool
    {
        // All authenticated users can view individual agents
        return true;
    }

    /**
     * Determine if the user can sync agents
     */
    public function sync(User $user, Agent $agent): bool
    {
        // Only Admin and Manager can manually sync
        return $user->hasAnyRole(['Admin', 'Manager', 'SOC_MANAGER', 'SUPERVISOR']);
    }
}
