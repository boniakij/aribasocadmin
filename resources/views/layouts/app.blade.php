<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Ariba SOAR') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            /* Slate-50 text */
            overflow-x: hidden;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Dark Neon Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        /* --- Global Background Blobs (Fixed) --- */
        .blob-cont {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: -50;
            overflow: hidden;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.5;
            animation: float 20s infinite ease-in-out alternate;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: #06b6d4;
            top: -10%;
            left: -10%;
            animation-duration: 25s;
        }

        /* Cyan */
        .blob-2 {
            width: 500px;
            height: 500px;
            background: #8b5cf6;
            bottom: -10%;
            right: -10%;
            animation-duration: 30s;
        }

        /* Violet */
        .blob-3 {
            width: 400px;
            height: 400px;
            background: #ec4899;
            bottom: 20%;
            left: 30%;
            animation-duration: 22s;
            opacity: 0.3;
        }

        /* Pink */

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(50px, -50px) scale(1.1);
            }
        }

        /* --- Glass Utilities --- */
        .glass-panel {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.4);
            /* Slate-800 with opacity */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }

        .glass-header {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-200">
    <!-- Background Animation -->
    <div class="blob-cont">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>
    <div class="flex h-screen bg-transparent overflow-hidden" x-data="{ 
        isSideMenuOpen: false, 
        closeSideMenu() { this.isSideMenuOpen = false },
        isProfileMenuOpen: false, 
        toggleProfileMenu() { this.isProfileMenuOpen = !this.isProfileMenuOpen }, 
        closeProfileMenu() { this.isProfileMenuOpen = false } 
    }">

        <!-- Desktop Sidebar -->
        @include('partials.sidebar')

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="isSideMenuOpen" x-transition:enter="transition ease-in-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in-out duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center md:hidden">
        </div>

        <!-- Mobile Sidebar -->
        <aside class="fixed inset-y-0 z-20 flex-shrink-0 w-64 mt-16 overflow-y-auto bg-slate-900 md:hidden"
            x-show="isSideMenuOpen" x-transition:enter="transition ease-in-out duration-150"
            x-transition:enter-start="opacity-0 transform -translate-x-20" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in-out duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 transform -translate-x-20" @click.away="closeSideMenu"
            @keydown.escape="closeSideMenu">
            @include('partials.sidebar-content')
        </aside>

        <div class="flex flex-col flex-1 w-full bg-transparent">

            <!-- Topbar (Glass) -->
            <header class="z-10 py-4 glass-header shadow-md">
                <div class="container flex items-center justify-between h-full px-6 mx-auto text-purple-300">
                    <!-- Mobile hamburger -->
                    <button class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-purple"
                        @click="isSideMenuOpen = !isSideMenuOpen" aria-label="Menu">
                        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>

                    <!-- Search input -->
                    <div class="flex justify-center flex-1 lg:mr-32" x-data="{ 
                            query: '', 
                            results: [], 
                            isOpen: false, 
                            loading: false,
                            search() {
                                if (this.query.length < 2) { this.results = []; this.isOpen = false; return; }
                                this.loading = true;
                                fetch(`{{ route('search') }}?q=${this.query}`)
                                    .then(res => res.json())
                                    .then(data => {
                                        this.results = data.results;
                                        this.isOpen = true;
                                        this.loading = false;
                                    });
                            },
                        }" @click.away="isOpen = false" @keydown.escape.window="isOpen = false">
                        <div class="relative w-full max-w-xl mr-6 focus-within:text-purple-400">
                            <div class="absolute inset-y-0 flex items-center pl-2">
                                <svg class="w-4 h-4 text-slate-400" aria-hidden="true" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input
                                class="w-full pl-8 pr-2 text-sm text-slate-200 placeholder-slate-500 bg-slate-800/50 border-0 rounded-md focus:placeholder-slate-400 focus:bg-slate-800 focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
                                type="text" placeholder="Search projects, alerts..." aria-label="Search" x-model="query"
                                @input.debounce.300ms="search()" @keydown.escape="isOpen = false" />

                            <!-- Search Results Dropdown -->
                            <div x-show="isOpen" x-transition x-cloak
                                class="absolute left-0 w-full mt-2 bg-[#1e293b]/95 backdrop-blur-xl border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden text-sm">
                                <ul class="max-h-64 overflow-y-auto">
                                    <template x-for="item in results" :key="item.id + item.type">
                                        <li class="border-b border-white/5 last:border-0">
                                            <a :href="item.url"
                                                class="block px-4 py-3 hover:bg-white/5 transition flex items-center group">
                                                <div
                                                    class="p-2 mr-3 rounded-lg bg-slate-800 text-purple-400 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                                    <!-- Dynamic Icon placeholder -->
                                                    <span class="font-bold text-xs uppercase"
                                                        x-text="item.type.substr(0,2)"></span>
                                                </div>
                                                <div>
                                                    <div class="text-slate-200 font-semibold" x-text="item.title"></div>
                                                    <div class="text-xs text-slate-500" x-text="item.subtitle"></div>
                                                </div>
                                                <div class="ml-auto text-xs text-slate-600" x-text="item.timestamp">
                                                </div>
                                            </a>
                                        </li>
                                    </template>
                                    <li x-show="results.length === 0 && !loading"
                                        class="px-4 py-3 text-slate-500 text-center">No results found</li>
                                    <li x-show="loading" class="px-4 py-3 text-slate-500 text-center animate-pulse">
                                        Searching...</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <ul class="flex items-center flex-shrink-0 space-x-6">
                        <!-- Digital Clock -->
                        <!-- Digital Clock -->
                        <li class="hidden md:block" x-data="{ 
                                date: new Date().toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' }),
                                time: new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true }) 
                            }" x-init="setInterval(() => { 
                                const now = new Date();
                                date = now.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
                                time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true });
                            }, 1000)">
                            <div
                                class="px-3 py-1 text-sm font-bold font-mono text-cyan-400 bg-cyan-900/10 border border-cyan-500/20 rounded-md shadow-[0_0_10px_rgba(6,182,212,0.2)] tracking-widest flex items-center space-x-2">
                                <span x-text="date" class="text-cyan-600/80"></span>
                                <span class="text-slate-600">|</span>
                                <span x-text="time"></span>
                            </div>
                        </li>

                        <!-- Notifications -->
                        <li class="relative" x-data="{ 
                                isNotifOpen: false, 
                                count: 0, 
                                notifications: [],
                                init() {
                                    this.fetchCount();
                                    setInterval(() => this.fetchCount(), 30000); // 30s poll
                                },
                                fetchCount() {
                                    fetch('{{ route('notifications.unread_count') }}')
                                        .then(r => r.json()).then(data => this.count = data.count);
                                },
                                toggle() {
                                    this.isNotifOpen = !this.isNotifOpen;
                                    if(this.isNotifOpen) {
                                        fetch('{{ route('notifications.index') }}?limit=5')
                                            .then(r => r.json()).then(data => this.notifications = data.notifications);
                                    }
                                }
                            }">
                            <button
                                class="relative align-middle rounded-md focus:outline-none focus:shadow-outline-purple"
                                @click="toggle" @keydown.escape="isNotifOpen = false" @click.away="isNotifOpen = false"
                                aria-label="Notifications" aria-haspopup="true">
                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 2a6 6 0 00-9 9v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V11a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                                    </path>
                                </svg>
                                <!-- Notification badge -->
                                <span x-show="count > 0" x-text="count"
                                    class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full border-2 border-slate-900"></span>
                            </button>

                            <!-- Notifications Dropdown -->
                            <template x-if="isNotifOpen">
                                <ul x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    class="absolute right-0 w-72 p-2 mt-2 space-y-2 text-slate-300 bg-[#1e293b]/95 backdrop-blur-xl border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden max-h-96 overflow-y-auto">

                                    <template x-for="note in notifications" :key="note.id">
                                        <li
                                            class="border-b border-white/5 last:border-0 text-sm p-3 hover:bg-white/5 transition rounded-lg">
                                            <div class="font-bold text-slate-200"
                                                x-text="note.data.title || 'Notification'"></div>
                                            <div class="text-xs text-slate-400 mt-1" x-text="note.data.message"></div>
                                            <div class="text-[10px] text-slate-500 mt-2 text-right"
                                                x-text="new Date(note.created_at).toLocaleString()"></div>
                                        </li>
                                    </template>
                                    <li x-show="notifications.length === 0"
                                        class="p-4 text-center text-slate-500 text-sm">No recent notifications</li>
                                    <li class="text-center pt-2">
                                        <a href="{{ route('notifications.index') }}"
                                            class="text-xs font-bold text-purple-400 hover:text-purple-300 uppercase tracking-widest">View
                                            All</a>
                                    </li>
                                </ul>
                            </template>
                        </li>

                        <!-- Profile Menu -->
                        <li class="relative">
                            <button class="align-middle rounded-full focus:shadow-outline-purple focus:outline-none"
                                @click="toggleProfileMenu" @keydown.escape="closeProfileMenu" aria-label="Account"
                                aria-haspopup="true">
                                @if(auth()->user()->profile_picture)
                                    <img class="object-cover w-8 h-8 rounded-full border border-purple-500/30"
                                        src="{{ asset('storage/' . auth()->user()->profile_picture) }}"
                                        alt="{{ auth()->user()->name }}" aria-hidden="true" />
                                @else
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold border border-white/20">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </button>

                            <!-- Profile Dropdown -->
                            <template x-if="isProfileMenuOpen">
                                <ul x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    @click.away="closeProfileMenu" @keydown.escape="closeProfileMenu"
                                    class="absolute right-0 w-56 p-2 mt-2 space-y-2 text-slate-300 bg-[#1e293b]/90 backdrop-blur-xl border border-white/10 rounded-xl shadow-2xl z-50 transform origin-top-right">
                                    <div class="px-2 py-1 mb-1 border-b border-white/10 pb-2">
                                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}
                                        </p>
                                        <p class="text-xs text-purple-400 truncate uppercase tracking-wider font-bold">
                                            {{ auth()->user()->roles->pluck('name')->first() ?? 'Analyst' }}
                                        </p>
                                    </div>

                                    <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-purple-600 hover:text-white"
                                        href="{{ route('profile.edit') }}">
                                        <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        <span>Edit Profile</span>
                                    </a>
                        </li>
                        @role('SOC_ADMIN')
                        <li class="flex">
                            <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-purple-600 hover:text-white"
                                href="{{ route('settings.general') }}">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>Settings</span>
                            </a>
                        </li>
                        @endrole
                        <li class="flex">
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-red-600 hover:text-white text-slate-400">
                                    <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    <span>Log out</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                    </template>
                    </li>
                    </ul>
                </div>
            </header>

            <main class="h-full overflow-y-auto w-full">
                <!-- Main Content Container with correct spacing -->
                <!-- No double header here. The page content defines its own titles. -->
                <div class="container px-6 mx-auto grid">
                    {{ $slot }}
                </div>

                <footer class="py-6 text-center text-sm text-slate-500">
                    &copy; {{ date('Y') }} Ariba. All rights reserved.
                </footer>
            </main>
        </div>
    </div>

    <!-- Alarm Overlay -->
    <div id="alarm-overlay"
        class="fixed inset-0 z-50 hidden bg-red-600/90 flex flex-col items-center justify-center animate-pulse">
        <div class="text-center space-y-8">
            <div class="animate-bounce">
                <svg class="w-32 h-32 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h1 class="text-6xl font-black text-white tracking-widest uppercase dropped-shadow-lg">🚨 ALARM ACTIVE 🚨
            </h1>
            <div class="text-2xl text-white font-mono bg-black/20 px-6 py-2 rounded-lg" id="alarm-details">Waiting for
                details...</div>

            <button onclick="stopAlarm()"
                class="px-10 py-5 bg-white text-red-700 font-extrabold rounded-xl text-3xl hover:bg-gray-100 hover:scale-105 transition-all shadow-2xl ring-4 ring-red-400">
                ⛔ STOP ALARM
            </button>
        </div>
    </div>
    <audio id="alarm-audio" class="hidden"></audio>

    @auth
        <!-- Assignment Success Popup -->
        @if(session('assignment_success'))
            <div id="assignment-popup" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
                x-data="{ show: true }" x-show="show" x-transition>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl p-8 max-w-sm w-full text-center transform transition-all scale-100"
                    @click.away="show = false">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6">
                        <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Assignment Done!</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">The ticket has been successfully assigned and the user has
                        been notified.</p>
                    <button @click="show = false"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm">
                        OK, Continue
                    </button>
                </div>
            </div>
            <script>
                // Auto close after 3 seconds
                setTimeout(() => {
                    const popup = document.querySelector('#assignment-popup');
                    if (popup) popup.style.display = 'none'; // Simple fallback or rely on Alpine
                }, 4000);
            </script>
        @endif

        <x-ai-copilot />

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // --- Part 1: Monitor Heartbeat (Toast/Speech) ---
                let lastIdSource = {{ \App\Models\Alert::max('id') ?? 0 }};
                let currentMaxId = lastIdSource;

                setInterval(() => {
                    fetch(`{{ route('monitor.heartbeat') }}?last_id=${currentMaxId}`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.new_critical) {
                                // Fallback Speech if Alarm not yet pulled
                                if ('speechSynthesis' in window && !alarmActive) {
                                    // Only speak if alarm isn't already screaming
                                    const msg = new SpeechSynthesisUtterance('Critical Alert Detected');
                                    window.speechSynthesis.speak(msg);
                                }
                            }
                            if (data.latest_id > currentMaxId) {
                                currentMaxId = data.latest_id;
                            }
                        })
                        .catch(err => console.error('Monitor Error:', err));
                }, 10000); // 10s

                // --- Part 2: Global Alarm System (Overlay) ---
                let alarmActive = false;

                function checkAlarm() {
                    fetch("{{ route('alarm.status') }}")
                        .then(r => r.json())
                        .then(data => {
                            const overlay = document.getElementById('alarm-overlay');
                            const audio = document.getElementById('alarm-audio');
                            const details = document.getElementById('alarm-details');

                            if (data.active) {
                                if (!alarmActive) {
                                    // Trigger ON
                                    alarmActive = true;
                                    overlay.classList.remove('hidden');
                                    details.innerText = `ALERT ID: ${data.alert_id} | SEVERITY: ${data.severity?.toUpperCase()}`;

                                    if (data.audio_url) {
                                        audio.src = data.audio_url;
                                        audio.volume = Math.min((data.volume || 80) / 100, 1.0);
                                        audio.loop = data.loop;
                                        audio.play().catch(e => console.warn('Autoplay prevented:', e));
                                    } else {
                                        // Fallback Beep if no file
                                        console.log('Alarm Active (No Audio File)');
                                    }
                                }
                            } else {
                                if (alarmActive) {
                                    // Trigger OFF
                                    alarmActive = false;
                                    overlay.classList.add('hidden');
                                    audio.pause();
                                    audio.currentTime = 0;
                                }
                            }
                        })
                        .catch(e => console.error('Alarm Check Failed', e));
                }

                window.stopAlarm = function () {
                    fetch("{{ route('alarm.stop') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    }).then(() => {
                        checkAlarm(); // Immediate update
                    });
                };

                // Real-time Alarm Listener
                if (window.Echo) {
                    window.Echo.channel('alarms')
                        .listen('AlarmTriggered', (e) => {
                            console.log('Real-time Alarm Received', e);
                            checkAlarm(); // Fetch full details and play
                        });
                }

                // Backup Poll (every 60s) just in case
                setInterval(checkAlarm, 60000);

                // Initial check
                checkAlarm();
            });
        </script>
    @endauth

    <!-- Global Command Palette -->
    <script src="{{ asset('js/command-palette.js') }}"></script>
</body>

</html>