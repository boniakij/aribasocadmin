<?php

namespace App\Http\Controllers\Alerts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Alert;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AlertBoardController extends Controller
{
    public function index(Request $request)
    {
        $query = Alert::with(['assignedTo', 'source'])->latest('received_at');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->severity) {
            $query->where('severity', $request->severity);
        }

        if ($request->unassigned) {
            $query->whereNull('assigned_to');
        }

        $alerts = $query->paginate(20);

        // Fetch only L1 Analysts for assignment dropdown
        // Assuming role name is 'L1_ANALYST' or similar. 
        // If roles not seeded, we just show all users for now, or filter by a permission.
        // Let's assume we filter by role if possible, or all users.
        $analysts = User::role('L1_Analyst')->get(); // Requires Spatie permission trait on User
        // Fallback if role doesn't exist yet/strict check fails:
        if ($analysts->isEmpty()) {
            $analysts = User::all();
        }

        return view('alerts.all', compact('alerts', 'analysts'));
    }

    public function assign(Request $request, Alert $alert)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $previousUser = $alert->assignedTo ? $alert->assignedTo->name : 'Unassigned';
        $user = User::findOrFail($request->assigned_to);

        $alert->update([
            'assigned_to' => $user->id,
            'status' => 'assigned',
        ]);

        // Log to Activity/Audit (using global helper or creating a new record if AuditLog exists)
        // Creating a simple note on the alert itself if supported.
        // Or logging to system audit. For now, we'll maintain the alert's internal note/history if present.
        // Alert schema has `alert_notes`. Let's add a note.
        $alert->notes()->create([
            'user_id' => Auth::id(),
            'note' => "Assigned to {$user->name} (was {$previousUser}) by " . Auth::user()->name
        ]);

        return redirect()->back()->with('status', "Alert assigned to {$user->name}.");
    }

    public function escalate($id)
    {
        $alert = Alert::findOrFail($id);

        // Use TicketService to create ticket
        $ticketService = app(\App\Services\TicketService::class);
        $ticket = $ticketService->createTicket($alert);

        // Update alert status
        $alert->update(['status' => 'linked_to_ticket']);

        return redirect()->back()->with('status', "Alert escalated to Ticket #{$ticket->ticket_no}");
    }
}
