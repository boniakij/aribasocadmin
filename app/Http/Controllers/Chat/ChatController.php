<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    // Helper to start chat from Ticket/Alert context
    // Helper to start chat from Ticket/Alert context
    public function start(Request $request)
    {
        $type = $request->query('type'); // 'ticket', 'alert', 'user'
        $id = $request->query('id');

        if (!$type || !$id) {
            return redirect()->route('chat.index');
        }

        $conversation = null;

        // 1. Ticket War Room
        if ($type === 'ticket') {
            $ticket = \App\Models\Ticket::findOrFail($id);

            // Check if exists
            $conversation = Conversation::where('type', 'ticket')
                ->whereJsonContains('metadata->ticket_id', (string) $id)
                ->first();

            if (!$conversation) {
                // Create
                $conversation = Conversation::create([
                    'type' => 'ticket',
                    'title' => "War Room: #{$ticket->ticket_no}",
                    'created_by' => Auth::id(),
                    'metadata' => ['ticket_id' => $id]
                ]);

                // Add Creator
                $conversation->participants()->attach(Auth::id(), ['role' => 'admin']);

                // Add Ticket Owner if different
                if ($ticket->assigned_to && $ticket->assigned_to != Auth::id()) {
                    $conversation->participants()->attach($ticket->assigned_to, ['role' => 'member']);
                }
            }
        }

        // 2. Direct Chat
        if ($type === 'user') {
            $otherUser = \App\Models\User::findOrFail($id);
            $myId = Auth::id();

            // Check if direct convo exists 
            // (Logic: type=direct, participants has A and B, total 2)
            $conversation = Conversation::where('type', 'direct')
                ->whereHas('participants', function ($q) use ($myId) {
                    $q->where('user_id', $myId); })
                ->whereHas('participants', function ($q) use ($otherUser) {
                    $q->where('user_id', $otherUser->id); })
                ->first();

            if (!$conversation) {
                $conversation = Conversation::create([
                    'type' => 'direct',
                    'created_by' => $myId,
                    'title' => $otherUser->name
                ]);
                $conversation->participants()->attach($myId, ['role' => 'owner']);
                $conversation->participants()->attach($otherUser->id, ['role' => 'member']);
            }
        }

        // Ensure participation
        if ($conversation && !$conversation->participants()->where('user_id', Auth::id())->exists()) {
            $conversation->participants()->attach(Auth::id(), ['role' => 'member']);
        }

        return redirect()->route('chat.index', ['conversation_id' => $conversation->id ?? null]);
    }
}
