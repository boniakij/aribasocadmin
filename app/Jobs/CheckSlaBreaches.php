<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class CheckSlaBreaches implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // 1. Find tickets breaching SLA (due_at < now, status != closed/resolved)
        $breached = Ticket::whereNotNull('sla_due_at')
            ->where('sla_due_at', '<', now())
            ->whereNotIn('status', ['closed', 'resolved', 'false_positive'])
            ->get();

        foreach ($breached as $ticket) {
            // Notify managers? 
            // For now, just log or escalate.
            // We could update escalation_level if not already upgraded.

            if ($ticket->escalation_level === 'l1') {
                $ticket->update(['escalation_level' => 'l2']);
                Log::info("Escalated Ticket #{$ticket->ticketNo} to L2 due to SLA breach.");

                // TODO: Send Notification to L2/Managers
            } elseif ($ticket->escalation_level === 'l2') {
                $ticket->update(['escalation_level' => 'l3']);
                Log::info("Escalated Ticket #{$ticket->ticketNo} to L3 due to SLA breach.");
            }
        }
    }
}
