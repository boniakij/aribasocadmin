<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\RiskScoringService;
use App\Models\Ticket;
use App\Models\Alert;

class DashboardController extends Controller
{
    protected RiskScoringService $riskService;

    public function __construct(RiskScoringService $riskService)
    {
        $this->riskService = $riskService;
    }

    public function index()
    {
        // 1. Risk calculation is now handled by the scheduled job (risk:calculate)
        // $this->riskService->calculateAgentRisk();

        $user = Auth::user();
        $isL1Analyst = $user->hasRole('L1_ANALYST') || $user->hasRole('L1_Analyst');

        // 2. Fetch Data based on role
        if ($isL1Analyst) {
            // L1 Analyst sees only their assigned items
            $openTickets = Ticket::where('assigned_to', $user->id)
                ->where('status', '!=', 'closed')
                ->count();
            $closedTickets = Ticket::where('assigned_to', $user->id)
                ->where('status', 'closed')
                ->count();
            $criticalAlerts = Alert::where('assigned_to', $user->id)
                ->where('severity', 'critical')
                ->count();
            $myAlerts = Alert::where('assigned_to', $user->id)
                ->whereNull('status')
                ->orWhere('status', 'assigned')
                ->count();
            $unassignedAlerts = 0; // L1 can't see unassigned
            $latestAlerts = Alert::where('assigned_to', $user->id)
                ->with('assignedTo')
                ->latest()
                ->take(10)
                ->get();
        } else {
            // Admin/Manager sees everything
            $stats = \Illuminate\Support\Facades\Cache::remember('dashboard.stats.admin', 60, function () {
                return [
                    'open' => \App\Models\Ticket::where('status', '!=', 'closed')->count(),
                    'closed' => \App\Models\Ticket::where('status', 'closed')->count(),
                    'critical' => \App\Models\Ticket::where('severity', 'critical')->where('status', '!=', 'closed')->count(),
                    'my_alerts' => \App\Models\Alert::where('assigned_to', \Illuminate\Support\Facades\Auth::id())->count(),
                    'unassigned' => \App\Models\Alert::whereNull('assigned_to')->count(),
                ];
            });

            $openTickets = $stats['open'];
            $closedTickets = $stats['closed'];
            $criticalAlerts = $stats['critical'];
            $myAlerts = $stats['my_alerts'];
            $unassignedAlerts = $stats['unassigned'];

            $latestAlerts = \App\Models\Alert::with('assignedTo')->latest()->take(10)->get(); // Real-time list not cached
        }

        $activeAgents = \App\Models\Agent::count();
        $highRiskAgents = $this->riskService->getHighRiskAgents();

        return view('dashboard', compact(
            'openTickets',
            'closedTickets',
            'criticalAlerts',
            'activeAgents',
            'highRiskAgents',
            'latestAlerts',
            'unassignedAlerts',
            'myAlerts',
            'isL1Analyst'
        ));
    }
}
