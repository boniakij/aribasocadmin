<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shift Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Active Shift / Start Shift Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($activeShift)
                    <div class="border-l-4 border-green-500 bg-green-50 dark:bg-green-900/20 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm leading-5 font-medium text-green-800 dark:text-green-200">
                                    Current Shift Active: <span
                                        class="uppercase font-bold">{{ $activeShift->shift_type }}</span>
                                </h3>
                                <div class="mt-2 text-sm leading-5 text-green-700 dark:text-green-300">
                                    <p>Started: {{ $activeShift->start_time->format('M d, Y H:i:s') }}
                                        ({{ $activeShift->start_time->diffForHumans() }})</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">End Shift & Handover</h3>
                    <form action="{{ route('operations.shifts.update', $activeShift->id) }}" method="POST"
                        class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="tasks_completed" :value="__('Tasks Completed')" />
                            <textarea id="tasks_completed" name="tasks_completed" rows="3"
                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                required placeholder="- Reviewed 5 critical alerts..."></textarea>
                        </div>

                        <div>
                            <x-input-label for="pending_incidents" :value="__('Pending Incidents (Handover)')" />
                            <textarea id="pending_incidents" name="pending_incidents" rows="3"
                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                placeholder="- Ticket #1234 requires follow-up..."></textarea>
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Additional Notes')" />
                            <textarea id="notes" name="notes" rows="2"
                                class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"></textarea>
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button class="bg-red-600 hover:bg-red-500">
                                {{ __('End Shift & Clock Out') }}
                            </x-primary-button>
                        </div>
                    </form>
                @else
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Start New Shift</h3>
                    <form action="{{ route('operations.shifts.store') }}" method="POST" class="flex gap-4 items-end">
                        @csrf
                        <div class="w-1/3">
                            <x-input-label for="shift_type" :value="__('Shift Type')" />
                            <select id="shift_type" name="shift_type"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="morning">Morning (06:00 - 14:00)</option>
                                <option value="evening">Evening (14:00 - 22:00)</option>
                                <option value="night">Night (22:00 - 06:00)</option>
                            </select>
                        </div>
                        <x-primary-button>
                            {{ __('Clock In') }}
                        </x-primary-button>
                    </form>
                @endif
            </div>

            <!-- Shift History -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Shift History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    User</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Shift</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Start Time</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Duration</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Handover</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($shifts as $shift)
                                <tr>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $shift->user->name }}
                                        @if($shift->user->profile_picture)
                                            <img src="{{ Storage::url($shift->user->profile_picture) }}" alt=""
                                                class="h-6 w-6 rounded-full inline-block ml-2">
                                        @endif
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 uppercase">
                                        {{ $shift->shift_type }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $shift->start_time->format('M d H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $shift->end_time ? $shift->start_time->diffInHours($shift->end_time) . 'h ' . $shift->start_time->diff($shift->end_time)->format('%I') . 'm' : 'Running' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate"
                                        title="{{ $shift->pending_incidents }}">
                                        {{ Str::limit($shift->pending_incidents ?? 'None', 30) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $shift->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($shift->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No shift logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $shifts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>