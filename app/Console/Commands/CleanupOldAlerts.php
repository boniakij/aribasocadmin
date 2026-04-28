<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupOldAlerts extends Command
{
    protected $signature = 'alerts:cleanup {--days=30 : Number of days to keep}';
    protected $description = 'Delete old alerts that are not linked to tickets';

    public function handle()
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $this->info("Cleaning up alerts older than {$days} days (before {$cutoff->toDateTimeString()})...");

        // Only delete alerts NOT linked to tickets to preserve evidence
        $query = \App\Models\Alert::where('created_at', '<', $cutoff)
            ->whereDoesntHave('tickets'); // Assumes 'tickets' relation exists

        $count = $query->count();

        if ($count > 0) {
            $query->delete(); // Soft delete if model has SoftDeletes, otherwise force
            $this->info("Deleted {$count} old alerts.");
            \Log::info("Alert Cleanup: Deleted {$count} alerts older than {$days} days.");
        } else {
            $this->info("No alerts found eligible for cleanup.");
        }
    }
}
