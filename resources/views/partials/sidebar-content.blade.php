<!-- Brand Logo -->
<div class="flex items-center justify-center h-16 bg-slate-950 shadow-md border-b border-slate-800">
    <div class="flex items-center space-x-2">
        <div class="p-1.5 bg-orange-600 rounded-md">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                </path>
            </svg>
        </div>
        <span class="text-lg font-bold tracking-wider text-white uppercase font-mono">ARIBA SOAR</span>
    </div>
</div>

<!-- Navigation Links -->
<div class="py-4 text-slate-400">
    <ul class="space-y-1">
        <!-- Dashboard -->
        <li class="relative px-6 py-2">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('dashboard') ? 'text-white' : '' }}">
                @if(request()->routeIs('dashboard'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span class="ml-4">Dashboard</span>
            </a>
        </li>

        <!-- Attack Surface -->
        <li class="relative px-6 py-2">
            <a href="{{ route('attack-surface') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('attack-surface') ? 'text-white' : '' }}">
                @if(request()->routeIs('attack-surface'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                    </path>
                </svg>
                <span class="ml-4">Attack Surface</span>
            </a>
        </li>

        <!-- Alerts / Wazuh -->
        <li class="relative px-6 py-2">
            <a href="{{ route('alerts.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('alerts.*') ? 'text-white' : '' }}">
                @if(request()->routeIs('alerts.*'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="ml-4">Wazuh Logs</span>
            </a>
        </li>

        <!-- Tickets -->
        <li class="relative px-6 py-2">
            <a href="{{ route('tickets.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('tickets.*') ? 'text-white' : '' }}">
                @if(request()->routeIs('tickets.*'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span class="ml-4">Tickets</span>
            </a>
        </li>

        <!-- Playbook -->
        <li class="relative px-6 py-2">
            <a href="{{ route('playbooks.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span class="ml-4">Playbook</span>
            </a>
        </li>

        <!-- Agents -->
        <li class="relative px-6 py-2">
            <a href="{{ route('agents.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('agents.*') ? 'text-white' : '' }}">
                @if(request()->routeIs('agents.*'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                </svg>
                <span class="ml-4">Agents / IoC</span>
            </a>
        </li>

        <!-- AI Chatbot -->
        <li class="relative px-6 py-2">
            <a href="{{ route('chatbot') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('chatbot') ? 'text-white' : '' }}">
                @if(request()->routeIs('chatbot'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <span class="ml-4">AI Assistant</span>
                <span
                    class="ml-auto px-2 py-0.5 bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-xs font-bold rounded-full">AI</span>
            </a>
        </li>

        <!-- SOC Chat -->
        <li class="relative px-6 py-2">
            <a href="{{ route('chat.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('chat.*') ? 'text-white' : '' }}">
                @if(request()->routeIs('chat.*'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                </svg>
                <span class="ml-4">Messages</span>
            </a>
        </li>

        <!-- Reports Accordion -->
        <!-- Reports -->
        <li class="relative px-6 py-2">
            <a href="{{ route('reports.index') }}"
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('reports.index') ? 'text-white' : '' }}">
                @if(request()->routeIs('reports.index'))
                    <span class="absolute inset-y-0 left-0 w-1 bg-orange-500 rounded-tr-lg rounded-br-lg"
                        aria-hidden="true"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="ml-4">Reports</span>
            </a>
        </li>

        <!-- Settings Accordion -->
        @role('SOC_ADMIN')
        <li class="relative px-6 py-2" x-data="{ open: {{ request()->routeIs('settings.*') ? 'true' : 'false' }} }">
            <button
                class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-white {{ request()->routeIs('settings.*') ? 'text-white' : '' }}"
                @click="open = !open" aria-haspopup="true">
                <span class="inline-flex items-center">
                    <svg class="w-5 h-5 {{ request()->routeIs('settings.*') ? 'text-cyan-400' : '' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="ml-4">Settings</span>
                </span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'transform rotate-180': open }"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
            <ul x-show="open"
                class="p-2 mt-2 space-y-1 overflow-hidden text-sm font-medium rounded-md bg-slate-900/50 backdrop-blur-sm border border-slate-800/50"
                x-transition:enter="transition-all ease-in-out duration-300"
                x-transition:enter-start="opacity-25 max-h-0" x-transition:enter-end="opacity-100 max-h-[800px]"
                x-transition:leave="transition-all ease-in-out duration-300"
                x-transition:leave-start="opacity-100 max-h-[800px]" x-transition:leave-end="opacity-0 max-h-0">

                <!-- System Group -->
                @can('manage users')
                    <div class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                        System & Access
                    </div>
                @endcan

                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.general') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.general') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.general') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        General
                    </a>
                </li>

                @can('manage users')
                    <li>
                        <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.users*') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                            href="{{ route('settings.users') }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.users*') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                            Users
                        </a>
                    </li>
                    <li>
                        <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.roles*') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                            href="{{ route('settings.roles') }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.roles*') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                            Roles
                        </a>
                    </li>
                @endcan

                @role('SOC_ADMIN|MANAGER')
                <!-- Integrations Group -->
                <div
                    class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-t border-slate-800/50 mt-1">
                    Integrations
                </div>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.integrations.wazuh') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.integrations.wazuh') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.integrations.wazuh') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Wazuh
                    </a>
                </li>
                @role('SOC_ADMIN')
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.integrations.api_keys') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.integrations.api_keys') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.integrations.api_keys') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        API Keys
                    </a>
                </li>
                @endrole

                <!-- Policies Group -->
                <div
                    class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-t border-slate-800/50 mt-1">
                    Policies & Rules
                </div>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.alert_rules') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.alert_rules') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.alert_rules') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Rules
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.ticket_rules') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.ticket_rules') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.ticket_rules') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Tickets
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.sla') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.sla') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.sla') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        SLA
                    </a>
                </li>
                @endrole

                <!-- Monitoring Group -->
                <div
                    class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-t border-slate-800/50 mt-1">
                    Monitoring & Logs
                </div>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.notifications') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.notifications') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.notifications') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Notifications
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.audit') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.audit') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.audit') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Audit & Logs
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('activities.index') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('activities.index') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('activities.index') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Activity Log
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.alarm') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.alarm') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.alarm') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Alarm System
                    </a>
                </li>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('settings.scheduler') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('settings.scheduler') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('settings.scheduler') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        Scheduler
                    </a>
                </li>

                <!-- User Specific -->
                <div
                    class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-t border-slate-800/50 mt-1">
                    Personal
                </div>
                <li>
                    <a class="group relative flex items-center w-full px-3 py-2 transition-all duration-200 rounded-md hover:bg-slate-800 hover:text-cyan-400 {{ request()->routeIs('profile.edit') ? 'text-cyan-400 bg-slate-800/80 shadow-inner' : 'text-slate-400' }}"
                        href="{{ route('profile.edit') }}">
                        <span
                            class="w-1.5 h-1.5 rounded-full mr-3 {{ request()->routeIs('profile.edit') ? 'bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.6)]' : 'bg-slate-600 group-hover:bg-cyan-500' }}"></span>
                        My Profile
                    </a>
                </li>
            </ul>
        </li>
        @endrole
    </ul>
</div>