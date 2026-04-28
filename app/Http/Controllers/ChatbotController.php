<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\AIService;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Display chat interface
     */
    public function index()
    {
        // View-only, data loaded via AJAX
        return view('chatbot.index', [
            'messages' => collect(), // Initial empty for page, loaded via init() or kept for fallback
            'suggestedQuestions' => AIService::getSuggestedQuestions()
        ]);
    }

    /**
     * Initialize chat widget (AJAX)
     */
    public function init()
    {
        $messages = auth()->user()->chatMessages()
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages,
            'suggestedQuestions' => AIService::getSuggestedQuestions()
        ]);
    }



    /**
     * Send message to AI
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = auth()->user();
        $message = $request->input('message');

        // Get AI response
        $result = $this->aiService->chat($message, $user);

        // Save to database
        $chatMessage = ChatMessage::create([
            'user_id' => $user->id,
            'message' => $message,
            'response' => $result['response'],
            'context' => $result['context'],
            'intent' => $result['intent'],
        ]);

        return response()->json([
            'success' => true,
            'message' => $chatMessage->message,
            'response' => $chatMessage->response,
            'timestamp' => $chatMessage->created_at->diffForHumans(),
        ]);
    }

    /**
     * Get chat history
     */
    public function history()
    {
        $messages = auth()->user()->chatMessages()
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Clear chat history
     */
    public function clear()
    {
        auth()->user()->chatMessages()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Chat history cleared',
        ]);
    }
}
