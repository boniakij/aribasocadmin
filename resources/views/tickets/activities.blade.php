<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                 <a href="{{ route('tickets.show', $ticket) }}" class="text-slate-500 hover:text-indigo-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                 </a>
                 <h2 class="font-bold text-2xl text-slate-900 dark:text-gray-100 leading-tight">
                    Ticket Activity Log
                    <span class="text-sm font-mono text-slate-500 ml-2">#{{ $ticket->ticket_no }}</span>
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <!-- New Activity Form -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-8 border border-slate-200 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Add Manual Activity / Note</h3>
            <form action="{{ route('tickets.activities.store', $ticket) }}" method="POST">
                @csrf
                <textarea name="description" rows="3" placeholder="Log a phone call, manual update, or observation..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 mb-4"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition">
                        Log Activity
                    </button>
                </div>
            </form>
        </div>

        <!-- Timeline -->
        <div class="relative border-l-2 border-indigo-200 dark:border-indigo-900 ml-3 space-y-8">
            @foreach($ticket->activities()->latest()->get() as $activity)
                <div class="relative pl-8 group">
                    <!-- Dot -->
                    <div class="absolute -left-[9px] top-1 w-5 h-5 rounded-full border-2 border-white dark:border-gray-900
                        {{ $activity->action == 'note_added' ? 'bg-orange-500' : 
                           ($activity->action == 'assigned' ? 'bg-blue-500' :
                           ($activity->action == 'status_updated' ? 'bg-purple-500' : 'bg-gray-400')) }}">
                    </div>
                    
                    <!-- Content Card -->
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-4 border border-slate-100 dark:border-gray-700 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-1">
                            <div>
                                <span class="font-bold text-gray-800 dark:text-gray-200">{{ $activity->user->name ?? 'System' }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    @switch($activity->action)
                                        @case('assigned')
                                            assigned this ticket to 
                                            @php $assignee = \App\Models\User::find($activity->meta_json['assigned_to'] ?? 0); @endphp
                                            <span class="font-semibold text-blue-600">{{ $assignee->name ?? 'User' }}</span>
                                            @break
                                        @case('status_updated')
                                            changed status to <span class="uppercase font-mono text-xs font-bold px-1 py-0.5 rounded bg-slate-100 text-slate-700">{{ $activity->to_status }}</span>
                                            @break
                                        @case('note_added')
                                            added a note
                                            @break
                                        @case('artifact_uploaded')
                                            uploaded usage evidence
                                            @break
                                        @default
                                            performed {{ str_replace('_', ' ', $activity->action) }}
                                    @endswitch
                                </span>
                            </div>
                            <span class="text-xs text-gray-400 whitespace-nowrap">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                        
                        @if($activity->meta_json)
                            <div class="text-sm text-gray-600 dark:text-gray-300 mt-2 bg-slate-50 dark:bg-gray-700/50 p-3 rounded text-left">
                                @if(isset($activity->meta_json['note']))
                                    {{ $activity->meta_json['note'] }}
                                @elseif(isset($activity->meta_json['file']))
                                    File: <span class="font-mono">{{ $activity->meta_json['file'] }}</span>
                                @else
                                    <pre class="text-xs">{{ json_encode($activity->meta_json, JSON_PRETTY_PRINT) }}</pre>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            @if($ticket->activities->count() == 0)
                <div class="pl-8 text-gray-500 italic">No activity recorded yet.</div>
            @endif
        </div>
    </div>
</x-app-layout>
