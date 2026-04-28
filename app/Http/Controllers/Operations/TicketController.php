<?php

namespace App\Http\Controllers\Operations;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['assignedTo', 'createdBy'])->latest();

        // Filter: My Tickets (assigned to current user)
        if ($request->has('my_tickets')) {
            $query->where('assigned_to', Auth::id());
        }

        // Filter: New / Triage (new or assigned status)
        if ($request->has('new_triage')) {
            $query->whereIn('status', [Ticket::STATUS_NEW, Ticket::STATUS_ASSIGNED]);
        }

        // Filter: Critical (critical severity only)
        if ($request->has('critical')) {
            $query->where('severity', Ticket::SEVERITY_CRITICAL);
        }

        // Filter: SLA Breached (overdue and not closed)
        if ($request->has('sla_breached')) {
            $query->where('sla_due_at', '<', now())
                ->whereNotIn('status', [Ticket::STATUS_CLOSED, Ticket::STATUS_RESOLVED]);
        }

        // Filter: Closed History
        if ($request->has('closed')) {
            $query->where('status', Ticket::STATUS_CLOSED);
        }

        // Filter: All Open (default - exclude closed)
        if (!$request->has('closed') && !$request->hasAny(['my_tickets', 'new_triage', 'critical', 'sla_breached'])) {
            $query->whereNotIn('status', [Ticket::STATUS_CLOSED]);
        }

        // Additional filters from query params
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->severity) {
            $query->where('severity', $request->severity);
        }

        $tickets = $query->paginate(20);

        // Get counts for filter badges
        $counts = [
            'all_open' => Ticket::whereNotIn('status', [Ticket::STATUS_CLOSED])->count(),
            'my_tickets' => Ticket::where('assigned_to', Auth::id())->count(),
            'new_triage' => Ticket::whereIn('status', [Ticket::STATUS_NEW, Ticket::STATUS_ASSIGNED])->count(),
            'critical' => Ticket::where('severity', Ticket::SEVERITY_CRITICAL)
                ->whereNotIn('status', [Ticket::STATUS_CLOSED])->count(),
            'sla_breached' => Ticket::where('sla_due_at', '<', now())
                ->whereNotIn('status', [Ticket::STATUS_CLOSED, Ticket::STATUS_RESOLVED])->count(),
            'closed' => Ticket::where('status', Ticket::STATUS_CLOSED)->count(),
        ];

        return view('operations.tickets.index', compact('tickets', 'counts'));
    }

    public function show($id)
    {
        $ticket = Ticket::with(['alerts', 'comments.user', 'activities.user', 'assignedTo', 'observables'])->findOrFail($id);
        $users = User::all(); // For reassignment dropdown
        $playbooks = \App\Models\Playbook::where('status', true)->get();
        return view('operations.tickets.show', compact('ticket', 'users', 'playbooks'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'status' => 'nullable|in:new,assigned,investigation,containment,resolved,closed,false_positive',
            'assigned_to' => 'nullable|exists:users,id',
            'resolution' => 'nullable|string'
        ]);

        // Capture previous state for logging
        $oldStatus = $ticket->status;

        $ticket->update($request->only(['status', 'assigned_to', 'resolution']));

        if ($request->status && $request->status !== $oldStatus) {
            $this->logActivity($ticket, 'status_change', $oldStatus, $request->status);

            if ($request->status === 'closed' || $request->status === 'resolved') {
                $ticket->update(['closed_at' => now()]);
            }
        }

        if ($request->assigned_to && $request->assigned_to != $ticket->getOriginal('assigned_to')) {
            $this->logActivity($ticket, 'assigned', null, null, ['assigned_to' => $request->assigned_to]);
        }

        return redirect()->back()->with('status', 'Ticket updated.');
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate(['comment' => 'required|string']);

        $ticket = Ticket::findOrFail($id);
        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $request->comment
        ]);

        return redirect()->back()->with('status', 'Comment added.');
    }

    protected function logActivity(Ticket $ticket, $action, $from = null, $to = null, $meta = [])
    {
        $ticket->activities()->create([
            'user_id' => Auth::id(),
            'action' => $action,
            'from_status' => $from,
            'to_status' => $to,
            'meta_json' => $meta
        ]);
    }
}
