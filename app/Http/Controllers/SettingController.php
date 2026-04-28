<?php

namespace App\Http\Controllers;

use App\Models\WazuhSource;
use App\Models\AlertRule;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $sources = WazuhSource::all();
        $rules = AlertRule::all();
        $settings = \App\Models\SystemSetting::all()->pluck('value', 'key');

        return view('settings.index', compact('sources', 'rules', 'settings'));
    }

    public function update(Request $request)
    {
        // Handle Wazuh Config
        if ($request->has('wazuh_url')) {
            \App\Models\SystemSetting::set('wazuh_url', $request->wazuh_url, 'wazuh');
            \App\Models\SystemSetting::set('wazuh_user', $request->wazuh_user, 'wazuh');
            if ($request->filled('wazuh_password')) {
                \App\Models\SystemSetting::set('wazuh_password', encrypt($request->wazuh_password), 'wazuh');
            }
        }

        // Handle General Settings (Timezone & Environment)
        $envUpdates = [];
        if ($request->has('app_timezone')) {
            $envUpdates['APP_TIMEZONE'] = $request->app_timezone;
        }
        if ($request->has('app_env')) {
            $envUpdates['APP_ENV'] = $request->app_env;
        }

        if (!empty($envUpdates)) {
            $this->updateEnvFile($envUpdates);
            \Illuminate\Support\Facades\Artisan::call('config:clear');
        }

        return back()->with('success', 'Settings saved successfully.');
    }

    /**
     * Update AI configuration
     */
    /**
     * Update AI configuration
     */
    public function updateAI(Request $request)
    {
        $request->validate([
            'ai_provider' => 'required|string|in:gemini,openai,ollama,anthropic,cohere,other',
            'gemini_api_key' => 'nullable|string',
            'gemini_model' => 'nullable|string',
            'openai_api_key' => 'nullable|string',
            'openai_model' => 'nullable|string',
            'ollama_url' => 'nullable|string',
            'ollama_model' => 'nullable|string',
            'anthropic_api_key' => 'nullable|string',
            'anthropic_model' => 'nullable|string',
            'cohere_api_key' => 'nullable|string',
            'cohere_model' => 'nullable|string',
        ]);

        // Save Active Provider
        \App\Models\SystemSetting::set('ai_provider', $request->ai_provider, 'ai');

        // Save Gemini Settings
        if ($request->filled('gemini_api_key'))
            \App\Models\SystemSetting::set('gemini_api_key', $request->gemini_api_key, 'ai');
        \App\Models\SystemSetting::set('gemini_model', $request->gemini_model ?? 'gemini-pro', 'ai');

        // Save OpenAI Settings
        if ($request->filled('openai_api_key'))
            \App\Models\SystemSetting::set('openai_api_key', $request->openai_api_key, 'ai');
        \App\Models\SystemSetting::set('openai_model', $request->openai_model ?? 'gpt-4', 'ai');

        // Save Ollama Settings
        \App\Models\SystemSetting::set('ollama_url', $request->ollama_url ?? 'http://localhost:11434', 'ai');
        \App\Models\SystemSetting::set('ollama_model', $request->ollama_model ?? 'llama3', 'ai');

        // Save Anthropic Settings
        if ($request->filled('anthropic_api_key'))
            \App\Models\SystemSetting::set('anthropic_api_key', $request->anthropic_api_key, 'ai');
        \App\Models\SystemSetting::set('anthropic_model', $request->anthropic_model ?? 'claude-3-opus-20240229', 'ai');

        // Save Cohere Settings
        if ($request->filled('cohere_api_key'))
            \App\Models\SystemSetting::set('cohere_api_key', $request->cohere_api_key, 'ai');
        \App\Models\SystemSetting::set('cohere_model', $request->cohere_model ?? 'command-r', 'ai');

        // Update .env file dynamically
        $this->updateEnvFile([
            'AI_PROVIDER' => $request->ai_provider,
            'GEMINI_API_KEY' => $request->gemini_api_key,
            'GEMINI_MODEL' => $request->gemini_model,
            'OPENAI_API_KEY' => $request->openai_api_key,
            'OPENAI_MODEL' => $request->openai_model,
            'OLLAMA_URL' => $request->ollama_url,
            'OLLAMA_MODEL' => $request->ollama_model,
            'ANTHROPIC_API_KEY' => $request->anthropic_api_key,
            'ANTHROPIC_MODEL' => $request->anthropic_model,
            'COHERE_API_KEY' => $request->cohere_api_key,
            'COHERE_MODEL' => $request->cohere_model,
        ]);

        return back()->with('ai_success', 'AI configuration saved successfully. Active Provider: ' . ucfirst($request->ai_provider));
    }

    /**
     * Update .env file
     */
    private function updateEnvFile(array $data)
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envFile, $envContent);
    }
}
