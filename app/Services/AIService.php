<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\Ticket;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $provider;
    protected $geminiKey;
    protected $geminiModel;
    protected $openaiKey;
    protected $openaiModel;
    protected $ollamaUrl;
    protected $ollamaModel;
    protected $anthropicKey;
    protected $anthropicModel;
    protected $cohereKey;
    protected $cohereModel;

    public function __construct()
    {
        // Active Provider
        $this->provider = \App\Models\SystemSetting::get('ai_provider', 'gemini');

        // Gemini Config
        $this->geminiKey = \App\Models\SystemSetting::get('gemini_api_key', config('services.gemini.api_key'));
        $this->geminiModel = \App\Models\SystemSetting::get('gemini_model', 'gemini-pro');

        // OpenAI Config
        $this->openaiKey = \App\Models\SystemSetting::get('openai_api_key', config('services.openai.api_key'));
        $this->openaiModel = \App\Models\SystemSetting::get('openai_model', 'gpt-4');

        // Ollama Config
        $this->ollamaUrl = \App\Models\SystemSetting::get('ollama_url', 'http://localhost:11434');
        $this->ollamaModel = \App\Models\SystemSetting::get('ollama_model', 'llama3');

        // Anthropic Config
        $this->anthropicKey = \App\Models\SystemSetting::get('anthropic_api_key');
        $this->anthropicModel = \App\Models\SystemSetting::get('anthropic_model', 'claude-3-opus-20240229');

        // Cohere Config
        $this->cohereKey = \App\Models\SystemSetting::get('cohere_api_key');
        $this->cohereModel = \App\Models\SystemSetting::get('cohere_model', 'command-r');
    }

    /**
     * Main chat method
     */
    public function chat(string $message, User $user): array
    {
        try {
            // Build system context
            $context = $this->buildContext($user);

            // Detect intent
            $intent = $this->parseIntent($message);

            // Build prompt with context
            $prompt = $this->buildPrompt($message, $context, $user);

            // Call AI Provider
            $response = match ($this->provider) {
                'openai' => $this->callOpenAI($prompt),
                'ollama' => $this->callOllama($prompt),
                'anthropic' => $this->callAnthropic($prompt),
                'cohere' => $this->callCohere($prompt),
                default => $this->callGeminiAPI($prompt),
            };

            return [
                'response' => $response,
                'context' => $context,
                'intent' => $intent,
            ];
        } catch (\Exception $e) {
            Log::error('AI Service Error (' . $this->provider . '): ' . $e->getMessage());
            return [
                'response' => "I'm sorry, I encountered an error with the AI service. Please check the logs or configuration.",
                'context' => [],
                'intent' => 'error',
            ];
        }
    }

    // ... (keep helper methods buildContext, parseIntent, buildPrompt same as before) ...

    /**
     * Build system context from database
     */
    protected function buildContext(User $user): array
    {
        $role = $user->getRoleNames()->first();

        $alerts = $role === 'L1_ANALYST' ? Alert::where('assigned_to', $user->id)->count() : Alert::count();
        $tickets = $role === 'L1_ANALYST' ? Ticket::where('assigned_to', $user->id)->count() : Ticket::count();

        return [
            'total_alerts' => $alerts,
            'critical_alerts' => Alert::where('severity', 'critical')->count(),
            'total_tickets' => $tickets,
            'open_tickets' => Ticket::where('status', '!=', 'closed')->count(),
            'total_agents' => Agent::count(),
            'high_risk_agents' => Agent::where('risk_score', '>', 50)->count(),
            'user_role' => $role,
        ];
    }

    protected function parseIntent(string $message): string
    {
        $message = strtolower($message);
        if (str_contains($message, 'alert'))
            return 'alerts';
        if (str_contains($message, 'ticket'))
            return 'tickets';
        if (str_contains($message, 'agent'))
            return 'agents';
        if (str_contains($message, 'risk'))
            return 'risk';
        return 'general';
    }

    protected function buildPrompt(string $message, array $context, User $user): string
    {
        return "You are AribaSentry AI. System Context: Alerts:{$context['total_alerts']} (Critical:{$context['critical_alerts']}), Tickets:{$context['total_tickets']} (Open:{$context['open_tickets']}), Agents:{$context['total_agents']} (High Risk:{$context['high_risk_agents']}). User Role: {$context['user_role']}. Question: {$message}";
    }

    /**
     * Call Gemini API
     */
    protected function callGeminiAPI(string $prompt): string
    {
        if (empty($this->geminiKey))
            return "Gemini API key is missing.";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->geminiModel}:generateContent?key={$this->geminiKey}";
        $response = Http::post($url, ['contents' => [['parts' => [['text' => $prompt]]]]]);

        if ($response->successful()) {
            return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'No response.';
        }
        return "Gemini API Error: " . $response->body();
    }

    /**
     * Call OpenAI API
     */
    protected function callOpenAI(string $prompt): string
    {
        if (empty($this->openaiKey))
            return "OpenAI API key is missing.";

        $response = Http::withToken($this->openaiKey)->post('https://api.openai.com/v1/chat/completions', [
            'model' => $this->openaiModel,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a security operations assistant.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        if ($response->successful()) {
            return $response->json()['choices'][0]['message']['content'] ?? 'No response.';
        }
        return "OpenAI API Error: " . $response->body();
    }

    /**
     * Call Ollama API (Local)
     */
    protected function callOllama(string $prompt): string
    {
        $url = rtrim($this->ollamaUrl, '/') . '/api/generate';

        $response = Http::timeout(60)->post($url, [
            'model' => $this->ollamaModel,
            'prompt' => $prompt,
            'stream' => false,
        ]);

        if ($response->successful()) {
            return $response->json()['response'] ?? 'No response.';
        }
        return "Ollama API Error: " . $response->body();
    }

    /**
     * Call Anthropic API (Claude)
     */
    protected function callAnthropic(string $prompt): string
    {
        if (empty($this->anthropicKey))
            return "Anthropic API key is missing.";

        $response = Http::withHeaders([
            'x-api-key' => $this->anthropicKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
                    'model' => $this->anthropicModel,
                    'max_tokens' => 1024,
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ]
                ]);

        if ($response->successful()) {
            return $response->json()['content'][0]['text'] ?? 'No response.';
        }
        return "Anthropic API Error: " . $response->body();
    }

    /**
     * Call Cohere API
     */
    protected function callCohere(string $prompt): string
    {
        if (empty($this->cohereKey))
            return "Cohere API key is missing.";

        $response = Http::withToken($this->cohereKey)->post('https://api.cohere.com/v1/chat', [
            'model' => $this->cohereModel,
            'message' => $prompt,
            'temperature' => 0.7,
        ]);

        if ($response->successful()) {
            return $response->json()['text'] ?? 'No response.';
        }
        return "Cohere API Error: " . $response->body();
    }

    public static function getSuggestedQuestions(): array
    {
        return [
            "Show me critical alerts",
            "How many open tickets?",
            "High risk agents status",
            "Security posture overview"
        ];
    }
}
