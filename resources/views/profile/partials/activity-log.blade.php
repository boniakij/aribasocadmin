<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Recent Activity') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Your recent account activities and security events.') }}
        </p>
    </header>

    <div class="mt-6 space-y-4">
        @forelse($activities as $activity)
            <div
                class="flex items-start space-x-4 p-4 bg-gradient-to-r from-{{ $activity->color }}-50 to-white rounded-lg border border-{{ $activity->color }}-200 hover:shadow-md transition-shadow">
                <!-- Icon -->
                <div class="flex-shrink-0">
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center text-2xl bg-{{ $activity->color }}-100 border-2 border-{{ $activity->color }}-300">
                        {{ $activity->icon }}
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">
                        {{ $activity->description }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $activity->created_at->diffForHumans() }} • {{ $activity->created_at->format('M d, Y H:i') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        <span class="font-mono">{{ $activity->ip_address }}</span>
                    </p>
                </div>

                <!-- Type Badge -->
                <span
                    class="px-3 py-1 text-xs font-medium rounded-full capitalize bg-{{ $activity->color }}-100 text-{{ $activity->color }}-700 border border-{{ $activity->color }}-300">
                    {{ str_replace('_', ' ', $activity->activity_type) }}
                </span>
            </div>
        @empty
            <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <p class="mt-2 text-sm text-gray-500">
                    No recent activity found.
                </p>
            </div>
        @endforelse

        @if($activities->count() > 0)
            <div class="text-center pt-4">
                <a href="{{ route('activities.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    View All Activities
                </a>
            </div>
        @endif
    </div>
</section>