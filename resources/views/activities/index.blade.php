<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 leading-tight">
                    {{ __('Activity Log') }}
                </h2>
                <p class="text-sm text-slate-600 mt-1">View your account activity history</p>
            </div>
            @if(auth()->user()->hasRole(['SOC_ADMIN', 'MANAGER']))
                <span class="px-4 py-2 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg uppercase tracking-wider">
                    Viewing All Users
                </span>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="p-6">
                    @if($activities->count() > 0)
                        <div class="space-y-4">
                            @foreach($activities as $activity)
                                <div
                                    class="flex items-start space-x-4 p-4 bg-gradient-to-r from-{{ $activity->color }}-50 to-white rounded-lg border border-{{ $activity->color }}-200 hover:shadow-md transition-shadow">
                                    <!-- Icon -->
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full flex items-center justify-center text-2xl bg-{{ $activity->color }}-100 border-2 border-{{ $activity->color }}-300">
                                            {{ $activity->icon }}
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        @if(auth()->user()->hasRole(['SOC_ADMIN', 'MANAGER']))
                                            <p class="text-xs text-slate-500 mb-1">
                                                <span class="font-semibold">{{ $activity->user->name }}</span>
                                                ({{ $activity->user->email }})
                                            </p>
                                        @endif
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $activity->description }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $activity->created_at->format('M d, Y H:i:s') }} •
                                            {{ $activity->created_at->diffForHumans() }}
                                        </p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-400">
                                            <span class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                </svg>
                                                <span class="font-mono">{{ $activity->ip_address }}</span>
                                            </span>
                                            @if($activity->user_agent)
                                                <span class="flex items-center truncate">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    <span class="truncate">{{ Str::limit($activity->user_agent, 50) }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Type Badge -->
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full capitalize bg-{{ $activity->color }}-100 text-{{ $activity->color }}-700 border border-{{ $activity->color }}-300">
                                        {{ str_replace('_', ' ', $activity->activity_type) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $activities->links() }}
                        </div>
                    @else
                        <div class="text-center py-16 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="mt-4 text-lg text-gray-500 font-medium">
                                No activity found
                            </p>
                            <p class="mt-2 text-sm text-gray-400">
                                Your account activities will appear here
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>