<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RiskScoringService;
use Illuminate\Support\Facades\Log;

class CalculateRiskScores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'risk:calculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate risk scores for all agents based on recent alerts';

    /**
     * Execute the console command.
     */
    public function handle(RiskScoringService $riskService)
    {
        $this->info('Starting risk score calculation...');
        Log::info('RiskScoring: Calculation started via command.');

        try {
            $riskService->calculateAgentRisk();
            $this->info('Risk scores updated successfully.');
            Log::info('RiskScoring: Calculation completed.');
        } catch (\Exception $e) {
            $this->error('Error calculating risk scores: ' . $e->getMessage());
            Log::error('RiskScoring: Failed.', ['error' => $e->getMessage()]);
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
