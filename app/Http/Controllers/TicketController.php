<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Alert;
use App\Models\User;
use App\Services\TicketService;
use App\Services\ThreatIntelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    protected TicketService $ticketService;
    protected ThreatIntelService $intelService;

    public function __construct(TicketService $ticketService, ThreatIntelService $intelService)
    {
        $this->ticketService = $ticketService;
        $this->intelService = $intelService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $query = Ticket::with(['assignedTo', 'createdBy']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('assigned_to')) {
            $request->assigned_to === 'me'
                ? $query->where('assigned_to', Auth::id())
                : $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->has('sla_breached')) {
            $query->where('sla_due_at', '<', now())->where('status', '!=', Ticket::STATUS_CLOSED);
        }

        $tickets = $query->latest()->paginate(20)->withQueryString();

        // Stats
        $counts = [
            'my_tickets' => Ticket::where('assigned_to', Auth::id())->where('status', '!=', 'closed')->count(),
            'sla_breached' => Ticket::where('sla_due_at', '<', now())->where('status', '!=', 'closed')->count()
        ];

        return view('tickets.index', compact('tickets', 'counts'));
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $ticket->load(['alerts', 'comments.user', 'activities.user', 'artifacts.uploader', 'observables']);
        // Added 'observables' load

        $users = User::all(); // For assignment dropdown
        $playbooks = \App\Models\Playbook::where('enabled', true)->get();

        return view('tickets.show', compact('ticket', 'users', 'playbooks'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Ticket::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'severity' => 'required|in:low,medium,high,critical',
            'category' => 'required|string',
            'description' => 'required|string',
        ]);

        $ticketNo = 'ARIBA-' . date('Y') . '-' . str_pad(Ticket::count() + 1, 6, '0', STR_PAD_LEFT);

        // Calculate SLA
        $slaHours = match ($request->severity) {
            'critical' => 4,
            'high' => 8,
            'medium' => 24,
            default => 72
        };

        $ticket = Ticket::create([
            'ticket_no' => $ticketNo,
            'title' => $validated['title'],
            'severity' => $validated['severity'],
            'category' => $validated['category'],
            'status' => Ticket::STATUS_NEW,
            'escalation_level' => 'l1',
            'summary' => $validated['description'],
            'created_by' => Auth::id(),
            'sla_due_at' => now()->addHours($slaHours),
        ]);

        $ticket->activities()->create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'to_status' => 'new',
            'meta_json' => ['source' => 'manual']
        ]);

        // Auto-Extract IOCs
        $this->intelService->extractAndScan($ticket->summary, $ticket->id);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        // Status Change
        if ($request->has('status') && $ticket->status !== $request->status) {
            $oldStatus = $ticket->status;
            $ticket->update(['status' => $request->status]);

            // Log Activity
            $ticket->activities()->create([
                'user_id' => Auth::id(),
                'action' => 'status_updated',
                'from_status' => $oldStatus,
                'to_status' => $request->status,
            ]);

            if ($request->status === Ticket::STATUS_CLOSED) {
                $ticket->update(['closed_at' => now()]);
            }
        }

        // Assignment
        if ($request->has('assigned_to') && $ticket->assigned_to != $request->assigned_to) {
            $ticket->update(['assigned_to' => $request->assigned_to]);

            // Create Notification for Assignee
            \App\Models\Notification::create([
                'user_id' => $request->assigned_to,
                'type' => 'info',
                'title' => 'Ticket Assigned',
                'message' => "You have been assigned ticket #{$ticket->ticket_no}",
                'link' => route('tickets.show', $ticket)
            ]);

            $ticket->activities()->create([
                'user_id' => Auth::id(),
                'action' => 'assigned',
                'meta_json' => ['assigned_to' => $request->assigned_to]
            ]);

            return back()->with('assignment_success', 'Ticket assigned successfully. Notification sent.');
        }

        // Escalation
        if ($request->has('escalation_level') && $ticket->escalation_level != $request->escalation_level) {
            $this->authorize('escalate', $ticket);
            $ticket->update(['escalation_level' => $request->escalation_level]);
            $ticket->activities()->create([
                'user_id' => Auth::id(),
                'action' => 'escalated',
                'meta_json' => ['level' => $request->escalation_level]
            ]);
        }

        return back()->with('success', 'Ticket updated.');
    }

    public function addComment(Request $request, Ticket $ticket)
    {
        $request->validate(['comment' => 'required|string']);

        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function uploadArtifact(Request $request, Ticket $ticket)
    {
        $request->validate([
            'artifact' => 'required|file|max:10240', // 10MB
            'description' => 'nullable|string'
        ]);

        $file = $request->file('artifact');
        $path = $file->store('artifacts/' . $ticket->id, 'public');

        $ticket->artifacts()->create([
            'uploaded_by' => Auth::id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'description' => $request->description
        ]);

        // Log Activity
        $ticket->activities()->create([
            'user_id' => Auth::id(),
            'action' => 'artifact_uploaded',
            'meta_json' => ['file' => $file->getClientOriginalName()]
        ]);

        return back()->with('success', 'Artifact uploaded successfully.');
    }

    public function deleteArtifact(Ticket $ticket, \App\Models\TicketArtifact $artifact)
    {
        if ($artifact->ticket_id !== $ticket->id) {
            abort(403);
        }

        $artifact->delete();

        return back()->with('success', 'Artifact removed.');
    }

    public function activities(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $ticket->load(['activities.user']);
        return view('tickets.activities', compact('ticket'));
    }

    public function addActivity(Request $request, Ticket $ticket)
    {
        $request->validate(['description' => 'required|string']);

        $ticket->activities()->create([
            'user_id' => Auth::id(),
            'action' => 'note_added',
            'meta_json' => ['note' => $request->description]
        ]);

        return back()->with('success', 'Activity logged.');
    }
}
