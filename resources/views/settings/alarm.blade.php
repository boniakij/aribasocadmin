<x-app-layout title="Alarm & Notification Settings">
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-red-500/10 rounded-lg border border-red-500/20">
                    <svg class="w-6 h-6 text-red-500 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-white tracking-tight">
                        Alarm Console <span class="text-slate-500 font-mono text-sm ml-2">v2.4.0</span>
                    </h2>
                    <p class="text-slate-400 text-xs font-mono uppercase tracking-widest">Configuration & Threshold Management</p>
                </div>
            </div>

            <!-- Status Indicator -->
            <div class="hidden md:flex items-center space-x-6">
                <div class="flex flex-col items-end">
                    <span class="text-[10px] text-slate-500 font-bold uppercase">System Status</span>
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.6)]"></span>
                        <span class="text-emerald-400 font-mono text-sm">OPERATIONAL</span>
                    </div>
                </div>
                <div class="h-8 w-[1px] bg-slate-700/50"></div>
                <div class="flex flex-col items-end">
                    <span class="text-[10px] text-slate-500 font-bold uppercase">Active Audio</span>
                    <span class="text-white font-mono text-sm">{{ $settings['alarm_audio_path'] ? basename($settings['alarm_audio_path']) : 'DEFAULT_BEEP' }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        @if (session('success'))
            <div class="glass-card border-emerald-500/30 bg-emerald-500/10 p-4 rounded-xl flex items-center space-x-3 animate-in fade-in slide-in-from-top-4">
                <svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-emerald-200 text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('settings.alarm.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Main Configuration Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                
                <!-- Left Column: Severity Controls -->
                <div class="xl:col-span-2 space-y-6">
                    
                    <!-- Threshold Selection Card -->
                    <div class="glass-card p-6 rounded-2xl border border-white/5 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-24 h-24 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>

                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-1.5 h-6 bg-indigo-500 rounded-full"></div>
                            <h3 class="text-lg font-bold text-white uppercase tracking-wider">Trigger Logic</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <!-- Alarm Trigger -->
                            <div x-data="{ enabled: {{ $settings['alarm_automation_enabled'] ? 'true' : 'false' }}, selected: '{{ $settings['alarm_min_severity'] }}' }">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h4 class="text-white font-bold">Audio Alarms</h4>
                                        <p class="text-slate-500 text-xs">Real-time terminal audio alerts</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="alarm_enabled" value="1" class="sr-only peer" 
                                               x-model="enabled" 
                                               @change="$el.form.submit()"
                                               {{ $settings['alarm_automation_enabled'] ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 shadow-inner"></div>
                                    </label>
                                </div>

                                <div class="grid grid-cols-4 gap-2" :class="{ 'opacity-30 grayscale pointer-events-none': !enabled }">
                                    @foreach([
                                        'low' => ['color' => 'blue', 'label' => 'LOW', 'desc' => 'All events', 'shadow' => 'rgba(59,130,246,0.5)'],
                                        'medium' => ['color' => 'yellow', 'label' => 'MED', 'desc' => 'Med+', 'shadow' => 'rgba(234,179,8,0.5)'],
                                        'high' => ['color' => 'orange', 'label' => 'HIGH', 'desc' => 'High+', 'shadow' => 'rgba(249,115,22,0.5)'],
                                        'critical' => ['color' => 'red', 'label' => 'CRIT', 'desc' => 'Crit only', 'shadow' => 'rgba(239,68,68,0.5)']
                                    ] as $level => $cfg)
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="min_severity" value="{{ $level }}" class="sr-only" x-model="selected" @change="$el.form.submit()">
                                            <div class="h-16 rounded-lg border-2 flex flex-col items-center justify-center transition-all duration-300"
                                                 :class="selected === '{{ $level }}' 
                                                    ? 'border-{{ $cfg['color'] }}-500 bg-{{ $cfg['color'] }}-500/20' 
                                                    : 'border-slate-800 bg-slate-900/50 hover:border-slate-700'"
                                                 :style="selected === '{{ $level }}' ? 'box-shadow: 0 0 15px {{ $cfg['shadow'] }}' : ''">
                                                <span class="text-[10px] font-bold transition-colors" 
                                                      :class="selected === '{{ $level }}' ? 'text-{{ $cfg['color'] }}-400' : 'text-slate-500'">{{ $cfg['label'] }}</span>
                                                <span class="text-[8px] font-mono opacity-60 uppercase"
                                                      :class="selected === '{{ $level }}' ? 'text-{{ $cfg['color'] }}-400' : 'text-slate-600'">{{ $cfg['desc'] }}</span>
                                                <div class="w-1.5 h-1.5 rounded-full mt-1.5" 
                                                     :class="selected === '{{ $level }}' ? 'bg-{{ $cfg['color'] }}-500 animate-pulse' : 'bg-slate-700'"></div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Ticket Trigger -->
                            <div x-data="{ enabled: {{ $settings['ticket_automation_enabled'] ? 'true' : 'false' }}, selected: '{{ $settings['ticket_min_severity'] }}' }">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h4 class="text-white font-bold">Ticket Creation</h4>
                                        <p class="text-slate-500 text-xs">Automated case management</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="ticket_enabled" value="1" class="sr-only peer" 
                                               x-model="enabled" 
                                               {{ $settings['ticket_automation_enabled'] ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600 shadow-inner"></div>
                                    </label>
                                </div>

                                <div class="grid grid-cols-4 gap-2" :class="{ 'opacity-30 grayscale pointer-events-none': !enabled }">
                                    @foreach([
                                        'low' => ['color' => 'sky', 'label' => 'LOW', 'desc' => 'All events', 'shadow' => 'rgba(14,165,233,0.5)'],
                                        'medium' => ['color' => 'emerald', 'label' => 'MED', 'desc' => 'Med+', 'shadow' => 'rgba(16,185,129,0.5)'],
                                        'high' => ['color' => 'amber', 'label' => 'HIGH', 'desc' => 'High+', 'shadow' => 'rgba(245,158,11,0.5)'],
                                        'critical' => ['color' => 'rose', 'label' => 'CRIT', 'desc' => 'Crit only', 'shadow' => 'rgba(244,63,94,0.5)']
                                    ] as $level => $cfg)
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="ticket_min_severity" value="{{ $level }}" class="sr-only" x-model="selected">
                                            <div class="h-16 rounded-lg border-2 flex flex-col items-center justify-center transition-all duration-300"
                                                 :class="selected === '{{ $level }}' 
                                                    ? 'border-{{ $cfg['color'] }}-500 bg-{{ $cfg['color'] }}-500/20' 
                                                    : 'border-slate-800 bg-slate-900/50 hover:border-slate-700'"
                                                 :style="selected === '{{ $level }}' ? 'box-shadow: 0 0 15px {{ $cfg['shadow'] }}' : ''">
                                                <span class="text-[10px] font-bold transition-colors" 
                                                      :class="selected === '{{ $level }}' ? 'text-{{ $cfg['color'] }}-400' : 'text-slate-500'">{{ $cfg['label'] }}</span>
                                                <span class="text-[8px] font-mono opacity-60 uppercase"
                                                      :class="selected === '{{ $level }}' ? 'text-{{ $cfg['color'] }}-400' : 'text-slate-600'">{{ $cfg['desc'] }}</span>
                                                <div class="w-1.5 h-1.5 rounded-full mt-1.5" 
                                                     :class="selected === '{{ $level }}' ? 'bg-{{ $cfg['color'] }}-500 animate-pulse' : 'bg-slate-700'"></div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Audio Matrix -->
                    <div class="glass-card p-6 rounded-2xl border border-white/5">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center space-x-3">
                                <div class="w-1.5 h-6 bg-pink-500 rounded-full"></div>
                                <h3 class="text-lg font-bold text-white uppercase tracking-wider">Audio Payload Library</h3>
                            </div>
                            
                            <div x-data="{ uploading: false }">
                                <label class="cursor-pointer bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold py-2 px-4 rounded-lg border border-white/10 transition-colors flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>UPLOAD PAYLOAD</span>
                                    <input type="file" name="alarm_audio" accept=".mp3,.wav" class="hidden" @change="uploading = true; $el.form.submit()">
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($audioFiles as $audio)
                                <div class="relative group">
                                    <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl opacity-0 group-hover:opacity-10 transition duration-300"></div>
                                    <div class="relative bg-slate-900/80 border border-white/5 rounded-xl p-4 flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 group-hover:text-indigo-400 transition-colors">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-white truncate max-w-[150px] font-mono">{{ $audio['name'] }}</h4>
                                                <span class="text-[10px] text-slate-500 font-mono">{{ $audio['size'] }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                            <!-- Preview Mini Player -->
                                            <button type="button" 
                                                    onclick="new Audio('{{ $audio['path'] }}').play()"
                                                    class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                                                </svg>
                                            </button>

                                            @if($settings['alarm_audio_path'] != $audio['path'])
                                                <button type="button" 
                                                        onclick="submitAudioAction('{{ route('settings.alarm.audio.active') }}', 'audio_path', '{{ $audio['path'] }}')"
                                                        class="text-[10px] font-bold text-indigo-400 hover:text-indigo-300 uppercase tracking-tighter bg-indigo-500/10 px-2 py-1 rounded border border-indigo-500/20">
                                                    SET
                                                </button>
                                                
                                                <button type="button" 
                                                        onclick="if(confirm('Delete payload?')) submitAudioAction('{{ route('settings.alarm.audio.delete') }}', 'filename', '{{ $audio['name'] }}', 'DELETE')"
                                                        class="p-2 text-slate-500 hover:text-red-400 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @else
                                                <div class="px-2 py-1 rounded bg-emerald-500/20 border border-emerald-500/30">
                                                    <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest animate-pulse">ACTIVE</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-2 py-12 text-center border-2 border-dashed border-slate-800 rounded-2xl">
                                    <p class="text-slate-500 font-mono text-sm uppercase tracking-widest">No Custom Payloads Detected</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Column: Constraints & Execution -->
                <div class="space-y-6">
                    
                    <!-- Daily Limit Gauge -->
                    <div class="glass-card p-6 rounded-2xl border border-white/5 flex flex-col h-full justify-between">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-1.5 h-6 bg-cyan-500 rounded-full"></div>
                            <h3 class="text-lg font-bold text-white uppercase tracking-wider">Flood Protection</h3>
                        </div>

                        <div class="relative py-8 flex flex-col items-center">
                            <div class="w-40 h-40 rounded-full border-8 border-slate-800 flex items-center justify-center relative overflow-hidden group">
                                <div class="absolute inset-0 bg-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                                <div class="text-center z-10">
                                    <input type="number" name="daily_limit" value="{{ $settings['alarm_daily_limit'] }}" 
                                           class="bg-transparent border-0 text-3xl font-black text-white text-center w-24 focus:ring-0 p-0 font-mono">
                                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">MAX / DAY</p>
                                </div>
                                <!-- Decorative SVG Gauge Ring -->
                                <svg class="absolute inset-0 w-full h-full -rotate-90">
                                    <circle cx="80" cy="80" r="72" fill="transparent" stroke="currentColor" stroke-width="8" class="text-cyan-500/20" />
                                    <circle cx="80" cy="80" r="72" fill="transparent" stroke="currentColor" stroke-width="8" stroke-dasharray="452" stroke-dashoffset="100" class="text-cyan-500 drop-shadow-[0_0_8px_rgba(6,182,212,0.5)]" />
                                </svg>
                            </div>
                        </div>

                        <div class="bg-slate-950/50 p-4 rounded-xl border border-white/5">
                            <div class="flex justify-between text-[10px] font-mono text-slate-500 mb-2">
                                <span>SYSTEM LOG</span>
                                <span>{{ date('H:i:s') }}</span>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed italic">"Notification throttling active. Systems exceeding limit will be cached until UTC rollover."</p>
                        </div>
                    </div>

                    <!-- Action Terminal -->
                    <div class="glass-card p-6 rounded-2xl border border-white/5 flex flex-col bg-slate-950/20">
                         <div class="flex items-center space-x-3 mb-6">
                            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                            <h3 class="text-lg font-bold text-white uppercase tracking-wider">Commit Changes</h3>
                        </div>

                        <p class="text-xs text-slate-400 mb-8 leading-relaxed font-mono">
                            Updating thresholds will modify the global detection logic immediately. Ensure all operators are notified of severity shift.
                        </p>

                        <button type="submit"
                            class="w-full py-4 bg-gradient-to-br from-indigo-600 to-purple-700 hover:from-indigo-500 hover:to-purple-600 text-white font-black text-sm uppercase tracking-[0.3em] rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-[0.98] border border-white/10 group">
                            <span class="flex items-center justify-center space-x-3">
                                <span>SYNC CONFIGURATION</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </span>
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <!-- Alpine.js Toast Notification (Global fallback) -->
    <div x-data="{ show: false, message: '' }" 
         x-on:notify.window="show = true; message = $event.detail; setTimeout(() => show = false, 3000)"
         class="fixed top-5 right-5 z-50">
        <div x-show="show" 
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-100"
             class="glass-card border-cyan-500/30 p-4 rounded-xl shadow-2xl">
            <div class="flex items-center space-x-3">
                <div class="w-2 h-2 rounded-full bg-cyan-500 animate-ping"></div>
                <p class="text-sm font-bold text-white" x-text="message"></p>
            </div>
        </div>
    </div>

    <!-- Audio Action Helper Form -->
    <form id="audio-action-form" method="POST" class="hidden">
        @csrf
        <div id="audio-action-method"></div>
        <input type="hidden" id="audio-action-input" name="">
    </form>

    <script>
        function submitAudioAction(url, inputName, inputValue, method = 'POST') {
            const form = document.getElementById('audio-action-form');
            const input = document.getElementById('audio-action-input');
            const methodDiv = document.getElementById('audio-action-method');
            
            form.action = url;
            input.name = inputName;
            input.value = inputValue;
            
            if (method === 'DELETE') {
                methodDiv.innerHTML = '@method("DELETE")';
            } else {
                methodDiv.innerHTML = '';
            }
            
            form.submit();
        }
    </script>
</x-app-layout>