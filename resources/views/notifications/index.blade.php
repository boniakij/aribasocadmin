<x-app-layout>
    <div class="container px-6 mx-auto grid">
        <!-- Page Header -->
        <div class="flex justify-between items-center my-6">
            <h2 class="text-2xl font-bold text-slate-100 flex items-center gap-3">
                <div class="p-2 bg-purple-500/20 rounded-lg text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
                Notifications
            </h2>

            @if($notifications->count() > 0 && $unreadCount > 0)
                <form action="{{ route('notifications.read_all') }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple flex items-center shadow-lg shadow-purple-500/30">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" stroke-dasharray="2 2" class="opacity-50"></path>
                        </svg>
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="glass-card rounded-xl overflow-hidden mb-8">
            @if($notifications->count() > 0)
                <div class="divide-y divide-gray-700/50">
                    @foreach($notifications as $notification)
                        <div class="relative group transition-all duration-200 hover:bg-white/5 {{ !$notification->read_at ? 'bg-purple-900/10 border-l-4 border-purple-500' : 'border-l-4 border-transparent' }}">
                            <div class="p-6 flex items-start space-x-4">
                                <!-- Icon -->
                                <div class="flex-shrink-0">
                                    @if(isset($notification->data['icon']))
                                        <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-purple-400 shadow-sm">
                                            <i class="{{ $notification->data['icon'] }} text-lg"></i>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="text-sm font-semibold {{ !$notification->read_at ? 'text-white' : 'text-slate-400' }}">
                                            {{ $notification->data['title'] ?? 'System Notification' }}
                                        </h4>
                                        <span class="text-xs text-slate-500 font-mono">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-400 leading-relaxed">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>
                                </div>

                                <!-- Actions -->
                                <div class="flex-shrink-0 ml-2 self-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 rounded-full hover:bg-purple-600/20 text-slate-400 hover:text-purple-400 transition-colors" title="Mark as read">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Footer/Pagination -->
                <div class="px-6 py-4 glass-header border-t border-white/5">
                    {{ $notifications->links() }}
                </div>

            @else
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 ring-4 ring-slate-800/30">
                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-300 mb-2">All caught up!</h3>
                    <p class="text-slate-500 max-w-sm">
                        You have no new notifications at the moment. We'll let you know when something important happens.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
