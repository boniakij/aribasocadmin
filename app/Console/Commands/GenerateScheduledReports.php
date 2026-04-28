<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateScheduledReports extends Command
{
    protected $signature = 'reports:generate-scheduled';
    protected $description = 'Generate and email scheduled reports';

    public function handle()
    {
        $this->info("Generating System Reports...");

        // PROTOTYPE: Generate Daily Report Logic
        // In a real system, we would iterate over a ScheduledReports table.
        // For this task, we assume a "Daily Operations Report".

        $start = now()->startOfDay();
        $end = now()->endOfDay();

        $stats = [
            'tickets_created' => \App\Models\Ticket::whereBetween('created_at', [$start, $end])->count(),
            'alerts_processed' => \App\Models\Alert::whereBetween('created_at', [$start, $end])->count(),
            'critical_tickets' => \App\Models\Ticket::whereBetween('created_at', [$start, $end])->where('severity', 'critical')->count(),
        ];

        $reportName = 'Daily_Report_' . now()->format('Y-m-d') . '.pdf';

        // Simulating PDF Generation & Email
        // Pdf::loadView(...) -> send(...) 

        \Log::info("Scheduled Report Generated: {$reportName}", $stats);
        $this->info("Report {$reportName} generated successfully (simulated).");
        $this->table(['Metric', 'Value'], [
            ['New Tickets', $stats['tickets_created']],
            ['Alerts', $stats['alerts_processed']],
            ['SLA Breaches', $stats['sla_breaches']],
        ]);
    }
}
