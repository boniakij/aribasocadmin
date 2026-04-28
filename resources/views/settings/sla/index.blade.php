<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
            {{ __('Service Level Agreements (SLA)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($policies as $policy)
                            <div x-data="{ open: false }" class="relative bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 
                                            {{ $policy->severity == 'critical' ? 'border-red-500' :
                    ($policy->severity == 'high' ? 'border-orange-500' :
                        ($policy->severity == 'medium' ? 'border-amber-500' : 'border-blue-500')) }}">

                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-slate-800 dark:text-white capitalize">{{ $policy->severity }}
                                        Severity</h3>
                                    <button @click="open = true" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" title="Edit Policy">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <span class="text-sm font-medium text-slate-500 dark:text-slate-400 block">SLA Time (Due
                                            In)</span>
                                        <span class="text-2xl font-bold text-slate-900 dark:text-white">
                                            {{ $policy->minutes_to_due < 60 ? $policy->minutes_to_due . ' min' : round($policy->minutes_to_due / 60, 1) . ' hours' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Edit Modal Overlay -->
                                <div x-show="open" x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    class="absolute inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">

                                    <form action="{{ route('settings.sla.update', $policy->id) }}" method="POST"
                                        @click.away="open = false"
                                        class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-sm border border-slate-200 dark:border-gray-700">
                                        @csrf
                                        @method('PUT')

                                        <h4 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Edit
                                            {{ ucfirst($policy->severity) }} SLA</h4>

                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Time
                                                to Due (Minutes)</label>
                                            <input type="number" name="minutes_to_due"
                                                value="{{ $policy->minutes_to_due }}" required min="1"
                                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="open = false"
                                                class="px-3 py-2 text-sm font-medium text-slate-700 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white">
                                                Cancel
                                            </button>
                                            <button type="submit"
                                                class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow-sm">
                                                Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                @endforeach

                @if($policies->isEmpty())
                    <div class="col-span-full text-center py-12 text-slate-500 bg-white dark:bg-gray-800 rounded-lg">
                        No SLA policies configured. Run the seeder or add them via database.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>