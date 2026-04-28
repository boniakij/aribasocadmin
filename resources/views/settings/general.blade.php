<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('General Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <header>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">System Information</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Basic configuration for the SOC platform.
                    </p>
                </header>

                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm items-center">
                        <div>
                            <span class="block font-bold text-slate-700 dark:text-gray-300">Application Name</span>
                            <span class="text-slate-500">Ariba SOAR</span>
                        </div>
                        <div>
                            <label for="app_env"
                                class="block font-bold text-slate-700 dark:text-gray-300">Environment</label>
                            <select name="app_env" id="app_env"
                                class="form-select w-full text-slate-600 border-gray-300 rounded-md shadow-sm text-sm dark:bg-gray-700 dark:text-white">
                                <option value="production" {{ app()->environment('production') ? 'selected' : '' }}>
                                    Production</option>
                                <option value="local" {{ app()->environment('local') ? 'selected' : '' }}>Local</option>
                                <option value="staging" {{ app()->environment('staging') ? 'selected' : '' }}>Staging
                                </option>
                            </select>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-700 dark:text-gray-300">Version</span>
                            <span class="text-slate-500">v1.2.0</span>
                        </div>
                        <div>
                            <label for="app_timezone"
                                class="block font-bold text-slate-700 dark:text-gray-300">Timezone</label>
                            <div class="flex items-center gap-2">
                                <select name="app_timezone" id="app_timezone"
                                    class="form-select text-slate-600 border-gray-300 rounded-md shadow-sm text-sm dark:bg-gray-700 dark:text-white">
                                    @foreach(['UTC', 'Asia/Dhaka', 'America/New_York', 'Europe/London', 'Asia/Tokyo', 'Australia/Sydney'] as $tz)
                                        <option value="{{ $tz }}" {{ config('app.timezone') == $tz ? 'selected' : '' }}>
                                            {{ $tz }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end p-2">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save System Information
                        </button>
                    </div>
                </form>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <header>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Maintenance Mode</h2>
                </header>
                <div class="mt-4">
                    <button
                        class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700 disabled:opacity-50"
                        disabled>
                        Enable Maintenance Mode
                    </button>
                    <p class="text-xs text-gray-500 mt-2">Only Admins can toggle this state.</p>
                </div>
            </div>

            <!-- AI Configuration -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg"
                x-data="{ activeProvider: '{{ \App\Models\SystemSetting::get('ai_provider', 'gemini') }}' }">
                <header>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                        AI Assistant Configuration
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure the AI provider for your security assistant.
                    </p>
                </header>

                @if(session('ai_success'))
                    <div class="mt-4 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="text-sm text-green-800">{{ session('ai_success') }}</p>
                    </div>
                @endif

                <form action="{{ route('settings.ai.update') }}" method="POST" class="mt-6 space-y-6">
                    @csrf

                    <!-- Provider Selection -->
                    <div>
                        <label for="ai_provider" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Active AI Provider
                        </label>
                        <select name="ai_provider" id="ai_provider" x-model="activeProvider"
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="gemini">Google Gemini (Free Tier Available)</option>
                            <option value="openai">OpenAI (ChatGPT)</option>
                            <option value="anthropic">Anthropic (Claude)</option>
                            <option value="cohere">Cohere (Command R)</option>
                            <option value="ollama">Ollama (Local - Private)</option>
                        </select>
                    </div>

                    <!-- Gemini Configuration -->
                    <div x-show="activeProvider === 'gemini'" class="space-y-4 border-l-2 border-indigo-500 pl-4">
                        <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wide">Google Gemini Settings
                        </h3>
                        <div>
                            <label for="gemini_api_key"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">API Key</label>
                            <input type="text" name="gemini_api_key"
                                value="{{ \App\Models\SystemSetting::get('gemini_api_key', '') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="AIzaSy...">
                            <p class="mt-1 text-xs text-gray-500">Get key from <a
                                    href="https://makersuite.google.com/app/apikey" target="_blank"
                                    class="text-indigo-600 underline">Google AI Studio</a></p>
                        </div>
                        <div>
                            <label for="gemini_model"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Model</label>
                            <select name="gemini_model"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                                <option value="gemini-pro" {{ \App\Models\SystemSetting::get('gemini_model') === 'gemini-pro' ? 'selected' : '' }}>
                                    Gemini Pro (Safe Default)</option>
                                <option value="gemini-1.5-flash-latest" {{ \App\Models\SystemSetting::get('gemini_model') === 'gemini-1.5-flash-latest' ? 'selected' : '' }}>Gemini 1.5 Flash (Latest)</option>
                                <option value="gemini-1.5-pro-latest" {{ \App\Models\SystemSetting::get('gemini_model') === 'gemini-1.5-pro-latest' ? 'selected' : '' }}>Gemini 1.5 Pro (Latest)</option>
                            </select>
                        </div>
                    </div>

                    <!-- OpenAI Configuration -->
                    <div x-show="activeProvider === 'openai'" class="space-y-4 border-l-2 border-green-500 pl-4"
                        style="display: none;">
                        <h3 class="text-sm font-semibold text-green-600 uppercase tracking-wide">OpenAI Settings</h3>
                        <div>
                            <label for="openai_api_key"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">API Key</label>
                            <input type="text" name="openai_api_key"
                                value="{{ \App\Models\SystemSetting::get('openai_api_key', '') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="sk-...">
                        </div>
                        <div>
                            <label for="openai_model"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Model</label>
                            <select name="openai_model"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                                <option value="gpt-4o" {{ \App\Models\SystemSetting::get('openai_model') === 'gpt-4o' ? 'selected' : '' }}>GPT-4o (New & Fast)</option>
                                <option value="gpt-4-turbo" {{ \App\Models\SystemSetting::get('openai_model') === 'gpt-4-turbo' ? 'selected' : '' }}>
                                    GPT-4 Turbo</option>
                                <option value="gpt-4" {{ \App\Models\SystemSetting::get('openai_model') === 'gpt-4' ? 'selected' : '' }}>GPT-4</option>
                                <option value="gpt-3.5-turbo" {{ \App\Models\SystemSetting::get('openai_model') === 'gpt-3.5-turbo' ? 'selected' : '' }}>GPT-3.5 Turbo</option>
                            </select>
                        </div>
                    </div>

                    <!-- Anthropic Configuration -->
                    <div x-show="activeProvider === 'anthropic'" class="space-y-4 border-l-2 border-purple-500 pl-4"
                        style="display: none;">
                        <h3 class="text-sm font-semibold text-purple-600 uppercase tracking-wide">Anthropic (Claude)
                            Settings</h3>
                        <div>
                            <label for="anthropic_api_key"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">API Key</label>
                            <input type="text" name="anthropic_api_key"
                                value="{{ \App\Models\SystemSetting::get('anthropic_api_key', '') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="sk-ant-...">
                        </div>
                        <div>
                            <label for="anthropic_model"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Model</label>
                            <select name="anthropic_model"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                                <option value="claude-3-opus-20240229" {{ \App\Models\SystemSetting::get('anthropic_model') === 'claude-3-opus-20240229' ? 'selected' : '' }}>Claude 3 Opus (Most Intelligent)</option>
                                <option value="claude-3-sonnet-20240229" {{ \App\Models\SystemSetting::get('anthropic_model') === 'claude-3-sonnet-20240229' ? 'selected' : '' }}>Claude 3 Sonnet (Balanced)</option>
                                <option value="claude-3-haiku-20240307" {{ \App\Models\SystemSetting::get('anthropic_model') === 'claude-3-haiku-20240307' ? 'selected' : '' }}>Claude 3 Haiku (Fastest)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Cohere Configuration -->
                    <div x-show="activeProvider === 'cohere'" class="space-y-4 border-l-2 border-teal-500 pl-4"
                        style="display: none;">
                        <h3 class="text-sm font-semibold text-teal-600 uppercase tracking-wide">Cohere Settings</h3>
                        <div>
                            <label for="cohere_api_key"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">API Key</label>
                            <input type="text" name="cohere_api_key"
                                value="{{ \App\Models\SystemSetting::get('cohere_api_key', '') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="Pr...">
                        </div>
                        <div>
                            <label for="cohere_model"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Model</label>
                            <select name="cohere_model"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white">
                                <option value="command-r-plus" {{ \App\Models\SystemSetting::get('cohere_model') === 'command-r-plus' ? 'selected' : '' }}>Command R+ (Best)</option>
                                <option value="command-r" {{ \App\Models\SystemSetting::get('cohere_model') === 'command-r' ? 'selected' : '' }}>
                                    Command R</option>
                                <option value="command-light" {{ \App\Models\SystemSetting::get('cohere_model') === 'command-light' ? 'selected' : '' }}>Command Light</option>
                            </select>
                        </div>
                    </div>

                    <!-- Ollama Configuration -->
                    <div x-show="activeProvider === 'ollama'" class="space-y-4 border-l-2 border-orange-500 pl-4"
                        style="display: none;">
                        <h3 class="text-sm font-semibold text-orange-600 uppercase tracking-wide">Ollama (Local)
                            Settings</h3>
                        <div>
                            <label for="ollama_url"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Server URL</label>
                            <input type="text" name="ollama_url"
                                value="{{ \App\Models\SystemSetting::get('ollama_url', 'http://localhost:11434') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="http://localhost:11434">
                        </div>
                        <div>
                            <label for="ollama_model"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Model Name</label>
                            <input type="text" name="ollama_model"
                                value="{{ \App\Models\SystemSetting::get('ollama_model', 'llama3') }}"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:text-white"
                                placeholder="llama3, mistral, gemma">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg transition-all">
                            Save AI Configuration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>