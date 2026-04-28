<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\RiskScoringService;
use Illuminate\Support\Facades\Log;

class CalculateRiskScores implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
    public function handle(RiskScoringService $riskService): void
    {
        Log::info('Job [CalculateRiskScores] started.');

        try {
            $riskService->calculateAgentRisk();
            Log::info('Job [CalculateRiskScores] completed successfully.');
        } catch (\Exception $e) {
            Log::error('Job [CalculateRiskScores] failed: ' . $e->getMessage());
        }
    }
}
