<x-app-layout>
    <div class="flex flex-col h-full bg-slate-50 dark:bg-slate-900">
        <!-- Header -->
        <div class="px-6 py-4 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                System Scheduler
            </h2>
            <p class="text-sm text-slate-500 mt-1">Overview of automated background tasks and cron jobs.</p>
        </div>

        <div class="p-6">
            <div
                class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-slate-50 dark:bg-slate-700/50 text-xs font-bold uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                                <th class="px-6 py-3">Command</th>
                                <th class="px-6 py-3">Schedule (Cron)</th>
                                <th class="px-6 py-3">Next Run</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($events as $event)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-mono text-sm font-bold text-slate-700 dark:text-slate-200">
                                            {{ Str::before($event['command'], ' ') }}
                                        </div>
                                        <div class="text-xs text-slate-500 font-mono mt-0.5">
                                            {{ $event['command'] }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300 font-mono">
                                            {{ $event['expression'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        {{ $event['next_run'] }}
                                        <span
                                            class="text-xs text-slate-400 block">({{ \Carbon\Carbon::parse($event['next_run'])->diffForHumans() }})</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        {{ $event['description'] ?? 'No description' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center gap-2 justify-center">
                                            <div
                                                class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400 text-xs font-bold ring-1 ring-inset ring-green-600/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                                                Active
                                            </div>

                                            <form action="{{ route('settings.scheduler.run') }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <input type="hidden" name="command"
                                                    value="{{ Str::before($event['command'], ' ') }}">
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-blue-600 transition-colors p-1"
                                                    title="Run Now">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500 text-sm">
                                        No scheduled tasks found. Ensure <code>routes/console.php</code> is configured.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div
                class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm text-blue-800 dark:text-blue-300">
                    <strong>Server Configuration:</strong> Ensure the following cron entry is active on your server to
                    run these jobs:
                    <div
                        class="mt-2 p-2 bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-700 rounded font-mono text-xs select-all">
                        * * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>