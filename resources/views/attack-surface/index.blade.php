<x-app-layout title="Attack Surface Management">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Attack Surface Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(isset($isDummyData) && $isDummyData)
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded shadow-sm" role="alert">
                    <p class="font-bold">Demo Mode Active</p>
                    <p>No live data found. Showing simulated "dummy" data for testing purposes.</p>
                </div>
            @endif

            <!-- Metrics Grid (Reordered & Responsive) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-8">
                
                <!-- 1. Total Agents (Baseline) -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border-l-4 border-blue-500 p-6 relative overflow-hidden group hover:shadow-blue-500/10 transition-shadow">
                    <div class="absolute right-2 top-2 p-2 bg-blue-500/10 rounded-lg text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div class="mt-2">
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Total Agents</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $totalAgents }}</p>
                        <p class="text-xs text-slate-500 mt-1">Managed Endpoints</p>
                    </div>
                </div>

                <!-- 2. Online Agents -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border-l-4 border-emerald-500 p-6 relative overflow-hidden group hover:shadow-emerald-500/10 transition-shadow">
                    <div class="absolute right-2 top-2 p-2 bg-emerald-500/10 rounded-lg text-emerald-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                    </div>
                    <div class="mt-2">
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Online Agents</p>
                        <p class="text-3xl font-extrabold text-emerald-500 mt-1">{{ $activeAgents }}</p>
                        <p class="text-xs text-emerald-400 mt-1 flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                            Connected
                        </p>
                    </div>
                </div>

                <!-- 3. Offline Agents -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border-l-4 border-slate-500 p-6 relative overflow-hidden group hover:shadow-slate-500/10 transition-shadow">
                    <div class="absolute right-2 top-2 p-2 bg-slate-500/10 rounded-lg text-slate-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m0 0l-2.829-2.829m2.829 2.829L21 21M15.536 8.464a5 5 0 010 7.072m0 0l-2.829-2.829m-4.243 2.829a4.978 4.978 0 01-1.414-2.83m-1.414 5.658a9 9 0 01-2.167-9.238m7.824 2.167a1 1 0 111.414 1.414m-1.414-1.414L3 3m8.293 8.293l1.414 1.414"></path></svg>
                    </div>
                    <div class="mt-2">
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Offline Agents</p>
                        <p class="text-3xl font-extrabold text-slate-500 mt-1">{{ $offlineAgents }}</p>
                        <p class="text-xs text-slate-400 mt-1">Disconnected</p>
                    </div>
                </div>

                <!-- 4. High Risk Agents -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border-l-4 border-red-500 p-6 relative overflow-hidden group hover:shadow-red-500/10 transition-shadow">
                    <div class="absolute right-2 top-2 p-2 bg-red-500/10 rounded-lg text-red-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div class="mt-2">
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">High Risk</p>
                        <p class="text-3xl font-extrabold text-red-500 mt-1">{{ $highRiskAgents }}</p>
                        <p class="text-xs text-red-400 mt-1 flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5 animate-pulse"></span>
                            Requires Action
                        </p>
                    </div>
                </div>

                <!-- 5. Exposure Score (Summary) -->
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border-t-4 {{ $exposureScore > 50 ? 'border-red-500' : 'border-emerald-500' }} p-6 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-16 h-16 {{ $exposureScore > 50 ? 'text-red-600' : 'text-emerald-600' }}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-1">Exposure Score</p>
                        <div class="flex items-end">
                            <span class="text-4xl font-extrabold {{ $exposureScore > 50 ? 'text-red-500' : 'text-emerald-500' }}">
                                {{ $exposureScore }}<span class="text-2xl">%</span>
                            </span>
                        </div>
                        <div class="mt-2 text-xs font-medium {{ $exposureScore > 50 ? 'text-red-100 bg-red-500/20' : 'text-emerald-100 bg-emerald-500/20' }} inline-block px-2 py-0.5 rounded">
                            {{ $exposureScore > 50 ? 'CRITICAL RISK' : 'LOW RISK' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Assets Table -->
                <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-800/50">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg>
                                Top Risky Assets
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Prioritized by calculated risk score</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-600 rounded-full border border-red-200">
                            {{ $agents->where('risk_score', '>', 70)->count() }} Critical
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                            <thead class="bg-gray-50 dark:bg-slate-700/50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                                        Agent</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                                        IP Address</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                                        OS</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                                        Risk Score</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                                @forelse($agents as $agent)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $agent->name }}</div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">ID: {{ $agent->id }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 font-mono">
                                            {{ $agent->ip ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @if(Str::contains(strtolower($agent->os_name ?? ''), 'windows')) 🪟 @elseif(Str::contains(strtolower($agent->os_name ?? ''), 'linux')) 🐧 @elseif(Str::contains(strtolower($agent->os_name ?? ''), 'mac')) 🍎 @endif
                                            {{ $agent->os_name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="text-sm font-bold mr-2 {{ $agent->risk_score > 70 ? 'text-red-500' : ($agent->risk_score > 40 ? 'text-amber-500' : 'text-emerald-500') }}">{{ $agent->risk_score }}</span>
                                                <div class="w-24 h-2 bg-gray-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                                    <div class="h-full rounded-full {{ $agent->risk_score > 70 ? 'bg-red-500' : ($agent->risk_score > 40 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $agent->risk_score }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No assets found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Critical Alerts -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Critical Alerts</h3>
                    </div>
                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($criticalAlerts as $alert)
                            <li class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out">
                                <div class="flex space-x-3">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 space-y-1">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ Str::limit($alert->title ?? 'Unknown Alert', 40) }}</h3>
                                            <p class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($alert->created_at)->diffForHumans() }}</p>
                                        </div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Agent:
                                            {{ $alert->agent_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="p-4 text-center text-sm text-gray-500">No critical alerts.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>