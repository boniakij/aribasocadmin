<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('Ticket Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filter Buttons -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4">
                <div class="flex flex-wrap gap-3">
                    <!-- All Open -->
                    <a href="{{ route('operations.tickets.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ !request()->hasAny(['my_tickets', 'new_triage', 'critical', 'sla_breached', 'closed']) ? 'bg-indigo-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        All Open
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ !request()->hasAny(['my_tickets', 'new_triage', 'critical', 'sla_breached', 'closed']) ? 'bg-indigo-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['all_open'] ?? 0 }}
                        </span>
                    </a>

                    <!-- My Tickets -->
                    <a href="{{ route('operations.tickets.index', ['my_tickets' => 1]) }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ request()->has('my_tickets') ? 'bg-indigo-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        My Tickets
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request()->has('my_tickets') ? 'bg-indigo-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['my_tickets'] ?? 0 }}
                        </span>
                    </a>

                    <!-- New / Triage -->
                    <a href="{{ route('operations.tickets.index', ['new_triage' => 1]) }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ request()->has('new_triage') ? 'bg-blue-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        New / Triage
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request()->has('new_triage') ? 'bg-blue-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['new_triage'] ?? 0 }}
                        </span>
                    </a>

                    <!-- Critical -->
                    <a href="{{ route('operations.tickets.index', ['critical' => 1]) }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ request()->has('critical') ? 'bg-red-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Critical
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request()->has('critical') ? 'bg-red-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['critical'] ?? 0 }}
                        </span>
                    </a>

                    <!-- SLA Breached -->
                    <a href="{{ route('operations.tickets.index', ['sla_breached' => 1]) }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ request()->has('sla_breached') ? 'bg-orange-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        SLA Breached
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request()->has('sla_breached') ? 'bg-orange-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['sla_breached'] ?? 0 }}
                        </span>
                    </a>

                    <!-- Closed History -->
                    <a href="{{ route('operations.tickets.index', ['closed' => 1]) }}"
                        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-medium transition {{ request()->has('closed') ? 'bg-green-600 text-white shadow' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Closed History
                        <span
                            class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request()->has('closed') ? 'bg-green-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                            {{ $counts['closed'] ?? 0 }}
                        </span>
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Title</th>
                                <th class="px-6 py-3">Severity</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Assignee</th>
                                <th class="px-6 py-3">SLA Due</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                            @forelse($tickets as $ticket)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                    <td class="px-6 py-4 font-mono font-bold">{{ $ticket->ticket_no }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium">{{ Str::limit($ticket->title, 40) }}</div>
                                        <div class="text-xs text-gray-500">{{ $ticket->category }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $color = match ($ticket->severity) {
                                                'critical' => 'text-red-700 bg-red-100 dark:bg-red-900 dark:text-red-200',
                                                'high' => 'text-orange-700 bg-orange-100 dark:bg-orange-900 dark:text-orange-200',
                                                'medium' => 'text-amber-700 bg-amber-100 dark:bg-amber-900 dark:text-amber-200',
                                                default => 'text-blue-700 bg-blue-100 dark:bg-blue-900 dark:text-blue-200'
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs font-bold uppercase {{ $color }}">
                                            {{ $ticket->severity }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 capitalize">
                                            {{ str_replace('_', ' ', $ticket->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 flex items-center gap-2">
                                        @if($ticket->assignedTo)
                                            <div
                                                class="h-6 w-6 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                                                {{ substr($ticket->assignedTo->name, 0, 1) }}
                                            </div>
                                            <span>{{ $ticket->assignedTo->name }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Unassigned</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($ticket->sla_due_at < now() && $ticket->status !== 'closed' && $ticket->status !== 'resolved')
                                            <span class="text-red-600 font-bold flex items-center gap-1">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V5h2v4z" />
                                                </svg>
                                                Breached
                                            </span>
                                        @else
                                            {{ $ticket->sla_due_at->diffForHumans() }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('operations.tickets.show', $ticket->id) }}"
                                            class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        No tickets found. Nice work!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $tickets->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>