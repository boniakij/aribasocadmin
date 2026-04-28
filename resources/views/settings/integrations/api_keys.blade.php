<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('API Keys & Webhooks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- API Keys Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Personal Access Tokens</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Manage tokens for accessing the Ariba SOAR
                            API.</p>
                    </div>
                    <button
                        class="px-4 py-2 bg-slate-800 dark:bg-slate-200 text-white dark:text-slate-800 text-sm font-semibold rounded-lg hover:bg-slate-700 dark:hover:bg-white transition">
                        Generate New Token
                    </button>
                </div>

                <div class="border rounded-md border-slate-200 dark:border-slate-700 overflow-hidden">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Token Name</th>
                                <th class="px-6 py-3">Last Used</th>
                                <th class="px-6 py-3">Created</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                            <!-- Empty State for now -->
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-slate-500 italic">No active tokens
                                    found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Webhooks Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Outbound Webhooks</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Configure webhooks to notify external
                            systems on critical alerts.</p>
                    </div>
                    <button
                        class="px-4 py-2 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-sm font-semibold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        Add Webhook
                    </button>
                </div>
                <div class="border rounded-md border-slate-200 dark:border-slate-700 overflow-hidden">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Endpoint URL</th>
                                <th class="px-6 py-3">Events</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-slate-500 italic">No webhooks
                                    configured.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>