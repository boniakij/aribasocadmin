<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class MonitorSlaBreaches implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Find tickets that are OPEN and SLA due date is past
        $breachedTickets = \App\Models\Ticket::breached()->get();

        foreach ($breachedTickets as $ticket) {
            $ticket->update(['status' => \App\Models\Ticket::STATUS_EXPIRED]);

            // Log Activity
            $ticket->activities()->create([
                'user_id' => 1, // System User
                'action' => 'status_change',
                'from_status' => 'new', // Approximate, we don't know exact previous state easily without tracking
                'to_status' => 'expired',
                'meta_json' => ['reason' => 'SLA Breach Auto-Expire'],
            ]);
        }
    }
}
