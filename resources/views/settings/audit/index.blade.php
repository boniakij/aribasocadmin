<x-app-layout>
    <div x-data="auditDashboard()" x-init="init()" class="flex flex-col h-full bg-slate-50 dark:bg-slate-900 font-sans">

        <!-- Header -->
        <div
            class="px-8 py-6 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                    <div class="p-2 bg-blue-600 rounded-lg shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    Audit & Logs
                </h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">
                    Comprehensive audit trails for compliance, security monitoring, and forensic analysis.
                </p>
            </div>

            <!-- Tab Navigation & Actions -->
            <div class="flex items-center gap-4">
                <a :href="`/settings/audit/export?type=${activeTab}`"
                    x-show="activeTab !== 'users' && activeTab !== 'roles'"
                    class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>

                <div class="flex space-x-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-lg">
                    <template x-for="tab in tabs">
                        <button @click="switchTab(tab.id)"
                            :class="activeTab === tab.id ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
                            class="px-4 py-2 text-sm font-bold rounded-md transition-all flex items-center gap-2">
                            <span x-html="tab.icon"></span>
                            <span x-text="tab.label"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden flex flex-col p-6">
            <div
                class="flex-1 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden flex flex-col">

                <!-- Loading State -->
                <div x-show="loading" class="flex-1 flex items-center justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                </div>

                <!-- Table Content -->
                <div x-show="!loading" class="flex-1 overflow-auto custom-scrollbar">

                    <!-- 1. LOGIN HISTORY -->
                    <template x-if="activeTab === 'logins'">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 sticky top-0">
                                <tr
                                    class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                                    <th class="px-6 py-3">User</th>
                                    <th class="px-6 py-3">IP Address</th>
                                    <th class="px-6 py-3">User Agent</th>
                                    <th class="px-6 py-3">Time</th>
                                    <th class="px-6 py-3 text-center">Result</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                <template x-for="log in data.data" :key="log.id">
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-3 font-semibold text-slate-700 dark:text-slate-200"
                                            x-text="log.user ? log.user.name : 'Unknown'"></td>
                                        <td class="px-6 py-3 font-mono text-sm text-slate-600 dark:text-slate-400"
                                            x-text="log.ip_address"></td>
                                        <td class="px-6 py-3 text-xs text-slate-500 truncate max-w-xs"
                                            x-text="log.user_agent"></td>
                                        <td class="px-6 py-3 text-sm text-slate-600 dark:text-slate-400"
                                            x-text="formatDate(log.created_at)"></td>
                                        <td class="px-6 py-3 text-center">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-green-100 text-green-800">Success</span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </template>

                    <!-- 2. API ACCESS -->
                    <template x-if="activeTab === 'api'">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 dark:bg-slate-700/50 sticky top-0">
                                <tr
                                    class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                                    <th class="px-6 py-3">Method</th>
                                    <th class="px-6 py-3">Endpoint</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Duration</th>
                                    <th class="px-6 py-3">IP</th>
                                    <th class="px-6 py-3">User ID</th>
                                    <th class="px-6 py-3">Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                <template x-for="log in data.data" :key="log.id">
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-3">
                                            <span class="px-2 py-0.5 rounded text-xs font-bold" :class="{
                                                    'bg-green-100 text-green-700': log.method === 'GET',
                                                    'bg-blue-100 text-blue-700': log.method === 'POST',
                                                    'bg-yellow-100 text-yellow-700': log.method === 'PUT',
                                                    'bg-red-100 text-red-700': log.method === 'DELETE'
                                                }" x-text="log.method"></span>
                                        </td>
                                        <td class="px-6 py-3 font-mono text-xs text-slate-600 dark:text-slate-400 truncate max-w-xs"
                                            x-text="log.endpoint"></td>
                                        <td class="px-6 py-3 text-sm font-bold"
                                            :class="log.status_code >= 400 ? 'text-red-500' : 'text-green-500'"
                                            x-text="log.status_code"></td>
                                        <td class="px-6 py-3 text-xs text-slate-500 font-mono"
                                            x-text="log.duration_ms + 'ms'"></td>
                                        <td class="px-6 py-3 text-xs text-slate-500 font-mono" x-text="log.ip_address">
                                        </td>
                                        <td class="px-6 py-3 text-xs text-slate-500" x-text="log.user_id || '-'"></td>
                                        <td class="px-6 py-3 text-xs text-slate-500"
                                            x-text="formatDate(log.created_at)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </template>

                    <!-- 3. ROLE CHANGES -->
                    <template x-if="activeTab === 'roles'">
                        <div class="p-12 text-center text-slate-500">
                            <p>Role Change audits are populated when administrators modify user roles.</p>
                        </div>
                    </template>

                    <!-- 4. USER ACTIVITY (Iframe/Include for now or Fetch) -->
                    <!-- We can reuse the UserActivityController logic or just fetch here? For simplicity we might fetch -->
                    <template x-if="activeTab === 'users'">
                        <div class="p-12 text-center text-slate-500">
                            See <a href="{{ route('activities.index') }}" class="text-blue-500 hover:underline">User
                                Activity Log</a> page for detailed user actions.
                        </div>
                    </template>

                </div>

                <!-- Footer Pagination -->
                <div
                    class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex justify-between items-center bg-slate-50">
                    <div x-show="data.prev_page_url">
                        <button @click="fetchPage(data.prev_page_url)"
                            class="text-xs font-bold text-slate-500 hover:text-slate-800">Previous</button>
                    </div>
                    <span class="text-xs text-slate-400" x-text="'Page ' + (data.current_page || 1)"></span>
                    <div x-show="data.next_page_url">
                        <button @click="fetchPage(data.next_page_url)"
                            class="text-xs font-bold text-slate-500 hover:text-slate-800">Next</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function auditDashboard() {
            return {
                activeTab: 'logins',
                loading: false,
                data: { data: [] }, // Laravel Paginator Structure

                tabs: [
                    { id: 'logins', label: 'Login History', icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>' },
                    { id: 'api', label: 'API Access', icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' },
                    { id: 'roles', label: 'Role Changes', icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' },
                    { id: 'users', label: 'User Activity', icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' }
                ],

                init() {
                    this.loadData();
                },

                switchTab(id) {
                    this.activeTab = id;
                    this.loadData();
                },

                async loadData() {
                    if (this.activeTab === 'users') return; // Handled by link

                    this.loading = true;
                    try {
                        let url = `/settings/audit/${this.activeTab}`;
                        let res = await fetch(url, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        this.data = await res.json();
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.loading = false;
                    }
                },

                async fetchPage(url) {
                    this.loading = true;
                    try {
                        let res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        this.data = await res.json();
                    } catch (e) { console.error(e); }
                    finally { this.loading = false; }
                },

                formatDate(str) {
                    if (!str) return '-';
                    return new Date(str).toLocaleString();
                }
            }
        }
    </script>
</x-app-layout>