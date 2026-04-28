<x-app-layout title="Dashboard">
    <!-- Page Header (In-Content) -->
    <div class="flex flex-col justify-between items-start mt-6 mb-6 md:flex-row md:items-center">
        <h2 class="text-xl font-bold text-white tracking-wide">
            Dashboard <span class="text-slate-400 font-normal">/</span> Overview
        </h2>

        <div
            class="mt-4 md:mt-0 px-4 py-1.5 bg-amber-500/10 text-amber-400 rounded-full text-sm font-semibold border border-amber-500/20 flex items-center shadow-lg backdrop-blur-sm">
            <span class="relative flex h-2 w-2 mr-2">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
            </span>
            Alert: {{ $criticalAlerts ?? 0 }} medium risk event(s) received today
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid gap-6 mb-8">

        <!-- Key Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <!-- Active Agents (Data Store Proof) -->
            <div class="glass-card p-6 rounded-xl border border-white/5 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-all duration-500">
                </div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 bg-blue-500/10 rounded-lg text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <!-- Mini Trend -->
                    <div class="flex items-center text-xs text-green-400 bg-green-500/10 px-2 py-1 rounded">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        Live
                    </div>
                </div>
                <h3 class="text-slate-400 text-sm font-medium relative z-10">Monitored Assets</h3>
                <p class="text-2xl font-bold text-white mt-1 relative z-10">{{ $activeAgents ?? 0 }}</p>
                <p class="text-xs text-slate-500 mt-2">Active Wazuh Agents</p>
            </div>

            <!-- Open Tickets -->
            <div class="glass-card p-6 rounded-xl border border-white/5 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all duration-500">
                </div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 bg-amber-500/10 rounded-lg text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-slate-400 text-sm font-medium relative z-10">Open Tickets</h3>
                <p class="text-2xl font-bold text-white mt-1 relative z-10">{{ $openTickets ?? 0 }}</p>
                <p class="text-xs text-slate-500 mt-2">{{ $closedTickets ?? 0 }} closed today</p>
            </div>

            <!-- Critical Alerts -->
            <div class="glass-card p-6 rounded-xl border border-white/5 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-red-500/10 rounded-full blur-xl group-hover:bg-red-500/20 transition-all duration-500">
                </div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 bg-red-500/10 rounded-lg text-red-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-slate-400 text-sm font-medium relative z-10">Critical Alerts</h3>
                <p class="text-2xl font-bold text-white mt-1 relative z-10">{{ $criticalAlerts ?? 0 }}</p>
                <p class="text-xs text-slate-500 mt-2">Requires attention</p>
            </div>

            <!-- High Risk Assets -->
            <div class="glass-card p-6 rounded-xl border border-white/5 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all duration-500">
                </div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="p-3 bg-purple-500/10 rounded-lg text-purple-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-slate-400 text-sm font-medium relative z-10">High Risk Assets</h3>
                <p class="text-2xl font-bold text-white mt-1 relative z-10">{{ count($highRiskAgents) }}</p>
                <p class="text-xs text-slate-500 mt-2">Score > 80</p>
            </div>
        </div>

        <!-- Live Events Tracking Chart (Full Width) -->
        <div class="min-w-0 p-6 glass-card rounded-xl">
            <div class="flex justify-between items-start mb-6">
                <h4 class="mb-4 font-semibold text-white">
                    Live Events Tracking
                </h4>
                <!-- Segmented Control -->
                <div class="flex p-1 bg-slate-800/50 rounded-lg space-x-1 border border-white/5">
                    <button
                        class="px-3 py-1 bg-cyan-600 text-white shadow-sm text-xs rounded-md font-medium transition">EPM</button>
                    <button
                        class="px-3 py-1 text-slate-400 text-xs rounded-md font-medium hover:text-white transition">EPH</button>
                    <button
                        class="px-3 py-1 text-slate-400 text-xs rounded-md font-medium hover:text-white transition">EPD</button>
                </div>
            </div>

            <!-- Chart Area -->
            <div class="relative h-64 w-full bg-slate-900/30 rounded p-2 border-b border-l border-white/5">
                <canvas id="liveEventsChart"></canvas>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const ctx = document.getElementById('liveEventsChart').getContext('2d');

                    // Gradient
                    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                    gradient.addColorStop(0, 'rgba(6, 182, 212, 0.5)'); // Cyan
                    gradient.addColorStop(1, 'rgba(6, 182, 212, 0)');

                    const chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '23:59'],
                            datasets: [{
                                label: 'Events',
                                data: [12, 19, 3, 5, 2, 3, 10], // Initial dummy data
                                borderColor: '#06b6d4',
                                backgroundColor: gradient,
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#06b6d4'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                    ticks: { color: '#94a3b8' }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#94a3b8' }
                                }
                            },
                            animation: {
                                x: {
                                    type: 'number',
                                    easing: 'linear',
                                    duration: 0, // No initial animation for "live" feel
                                }
                            }
                        }
                    });

                    // Simulated Live Update
                    // Real-time Listener
                    window.Echo.channel('alarms')
                        .listen('AlarmTriggered', (e) => {
                            console.log('Alarm Triggered:', e);
                            const newLabel = new Date().toLocaleTimeString('en-US', { hour12: false, hour: '2-digit', minute: '2-digit' });

                            // Shift data
                            const data = chart.data.datasets[0].data;
                            const labels = chart.data.labels;

                            if (data.length > 10) {
                                data.shift();
                                labels.shift();
                            }

                            // Increment last point or add new?
                            // For visual effect, let's bump the latest value
                            let current = data[data.length - 1];
                            data[data.length - 1] = current + 1;

                            chart.update('none');
                        });
                });
            </script>
        </div>

        <!-- 3 Cards Grid -->
        <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">

            <!-- Ticket Status -->
            <div class="flex flex-col p-6 glass-card rounded-xl">
                <div class="flex items-center mb-4 text-white font-semibold">
                    <div class="p-2 mr-3 text-orange-400 bg-orange-500/10 rounded-lg border border-orange-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                    </div>
                    Ticket Status
                </div>
                <!-- Mini Stats -->
                <div class="grid grid-cols-3 gap-2 text-center mt-2">
                    <div>
                        <div class="text-2xl font-bold text-white">{{ $openTickets ?? 0 }}</div>
                        <div class="text-[10px] text-slate-400 font-bold tracking-wider">OPEN</div>
                        <div
                            class="h-1 mx-auto mt-2 rounded-full bg-orange-500 shadow-[0_0_10px_rgba(249,115,22,0.5)] w-8">
                        </div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">{{ $closedTickets ?? 0 }}</div>
                        <div class="text-[10px] text-slate-400 font-bold tracking-wider">CLOSED</div>
                        <div
                            class="h-1 mx-auto mt-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)] w-8">
                        </div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">{{ ($openTickets ?? 0) + ($closedTickets ?? 0) }}
                        </div>
                        <div class="text-[10px] text-slate-400 font-bold tracking-wider">TOTAL</div>
                        <div class="h-1 mx-auto mt-2 rounded-full bg-slate-600 w-8"></div>
                    </div>
                </div>
            </div>

            <!-- Critical Events -->
            <div class="flex flex-col p-6 glass-card rounded-xl">
                <div class="flex items-center mb-4 text-white font-semibold">
                    <div class="p-2 mr-3 text-red-500 bg-red-500/10 rounded-lg border border-red-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                    Critical Events
                </div>
                <div class="flex items-center justify-around h-full">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-500">0</div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-widest mt-1">Yesterday</div>
                    </div>
                    <div class="h-10 border-l border-white/10"></div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-red-500 dropped-shadow-lg">{{ $criticalAlerts ?? 0 }}</div>
                        <div class="text-[10px] text-red-400/80 uppercase tracking-widest mt-1">Today</div>
                    </div>
                </div>
            </div>

            <!-- Alert Inbox / My Alerts -->
            <div class="flex flex-col p-6 glass-card rounded-xl">
                <div class="flex items-center mb-4 text-white font-semibold">
                    <div class="p-2 mr-3 text-indigo-400 bg-indigo-500/10 rounded-lg border border-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                    </div>
                    @if($isL1Analyst ?? false)
                        My Alerts
                    @else
                        Alert Inbox
                    @endif
                </div>

                <div class="flex-1 flex flex-col justify-center items-center text-center">
                    @if($isL1Analyst ?? false)
                        <div class="text-4xl font-bold text-white">{{ $myAlerts ?? 0 }}</div>
                        <div class="text-sm text-slate-400 font-medium mt-1">Assigned to Me</div>

                        @if(($myAlerts ?? 0) > 0)
                            <a href="{{ route('alerts.index', ['assigned_to' => Auth::id()]) }}"
                                class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold rounded-lg transition shadow-[0_0_15px_rgba(99,102,241,0.4)]">
                                View My Alerts &rarr;
                            </a>
                        @else
                            <div
                                class="mt-4 flex items-center text-emerald-400 text-sm font-bold bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                All Clear
                            </div>
                        @endif
                    @else
                        <div class="text-4xl font-bold text-white">{{ $unassignedAlerts ?? 0 }}</div>
                        <div class="text-sm text-slate-400 font-medium mt-1">Unassigned Alerts</div>

                        @if(($unassignedAlerts ?? 0) > 0)
                            <a href="{{ route('alerts.index', ['unassigned' => 1]) }}"
                                class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold rounded-lg transition shadow-[0_0_15px_rgba(99,102,241,0.4)]">
                                Triage Now &rarr;
                            </a>
                        @else
                            <div
                                class="mt-4 flex items-center text-emerald-400 text-sm font-bold bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                All Clear
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Risks Grid -->
        <div class="grid gap-6 mb-8 md:grid-cols-2">
            <!-- Latest Alerts -->
            <div class="min-w-0 p-6 glass-card rounded-xl">
                <h4 class="mb-4 font-semibold text-white">Latest Event Risks</h4>
                <div class="space-y-3">
                    @forelse(($latestAlerts ?? []) as $alert)
                        <div
                            class="flex items-center justify-between p-3 bg-slate-800/40 rounded-lg border border-white/5 transition hover:bg-slate-700/40">
                            <div class="flex items-center overflow-hidden">
                                @php
                                    $dotColor = match ($alert->severity) {
                                        'critical' => 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]',
                                        'high' => 'bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.6)]',
                                        'medium' => 'bg-amber-500',
                                        'low' => 'bg-green-500',
                                        default => 'bg-blue-500'
                                    };
                                @endphp
                                <span class="flex-shrink-0 w-2 h-2 rounded-full {{ $dotColor }} mr-3"></span>
                                <span class="text-sm font-medium text-slate-200 truncate" title="{{ $alert->description }}">
                                    {{ $alert->description }}
                                </span>
                            </div>
                            <span
                                class="text-xs text-slate-500 font-mono ml-4">{{ $alert->created_at ? $alert->created_at->format('H:i') : 'N/A' }}</span>
                        </div>
                    @empty
                        <div class="text-sm text-slate-500 text-center py-4">No recent signals.</div>
                    @endforelse
                </div>
            </div>

            <!-- Risk Score -->
            <div class="min-w-0 p-6 glass-card rounded-xl">
                <h4 class="mb-4 font-semibold text-white">Risk Score Analysis</h4>
                @if(($highRiskAgents ?? collect())->count() > 0)
                    <div class="space-y-4">
                        @foreach($highRiskAgents->take(3) as $agent)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div
                                        class="h-8 w-8 rounded bg-slate-700/50 flex items-center justify-center text-xs font-bold text-white mr-3 border border-white/10">
                                        {{ substr($agent->os_name ?? 'L', 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-slate-200">{{ $agent->name }}</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-24 bg-slate-700/50 rounded-full h-2">
                                        <div class="bg-red-500 h-2 rounded-full shadow-[0_0_8px_rgba(239,68,68,0.6)]"
                                            style="width: {{ min($agent->risk_score, 100) }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-red-500">{{ $agent->risk_score }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-slate-500 pb-4">
                        <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-sm">No high risk agents detected.</span>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>