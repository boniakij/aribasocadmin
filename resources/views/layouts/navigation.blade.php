<nav class="w-64 flex-shrink-0 bg-slate-900 border-r border-slate-800 flex flex-col transition-all duration-300">
    <!-- Logo Area -->
    <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-950">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="bg-orange-600 rounded p-1.5">
                <span class="text-white font-bold font-mono text-lg">A</span>
            </div>
            <div class="flex flex-col">
                <span class="text-white font-bold tracking-wider">ARIBA</span>
                <span class="text-xs text-slate-500">v1.0.0 - Admin</span>
            </div>
        </a>
    </div>

    <!-- Navigation Items -->
    <div class="flex-1 overflow-y-auto py-6 px-3 space-y-1">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('dashboard') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            Dashboard
        </a>

        <!-- Alert (Triage Board) -->
        <a href="{{ route('alerts.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('alerts.index') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('alerts.index') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            Alert
        </a>

        <!-- Attack Surface -->
        <a href="{{ route('attack-surface') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('attack-surface') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('attack-surface') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
            Attack Surface
        </a>

        <!-- Wazuh Logs -->
        <a href="{{ route('wazuh.alerts.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('wazuh.alerts.*') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('wazuh.alerts.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Wazuh Logs
        </a>

        <!-- Tickets -->
        <a href="{{ route('tickets.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('tickets.*') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('tickets.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
            </svg>
            Tickets
        </a>

        <!-- Playbook (Placeholder) -->
        <!--
        <a href="#"
            class="flex items-center px-3 py-2 text-sm font-medium text-slate-400 rounded-md hover:bg-slate-800 hover:text-white group">
            <svg class="mr-3 h-5 w-5 text-slate-500 group-hover:text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            Playbook
        </a>
        -->

        <!-- Agents -->
        <a href="{{ route('agents.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('agents.*') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('agents.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            Agents
        </a>

        <!-- Shift Logs -->
        <a href="{{ route('operations.shifts.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('operations.shifts.*') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('operations.shifts.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Shift Logs
        </a>

        <!-- Reports -->
        <a href="{{ route('reports.index') }}"
            class="flex items-center px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('reports.*') ? 'bg-orange-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Reports
        </a>

        <!-- Settings Accordion -->
        <div x-data="{ open: {{ request()->routeIs('settings.*') ? 'true' : 'false' }} }" class="mt-8">
            <button @click="open = !open"
                class="flex items-center w-full px-3 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('settings.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('settings.*') ? 'text-white' : 'text-slate-500 group-hover:text-white' }}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <div class="flex-1 text-left">Settings</div>
                <svg class="h-4 w-4 transform transition-transform duration-200" :class="{'rotate-90': open}"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" class="space-y-1 pl-11 pr-3 mt-1" style="display: none;">

                <!-- General -->
                <a href="{{ route('settings.general') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.general') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    General
                </a>

                <!-- User Management Header -->
                <div class="pt-2 pb-1">
                    <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider">User Management</span>
                </div>

                @can('manage users')
                    <a href="{{ route('settings.users') }}"
                        class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.users') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                        Users
                    </a>
                    <a href="{{ route('settings.roles') }}"
                        class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.roles') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                        Roles
                    </a>
                @endcan

                @role('SOC_ADMIN|MANAGER')
                <!-- Integrations Header -->
                <div class="pt-2 pb-1">
                    <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider">Integrations</span>
                </div>
                <a href="{{ route('settings.integrations.wazuh') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.integrations.wazuh') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    Wazuh
                </a>
                @role('SOC_ADMIN')
                <a href="{{ route('settings.integrations.api_keys') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.integrations.api_keys') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    API Keys
                </a>
                @endrole
                @endrole

                {{-- @role('SOC_ADMIN|MANAGER') --}}
                <!-- Policies Header -->
                <div class="pt-2 pb-1">
                    <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider">Policies</span>
                </div>
                <a href="{{ route('settings.alert_rules') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.alert_rules') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    Rules
                </a>
                <a href="{{ route('settings.ticket_rules') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.ticket_rules') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    Tickets
                </a>
                <a href="{{ route('settings.sla') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.sla') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    SLA
                </a>
                {{-- @endrole --}}

                <!-- System Header -->
                <div class="pt-2 pb-1">
                    <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider">System</span>
                </div>
                <a href="{{ route('settings.notifications') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.notifications') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    Notifications
                </a>

                @role('SOC_ADMIN|MANAGER')
                <a href="{{ route('settings.audit_logs') }}"
                    class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('settings.audit_logs') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    Audit Logs
                </a>
                @endrole
            </div>
        </div>

        <!-- Logout (Bottom of Sidebar for now, or keep in header) -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                class="flex items-center px-3 py-2 text-sm font-medium text-slate-400 rounded-md hover:bg-slate-800 hover:text-white group">
                <svg class="mr-3 h-5 w-5 text-slate-500 group-hover:text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </a>
        </form>
    </div>
    </div>
    </div>

    <!-- User Profile Snippet (Bottom) -->
    <!-- User Profile -->
</nav>