<x-app-layout title="Incident Tickets">
    <x-slot name="header">
        <div class="flex justify-between items-center">
             <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight">
                    {{ __('Incident Response Center') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Manage and track security incidents</p>
            </div>
            <a href="{{ route('tickets.create') }}"
                class="bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold py-2 px-4 rounded shadow-lg shadow-orange-600/30 transition-all flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Create Incident
            </a>
        </div>
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">My Open Cases</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $counts['my_tickets'] }}</p>
            </div>
            <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex items-center justify-between">
             <div>
                <p class="text-xs font-bold text-red-400 uppercase tracking-wider">SLA Breached</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $counts['sla_breached'] }}</p>
            </div>
            <div class="h-10 w-10 bg-red-50 text-red-600 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>
         <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex items-center justify-between">
             <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Level 3 Escalatons</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ \App\Models\Ticket::where('escalation_level', 'l3')->where('status', '!=', 'closed')->count() }}</p>
            </div>
             <div class="h-10 w-10 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            </div>
        </div>
         <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex items-center justify-between">
             <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Unassigned</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ \App\Models\Ticket::whereNull('assigned_to')->where('status', '!=', 'closed')->count() }}</p>
            </div>
             <div class="h-10 w-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border-b border-slate-200 px-6 py-3 flex items-center space-x-6 overflow-x-auto rounded-t-lg">
        <a href="{{ route('tickets.index') }}" class="text-sm font-medium {{ !request()->has('status') && !request()->has('assigned_to') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
            All Open
        </a>
        <a href="{{ route('tickets.index', ['assigned_to' => 'me']) }}" class="text-sm font-medium {{ request('assigned_to') == 'me' ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
             My Tickets
        </a>
        <a href="{{ route('tickets.index', ['status' => 'new']) }}" class="text-sm font-medium {{ request('status') == 'new' ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
            New / Triage
        </a>
        <a href="{{ route('tickets.index', ['severity' => 'critical']) }}" class="text-sm font-medium {{ request('severity') == 'critical' ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
            Critical
        </a>
        <a href="{{ route('tickets.index', ['sla_breached' => '1']) }}" class="text-sm font-medium {{ request('sla_breached') ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
             SLA Breached
        </a>
         <a href="{{ route('tickets.index', ['status' => 'closed']) }}" class="text-sm font-medium {{ request('status') == 'closed' ? 'text-orange-600 border-b-2 border-orange-600' : 'text-slate-500 hover:text-slate-800' }} pb-3 transition-colors text-nowrap">
             Closed History
        </a>
    </div>

    <div class="bg-white shadow-sm border border-t-0 border-slate-200 rounded-b-lg overflow-hidden">
        <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Ticket #</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Severity</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Assigned</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">SLA Status</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-100">
                @forelse($tickets as $ticket)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-slate-600">{{ $ticket->ticket_no }}</span>
                        </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             @php
                                $sevColors = [
                                    'critical' => 'bg-red-100 text-red-800 border-red-200',
                                    'high' => 'bg-orange-100 text-orange-800 border-orange-200',
                                    'medium' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'low' => 'bg-slate-100 text-slate-800 border-slate-200',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded inline-flex text-[10px] uppercase font-bold border {{ $sevColors[$ticket->severity] }}">
                                {{ $ticket->severity }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-slate-800">{{ Str::limit($ticket->title, 60) }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $ticket->created_at->diffForHumans() }} by {{ $ticket->createdBy->name ?? 'System' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 capitalize">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                            @if($ticket->assignedTo)
                                <div class="flex items-center">
                                    <div class="h-6 w-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold mr-2">
                                        {{ substr($ticket->assignedTo->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm text-slate-600">{{ $ticket->assignedTo->name }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Unassigned</span>
                            @endif
                        </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                            @if($ticket->status == 'closed')
                                <span class="text-xs text-slate-400">Closed</span>
                            @else
                                @if($ticket->sla_due_at)
                                    @php
                                        $isBreached = now()->gt($ticket->sla_due_at);
                                        $timeLeft = now()->diffForHumans($ticket->sla_due_at, ['parts' => 2, 'short' => true, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]);
                                    @endphp
                                    @if($isBreached)
                                        <span class="text-xs font-bold text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            BREACHED {{ $timeLeft }} ago
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-slate-500">
                                            Due in {{ $timeLeft }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">No SLA</span>
                                @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-blue-600 hover:text-blue-900 font-bold text-xs uppercase hover:bg-blue-50 px-3 py-1 rounded transition">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                            No tickets found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
         <div class="px-6 py-4 border-t border-slate-100">
            {{ $tickets->links() }}
        </div>
    </div>
</x-app-layout>