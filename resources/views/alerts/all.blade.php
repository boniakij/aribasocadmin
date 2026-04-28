<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('All Alerts Board') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg mb-6 p-4">
                <form method="GET" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Severity</label>
                        <select name="severity"
                            class="mt-1 block rounded-md border-gray-300 dark:bg-gray-900 shadow-sm">
                            <option value="">All</option>
                            <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical
                            </option>
                            <option value="high" {{ request('severity') == 'high' ? 'selected' : '' }}>High</option>
                            <option value="medium" {{ request('severity') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ request('severity') == 'low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                        <select name="status" class="mt-1 block rounded-md border-gray-300 dark:bg-gray-900 shadow-sm">
                            <option value="">All</option>
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned
                            </option>
                            <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed
                            </option>
                        </select>
                    </div>
                    <div class="flex items-center mb-2">
                        <input type="checkbox" name="unassigned" value="1" {{ request('unassigned') ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label class="ml-2 text-sm text-gray-600 dark:text-gray-400">Unassigned Only</label>
                    </div>
                    <button type="submit"
                        class="bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 px-4 py-2 rounded-md font-bold">Filter</button>
                    <a href="{{ route('alerts.all') }}" class="text-gray-500 underline ml-2 mb-2">Reset</a>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Time</th>
                                <th class="px-6 py-3">Severity</th>
                                <th class="px-6 py-3">Agent</th>
                                <th class="px-6 py-3">Rule</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Assigned To</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                            @forelse($alerts as $alert)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                    <td class="px-6 py-4">{{ $alert->received_at->format('M d H:i:s') }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $color = match ($alert->severity) {
                                                'critical' => 'text-red-700 bg-red-100 dark:bg-red-900 dark:text-red-200',
                                                'high' => 'text-orange-700 bg-orange-100 dark:bg-orange-900 dark:text-orange-200',
                                                'medium' => 'text-yellow-700 bg-yellow-100 dark:bg-yellow-900 dark:text-yellow-200',
                                                'low' => 'text-green-700 bg-green-100 dark:bg-green-900 dark:text-green-200',
                                                default => 'text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300'
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs font-bold uppercase {{ $color }}">
                                            {{ $alert->severity }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $alert->agent_name }}</td>
                                    <td class="px-6 py-4 font-mono">{{ $alert->rule_id }}</td>
                                    <td class="px-6 py-4 max-w-xs truncate" title="{{ $alert->description }}">
                                        {{ $alert->description }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 capitalize">
                                            {{ $alert->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($alert->assignedTo)
                                            <span class="font-bold text-indigo-600">{{ $alert->assignedTo->name }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Unassigned</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right flex items-center justify-end gap-2">

                                        <!-- Escalate Button -->
                                        @if(!in_array($alert->status, ['linked_to_ticket', 'processed']))
                                            <form action="{{ route('alerts.escalate', $alert->id) }}" method="POST"
                                                onsubmit="return confirm('Create a ticket for this alert?');">
                                                @csrf
                                                <button type="submit"
                                                    class="text-xs font-bold text-red-600 hover:text-red-900 border border-red-200 bg-red-50 px-2 py-1 rounded hover:bg-red-100 transition">
                                                    Escalate
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Assignment Dropdown -->
                                        <div x-data="{ open: false }" class="relative inline-block text-left">
                                            <button @click="open = !open" type="button"
                                                class="text-indigo-600 hover:text-indigo-900 font-bold text-sm">
                                                Assign
                                            </button>

                                            <!-- Dropdown menu -->
                                            <div x-show="open" @click.away="open = false"
                                                class="origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                                                <div class="py-1" role="menu" aria-orientation="vertical">
                                                    <form method="POST" action="{{ route('alerts.assign', $alert->id) }}">
                                                        @csrf
                                                        <div class="px-4 py-2 text-xs text-gray-500">Assign to Analyst:
                                                        </div>
                                                        @foreach($analysts as $analyst)
                                                            <button type="submit" name="assigned_to" value="{{ $analyst->id }}"
                                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                                role="menuitem">
                                                                {{ $analyst->name }}
                                                            </button>
                                                        @endforeach
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">No alerts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $alerts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>