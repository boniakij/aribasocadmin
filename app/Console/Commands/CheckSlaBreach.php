<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckSlaBreach extends Command
{
    protected $signature = 'tickets:check-sla';
    protected $description = 'Check for SLA breaches and mark tickets accordingly';

    public function handle()
    {
        $now = now();
        $this->info("Checking for SLA breaches at {$now}...");

        $overdueTickets = \App\Models\Ticket::where('status', '!=', 'closed')
            ->where('sla_due_at', '<', $now)
            ->where('sla_breached', false)
            ->get();

        $count = $overdueTickets->count();

        if ($count === 0) {
            $this->info("No new SLA breaches found.");
            return;
        }

        foreach ($overdueTickets as $ticket) {
            $ticket->update(['sla_breached' => true]);

            // Log Activity
            $ticket->activities()->create([
                'user_id' => null, // System
                'action' => 'sla_breached',
                'meta_json' => json_encode(['breached_at' => $now->toIso8601String()]),
            ]);

            $this->error("Ticket #{$ticket->ticket_no} marked as BREACHED.");
        }

        $this->info("Marked {$count} tickets as breached.");
    }
}
