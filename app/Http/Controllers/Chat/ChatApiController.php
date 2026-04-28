<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\Conversation;
use App\Models\Chat\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChatApiController extends Controller
{
    // GET /conversations
    public function conversations(Request $request)
    {
        $user = Auth::user();
        $conversations = Conversation::whereHas('participants', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->orWhere('created_by', $user->id)
            ->with(['participants.user', 'latestMessage'])
            ->latest('updated_at')
            ->paginate(20);

        return response()->json($conversations);
    }

    // GET /conversations/{id}/messages
    public function messages(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $messages = $conversation->messages()
            ->latest()
            ->paginate(50); // Reverse chronological for UI

        return response()->json($messages);
    }

    // POST /conversations/{id}/messages
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorize('sendMessage', $conversation);

        $validated = $request->validate([
            'body' => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:10240', // 10MB
        ]);

        if (empty($validated['body']) && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Empty message'], 422);
        }

        DB::beginTransaction();
        try {
            $message = $conversation->messages()->create([
                'user_id' => Auth::id(),
                'body' => $validated['body'] ?? '',
            ]);

            // Handle Attachment
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('chat_attachments/' . $conversation->id, 'public');

                $message->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size_bytes' => $file->getSize(),
                ]);
            }

            $conversation->touch(); // Update 'updated_at' to bump to top

            DB::commit();

            // Broadcast real-time event
            broadcast(new \App\Events\MessageSent($message))->toOthers();

            return response()->json($message->load(['user', 'attachments']));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to send'], 500);
        }
    }

    // Polling Endpoint: New Messages since ID
    public function poll(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $afterId = $request->query('after_id', 0);

        $messages = $conversation->messages()
            ->where('id', '>', $afterId)
            ->with(['user', 'attachments'])
            ->get();

        return response()->json($messages);
    }

    // LIST USERS for New Chat
    public function users(Request $request)
    {
        $users = User::where('id', '!=', Auth::id())
            ->select('id', 'name', 'email', 'profile_picture')
            ->limit(50)
            ->get()
            ->map(function ($u) {
                $u->role_name = $u->roles->pluck('name')->join(', ');
                return $u;
            });

        return response()->json($users);
    }

    // GET CONTEXT (Ticket/Alert details)
    public function context(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $context = [];
        if ($conversation->type === 'ticket' && !empty($conversation->metadata['ticket_id'])) {
            $ticket = \App\Models\Ticket::find($conversation->metadata['ticket_id']);
            if ($ticket) {
                $context['type'] = 'ticket';
                $context['data'] = $ticket;
                $ticket->load('assignedAgent');
            }
        }

        return response()->json($context);
    }

    // CREATE NEW CONVERSATION (Group)
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:direct,group',
            'title' => 'nullable|string|max:100',
            'limit' => 'nullable|integer|min:1|max:50', // for direct chat existing checks
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id'
        ]);

        $user = Auth::user();

        // 1. DIRECT Chat Logic (Find existing or create)
        if ($request->type === 'direct') {
            $otherUserId = $request->participants[0];
            // Check for existing direct chat between these two
            $existing = Conversation::where('type', 'direct')
                ->whereHas('participants', fn($q) => $q->where('user_id', $user->id))
                ->whereHas('participants', fn($q) => $q->where('user_id', $otherUserId))
                ->first();

            if ($existing)
                return response()->json($existing);

            // Create new
            $conv = Conversation::create([
                'type' => 'direct',
                'created_by' => $user->id
            ]);
            $conv->participants()->create(['user_id' => $user->id]);
            $conv->participants()->create(['user_id' => $otherUserId]);

            return response()->json($conv);
        }

        // 2. GROUP Chat Logic
        if ($request->type === 'group') {
            $request->validate(['title' => 'required|string|min:3']);

            DB::beginTransaction();
            try {
                $conv = Conversation::create([
                    'type' => 'group',
                    'title' => $request->title,
                    'created_by' => $user->id
                ]);

                // Add Creator (Admin)
                $conv->participants()->create(['user_id' => $user->id, 'role' => 'admin']);

                // Add Others
                foreach ($request->participants as $uid) {
                    if ($uid != $user->id) { // Avoid dupe if sender included themselves
                        $conv->participants()->create(['user_id' => $uid, 'role' => 'member']);
                    }
                }

                DB::commit();
                return response()->json($conv);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => 'Failed to create group'], 500);
            }
        }
    }
}
