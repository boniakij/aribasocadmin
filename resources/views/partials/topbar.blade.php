<header class="z-10 py-4 bg-white shadow-sm border-b border-slate-200">
    <div class="container flex items-center justify-between h-full px-6 mx-auto text-orange-600">
        <!-- Search Input with Live Results -->
        <div class="flex justify-center flex-1 lg:mr-32">
            <div class="relative w-full max-w-xl mr-6" x-data="searchComponent()">
                <div class="relative focus-within:text-orange-500">
                    <div class="absolute inset-y-0 flex items-center pl-2">
                        <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input x-model="query" @input.debounce.300ms="search()" @keydown.escape="clearSearch()"
                        @focus="showResults = true"
                        class="w-full pl-8 pr-2 text-sm text-slate-700 placeholder-slate-400 bg-slate-50 border-0 rounded-md ring-1 ring-slate-200 focus:outline-none focus:bg-white focus:ring-orange-500 focus:ring-2"
                        type="text" placeholder="Search alerts, tickets, agents..." />
                </div>

                <!-- Search Results Dropdown -->
                <div x-show="showResults && results.length > 0" x-transition @click.away="showResults = false"
                    class="absolute z-50 w-full mt-2 bg-white rounded-lg shadow-lg border border-slate-200 max-h-96 overflow-y-auto">
                    <template x-for="result in results" :key="result.id + result.type">
                        <a :href="result.url"
                            class="block px-4 py-3 hover:bg-slate-50 border-b border-slate-100 last:border-0 transition">
                            <div class="flex items-start">
                                <!-- Icon -->
                                <div class="flex-shrink-0 mr-3">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="{
                                             'bg-red-100 text-red-600': result.severity === 'critical',
                                             'bg-orange-100 text-orange-600': result.severity === 'high',
                                             'bg-yellow-100 text-yellow-600': result.severity === 'medium',
                                             'bg-green-100 text-green-600': result.severity === 'low',
                                             'bg-slate-100 text-slate-600': !result.severity
                                         }">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <template x-if="result.icon === 'bell'">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                                </path>
                                            </template>
                                            <template x-if="result.icon === 'ticket'">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                                </path>
                                            </template>
                                            <template x-if="result.icon === 'server'">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01">
                                                </path>
                                            </template>
                                            <template x-if="result.icon === 'user'">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </template>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate" x-text="result.title"></p>
                                    <p class="text-xs text-slate-500 truncate" x-text="result.subtitle"></p>
                                    <p class="text-xs text-slate-400 mt-1" x-text="result.timestamp"
                                        x-show="result.timestamp"></p>
                                </div>
                                <!-- Type Badge -->
                                <span class="ml-2 px-2 py-1 text-xs font-medium rounded-full capitalize" :class="{
                                          'bg-blue-100 text-blue-700': result.type === 'alert',
                                          'bg-purple-100 text-purple-700': result.type === 'ticket',
                                          'bg-green-100 text-green-700': result.type === 'agent',
                                          'bg-gray-100 text-gray-700': result.type === 'user'
                                      }" x-text="result.type"></span>
                            </div>
                        </a>
                    </template>
                </div>

                <!-- No Results -->
                <div x-show="showResults && query.length >= 2 && results.length === 0" x-transition
                    @click.away="showResults = false"
                    class="absolute z-50 w-full mt-2 bg-white rounded-lg shadow-lg border border-slate-200 p-4 text-center text-slate-500 text-sm">
                    No results found for "<span x-text="query"></span>"
                </div>
            </div>
        </div>



        <!-- Digital Clock -->
        <div x-data="digitalClock()" x-init="init()"
            class="hidden lg:flex items-center space-x-2 mr-6 px-4 py-2 bg-slate-900 rounded-lg shadow-inner border border-slate-700">
            <div class="flex flex-col items-end">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none"
                    x-text="dayName">MONDAY</span>
                <div class="flex items-baseline space-x-1">
                    <span class="font-mono text-xl font-black text-red-500 tracking-widest"
                        x-text="time">12:00:00</span>
                    <span class="font-mono text-xs font-bold text-red-700" x-text="period">AM</span>
                    <span class="font-mono text-[10px] font-medium text-slate-500 ml-1" x-text="timezone">UTC</span>
                </div>
            </div>
        </div>

        <!-- Right side icons -->
        <ul class="flex items-center flex-shrink-0 space-x-6">
            <!-- Notifications Menu -->
            <li class="relative" x-data="notificationComponent()">
                <button @click="toggleNotifications()"
                    class="relative align-middle rounded-md focus:outline-none focus:shadow-outline-orange">
                    <svg class="w-5 h-5 text-slate-500 hover:text-orange-600 transition-colors" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                        </path>
                    </svg>
                    <!-- Notification Badge -->
                    <span x-show="unreadCount > 0" x-text="unreadCount > 9 ? '9+' : unreadCount"
                        class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full min-w-[18px]"></span>
                </button>

                <!-- Notifications Dropdown -->
                <div x-show="showNotifications" x-transition @click.away="showNotifications = false"
                    class="absolute right-0 w-80 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
                        <button @click="markAllAsRead()" x-show="unreadCount > 0"
                            class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                            Mark all read
                        </button>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        <template x-for="notification in notifications" :key="notification.id">
                            <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition cursor-pointer"
                                :class="{ 'bg-blue-50': !notification.read_at }"
                                @click="markAsRead(notification.id, notification.link)">
                                <div class="flex items-start">
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900" x-text="notification.title"></p>
                                        <p class="text-xs text-gray-600 mt-1" x-text="notification.message"></p>
                                        <p class="text-xs text-gray-400 mt-1"
                                            x-text="formatTime(notification.created_at)">
                                        </p>
                                    </div>
                                    <span x-show="!notification.read_at"
                                        class="ml-2 w-2 h-2 bg-blue-600 rounded-full"></span>
                                </div>
                            </div>
                        </template>
                        <div x-show="notifications.length === 0" class="p-8 text-center text-gray-500 text-sm">
                            No notifications
                        </div>
                    </div>
                </div>
            </li>

            <!-- Profile Menu -->
            <li class="relative" x-data="{ isProfileMenuOpen: false }" @click.away="isProfileMenuOpen = false">
                <button
                    class="align-middle rounded-full focus:shadow-outline-purple focus:outline-none flex items-center space-x-3"
                    @click="isProfileMenuOpen = !isProfileMenuOpen" @keydown.escape="isProfileMenuOpen = false">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 font-mono">
                            {{ Auth::user()->getRoleNames()->first() ?? 'Analyst' }}
                        </p>
                    </div>
                    <div class="relative">
                        @if(Auth::user()->profile_picture)
                            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}"
                                alt="{{ Auth::user()->name }}"
                                class="h-9 w-9 rounded-full object-cover border border-slate-300 shadow-sm">
                        @else
                            <div
                                class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold border border-slate-300">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        <!-- Chevron Icon -->
                        <div
                            class="absolute -bottom-1 -right-1 bg-white rounded-full p-0.5 border border-slate-200 shadow-sm">
                            <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </button>

                <ul x-show="isProfileMenuOpen" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 w-64 p-3 mt-2 space-y-1 text-gray-700 bg-white border border-gray-200 rounded-xl shadow-xl z-50"
                    style="display: none;">

                    <!-- User Info Header -->
                    <li
                        class="px-3 py-3 mb-2 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg border border-indigo-100">
                        <p class="text-sm font-bold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->email }}</p>
                        <span
                            class="inline-block mt-2 px-2 py-0.5 bg-indigo-100 text-indigo-700 text-xs font-semibold rounded">
                            {{ Auth::user()->getRoleNames()->first() ?? 'User' }}
                        </span>
                    </li>

                    <!-- Edit Profile -->
                    <li class="flex">
                        <a class="inline-flex items-center w-full px-3 py-2.5 text-sm font-semibold transition-all duration-150 rounded-lg hover:bg-indigo-50 hover:text-indigo-700 group"
                            href="{{ route('profile.edit') }}">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                            </div>
                            <span>Edit Profile</span>
                        </a>
                    </li>

                    <!-- Change Password -->
                    <li class="flex">
                        <a class="inline-flex items-center w-full px-3 py-2.5 text-sm font-semibold transition-all duration-150 rounded-lg hover:bg-green-50 hover:text-green-700 group"
                            href="{{ route('profile.edit') }}#password">
                            <div
                                class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </div>
                            <span>Change Password</span>
                        </a>
                    </li>

                    <!-- Settings -->
                    <li class="flex">
                        <a class="inline-flex items-center w-full px-3 py-2.5 text-sm font-semibold transition-all duration-150 rounded-lg hover:bg-purple-50 hover:text-purple-700 group"
                            href="{{ route('settings.general') }}">
                            <div
                                class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span>Settings</span>
                        </a>
                    </li>

                    <!-- Divider -->
                    <li class="my-2">
                        <hr class="border-gray-200">
                    </li>

                    <!-- Logout -->
                    <li class="flex">
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center w-full px-3 py-2.5 text-sm font-semibold transition-all duration-150 rounded-lg hover:bg-red-50 hover:text-red-700 group">
                                <div
                                    class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center mr-3 group-hover:bg-red-200 transition-colors">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                </div>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</header>

