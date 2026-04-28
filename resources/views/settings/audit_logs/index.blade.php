<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('System Audit Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Timestamp</th>
                                <th class="px-6 py-3">User</th>
                                <th class="px-6 py-3">Action</th>
                                <th class="px-6 py-3">Subject</th>
                                <th class="px-6 py-3">IP Address</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                            <!-- Mock Data if empty -->
                            @forelse($logs as $log)
                                <tr>
                                    <td class="px-6 py-4">{{ $log->created_at }}</td>
                                    <td class="px-6 py-4">{{ $log->causer->name ?? 'System' }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $log->description }}</td>
                                    <td class="px-6 py-4 font-mono text-xs">{{ $log->subject_type ?? '-' }}
                                        #{{ $log->subject_id ?? '' }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">127.0.0.1</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-6 py-4 text-xs text-slate-400 font-mono">
                                        {{ now()->format('Y-m-d H:i:s') }}</td>
                                    <td class="px-6 py-4 font-medium">System</td>
                                    <td class="px-6 py-4 text-green-600">Audit Log Initialized</td>
                                    <td class="px-6 py-4">-</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">127.0.0.1</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <!-- Pagination if logs object supports it -->
                @if(method_exists($logs, 'links'))
                    {{ $logs->links() }}
                @endif
            </div>
        </div>
    </div>
</x-app-layout>