<x-app-layout title="Alarm & Notification Settings">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Alarm Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700">

                <!-- Header Section -->
                <div class="p-8 bg-gradient-to-r from-red-500 to-orange-600 text-white">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-white/20 rounded-lg backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold">Alarm Rules & Thresholds</h3>
                            <p class="text-red-100 opacity-90 mt-1">Configure severity levels for automated alarms and
                                ticket generation.</p>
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

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('settings.alarm.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Automated Logic Section -->
                        <div class="mb-8 p-8 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg">
                            <div class="flex items-center mb-8 pb-4 border-b border-slate-100 dark:border-slate-700">
                                <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg mr-4">
                                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-slate-800 dark:text-white">Rule Configuration</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">Define the threshold levels that trigger system actions.</p>
                                </div>
                            </div>

                            <!-- Severity Selection Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <!-- Alarm Threshold -->
                                <!-- Alarm Threshold -->
                                <div x-data="{ enabled: {{ $settings['alarm_automation_enabled'] ? 'true' : 'false' }}, selected: '{{ $settings['alarm_min_severity'] }}' }">
                                    <div class="flex items-center justify-between mb-4">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Alarm Automation</label>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="alarm_enabled" value="1" class="sr-only peer" 
                                                   x-model="enabled" 
                                                   @change="if(enabled) $dispatch('notify', 'Alarm Automation Enabled!'); {{ $settings['alarm_automation_enabled'] ? 'checked' : '' }}">
                                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                                        </label>
                                    </div>
                                    
                                    <div class="space-y-3 transition-opacity duration-200" :class="{ 'opacity-50 pointer-events-none': !enabled }">
                                        @foreach([
                                            'critical' => ['color' => 'red', 'desc' => 'Critical events only'],
                                            'high' => ['color' => 'orange', 'desc' => 'High severity & above'],
                                            'medium' => ['color' => 'yellow', 'desc' => 'Medium severity & above'],
                                            'low' => ['color' => 'blue', 'desc' => 'All events (Low & above)']
                                        ] as $level => $config)
                                            <label class="relative flex items-center justify-between p-4 cursor-pointer rounded-xl border-2 transition-all duration-200 hover:shadow-md"
                                                :class="selected === '{{ $level }}' 
                                                    ? 'border-{{ $config['color'] }}-500 bg-{{ $config['color'] }}-50 dark:bg-{{ $config['color'] }}-900/20' 
                                                    : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'">
                                                <div class="flex items-center">
                                                    <input type="radio" name="min_severity" value="{{ $level }}" class="peer sr-only" x-model="selected">
                                                    <div class="w-5 h-5 rounded-full border-2 mr-3 flex items-center justify-center"
                                                        :class="selected === '{{ $level }}' ? 'border-{{ $config['color'] }}-500' : 'border-slate-300'">
                                                        <div class="w-2.5 h-2.5 rounded-full bg-{{ $config['color'] }}-500 transition-opacity"
                                                            :class="selected === '{{ $level }}' ? 'opacity-100' : 'opacity-0'"></div>
                                                    </div>
                                                    <div>
                                                        <span class="block font-bold text-slate-700 dark:text-slate-200 capitalize">{{ $level }}</span>
                                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $config['desc'] }}</span>
                                                    </div>
                                                </div>
                                                <div x-show="selected === '{{ $level }}'" x-transition>
                                                    <span class="text-xs font-bold text-{{ $config['color'] }}-600 bg-{{ $config['color'] }}-100 px-2 py-1 rounded">ACTIVE</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Ticket Threshold -->
                                <div x-data="{ enabled: {{ $settings['ticket_automation_enabled'] ? 'true' : 'false' }}, selected: '{{ $settings['ticket_min_severity'] }}' }">
                                    <div class="flex items-center justify-between mb-4">
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Ticket Automation</label>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="ticket_enabled" value="1" class="sr-only peer" 
                                                   x-model="enabled" 
                                                   @change="if(enabled) $dispatch('notify', 'Ticket Automation Enabled!'); {{ $settings['ticket_automation_enabled'] ? 'checked' : '' }}">
                                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                                        </label>
                                    </div>

                                    <div class="space-y-3 transition-opacity duration-200" :class="{ 'opacity-50 pointer-events-none': !enabled }">
                                        @foreach([
                                            'critical' => ['color' => 'red', 'desc' => 'Critical events only'],
                                            'high' => ['color' => 'amber', 'desc' => 'High severity & above'],
                                            'medium' => ['color' => 'emerald', 'desc' => 'Medium severity & above'],
                                            'low' => ['color' => 'sky', 'desc' => 'All events (Low & above)']
                                        ] as $level => $config)
                                            <label class="relative flex items-center justify-between p-4 cursor-pointer rounded-xl border-2 transition-all duration-200 hover:shadow-md"
                                                :class="selected === '{{ $level }}' 
                                                    ? 'border-{{ $config['color'] }}-500 bg-{{ $config['color'] }}-50 dark:bg-{{ $config['color'] }}-900/20' 
                                                    : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'">
                                                <div class="flex items-center">
                                                    <input type="radio" name="ticket_min_severity" value="{{ $level }}" class="peer sr-only" x-model="selected">
                                                    <div class="w-5 h-5 rounded-full border-2 mr-3 flex items-center justify-center"
                                                         :class="selected === '{{ $level }}' ? 'border-{{ $config['color'] }}-500' : 'border-slate-300'">
                                                        <div class="w-2.5 h-2.5 rounded-full bg-{{ $config['color'] }}-500 transition-opacity"
                                                             :class="selected === '{{ $level }}' ? 'opacity-100' : 'opacity-0'"></div>
                                                    </div>
                                                    <div>
                                                        <span class="block font-bold text-slate-700 dark:text-slate-200 capitalize">{{ $level }}</span>
                                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $config['desc'] }}</span>
                                                    </div>
                                                </div>
                                                <div x-show="selected === '{{ $level }}'" x-transition>
                                                    <span class="text-xs font-bold text-{{ $config['color'] }}-600 bg-{{ $config['color'] }}-100 px-2 py-1 rounded">ACTIVE</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                         <!-- Audio & General Settings Group -->
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            <!-- Sound Settings -->
                            <div class="lg:col-span-2 p-8 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg">
                                <div class="flex items-center mb-6">
                                    <div class="p-2 bg-pink-50 dark:bg-pink-900/30 rounded-lg mr-4">
                                        <svg class="w-6 h-6 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-800 dark:text-white">Audio Alert Library</h3>
                                </div>
                                
                                <div class="flex flex-col gap-6">
                                     <!-- Upload Area -->
                                    <div x-data="{ fileName: null }">
                                        <label class="block w-full cursor-pointer group">
                                            <input type="file" name="alarm_audio" accept=".mp3,.wav" class="sr-only" 
                                                @change="fileName = $event.target.files[0].name">
                                            <div class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:border-indigo-400 transition-all">
                                                <template x-if="!fileName">
                                                    <div class="flex flex-col items-center">
                                                        <svg class="w-8 h-8 text-slate-400 mb-2 group-hover:text-indigo-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                        </svg>
                                                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Click to upload Audio</span>
                                                        <span class="text-xs text-slate-400 mt-1">.MP3 or .WAV (Max 10MB)</span>
                                                    </div>
                                                </template>
                                                <template x-if="fileName">
                                                    <div class="flex flex-col items-center">
                                                        <svg class="w-8 h-8 text-emerald-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <span class="text-sm font-bold text-slate-800 dark:text-white" x-text="fileName"></span>
                                                        <span class="text-xs text-emerald-500 mt-1">Ready to upload - Click Save below</span>
                                                    </div>
                                                </template>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Audio List -->
                                    <div class="overflow-hidden border border-slate-200 dark:border-slate-700 rounded-xl">
                                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                            <thead class="bg-slate-50 dark:bg-slate-700/50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">File Name</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Size</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Preview</th>
                                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                                                @forelse($audioFiles as $audio)
                                                    <tr class="{{ $settings['alarm_audio_path'] == $audio['path'] ? 'bg-indigo-50 dark:bg-indigo-900/20' : '' }}">
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white flex items-center">
                                                            @if($settings['alarm_audio_path'] == $audio['path'])
                                                                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                                            @endif
                                                            {{ $audio['name'] }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                                            {{ $audio['size'] }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                                            <audio controls class="h-8 w-32">
                                                                <source src="{{ $audio['path'] }}" type="audio/mpeg">
                                                            </audio>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                            <div class="flex items-center justify-end space-x-3">
                                                                @if($settings['alarm_audio_path'] != $audio['path'])
                                                                    <button type="button" 
                                                                        onclick="let form = document.createElement('form');
                                                                            form.method = 'POST';
                                                                            form.action = '{{ route('settings.alarm.audio.active') }}';
                                                                            form.innerHTML = '@csrf <input type=\'hidden\' name=\'audio_path\' value=\'{{ $audio['path'] }}\'>';
                                                                            document.body.appendChild(form);
                                                                            form.submit();"
                                                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-semibold">
                                                                        Set Active
                                                                    </button>
                                                                    
                                                                    <button type="button" 
                                                                        onclick="if(confirm('Delete this file?')) { 
                                                                            let form = document.createElement('form');
                                                                            form.method = 'POST';
                                                                            form.action = '{{ route('settings.alarm.audio.delete') }}';
                                                                            form.innerHTML = '@csrf @method('DELETE') <input type=\'hidden\' name=\'filename\' value=\'{{ $audio['name'] }}\'>';
                                                                            document.body.appendChild(form);
                                                                            form.submit();
                                                                        }"
                                                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                                    </button>
                                                                @else
                                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                                        Active
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-slate-500 dark:text-slate-400">
                                                            No custom audio files uploaded. Default system beep will be used.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Limit Settings -->
                             <div class="p-8 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg flex flex-col justify-center">
                                 <div class="mb-4">
                                     <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Daily Alarm Limit</label>
                                     <div class="relative">
                                         <input type="number" name="daily_limit" value="{{ $settings['alarm_daily_limit'] }}" min="0" class="block w-full pl-4 pr-12 py-3 border-slate-300 dark:border-slate-600 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 dark:bg-slate-700 dark:text-white font-mono text-lg">
                                         <span class="absolute right-4 top-3.5 text-slate-400 text-sm">/ day</span>
                                     </div>
                                     <p class="mt-2 text-xs text-slate-500">Limits total notifications sent (0 = No Limit).</p>
                                 </div>
                             </div>
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end pt-8 mt-4 border-t border-slate-200 dark:border-slate-700">
                            <button type="submit"
                                class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                Save Alarm Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Toast Notification -->
    <div x-data="{ show: false, message: '' }" 
         x-on:notify.window="show = true; message = $event.detail; setTimeout(() => show = false, 3000)"
         class="fixed top-5 right-5 z-50">
        <div x-show="show" 
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg bg-white dark:bg-slate-800 shadow-lg ring-1 ring-black ring-opacity-5">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-gray-900 dark:text-white" x-text="message"></p>
                    </div>
                    <div class="ml-4 flex flex-shrink-0">
                        <button type="button" @click="show = false" class="inline-flex rounded-md bg-white dark:bg-slate-800 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                            </svg>
                        </button>
                    </div>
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

        .toggle-label {
            width: 100%;
            height: 100%;
        }
    </style>
</x-app-layout>