<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Alert;
use Illuminate\Http\Request;

class AttackSurfaceController extends Controller
{
    public function index()
    {
        // Get all agents with their risk scores
        $agents = Agent::orderBy('risk_score', 'desc')->get();
        $isDummyData = false;

        if ($agents->isEmpty()) {
            $isDummyData = true;
            // Generate Realistic Dummy Data
            $agents = collect([
                (object) ['id' => 101, 'name' => 'srv-db-prod-01', 'ip_address' => '10.20.1.15', 'os_name' => 'Ubuntu 22.04 LTS', 'status' => 'active', 'risk_score' => 92, 'last_keepalive' => now()],
                (object) ['id' => 102, 'name' => 'workstation-ceo', 'ip_address' => '192.168.50.102', 'os_name' => 'Windows 11 Pro', 'status' => 'active', 'risk_score' => 78, 'last_keepalive' => now()->subMinutes(5)],
                (object) ['id' => 103, 'name' => 'fw-paloalto-edge', 'ip_address' => '172.16.0.1', 'os_name' => 'Linux (Hardened)', 'status' => 'active', 'risk_score' => 45, 'last_keepalive' => now()->subMinutes(1)],
                (object) ['id' => 104, 'name' => 'srv-web-legacy', 'ip_address' => '10.20.2.50', 'os_name' => 'Windows Server 2012 R2', 'status' => 'disconnected', 'risk_score' => 88, 'last_keepalive' => now()->subDays(2)],
                (object) ['id' => 105, 'name' => 'dev-macbook-pro', 'ip_address' => '192.168.50.155', 'os_name' => 'macOS Sonoma', 'status' => 'active', 'risk_score' => 12, 'last_keepalive' => now()->subMinutes(12)],
            ]);
        }

        // Calculate attack surface metrics
        $totalAgents = $agents->count();
        $activeAgents = $agents->where('status', 'active')->count();
        $offlineAgents = $agents->where('status', '!=', 'active')->count(); // Added calculation
        $highRiskAgents = $agents->where('risk_score', '>', 50)->count();

        // Get recent critical alerts (Dummy if needed)
        $criticalAlerts = Alert::where('severity', 'critical')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        if ($criticalAlerts->isEmpty() && $isDummyData) {
            $criticalAlerts = collect([
                (object) ['id' => 1, 'title' => 'Rootkit Detected: Possible Kernel Modification', 'severity' => 'critical', 'agent_name' => 'srv-db-prod-01', 'created_at' => now()->subMinutes(15), 'status' => 'open'],
                (object) ['id' => 2, 'title' => 'Unusual Outbound Traffic to Known Command & Control IP', 'severity' => 'critical', 'agent_name' => 'workstation-ceo', 'created_at' => now()->subHours(2), 'status' => 'investigating'],
                (object) ['id' => 3, 'title' => 'Multiple Failed Login Attempts (Brute Force)', 'severity' => 'high', 'agent_name' => 'srv-web-legacy', 'created_at' => now()->subHours(5), 'status' => 'resolved'],
            ]);
        }

        // Group agents by OS
        $agentsByOS = $agents->groupBy('os_name')->map(function ($group) {
            return $group->count();
        });

        // Calculate exposure score (simplified)
        $exposureScore = $totalAgents > 0
            ? round(($highRiskAgents / $totalAgents) * 100)
            : 0;

        return view('attack-surface.index', compact(
            'agents',
            'totalAgents',
            'activeAgents',
            'offlineAgents', // Added
            'highRiskAgents',
            'criticalAlerts',
            'agentsByOS',
            'exposureScore',
            'isDummyData'
        ));
    }
}