<script>
    // Search Component
    function searchComponent() {
        return {
            query: '',
            results: [],
            showResults: false,

            async search() {
                if (this.query.length < 2) {
                    this.results = [];
                    return;
                }

                try {
                    const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`);
                    const data = await response.json();
                    this.results = data.results || [];
                    this.showResults = true;
                } catch (error) {
                    console.error('Search error:', error);
                }
            },

            clearSearch() {
                this.query = '';
                this.results = [];
                this.showResults = false;
            }
        }
    }

    // Notification Component
    function notificationComponent() {
        return {
            notifications: [],
            unreadCount: 0,
            showNotifications: false,

            async init() {
                await this.loadNotifications();
                // Poll for new notifications every 30 seconds
                setInterval(() => this.loadUnreadCount(), 30000);
            },

            async loadNotifications() {
                try {
                    const response = await fetch('/notifications?limit=10', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    this.notifications = data.notifications || [];
                    this.unreadCount = data.unread_count || 0;
                } catch (error) {
                    console.error('Error loading notifications:', error);
                }
            },

            async loadUnreadCount() {
                try {
                    const response = await fetch('/notifications/unread-count');
                    const data = await response.json();
                    this.unreadCount = data.count || 0;
                } catch (error) {
                    console.error('Error loading unread count:', error);
                }
            },

            async toggleNotifications() {
                this.showNotifications = !this.showNotifications;
                if (this.showNotifications) {
                    await this.loadNotifications();
                }
            },

            async markAsRead(id, link) {
                try {
                    await fetch(`/notifications/${id}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    this.unreadCount = Math.max(0, this.unreadCount - 1);
                    const notification = this.notifications.find(n => n.id === id);
                    if (notification) {
                        notification.read_at = new Date().toISOString();
                    }
                    if (link) {
                        window.location.href = link;
                    }
                } catch (error) {
                    console.error('Error marking notification as read:', error);
                }
            },

            async markAllAsRead() {
                try {
                    await fetch('/notifications/read-all', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    this.unreadCount = 0;
                    this.notifications.forEach(n => n.read_at = new Date().toISOString());
                } catch (error) {
                    console.error('Error marking all as read:', error);
                }
            },

            formatTime(timestamp) {
                const date = new Date(timestamp);
                const now = new Date();
                const diff = now - date;
                const minutes = Math.floor(diff / 60000);
                const hours = Math.floor(diff / 3600000);
                const days = Math.floor(diff / 86400000);

                if (minutes < 1) return 'Just now';
                if (minutes < 60) return `${minutes}m ago`;
                if (hours < 24) return `${hours}h ago`;
                if (days < 7) return `${days}d ago`;
                return date.toLocaleDateString();
            }
        }
    }
    // Digital Clock Component
    function digitalClock() {
        return {
            time: '00:00:00',
            period: 'AM',
            dayName: 'MONDAY',
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,

            init() {
                this.updateTime();
                setInterval(() => this.updateTime(), 1000);
            },

            updateTime() {
                const now = new Date();
                let hours = now.getHours();
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');

                this.dayName = now.toLocaleDateString('en-US', { weekday: 'long' }).toUpperCase();
                this.period = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12 || 12; // Convert to 12-hour format

                this.time = `${String(hours).padStart(2, '0')}:${minutes}:${seconds}`;
            }
        }
    }
</script>