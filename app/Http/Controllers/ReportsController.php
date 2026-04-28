<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Ticket;
use App\Models\Alert;

class ReportsController extends Controller
{
    public function index()
    {
        // 1. Ticket Status Distribution
        $ticketStats = [
            'open' => Ticket::whereIn('status', ['new', 'assigned', 'investigation'])->count(),
            'closed' => Ticket::whereIn('status', ['resolved', 'closed', 'false_positive'])->count(),
            'escalated' => Ticket::whereIn('escalation_level', ['l2', 'l3'])->count()
        ];

        // 2. Alerts by Severity (Last 30 Days)
        $severityStats = Alert::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('severity, count(*) as count')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        // 3. Ticket Trend (Last 7 Days)
        $dates = collect(range(6, 0))->map(fn($days) => now()->subDays($days)->format('Y-m-d'));
        $ticketTrend = $dates->mapWithKeys(function ($date) {
            return [$date => Ticket::whereDate('created_at', $date)->count()];
        });

        return view('reports.index', compact('ticketStats', 'severityStats', 'ticketTrend'));
    }

    public function generate(Request $request)
    {
        $startDate = now()->startOfWeek();
        $endDate = now()->endOfWeek();
        $title = 'Weekly SOC Report';

        if ($request->range === 'month') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
            $title = 'Monthly SOC Report';
        } elseif ($request->range === 'day') {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
            $title = 'Daily Briefing';
        } elseif ($request->range === 'six_months') {
            $startDate = now()->subMonths(6);
            $endDate = now();
            $title = 'Semi-Annual SOC Review';
        } elseif ($request->range === 'year') {
            $startDate = now()->startOfYear();
            $endDate = now()->endOfYear();
            $title = 'Annual SOC Report';
        } elseif ($request->range === 'custom') {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
            $startDate = \Carbon\Carbon::parse($request->start_date)->startOfDay();
            $endDate = \Carbon\Carbon::parse($request->end_date)->endOfDay();
            $title = 'Custom SOC Report';
        }

        $tickets = Ticket::whereBetween('created_at', [$startDate, $endDate])->with(['assignedTo', 'alerts.agent', 'alerts.source'])->get();
        $alerts = Alert::whereBetween('created_at', [$startDate, $endDate])->where('severity', 'critical')->get();
        $shifts = \App\Models\ShiftLog::whereBetween('created_at', [$startDate, $endDate])->with('user')->get();

        // 1. Calculate MTTR (Mean Time To Resolve)
        $resolvedTickets = $tickets->where('status', 'resolved')->whereNotNull('closed_at');
        $totalResolutionTime = 0;
        foreach ($resolvedTickets as $ticket) {
            $totalResolutionTime += $ticket->created_at->diffInMinutes($ticket->closed_at);
        }
        $mttr = $resolvedTickets->count() > 0 ? round($totalResolutionTime / $resolvedTickets->count() / 60, 1) : 0; // Hours

        // 2. Top Attacked Assets
        $topAgents = $alerts->groupBy('agent_id')->map(function ($group) {
            return [
                'name' => $group->first()->agent->name ?? 'Unknown Agent',
                'ip' => $group->first()->agent->ip_address ?? 'N/A',
                'count' => $group->count()
            ];
        })->sortByDesc('count')->take(5);

        // 3. Top Attack Vectors
        $topRules = $alerts->groupBy('rule_id')->map(function ($group) {
            $rule = $group->first()->raw_json['rule'] ?? [];
            return [
                'id' => $rule['id'] ?? 'N/A',
                'description' => $rule['description'] ?? 'Unknown Rule',
                'count' => $group->count()
            ];
        })->sortByDesc('count')->take(5);

        $stats = [
            'total_tickets' => $tickets->count(),
            'resolved' => $tickets->where('status', 'resolved')->count(),
            'critical_alerts' => $alerts->count(),
            'open_tickets' => $tickets->whereIn('status', ['new', 'investigation', 'assigned'])->count(),
            'mttr_hours' => $mttr,
            'sla_breaches' => $tickets->where('sla_due_at', '<', now())->count()
        ];

        $data = compact('tickets', 'alerts', 'shifts', 'stats', 'topAgents', 'topRules', 'startDate', 'endDate', 'title');

        $pdf = Pdf::loadView('reports.pdf', $data);
        return $pdf->download('soc-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
