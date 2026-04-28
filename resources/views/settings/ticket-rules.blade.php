<x-app-layout title="Ticket Automation Rules">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ticket Automation Rules') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700">

                <!-- Header Section -->
                <div
                    class="p-8 bg-gradient-to-r from-indigo-500 to-purple-600 dark:from-indigo-600 dark:to-purple-700 text-white">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-white/20 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold">Automated Ticketing</h3>
                            <p class="text-indigo-100 opacity-90 mt-1">Configure logic to automatically create tickets
                                from critical alerts.</p>
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="p-8">
                    @if (session('success'))
                        <div class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('settings.ticket_rules.store') }}" method="POST">
                        @csrf

                        <!-- Main Toggle -->
                        <div
                            class="flex items-center justify-between mb-8 p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div>
                                <label for="auto_ticket_enabled"
                                    class="text-lg font-medium text-gray-900 dark:text-white">Enable
                                    Auto-Ticketing</label>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Automatically generate tickets when
                                    alerts meet the criteria below.</p>
                            </div>
                            <div
                                class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="auto_ticket_enabled" id="auto_ticket_enabled"
                                    class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer peer checked:right-0 checked:border-indigo-600"
                                    {{ $settings['auto_ticket_enabled'] ? 'checked' : '' }} />
                                <label for="auto_ticket_enabled"
                                    class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer peer-checked:bg-indigo-600"></label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <!-- Severity Threshold -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Minimum
                                    Severity Threshold</label>
                                <div class="relative">
                                    <select name="min_severity"
                                        class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-slate-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg dark:bg-slate-700 dark:text-white">
                                        <option value="low" {{ $settings['min_severity'] == 'low' ? 'selected' : '' }}>Low
                                            & Above</option>
                                        <option value="medium" {{ $settings['min_severity'] == 'medium' ? 'selected' : '' }}>Medium & Above</option>
                                        <option value="high" {{ $settings['min_severity'] == 'high' ? 'selected' : '' }}>
                                            High & Above</option>
                                        <option value="critical" {{ $settings['min_severity'] == 'critical' ? 'selected' : '' }}>Critical Only</option>
                                    </select>
                                    <p class="mt-1 text-xs text-gray-500">Tickets will only be created for alerts
                                        matching or exceeding this level.</p>
                                </div>
                            </div>

                            <!-- Default Assignee -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Default
                                    Assignee</label>
                                <select name="default_assignee"
                                    class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 dark:border-slate-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg dark:bg-slate-700 dark:text-white">
                                    <option value="">-- Unassigned --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $settings['default_assignee'] == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-500">New automated tickets will be automatically
                                    assigned to this user.</p>
                            </div>

                            <!-- Ignored Rules -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ignored Rule
                                    IDs (Exclusions)</label>
                                <input type="text" name="ignored_rules" value="{{ $settings['ignored_rules'] ?? '' }}"
                                    placeholder="e.g. 5710, 60100, 1002"
                                    class="block w-full text-base border-gray-300 dark:border-slate-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg dark:bg-slate-700 dark:text-white">
                                <p class="mt-1 text-xs text-gray-500">Comma-separated list of Wazuh Rule IDs to
                                    <strong>never</strong> auto-ticket, even if severity matches.
                                </p>
                            </div>

                            <!-- Deduplication Window -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deduplication
                                    Window (hours)</label>
                                <input type="number" name="dedup_window" value="{{ $settings['dedup_window'] ?? '24' }}"
                                    min="1" max="168"
                                    class="block w-full text-base border-gray-300 dark:border-slate-600 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg dark:bg-slate-700 dark:text-white">
                                <p class="mt-1 text-xs text-gray-500">If a ticket exists for the same Rule+Agent within
                                    this time, update it instead of creating a new one.</p>
                            </div>
                        </div>

                        <!-- Auto Close Toggle -->
                        <div
                            class="flex items-center justify-between mb-8 p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div>
                                <label for="auto_close"
                                    class="text-base font-medium text-gray-900 dark:text-white">Auto-Resolve
                                    Tickets</label>
                                <p class="text-sm text-gray-500 dark:text-gray-400">If the alert is cleared in Wazuh,
                                    automatically close the linked ticket.</p>
                            </div>
                            <div class="flex items-center h-5">
                                <input id="auto_close" name="auto_close" type="checkbox"
                                    class="focus:ring-indigo-500 h-5 w-5 text-indigo-600 border-gray-300 rounded" {{ $settings['auto_close'] ? 'checked' : '' }}>
                            </div>
                        </div>


                        <!-- Save Button -->
                        <div class="flex justify-end pt-6 border-t border-slate-200 dark:border-slate-700">
                            <button type="submit"
                                class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                Save Automation Rules
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Toggle Switch Styles */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #6875F5;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #6875F5;
        }

        .toggle-checkbox {
            right: 0;
            z-index: 10;
        }
    </style>
</x-app-layout>