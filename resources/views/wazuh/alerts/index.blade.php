<x-app-layout>
    <div x-data="wazuhAlerts()" x-init="init()" class="h-full flex flex-col bg-slate-950 text-white font-sans">

        <!-- Header -->
        <div
            class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center backdrop-blur-sm sticky top-0 z-10">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-white flex items-center gap-3">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Wazuh Security Events
                </h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Live Monitoring Active
                    </p>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <!-- Auto Refresh Toggle -->
                <div class="flex items-center space-x-2 bg-slate-900 border border-slate-800 rounded-lg px-3 py-1.5">
                    <span class="text-xs font-bold text-slate-400 uppercase">Live Update</span>
                    <button @click="toggleLive()"
                        class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none"
                        :class="live ? 'bg-orange-600' : 'bg-slate-700'">
                        <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform"
                            :class="live ? 'translate-x-5' : 'translate-x-1'"></span>
                    </button>
                    <span x-show="live" class="text-[10px] text-orange-400 font-mono" x-text="countdown + 's'"></span>
                </div>

                <a href="{{ route('wazuh.dashboard') }}"
                    class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold uppercase rounded-lg border border-slate-700 transition">
                    Dashboard
                </a>
            </div>
        </div>

        <div class="flex-1 flex overflow-hidden">
            <!-- Filter Sidebar -->
            <div class="w-64 bg-slate-900/30 border-r border-slate-800 flex flex-col overflow-y-auto custom-scrollbar">
                <div class="p-4 space-y-6">
                    <!-- Search -->
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Search</label>
                        <div class="relative">
                            <input type="text" x-model="filters.search" @keydown.enter="reload()"
                                class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-600 focus:ring-1 focus:ring-orange-500 focus:border-orange-500"
                                placeholder="Rule ID, IP, Desc...">
                            <svg class="w-4 h-4 text-slate-500 absolute right-3 top-2.5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Severity Filter -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label
                                class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Severity</label>
                            <button @click="filters.severity = []" x-show="filters.severity.length > 0"
                                class="text-[10px] text-blue-400 hover:text-blue-300">Clear</button>
                        </div>
                        <div class="space-y-1">
                            @foreach([12 => 'Critical (12+)', 7 => 'High (7-11)', 5 => 'Medium (5-7)', 0 => 'Low (0-4)'] as $val => $label)
                                <label
                                    class="flex items-center space-x-2 p-2 rounded hover:bg-slate-800/50 cursor-pointer group transition">
                                    <input type="checkbox" value="{{ $val }}" x-model="filters.severity" @change="reload()"
                                        class="rounded border-slate-700 bg-slate-900 text-orange-600 focus:ring-orange-500/50">
                                    <span class="text-sm text-slate-300 group-hover:text-white">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Time Range -->
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Details</label>
                        <select x-model="filters.time_range" @change="reload()"
                            class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-300 focus:ring-1 focus:ring-orange-500">
                            <option value="1h">Last 1 Hour</option>
                            <option value="6h">Last 6 Hours</option>
                            <option value="24h">Last 24 Hours</option>
                            <option value="7d">Last 7 Days</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status</label>
                        <select x-model="filters.status" @change="reload()"
                            class="w-full bg-slate-950 border border-slate-800 rounded-lg px-3 py-2 text-sm text-slate-300 focus:ring-1 focus:ring-orange-500">
                            <option value="">All Statuses</option>
                            <option value="new">New</option>
                            <option value="processed">Processed</option>
                            <option value="linked">Linked to Ticket</option>
                        </select>
                    </div>

                    <button @click="reload()"
                        class="w-full py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-xs font-bold uppercase transition">
                        Apply Filters
                    </button>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-h-0 bg-slate-950 relative">

                <!-- Loading Overlay -->
                <div x-show="loading"
                    class="absolute inset-0 bg-slate-950/50 z-20 flex items-center justify-center backdrop-blur-[1px]">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500"></div>
                </div>

                <!-- Table Header -->
                <div
                    class="grid grid-cols-12 gap-4 px-6 py-3 border-b border-slate-800 bg-slate-900/30 text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                    <div class="col-span-1">Severity</div>
                    <div class="col-span-2">Time</div>
                    <div class="col-span-2">Agent / Source</div>
                    <div class="col-span-5">Description</div>
                    <div class="col-span-1">Rule ID</div>
                    <div class="col-span-1 text-right">Actions</div>
                </div>

                <!-- Alert List -->
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <template x-for="alert in alerts" :key="alert.id">
                        <div @click="openDrawer(alert)"
                            class="grid grid-cols-12 gap-4 px-6 py-3 border-b border-slate-800/50 hover:bg-slate-900/80 cursor-pointer transition group items-center">
                            <!-- Severity -->
                            <div class="col-span-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border"
                                    :class="getSeverityClass(alert.severity)">
                                    <span x-text="alert.severity"></span>
                                </span>
                            </div>

                            <!-- Time -->
                            <div class="col-span-2 text-xs text-slate-400 font-mono"
                                x-text="formatDate(alert.created_at)"></div>

                            <!-- Agent -->
                            <div class="col-span-2">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-semibold text-slate-200"
                                        x-text="alert.agent ? alert.agent.name : 'Server'"></span>
                                    <span class="text-[10px] text-slate-500 font-mono"
                                        x-text="alert.src_ip || ''"></span>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="col-span-5">
                                <p class="text-sm text-slate-300 font-medium truncate group-hover:text-white transition"
                                    x-text="alert.description"></p>
                            </div>

                            <!-- Rule ID -->
                            <div class="col-span-1">
                                <span
                                    class="text-xs font-mono text-slate-500 bg-slate-900 px-1.5 py-0.5 rounded border border-slate-800"
                                    x-text="alert.rule_id"></span>
                            </div>

                            <!-- Arrow -->
                            <div class="col-span-1 text-right">
                                <svg class="w-4 h-4 text-slate-600 group-hover:text-orange-500 transition ml-auto"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </template>

                    <div x-show="alerts.length === 0 && !loading" class="p-12 text-center text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-medium">No alerts found matching current filters.</p>
                    </div>
                </div>

                <!-- Pagination (Simplified) -->
                <div
                    class="px-6 py-3 border-t border-slate-800 bg-slate-900/30 flex justify-between items-center text-xs text-slate-500">
                    <span x-text="'Showing ' + alerts.length + ' events'"></span>
                    <!-- You might add standard Laravel pagination links here via AJAX later -->
                </div>
            </div>
        </div>

        <!-- Right Drawer (Detailed View) -->
        <div x-show="drawerOpen" class="fixed inset-0 z-50 overflow-hidden" style="display: none;">
            <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" @click="closeDrawer()">
            </div>

            <div class="absolute inset-y-0 right-0 max-w-2xl w-full flex bg-slate-900 border-l border-slate-800 shadow-2xl transform transition-transform"
                x-transition:enter="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="translate-x-0" x-transition:leave-end="translate-x-full">

                <div class="flex-1 flex flex-col h-full bg-slate-900" @click.stop>
                    <!-- Drawer Header -->
                    <div class="px-6 py-5 border-b border-slate-800 bg-slate-950 flex justify-between items-start">
                        <div class="flex-1 pr-8">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-2.5 py-1 rounded text-xs font-bold border"
                                    :class="getSeverityClass(selectedAlert?.severity)">
                                    Level <span x-text="selectedAlert?.severity"></span>
                                </span>
                                <span
                                    class="text-xs font-mono text-slate-500 bg-slate-900 px-2 py-1 rounded border border-slate-800"
                                    x-text="'Rule: ' + selectedAlert?.rule_id"></span>
                                <span class="text-xs font-mono text-slate-500"
                                    x-text="formatDate(selectedAlert?.created_at)"></span>
                            </div>
                            <h3 class="text-lg font-bold text-white leading-snug" x-text="selectedAlert?.description">
                            </h3>
                        </div>
                        <button @click="closeDrawer()"
                            class="text-slate-500 hover:text-white transition bg-slate-800 p-2 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Tabs -->
                    <div class="flex border-b border-slate-800 bg-slate-900 px-6">
                        <button @click="activeTab = 'details'"
                            class="px-4 py-3 text-xs font-bold uppercase tracking-wider border-b-2 transition"
                            :class="activeTab === 'details' ? 'border-orange-500 text-orange-500' : 'border-transparent text-slate-500 hover:text-slate-300'">
                            Overview
                        </button>
                        <button @click="activeTab = 'json'"
                            class="px-4 py-3 text-xs font-bold uppercase tracking-wider border-b-2 transition"
                            :class="activeTab === 'json' ? 'border-orange-500 text-orange-500' : 'border-transparent text-slate-500 hover:text-slate-300'">
                            Raw JSON
                        </button>
                        <button @click="activeTab = 'correlation'"
                            class="px-4 py-3 text-xs font-bold uppercase tracking-wider border-b-2 transition"
                            :class="activeTab === 'correlation' ? 'border-orange-500 text-orange-500' : 'border-transparent text-slate-500 hover:text-slate-300'">
                            Correlation
                        </button>
                    </div>

                    <!-- Drawer Content -->
                    <div class="flex-1 overflow-y-auto p-6 bg-slate-900 custom-scrollbar">

                        <!-- DETAILS TAB -->
                        <div x-show="activeTab === 'details'" class="space-y-6">
                            <!-- Action Buttons -->
                            <div class="flex gap-3">
                                <a :href="'/tickets/create?from_alert=' + selectedAlert?.id"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-orange-600 hover:bg-orange-500 text-white font-bold rounded-lg transition shadow-lg shadow-orange-900/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                    Create Incident Ticket
                                </a>
                                <button
                                    class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-lg border border-slate-700 transition">
                                    Archive
                                </button>
                            </div>

                            <!-- Key Fields -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-slate-950/50 p-4 rounded-xl border border-slate-800">
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-bold mb-1">Source
                                        Agent</p>
                                    <p class="text-sm font-semibold text-white"
                                        x-text="selectedAlert?.agent ? selectedAlert.agent.name : 'Server (000)'"></p>
                                    <p class="text-xs text-slate-400 font-mono mt-0.5"
                                        x-text="'IP: ' + (selectedAlert?.src_ip || 'N/A')"></p>
                                </div>
                                <div class="bg-slate-950/50 p-4 rounded-xl border border-slate-800">
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-bold mb-1">MITRE
                                        Technique</p>
                                    <!-- Parsing example from JSON if avail -->
                                    <p class="text-sm font-semibold text-white">T1078</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Valid Accounts</p>
                                </div>
                            </div>

                            <!-- Full Description -->
                            <div class="bg-slate-950/30 p-4 rounded-xl border border-slate-800">
                                <p class="text-[10px] text-slate-500 uppercase tracking-wider font-bold mb-2">Full Log
                                </p>
                                <p class="text-sm text-slate-300 font-mono whitespace-pre-wrap leading-relaxed"
                                    x-text="selectedAlert?.full_log || selectedAlert?.description"></p>
                            </div>
                        </div>

                        <!-- JSON TAB -->
                        <div x-show="activeTab === 'json'">
                            <div class="bg-slate-950 rounded-xl border border-slate-800 p-4 overflow-x-auto">
                                <pre class="text-xs font-mono text-green-400 whitespace-pre"
                                    x-text="JSON.stringify(selectedAlert?.raw_json, null, 2)"></pre>
                            </div>
                        </div>

                        <!-- CORRELATION TAB -->
                        <div x-show="activeTab === 'correlation'">
                            <p class="text-xs text-slate-500 mb-4">Related events within +/- 1 hour based on Rule ID or
                                Source IP.</p>

                            <div x-show="loadingRelated" class="py-8 flex justify-center">
                                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-orange-500"></div>
                            </div>

                            <div x-show="!loadingRelated && relatedAlerts.length === 0"
                                class="py-8 text-center text-slate-600 font-mono text-xs">
                                No related events found.
                            </div>

                            <div class="space-y-3">
                                <template x-for="rel in relatedAlerts" :key="rel.id">
                                    <div
                                        class="p-3 bg-slate-950/50 border border-slate-800 hover:border-slate-700 rounded-lg transition group">
                                        <div class="flex justify-between items-start mb-1">
                                            <span
                                                class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-900 border border-slate-800 text-slate-400"
                                                x-text="rel.severity"></span>
                                            <span class="text-[10px] font-mono text-slate-500"
                                                x-text="formatDate(rel.created_at)"></span>
                                        </div>
                                        <p class="text-xs text-slate-300 group-hover:text-white line-clamp-2"
                                            x-text="rel.description"></p>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function wazuhAlerts() {
            return {
                alerts: @json($alerts->items()),
                loading: false,
                live: false,
                countdown: 30,
                timer: null,
                drawerOpen: false,
                selectedAlert: null,
                activeTab: 'details',
                relatedAlerts: [],
                loadingRelated: false,

                filters: {
                    search: '',
                    severity: [],
                    status: '',
                    time_range: '24h',
                    rule_id: ''
                },

                init() {
                    // Start countdown timer if live
                    setInterval(() => {
                        if (this.live && this.countdown > 0) {
                            this.countdown--;
                        } else if (this.live && this.countdown === 0) {
                            this.reload(true);
                        }
                    }, 1000);
                },

                toggleLive() {
                    this.live = !this.live;
                    if (this.live) {
                        this.reload();
                    } else {
                        this.countdown = 30;
                    }
                },

                async reload(silent = false) {
                    if (!silent) this.loading = true;
                    this.countdown = 30; // Reset timer

                    // Build Query Params
                    const params = new URLSearchParams();
                    if (this.filters.search) params.append('search', this.filters.search);
                    if (this.filters.status) params.append('status', this.filters.status);
                    if (this.filters.time_range) params.append('time_range', this.filters.time_range);
                    if (this.filters.rule_id) params.append('rule_id', this.filters.rule_id);

                    this.filters.severity.forEach(s => params.append('severity[]', s));

                    try {
                        let res = await fetch(`{{ route('wazuh.alerts.index') }}?` + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        let data = await res.json();
                        this.alerts = data.data; // Pagination response
                    } catch (e) {
                        console.error('Fetch error', e);
                    } finally {
                        this.loading = false;
                    }
                },

                async openDrawer(alert) {
                    this.selectedAlert = alert;
                    this.drawerOpen = true;
                    this.activeTab = 'details';
                    this.relatedAlerts = [];

                    // Fetch details including related
                    this.loadingRelated = true;
                    try {
                        let res = await fetch(`/wazuh/alerts/${alert.id}`, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        let data = await res.json();
                        this.selectedAlert = data.alert; // Update with full loaded relations
                        this.relatedAlerts = data.related;
                    } catch (e) { console.error(e); }
                    finally { this.loadingRelated = false; }
                },

                closeDrawer() {
                    this.drawerOpen = false;
                    this.selectedAlert = null;
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    return new Date(dateStr).toLocaleString();
                },

                getSeverityClass(severity) {
                    if (severity >= 12) return 'bg-red-900/40 text-red-400 border-red-900/50';
                    if (severity >= 7) return 'bg-orange-900/40 text-orange-400 border-orange-900/50';
                    if (severity >= 5) return 'bg-yellow-900/40 text-yellow-400 border-yellow-900/50';
                    return 'bg-blue-900/40 text-blue-400 border-blue-900/50';
                }
            }
        }
    </script>
</x-app-layout>