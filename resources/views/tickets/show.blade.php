<x-app-layout title="Ticket #{{ $ticket->ticket_no }}">
    <div class="min-h-screen bg-slate-950 py-8 text-slate-300 font-sans selection:bg-indigo-500/30">
        
        <!-- Header Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-cyan-500 rounded-lg blur opacity-30 group-hover:opacity-100 transition duration-200"></div>
                        <span class="relative px-4 py-2 bg-slate-900 text-white font-mono text-lg font-bold rounded-lg border border-slate-700 shadow-xl">
                            {{ $ticket->ticket_no }}
                        </span>
                    </div>
                    <div>
                        <h2 class="font-bold text-3xl text-white tracking-tight leading-tight glow-text">
                            {{ $ticket->title }}
                        </h2>
                        <p class="text-xs text-slate-500 uppercase tracking-widest mt-1 font-semibold">Incident Response &bull; {{ $ticket->created_at->format('M d, Y H:i') }} UTC</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                     @php
                        $statusStyles = [
                            'new' => 'bg-blue-500/10 text-blue-400 border-blue-500/20 ring-blue-500/10',
                            'assigned' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20 ring-indigo-500/10',
                            'investigation' => 'bg-purple-500/10 text-purple-400 border-purple-500/20 ring-purple-500/10',
                            'containment' => 'bg-orange-500/10 text-orange-400 border-orange-500/20 ring-orange-500/10',
                            'resolved' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 ring-emerald-500/10',
                            'closed' => 'bg-slate-700/50 text-slate-400 border-slate-600 ring-slate-700',
                            'false_positive' => 'bg-slate-500/10 text-slate-400 border-slate-500/20 ring-slate-500/10',
                        ];
                    @endphp
                    <span class="px-4 py-1.5 text-sm font-bold uppercase tracking-wider rounded-full border ring-1 backdrop-blur-md {{ $statusStyles[$ticket->status] ?? 'bg-slate-800 text-slate-300 border-slate-700' }}">
                        {{ str_replace('_', ' ', $ticket->status) }}
                    </span>

                    @if($ticket->status !== 'closed')
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2 px-5 rounded-lg shadow-lg shadow-indigo-500/20 transition-all duration-200 border border-indigo-500/50">
                                <span>Actions</span>
                                <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="open" 
                                x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-56 bg-slate-900 border border-slate-700 rounded-xl shadow-2xl z-50 overflow-hidden divide-y divide-slate-800" style="display: none;">
                                
                                <a href="{{ route('chat.start', ['type' => 'ticket', 'id' => $ticket->id]) }}" 
                                   class="block px-4 py-3 text-sm text-indigo-400 hover:bg-slate-800 hover:text-indigo-300 transition-colors flex items-center font-medium">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                                    Enter War Room
                                </a>

                                <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="closed">
                                    <button class="w-full text-left px-4 py-3 text-sm text-red-400 hover:bg-slate-800 hover:text-red-300 transition-colors flex items-center font-medium">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        Close Ticket
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT COLUMN (Main) -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Summary Card -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden relative group">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                                <span class="p-1 rounded bg-indigo-500/20 text-indigo-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg></span>
                                Incident Summary
                            </h3>
                        </div>
                        <div class="prose prose-invert max-w-none text-slate-300 text-sm leading-relaxed">
                            {{ $ticket->summary ?? 'No summary provided.' }}
                        </div>
                    </div>
                </div>

                <!-- ALERT MAPPING -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center backdrop-blur-sm">
                        <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider flex items-center gap-2">
                            <span class="p-1 rounded bg-orange-500/20 text-orange-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg></span>
                            Linked Alerts
                        </h3>
                        <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700 text-xs font-mono text-slate-400">{{ $ticket->alerts->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-800">
                        @forelse($ticket->alerts as $alert)
                            <div class="px-6 py-4 hover:bg-slate-800/50 transition-colors group">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="flex items-center gap-3 mb-2">
                                             @php
                                                $sevColor = match($alert->severity) {
                                                    'critical' => 'text-red-400 bg-red-500/10 border-red-500/20',
                                                    'high' => 'text-orange-400 bg-orange-500/10 border-orange-500/20',
                                                    'medium' => 'text-yellow-400 bg-yellow-500/10 border-yellow-500/20',
                                                    default => 'text-blue-400 bg-blue-500/10 border-blue-500/20',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded border {{ $sevColor }}">
                                                {{ $alert->severity }}
                                            </span>
                                            <span class="text-xs font-mono text-slate-500">{{ $alert->created_at->format('H:i:s UTC') }}</span>
                                        </div>
                                        <p class="text-sm text-slate-200 font-medium">{{ $alert->description }}</p>
                                        <p class="text-xs text-slate-500 mt-1">Source: <span class="text-slate-400">{{ $alert->agent->name ?? 'Unknown' }}</span></p>
                                    </div>
                                    <a href="{{ route('alerts.show', $alert) }}" class="opacity-0 group-hover:opacity-100 transition-opacity p-2 text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-500 text-sm">No linked alerts found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- OBSERVABLES (IOCs) -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                        <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider flex items-center gap-2">
                            <span class="p-1 rounded bg-red-500/20 text-red-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></span>
                            Observables (IOCs)
                        </h3>
                        <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700 text-xs font-mono text-slate-400">{{ $ticket->observables->count() }}</span>
                    </div>
                    @if($ticket->observables->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-400">
                                <thead class="bg-slate-950/50 text-xs uppercase font-bold text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3">Type</th>
                                        <th class="px-6 py-3">Value</th>
                                        <th class="px-6 py-3">Reputation</th>
                                        <th class="px-6 py-3">Source</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800">
                                    @foreach($ticket->observables as $obs)
                                        <tr class="hover:bg-slate-800/30 transition-colors">
                                            <td class="px-6 py-3 font-mono text-xs text-indigo-400">{{ $obs->type }}</td>
                                            <td class="px-6 py-3 font-mono text-slate-200 select-all">{{ $obs->value }}</td>
                                            <td class="px-6 py-3">
                                                @if(is_null($obs->reputation_score))
                                                    <span class="text-xs text-slate-500">Pending</span>
                                                @elseif($obs->reputation_score > 0)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-500/20 text-red-400 border border-red-500/30">
                                                        MALICIOUS ({{ $obs->reputation_score }})
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                                        SAFE
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-3 text-xs">{{ $obs->source }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center text-slate-500 italic text-sm">No observables extracted.</div>
                    @endif
                </div>

                <!-- HISTORY & ACTIVITY -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50">
                        <h3 class="text-sm font-bold text-slate-100 uppercase tracking-wider flex items-center gap-2">
                             <span class="p-1 rounded bg-pink-500/20 text-pink-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span>
                             Investigation Timeline
                        </h3>
                    </div>
                    <div class="p-6 bg-slate-900/50">
                        
                        <!-- Input -->
                        <div class="flex gap-4 mb-8">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-indigo-400 font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <form action="{{ route('tickets.activities.store', $ticket) }}" method="POST" class="flex-1 relative">
                                @csrf
                                <textarea name="description" rows="2" class="w-full bg-slate-950 border border-slate-700 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 p-4 shadow-inner resize-none" placeholder="Add an investigation note..."></textarea>
                                <button type="submit" class="absolute bottom-2 right-2 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-lg shadow-lg hover:shadow-indigo-500/20 transition-all">POST</button>
                            </form>
                        </div>

                        <!-- Stream -->
                        <div class="space-y-6 relative ml-5">
                             <div class="absolute left-0 top-0 bottom-0 w-px bg-slate-800"></div>

                            @php
                                $activities = $ticket->comments->map(function ($c) { $c->type = 'comment'; return $c; })
                                    ->concat($ticket->activities->map(function ($a) { $a->type = 'activity'; return $a; }))
                                    ->sortByDesc('created_at');
                            @endphp

                            @foreach($activities as $item)
                                <div class="relative group pl-8">
                                    <div class="absolute left-[-5px] top-1.5 w-2.5 h-2.5 rounded-full border-2 border-slate-900 {{ $item->type == 'comment' ? 'bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.5)]' : 'bg-slate-600' }}"></div>
                                    
                                    <div class="flex items-baseline justify-between mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-slate-200">{{ $item->user->name }}</span>
                                            <span class="text-xs text-slate-500">{{ $item->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>

                                    <div class="inline-block p-4 rounded-xl {{ $item->type == 'comment' ? 'bg-slate-800 border-slate-700 text-slate-300' : 'bg-transparent text-slate-400 italic text-sm' }} border {{ $item->type == 'comment' ? '' : 'border-transparent' }}">
                                        @if($item->type == 'comment')
                                            {{ $item->comment }}
                                        @else
                                            <span>{{ ucfirst(str_replace('_', ' ', $item->action)) }}</span>
                                            @if($item->to_status)
                                                <span class="mx-1 px-1.5 py-0.5 rounded bg-slate-800 text-xs uppercase">{{ $item->to_status }}</span>
                                            @endif
                                            @if($item->meta_json)
                                                <code class="block mt-2 text-xs font-mono text-slate-500 break-all">{{ json_encode($item->meta_json) }}</code>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (Sidebar) -->
            <div class="space-y-8">
                
                <!-- CASE DETAILS -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                         <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Case Details</h3>
                         <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    </div>
                    
                    <div class="p-6 space-y-5">
                       <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-5">
                            @csrf @method('PUT')

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Status</label>
                                <div class="relative">
                                    <select name="status" onchange="this.form.submit()" class="w-full bg-slate-950 text-sm text-white border border-slate-700 rounded-lg focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 appearance-none py-2.5 pl-3 pr-8 shadow-inner">
                                        @foreach(['new', 'assigned', 'investigation', 'containment', 'resolved', 'closed', 'false_positive'] as $s)
                                            <option value="{{ $s }}" {{ $ticket->status == $s ? 'selected' : '' }} class="bg-slate-900">{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Assignee</label>
                                 <div class="relative">
                                    <select name="assigned_to" onchange="this.form.submit()" class="w-full bg-slate-950 text-sm text-white border border-slate-700 rounded-lg focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 appearance-none py-2.5 pl-3 pr-8 shadow-inner">
                                        <option value="" class="text-slate-500">Unassigned</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }} class="bg-slate-900">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                     <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></div>
                                </div>
                            </div>

                             <div>
                                <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Escalation</label>
                                 <div class="relative">
                                    <select name="escalation_level" onchange="this.form.submit()" class="w-full bg-slate-950 text-sm text-white border border-slate-700 rounded-lg focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 appearance-none py-2.5 pl-3 pr-8 shadow-inner">
                                         <option value="l1" {{ $ticket->escalation_level == 'l1' ? 'selected' : '' }}>Tier 1 (Triage)</option>
                                         <option value="l2" {{ $ticket->escalation_level == 'l2' ? 'selected' : '' }}>Tier 2 (Investigation)</option>
                                         <option value="l3" {{ $ticket->escalation_level == 'l3' ? 'selected' : '' }}>Tier 3 (Response)</option>
                                    </select>
                                     <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></div>
                                </div>
                            </div>
                       </form>

                       <!-- SLA -->
                       <div class="pt-6 border-t border-slate-800">
                           <div class="flex justify-between items-end mb-2">
                               <label class="text-xs font-bold text-slate-500 uppercase">SLA Timer</label>
                               @php $timeLeft = now()->diffInMinutes($ticket->sla_due_at, false); @endphp
                               <span class="text-xs font-mono font-bold {{ $timeLeft < 0 ? 'text-red-500' : 'text-emerald-400' }}">
                                   {{ $ticket->sla_due_at->diffForHumans() }}
                               </span>
                           </div>
                           @php $percent = max(0, min(100, ($timeLeft / (24 * 60)) * 100)); @endphp
                           <div class="w-full bg-slate-950 rounded-full h-1.5 overflow-hidden border border-slate-800">
                               <div class="bg-gradient-to-r {{ $timeLeft < 0 ? 'from-red-600 to-red-500' : 'from-emerald-600 to-emerald-400' }} h-full transition-all duration-1000 shadow-[0_0_10px_currentColor]" style="width: {{ 100 - $percent }}%"></div>
                           </div>
                       </div>
                    </div>
                </div>

                <!-- METADATA -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800">
                         <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Metadata</h3>
                    </div>
                    <div class="p-6 space-y-4 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Severity</span>
                            @php
                                $sColor = match($ticket->severity) {
                                    'critical' => 'text-red-400 border-red-500/20 bg-red-500/10',
                                    'high' => 'text-orange-400 border-orange-500/20 bg-orange-500/10',
                                    'medium' => 'text-yellow-400 border-yellow-500/20 bg-yellow-500/10',
                                    default => 'text-blue-400 border-blue-500/20 bg-blue-500/10'
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded border text-xs font-bold uppercase {{ $sColor }}">{{ $ticket->severity }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Category</span>
                            <span class="text-white font-medium">{{ $ticket->category }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">Reporter</span>
                            <span class="text-slate-300">{{ $ticket->createdBy->name ?? 'System' }}</span>
                        </div>
                    </div>
                </div>

                <!-- ARTIFACTS -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800 flex justify-between items-center">
                         <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Artifacts</h3>
                         <button onclick="document.getElementById('artifactInput').click()" class="text-cyan-400 hover:text-cyan-300 text-xs font-bold uppercase hover:underline">Upload</button>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-4">
                             @forelse($ticket->artifacts as $artifact)
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3 overflow-hidden">
                                        <div class="p-2 rounded bg-slate-800 text-cyan-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg></div>
                                        <div class="min-w-0">
                                            <p class="text-sm text-slate-200 truncate font-medium">{{ $artifact->file_name }}</p>
                                            <p class="text-[10px] text-slate-500 uppercase">{{ round($artifact->file_size / 1024) }} KB</p>
                                        </div>
                                    </div>
                                    <form action="{{ route('tickets.artifacts.destroy', ['ticket' => $ticket->id, 'artifact' => $artifact->id]) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="text-slate-600 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                    </form>
                                </li>
                            @empty
                                <li class="text-center text-slate-600 text-xs italic">No evidence uploaded.</li>
                            @endforelse
                        </ul>

                        <form action="{{ route('tickets.artifacts.store', $ticket) }}" method="POST" enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" name="artifact" id="artifactInput" onchange="this.form.submit()">
                        </form>
                    </div>
                </div>

                <!-- PLAYBOOKS -->
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-xl overflow-hidden relative">
                     <div class="absolute top-0 right-0 w-32 h-32 bg-purple-500/5 rounded-full blur-3xl pointer-events-none"></div>
                     <div class="px-6 py-4 border-b border-slate-800">
                         <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Response Actions</h3>
                    </div>
                    <div class="p-6">
                        @if($playbooks->count() > 0)
                            <form action="" method="POST" id="playbookForm">
                                @csrf
                                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                                
                                <div class="flex gap-2 mb-4">
                                     <div class="relative flex-1">
                                        <select id="playbookSelect" class="w-full bg-slate-950 text-sm text-white border border-slate-700 rounded-lg focus:ring-1 focus:ring-purple-500 appearance-none py-2.5 pl-3 pr-8 shadow-inner">
                                            <option value="" disabled selected>Select Playbook...</option>
                                            @foreach($playbooks as $playbook)
                                                <option value="{{ $playbook->id }}">{{ $playbook->name }}</option>
                                            @endforeach
                                        </select>
                                         <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg></div>
                                    </div>
                                    <button type="button" onclick="runPlaybook()" class="bg-purple-600 hover:bg-purple-500 text-white rounded-lg px-3 shadow-lg hover:shadow-purple-500/20 transition-all">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /></svg>
                                    </button>
                                </div>
                            </form>
                            <script>
                                function runPlaybook() {
                                    const id = document.getElementById('playbookSelect').value;
                                    if (!id) return alert('Select a playbook first');
                                    const form = document.getElementById('playbookForm');
                                    form.action = `/playbooks/${id}/run`;
                                    form.submit();
                                }
                            </script>
                        @endif

                        <!-- Last Run -->
                        @php $lastRun = $ticket->playbookRuns()->latest()->first(); @endphp
                        @if($lastRun)
                             <div class="mt-4 pt-4 border-t border-slate-800">
                                 <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Last Execution</p>
                                 <div class="flex justify-between items-center text-sm">
                                     <span class="text-slate-300">{{ $lastRun->playbook->name }}</span>
                                     <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded {{ $lastRun->status == 'completed' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">{{ $lastRun->status }}</span>
                                 </div>
                             </div>
                        @else
                            <p class="text-center text-xs text-slate-600 italic">No automated actions taken yet.</p>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>