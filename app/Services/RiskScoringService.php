<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Alert;

class RiskScoringService
{
    public function calculateAgentRisk()
    {
        // Simple formula: Critical * 10 + High * 5 + Medium * 2
        // Update all agents

        $agents = Agent::whereHas('alerts')->get();
        foreach ($agents as $agent) {
            $score = 0;
            $alerts = $agent->alerts()
                ->where('created_at', '>=', now()->subHours(24))
                ->get();

            foreach ($alerts as $alert) {
                if ($alert->severity === 'critical')
                    $score += 10;
                if ($alert->severity === 'high')
                    $score += 5;
                if ($alert->severity === 'medium')
                    $score += 2;
                if ($alert->severity === 'low')
                    $score += 1;
            }

            // Normalize to 0-10 or just raw? Plan said 0-10.
            // Let's cap at 10.
            $normalized = min(10, $score / 10); // Example normalization

            $agent->update(['risk_score' => $normalized]);
        }
    }

    public function getHighRiskAgents($limit = 5)
    {
        return Agent::orderByDesc('risk_score')->limit($limit)->get();
    }
}
