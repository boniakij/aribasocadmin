<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Wazuh Sources -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Wazuh API Integration</h3>
                <div class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                    Configure connection to your Wazuh Manager API to enable active response and agent management.
                </div>

                <form action="{{ route('settings.update') }}" method="POST"
                    class="mb-8 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Wazuh Manager
                                URL</label>
                            <input type="text" name="wazuh_url"
                                value="{{ $settings['wazuh_url'] ?? 'https://wazuh.example.com:55000' }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">API
                                Username</label>
                            <input type="text" name="wazuh_user" value="{{ $settings['wazuh_user'] ?? 'wazuh' }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">API
                                Password</label>
                            <input type="password" name="wazuh_password" placeholder="Leave empty to keep unchanged"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <button type="submit"
                            class="bg-indigo-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Configuration
                        </button>
                    </div>
                </form>

                <hr class="my-6 border-gray-200 dark:border-gray-700">

                <h4 class="font-bold text-md text-gray-800 dark:text-gray-200 mb-2">Ingestion API Keys</h4>
                <div class="text-xs text-gray-500 mb-4">Keys for Wazuh Manager to push alerts TO this system.</div>
                <table class="min-w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2">Source Name</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Allowed IPs</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sources as $source)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-2">{{ $source->name }}</td>
                                <td class="px-4 py-2">{{ $source->status }}</td>
                                <td class="px-4 py-2">{{ implode(', ', $source->allowed_ips ?? []) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    <p class="text-xs text-yellow-600 dark:text-yellow-400">Note: API keys are hashed and cannot be
                        retrieved.</p>
                </div>
            </div>

            <!-- Alert Rules -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Alert Rules (Automation)</h3>
                <table class="min-w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2">Rule Name</th>
                            <th class="px-4 py-2">Enabled</th>
                            <th class="px-4 py-2">Match Logic</th>
                            <th class="px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rules as $rule)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-4 py-2">{{ $rule->name }}</td>
                                <td class="px-4 py-2">{{ $rule->enabled ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-2 font-mono text-xs">{{ json_encode($rule->match_json) }}</td>
                                <td class="px-4 py-2 font-mono text-xs">{{ json_encode($rule->action_json) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>