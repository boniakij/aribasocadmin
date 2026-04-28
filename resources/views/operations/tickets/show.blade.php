<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
                {{ $ticket->ticket_no }}: {{ $ticket->title }}
            </h2>
            <div class="text-sm text-gray-500">
                Created {{ $ticket->created_at->format('M d, Y H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column: Properties -->
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-900 dark:text-white">Details</h3>

                    <form action="{{ route('operations.tickets.update', $ticket->id) }}" method="POST"
                        class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white shadow-sm"
                                onchange="this.form.submit()">
                                @foreach(['new', 'assigned', 'investigation', 'containment', 'resolved', 'closed', 'false_positive'] as $s)
                                    <option value="{{ $s }}" {{ $ticket->status === $s ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Assignee -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Assignee</label>
                            <select name="assigned_to"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white shadow-sm"
                                onchange="this.form.submit()">
                                <option value="">-- Unassigned --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SLA -->
                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">SLA Due</span>
                            <span
                                class="block text-xl font-mono {{ $ticket->sla_due_at < now() && $ticket->status !== 'closed' ? 'text-red-600 font-bold' : 'text-gray-900 dark:text-white' }}">
                                {{ $ticket->sla_due_at->format('M d H:i') }}
                                <span class="text-xs text-gray-500">({{ $ticket->sla_due_at->diffForHumans() }})</span>
                            </span>
                        </div>
                    </form>
                </div>

                <!-- Linked Alerts List -->
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-900 dark:text-white">Linked Alerts</h3>
                    <div class="space-y-3">
                        @foreach($ticket->alerts as $alert)
                            <div
                                class="p-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                                <div class="flex justify-between text-xs font-bold text-gray-500 uppercase">
                                    <span>{{ $alert->severity }}</span>
                                    <span>{{ $alert->received_at->format('H:i:s') }}</span>
                                </div>
                                <div class="mt-1 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $alert->description }}
                                </div>
                                <div class="mt-1 text-xs font-mono text-gray-500">
                                    {{ $alert->src_ip }} &rarr; {{ $alert->dst_ip ?? 'Internal' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Activity & Comments -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Resolution Box (if Resolved) -->
                @if($ticket->status === 'resolved' || $ticket->status === 'closed')
                    <div class="bg-green-50 dark:bg-green-900 border-l-4 border-green-500 p-4">
                        <h3 class="font-bold text-green-800 dark:text-green-200">Resolution</h3>
                        <p class="text-green-700 dark:text-green-300 mt-1">
                            {{ $ticket->resolution ?? 'No resolution notes provided.' }}</p>
                    </div>
                @endif

                <!-- Comments Form -->
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-900 dark:text-white">Discussion</h3>

                    <div class="space-y-6 mb-8">
                        @foreach($ticket->comments as $comment)
                            <div class="flex gap-4">
                                <div
                                    class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center font-bold text-gray-600">
                                    {{ substr($comment->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="font-bold text-gray-900 dark:text-white">{{ $comment->user->name }}</span>
                                        <span
                                            class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div
                                        class="mt-1 text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-3 rounded-lg">
                                        {{ $comment->comment }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('operations.tickets.comment', $ticket->id) }}" method="POST">
                        @csrf
                        <textarea name="comment" rows="3"
                            class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Add a note or update..."></textarea>
                        <div class="mt-2 flex justify-end">
                            <button type="submit"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-md font-bold hover:bg-indigo-700">Post
                                Comment</button>
                        </div>
                    </form>
                </div>

                <!-- Audit Log -->
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-900 dark:text-white">Activity Log</h3>
                    <div class="flow-root">
                        <ul role="list" class="-mb-8">
                            @foreach($ticket->activities->sortByDesc('created_at') as $activity)
                                <li>
                                    <div class="relative pb-8">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700"
                                                aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span
                                                    class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center ring-8 ring-white dark:ring-gray-800">
                                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                                <div>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                                        <span
                                                            class="font-medium text-gray-900 dark:text-white">{{ $activity->user->name }}</span>
                                                        {{ str_replace('_', ' ', $activity->action) }}
                                                        @if($activity->from_status)
                                                            from <span
                                                                class="font-mono text-xs">{{ $activity->from_status }}</span> to
                                                            <span class="font-mono text-xs">{{ $activity->to_status }}</span>
                                                        @endif
                                                    </p>
                                                    @if($activity->meta_json)
                                                        <p class="text-xs text-gray-400 mt-1 font-mono">
                                                            {{ json_encode($activity->meta_json) }}</p>
                                                    @endif
                                                </div>
                                                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                                    {{ $activity->created_at->format('M d H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>