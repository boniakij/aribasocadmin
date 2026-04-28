<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\User;
use App\Models\Ticket;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WazuhAlertController extends Controller
{
    /**
     * Display all alerts (Manager/Admin view)
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Alert::class);

        $query = Alert::with(['agent', 'assignedTo']);

        // Filter by severity
        if ($request->filled('severity')) {
            if (is_array($request->severity)) {
                $query->whereIn('severity', $request->severity);
            } else {
                $query->where('severity', $request->severity);
            }
        }

        // Filter by rule_id
        if ($request->filled('rule_id')) {
            $query->where('rule_id', $request->rule_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by agent
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        // Filter by time range
        if ($request->filled('time_range')) {
            $range = $request->time_range;
            $query->where('created_at', '>=', match ($range) {
                '1h' => now()->subHour(),
                '6h' => now()->subHours(6),
                '24h' => now()->subDay(),
                '7d' => now()->subDays(7),
                default => now()->subDay(),
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('rule_id', 'like', "%{$search}%")
                    ->orWhere('src_ip', 'like', "%{$search}%")
                    ->orWhere('dst_ip', 'like', "%{$search}%");
            });
        }

        // Sort
        $query->latest();

        $alerts = $query->paginate(50);

        // JSON Response for Polling
        if ($request->wantsJson()) {
            return response()->json($alerts);
        }

        // Get statistics
        $stats = [
            'total' => Alert::count(),
            'new' => Alert::where('status', 'new')->count(),
            'critical' => Alert::where('severity', 'critical')->count(),
            'unassigned' => Alert::whereNull('assigned_to')->count(),
        ];

        return view('wazuh.alerts.index', compact('alerts', 'stats'));
    }

    /**
     * Display alerts assigned to current user (L1 Analyst view)
     */
    public function myAlerts(Request $request)
    {
        $query = Alert::with(['agent', 'assignedTo'])
            ->where('assigned_to', Auth::id());

        // Apply same filters as index
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $query->latest();

        $alerts = $query->paginate(50);

        if ($request->wantsJson()) {
            return response()->json($alerts);
        }

        $stats = [
            'total' => Alert::where('assigned_to', Auth::id())->count(),
            'new' => Alert::where('assigned_to', Auth::id())->where('status', 'new')->count(),
            'critical' => Alert::where('assigned_to', Auth::id())->where('severity', 'critical')->count(),
        ];

        return view('wazuh.alerts.my', compact('alerts', 'stats'));
    }

    /**
     * Display the specified alert
     */
    public function show(Request $request, Alert $alert)
    {
        $this->authorize('view', $alert);

        $alert->load(['agent', 'assignedTo', 'tickets', 'tags', 'notes.user']);

        // Fetch correlated/related alerts (Same Rule or Same Agent/IP in +/- 1 hour)
        $related = Alert::where('id', '!=', $alert->id)
            ->where(function ($q) use ($alert) {
                $q->where('rule_id', $alert->rule_id)
                    ->orWhere('agent_id', $alert->agent_id)
                    ->orWhere('src_ip', $alert->src_ip);
            })
            ->whereBetween('created_at', [
                $alert->created_at->subHours(1),
                $alert->created_at->addHours(1)
            ])
            ->limit(10)
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'alert' => $alert,
                'related' => $related
            ]);
        }

        return view('wazuh.alerts.show', compact('alert', 'related'));
    }

    /**
     * Assign alert to analyst
     */
    public function assign(Request $request, Alert $alert)
    {
        $this->authorize('assign', $alert);

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $oldAssignedTo = $alert->assigned_to;

            $alert->update([
                'assigned_to' => $request->assigned_to,
                'status' => 'processed',
            ]);

            // Create audit log
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'assign',
                'auditable_type' => Alert::class,
                'auditable_id' => $alert->id,
                'old_values' => json_encode(['assigned_to' => $oldAssignedTo]),
                'new_values' => json_encode(['assigned_to' => $request->assigned_to]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Add note if provided
            if ($request->filled('note')) {
                $alert->notes()->create([
                    'user_id' => Auth::id(),
                    'note' => $request->note,
                ]);
            }

            // TODO: Send notification to assigned user

            DB::commit();

            return redirect()
                ->route('wazuh.alerts.show', $alert)
                ->with('success', 'Alert assigned successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wazuh: Alert assignment failed', [
                'alert_id' => $alert->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('wazuh.alerts.show', $alert)
                ->with('error', 'Assignment failed: ' . $e->getMessage());
        }
    }

    /**
     * Create ticket from alert
     */
    public function createTicket(Request $request, Alert $alert)
    {
        $this->authorize('createTicket', $alert);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'required|in:malware,bruteforce,policy,integrity,network,anomaly,other',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            // Generate ticket number
            $year = now()->year;
            $lastTicket = Ticket::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            $sequence = $lastTicket ? (int) substr($lastTicket->ticket_no, -6) + 1 : 1;
            $ticketNo = sprintf('ARIBA-%d-%06d', $year, $sequence);

            // Create ticket
            $ticket = Ticket::create([
                'ticket_no' => $ticketNo,
                'title' => $request->title ?? $alert->description,
                'severity' => $alert->severity,
                'status' => Ticket::STATUS_NEW,
                'category' => $request->category,
                'escalation_level' => 'l1',
                'assigned_to' => $request->assigned_to,
                'created_by' => Auth::id(),
                'sla_due_at' => Ticket::calculateSlaDueAt($alert->severity),
                'summary' => "Created from Wazuh alert (Rule: {$alert->rule_id})",
            ]);

            // Link alert to ticket
            $ticket->alerts()->attach($alert->id);

            // Update alert status
            $alert->update(['status' => 'linked']);

            // Log activity
            $ticket->activities()->create([
                'user_id' => Auth::id(),
                'action' => 'created',
                'meta_json' => json_encode([
                    'source' => 'manual_from_alert',
                    'alert_id' => $alert->id,
                ]),
            ]);

            DB::commit();

            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', "Ticket {$ticketNo} created successfully");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wazuh: Ticket creation from alert failed', [
                'alert_id' => $alert->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('wazuh.alerts.show', $alert)
                ->with('error', 'Ticket creation failed: ' . $e->getMessage());
        }
    }
}
