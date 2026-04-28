<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-3 rounded-lg shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 dark:text-white">Wazuh SIEM Integration</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Configure and manage your Wazuh security
                        platform</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div
                        class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 p-4 rounded-r-lg shadow-md animate-fade-in">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div
                        class="bg-gradient-to-r from-red-50 to-pink-50 dark:from-red-900/20 dark:to-pink-900/20 border-l-4 border-red-500 p-4 rounded-r-lg shadow-md animate-fade-in">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Wazuh API Configuration Card -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 px-6 py-5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="bg-white/20 backdrop-blur-sm p-2 rounded-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">API Configuration</h3>
                                    <p class="text-sm text-white/80">Connect to your Wazuh Manager</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($wazuhConfig['enabled'])
                                    <span
                                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-500 text-white shadow-lg">
                                        <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-white/20 text-white backdrop-blur-sm">
                                        <span class="w-2 h-2 bg-white/50 rounded-full mr-2"></span>
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-8">
                        <form action="{{ route('settings.integrations.wazuh.api_config') }}" method="POST"
                            class="space-y-6">
                            @csrf

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Wazuh URL -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center text-sm font-semibold text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                        </svg>
                                        Wazuh Manager URL
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="url" name="base_url" value="{{ $wazuhConfig['base_url'] }}"
                                        class="block w-full px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-sm"
                                        placeholder="https://10.24.66.2:55000" required>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center mt-1">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Include protocol and port (e.g., https://10.24.66.2:55000)
                                    </p>
                                </div>

                                <!-- Username -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center text-sm font-semibold text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Username
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="text" name="username" value="{{ $wazuhConfig['username'] }}"
                                        class="block w-full px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-sm"
                                        placeholder="ariba_SOC" required>
                                </div>

                                <!-- Password -->
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center text-sm font-semibold text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        Password
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="password" name="password"
                                        class="block w-full px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-slate-600 dark:bg-slate-900 text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-sm"
                                        placeholder="••••••••••••" required>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center mt-1">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Password is encrypted and stored securely
                                    </p>
                                </div>

                                <!-- Enable Integration -->
                                <div class="flex items-center justify-center lg:justify-start">
                                    <label class="flex items-center cursor-pointer group">
                                        <div class="relative">
                                            <input type="checkbox" name="enabled" value="1" {{ $wazuhConfig['enabled'] ? 'checked' : '' }} class="sr-only peer">
                                            <div
                                                class="w-14 h-7 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-slate-600 peer-checked:bg-gradient-to-r peer-checked:from-indigo-500 peer-checked:to-purple-600 shadow-inner">
                                            </div>
                                        </div>
                                        <span
                                            class="ml-3 text-sm font-semibold text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                            Enable Wazuh Integration
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div
                                class="flex flex-col sm:flex-row items-center gap-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    Save Configuration
                                </button>

                                <button type="button" onclick="testConnection()"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Test Connection
                                </button>

                                <div class="flex-1"></div>

                                <a href="{{ route('settings.integrations.wazuh') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-semibold rounded-lg transition-all duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Reset
                                </a>
                            </div>
                        </form>

                        <!-- Current Connection Details -->
                        @if($wazuhConfig['base_url'])
                            <div class="mt-8 pt-8 border-t-2 border-slate-200 dark:border-slate-700">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Current Connection Details
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <!-- API Endpoint -->
                                    <div
                                        class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p
                                                    class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wide">
                                                    API Endpoint</p>
                                                <p class="mt-1 text-sm font-mono text-slate-900 dark:text-white break-all">
                                                    {{ $wazuhConfig['base_url'] }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Username -->
                                    <div
                                        class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p
                                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wide">
                                                    Username</p>
                                                <p class="mt-1 text-sm font-medium text-slate-900 dark:text-white">
                                                    {{ $wazuhConfig['username'] ?: 'Not configured' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Connection Status -->
                                    <div
                                        class="bg-gradient-to-br from-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-50 to-{{ $wazuhConfig['enabled'] ? 'emerald' : 'gray' }}-50 dark:from-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-900/20 dark:to-{{ $wazuhConfig['enabled'] ? 'emerald' : 'gray' }}-900/20 p-4 rounded-lg border border-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-200 dark:border-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-800">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-10 h-10 bg-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-500 rounded-lg flex items-center justify-center">
                                                    @if($wazuhConfig['enabled'])
                                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    @else
                                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p
                                                    class="text-xs font-semibold text-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-600 dark:text-{{ $wazuhConfig['enabled'] ? 'green' : 'slate' }}-400 uppercase tracking-wide">
                                                    Status</p>
                                                <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">
                                                    {{ $wazuhConfig['enabled'] ? 'Connected' : 'Disconnected' }}
                                                </p>
                                                @if($wazuhConfig['enabled'])
                                                    <p
                                                        class="mt-1 text-xs text-green-600 dark:text-green-400 flex items-center">
                                                        <span
                                                            class="w-2 h-2 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                                                        Active
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Data Flow Monitor (User Request) -->
                                <div class="mt-6 mb-6">
                                    @if($wazuhConfig['enabled'] && empty($connectionError))
                                        <!-- Healthy Data Flow -->
                                        <div
                                            class="relative overflow-hidden bg-slate-900 border border-emerald-500 rounded-xl p-6 shadow-2xl shadow-emerald-500/20">
                                            <div
                                                class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl animate-pulse">
                                            </div>

                                            <div class="flex items-center justify-between relative z-10">
                                                <div class="flex items-center space-x-6">
                                                    <div class="relative">
                                                        <div
                                                            class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center border-2 border-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.5)]">
                                                            <svg class="w-8 h-8 text-emerald-400" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                            </svg>
                                                        </div>
                                                        <div
                                                            class="absolute inset-0 rounded-full border border-emerald-400/50 animate-[ping_2s_cubic-bezier(0,0,0.2,1)_infinite]">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h4
                                                            class="text-xl font-black text-white tracking-wider flex items-center">
                                                            DATA FLOW
                                                            <span
                                                                class="ml-2 px-2 py-0.5 rounded textxs bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">ACTIVE</span>
                                                        </h4>
                                                        <p class="text-emerald-400/80 text-sm font-mono mt-1 flex items-center">
                                                            <svg class="w-4 h-4 mr-1 animate-spin" fill="none"
                                                                viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                    stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor"
                                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                                </path>
                                                            </svg>
                                                            Receiving Packets from Manager
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Animated Flow Bars -->
                                                <div class="hidden lg:flex items-end space-x-1 h-12">
                                                    <div class="w-2 bg-emerald-500 rounded-t animate-[bounce_1s_infinite_0ms]"
                                                        style="height: 40%"></div>
                                                    <div class="w-2 bg-emerald-400 rounded-t animate-[bounce_1s_infinite_100ms]"
                                                        style="height: 70%"></div>
                                                    <div class="w-2 bg-emerald-300 rounded-t animate-[bounce_1s_infinite_200ms]"
                                                        style="height: 50%"></div>
                                                    <div class="w-2 bg-emerald-400 rounded-t animate-[bounce_1s_infinite_300ms]"
                                                        style="height: 80%"></div>
                                                    <div class="w-2 bg-emerald-500 rounded-t animate-[bounce_1s_infinite_400ms]"
                                                        style="height: 60%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Data Flow Stopped (Blow/Red) -->
                                        <div
                                            class="relative overflow-hidden bg-red-950/30 border-2 border-red-600 rounded-xl p-6 shadow-[0_0_20px_rgba(220,38,38,0.3)]">
                                            <div
                                                class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-red-600/10 rounded-full blur-2xl">
                                            </div>

                                            <div class="flex items-center justify-between relative z-10">
                                                <div class="flex items-center space-x-6">
                                                    <div class="relative">
                                                        <div
                                                            class="w-16 h-16 rounded-full bg-slate-900 flex items-center justify-center border-2 border-red-600 shadow-[0_0_15px_rgba(220,38,38,0.5)]">
                                                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h4
                                                            class="text-xl font-black text-red-500 tracking-wider flex items-center">
                                                            DATA BLOW
                                                            <span
                                                                class="ml-2 px-2 py-0.5 rounded textxs bg-red-500/20 text-red-400 border border-red-600/50">STOPPED</span>
                                                        </h4>
                                                        <p class="text-red-400/80 text-sm font-mono mt-1">
                                                            Connection Severed - No Data Receiving
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Data Flow Monitor (User Request) -->
                                <div class="mt-6 mb-6">
                                    @if($wazuhConfig['enabled'] && empty($connectionError))
                                        <!-- Healthy Data Flow -->
                                        <div
                                            class="relative overflow-hidden bg-slate-900 border border-emerald-500 rounded-xl p-6 shadow-2xl shadow-emerald-500/20">
                                            <div
                                                class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl animate-pulse">
                                            </div>

                                            <div class="flex items-center justify-between relative z-10">
                                                <div class="flex items-center space-x-6">
                                                    <div class="relative">
                                                        <div
                                                            class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center border-2 border-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.5)]">
                                                            <svg class="w-8 h-8 text-emerald-400" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                            </svg>
                                                        </div>
                                                        <div
                                                            class="absolute inset-0 rounded-full border border-emerald-400/50 animate-[ping_2s_cubic-bezier(0,0,0.2,1)_infinite]">
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h4
                                                            class="text-xl font-black text-white tracking-wider flex items-center">
                                                            DATA FLOW
                                                            <span
                                                                class="ml-2 px-2 py-0.5 rounded textxs bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">ACTIVE</span>
                                                        </h4>
                                                        <p class="text-emerald-400/80 text-sm font-mono mt-1 flex items-center">
                                                            <svg class="w-4 h-4 mr-1 animate-spin" fill="none"
                                                                viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                                    stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor"
                                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                                </path>
                                                            </svg>
                                                            Receiving Packets from Manager
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Animated Flow Bars -->
                                                <div class="hidden lg:flex items-end space-x-1 h-12">
                                                    <div class="w-2 bg-emerald-500 rounded-t animate-[bounce_1s_infinite_0ms]"
                                                        style="height: 40%"></div>
                                                    <div class="w-2 bg-emerald-400 rounded-t animate-[bounce_1s_infinite_100ms]"
                                                        style="height: 70%"></div>
                                                    <div class="w-2 bg-emerald-300 rounded-t animate-[bounce_1s_infinite_200ms]"
                                                        style="height: 50%"></div>
                                                    <div class="w-2 bg-emerald-400 rounded-t animate-[bounce_1s_infinite_300ms]"
                                                        style="height: 80%"></div>
                                                    <div class="w-2 bg-emerald-500 rounded-t animate-[bounce_1s_infinite_400ms]"
                                                        style="height: 60%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Data Flow Stopped (Blow/Red) -->
                                        <div
                                            class="relative overflow-hidden bg-red-950/30 border-2 border-red-600 rounded-xl p-6 shadow-[0_0_20px_rgba(220,38,38,0.3)]">
                                            <div
                                                class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-red-600/10 rounded-full blur-2xl">
                                            </div>

                                            <div class="flex items-center justify-between relative z-10">
                                                <div class="flex items-center space-x-6">
                                                    <div class="relative">
                                                        <div
                                                            class="w-16 h-16 rounded-full bg-slate-900 flex items-center justify-center border-2 border-red-600 shadow-[0_0_15px_rgba(220,38,38,0.5)]">
                                                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h4
                                                            class="text-xl font-black text-red-500 tracking-wider flex items-center">
                                                            DATA BLOW
                                                            <span
                                                                class="ml-2 px-2 py-0.5 rounded textxs bg-red-500/20 text-red-400 border border-red-600/50">STOPPED</span>
                                                        </h4>
                                                        <p class="text-red-400/80 text-sm font-mono mt-1">
                                                            Connection Severed - No Data Receiving
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Connection Info -->
                                <div
                                    class="mt-4 p-4 bg-slate-50 dark:bg-slate-900/50 rounded-lg border border-slate-200 dark:border-slate-700">
                                    <div class="flex items-center justify-between text-xs">
                                        <div class="flex items-center text-slate-600 dark:text-slate-400">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Last updated: {{ now()->format('M d, Y H:i:s') }}</span>
                                        </div>
                                        <div class="flex items-center space-x-4">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $wazuhConfig['auto_ticket_enabled'] ? 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-400' }}">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                Auto-Ticket: {{ $wazuhConfig['auto_ticket_enabled'] ? 'ON' : 'OFF' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="mt-8 pt-8 border-t-2 border-slate-200 dark:border-slate-700">
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-semibold text-slate-900 dark:text-white">No Connection
                                        Configured</h3>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Fill in the form above and
                                        save to configure Wazuh connection</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Auto-Ticket Generation Card -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                    <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-red-500 px-6 py-5">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Auto-Ticket Generation</h3>
                                <p class="text-sm text-white/80">Automatically create tickets from security alerts</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <form action="{{ route('settings.integrations.wazuh.toggle_auto_ticket') }}" method="POST">
                            @csrf
                            <div
                                class="flex items-center justify-between p-6 bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 rounded-xl border-2 border-slate-200 dark:border-slate-700">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center shadow-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-base font-bold text-slate-900 dark:text-white mb-1">Smart Ticket
                                            Creation</h4>
                                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                            Automatically generates tickets from Wazuh alerts based on severity rules:
                                        </p>
                                        <ul class="mt-3 space-y-1 text-xs text-slate-500 dark:text-slate-400">
                                            <li class="flex items-center">
                                                <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                                <strong
                                                    class="text-red-600 dark:text-red-400">Critical</strong>&nbsp;(Level
                                                ≥12) - Always create ticket
                                            </li>
                                            <li class="flex items-center">
                                                <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                                                <strong
                                                    class="text-orange-600 dark:text-orange-400">High</strong>&nbsp;(Level
                                                9-11) - Create if not duplicate
                                            </li>
                                            <li class="flex items-center">
                                                <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                                <strong
                                                    class="text-yellow-600 dark:text-yellow-400">Medium</strong>&nbsp;(Level
                                                6-8) - Conditional creation
                                            </li>
                                            <li class="flex items-center">
                                                <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                                <strong
                                                    class="text-blue-600 dark:text-blue-400">Low</strong>&nbsp;(Level
                                                ≤5) - Store alert only
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="flex-shrink-0 ml-6">
                                    <label class="relative inline-flex items-center cursor-pointer group">
                                        <input type="checkbox" name="enabled" value="1" {{ $wazuhConfig['auto_ticket_enabled'] ? 'checked' : '' }} class="sr-only peer"
                                            onchange="this.form.submit()">
                                        <div
                                            class="w-16 h-8 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 dark:peer-focus:ring-amber-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-8 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border-2 after:rounded-full after:h-7 after:w-7 after:transition-all dark:border-slate-600 peer-checked:bg-gradient-to-r peer-checked:from-amber-500 peer-checked:to-orange-600 shadow-lg">
                                        </div>
                                        <span
                                            class="ml-4 text-sm font-bold {{ $wazuhConfig['auto_ticket_enabled'] ? 'text-amber-600 dark:text-amber-400' : 'text-slate-500 dark:text-slate-400' }}">
                                            {{ $wazuhConfig['auto_ticket_enabled'] ? 'ENABLED' : 'DISABLED' }}
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- API Sources Section (Existing) -->
                @if(session('new_api_key'))
                    <div
                        class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-2 border-green-500 p-6 rounded-2xl shadow-xl">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-bold text-green-800 dark:text-green-200 mb-2">
                                    🎉 Source Created Successfully!
                                </h3>
                                <p class="text-sm text-green-700 dark:text-green-300 mb-3">
                                    This API key will <strong>only be shown once</strong>. Copy it now and store it
                                    securely.
                                </p>
                                <div class="relative">
                                    <div
                                        class="p-4 bg-white dark:bg-slate-900 rounded-lg border-2 border-green-200 dark:border-green-800 font-mono text-sm break-all select-all shadow-inner">
                                        {{ session('new_api_key') }}
                                    </div>
                                    <button onclick="copyToClipboard('{{ session('new_api_key') }}')"
                                        class="absolute top-2 right-2 px-3 py-1 bg-green-500 hover:bg-green-600 text-white text-xs font-semibold rounded-md transition-colors">
                                        Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Add Source Form -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add New API Source
                        </h3>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('settings.integrations.wazuh.store') }}" method="POST"
                            class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            @csrf
                            <div>
                                <label
                                    class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Source
                                    Name</label>
                                <input type="text" name="name"
                                    class="block w-full px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-sm"
                                    placeholder="e.g. Production Wazuh" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                    Allowed IPs <span class="text-xs font-normal text-slate-500">(Optional, comma
                                        separated)</span>
                                </label>
                                <input type="text" name="allowed_ips"
                                    class="block w-full px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-sm"
                                    placeholder="10.0.0.5, 192.168.1.100">
                            </div>
                            <button type="submit"
                                class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                Generate API Key
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Wazuh Cluster Nodes (Active API List) -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 border-b border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                Wazuh Cluster Nodes (API List)
                            </h3>
                            <span
                                class="bg-white/20 text-white text-xs px-2 py-1 rounded-full animate-pulse">Live</span>
                        </div>
                    </div>

                    @if(isset($connectionError))
                        <div class="p-6 text-center">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-medium text-slate-900 dark:text-white mb-2">Cluster Unreachable</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 max-w-lg mx-auto">{{ $connectionError }}
                            </p>
                        </div>
                    @elseif(empty($connectedNodes) && $wazuhConfig['enabled'])
                        <div class="p-8 text-center">
                            <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">Loading cluster nodes...</p>
                        </div>
                    @elseif(!empty($connectedNodes))
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <thead class="bg-slate-50 dark:bg-slate-900">
                                    <tr>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                            Node Name</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                            Type</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                            IP Address</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-200 dark:divide-slate-700">
                                    @foreach($connectedNodes as $node)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-semibold text-slate-900 dark:text-white">{{ $node['name'] }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                                {{ ucfirst($node['type']) }}
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-sm font-mono text-slate-500 dark:text-slate-400">
                                                {{ $node['ip'] }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    Active
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Existing Sources Table -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Active API Sources
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                            <thead class="bg-slate-50 dark:bg-slate-900">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                        Name</th>
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                        Key Hash</th>
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                        Allowed IPs</th>
                                    <th
                                        class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-right text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-slate-200 dark:divide-slate-700">
                                @forelse($sources as $source)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-semibold text-slate-900 dark:text-white">{{ $source->name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <code
                                                class="text-xs font-mono text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-900 px-2 py-1 rounded">
                                                    {{ substr($source->api_key_hash, 0, 8) }}...{{ substr($source->api_key_hash, -8) }}
                                                </code>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($source->allowed_ips)
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($source->allowed_ips as $ip)
                                                        <span
                                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                                            {{ $ip }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-slate-400 text-xs italic">Any IP</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($source->status === 'active')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5"></span>
                                                    Active
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300">
                                                    <span class="w-2 h-2 bg-slate-400 rounded-full mr-1.5"></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-3">
                                                <form
                                                    action="{{ route('settings.integrations.wazuh.toggle', $source->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold transition-colors">
                                                        {{ $source->status === 'active' ? 'Disable' : 'Enable' }}
                                                    </button>
                                                </form>
                                                <span class="text-slate-300 dark:text-slate-600">|</span>
                                                <form
                                                    action="{{ route('settings.integrations.wazuh.destroy', $source->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete this source? Integration will stop working.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-semibold transition-colors">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div
                                                class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400">
                                                <svg class="w-16 h-16 mb-4 text-slate-300 dark:text-slate-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                                <p class="text-lg font-semibold mb-1">No API sources configured</p>
                                                <p class="text-sm">Add your first source above to get started</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function testConnection() {
            Swal.fire({
                title: 'Testing Connection...',
                text: 'Attempting to reach Wazuh Manager API',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('{{ route('settings.integrations.wazuh.test_connection') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Connected!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'Great!',
                            confirmButtonColor: '#10B981'
                        });
                    } else {
                        Swal.fire({
                            title: 'Connection Failed',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: 'Close',
                            confirmButtonColor: '#EF4444'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'System Error',
                        text: 'An unexpected error occurred while testing the connection.',
                        icon: 'error'
                    });
                });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                Toast.fire({
                    icon: 'success',
                    title: 'API key copied successfully'
                });
            });
        }
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
</x-app-layout>