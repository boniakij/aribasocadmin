<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Alert Details: {{ $alert->event_hash }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Normalized Data -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Normalized Data</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="text-gray-500">Received</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ $alert->created_at }}</div>

                        <div class="text-gray-500">Source</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ $alert->source->name }}</div>

                        <div class="text-gray-500">Agent</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ $alert->agent_name }} ({{ $alert->agent_ip }})
                        </div>

                        <div class="text-gray-500">Rule ID</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ $alert->rule_id }} (Level
                            {{ $alert->rule_level }})</div>

                        <div class="text-gray-500">Severity</div>
                        <div class="text-gray-900 dark:text-gray-100 font-bold uppercase">{{ $alert->severity }}</div>

                        <div class="text-gray-500">Status</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ ucfirst($alert->status) }}</div>
                    </div>

                    <div class="mt-6">
                        <form action="{{ route('alerts.update', $alert) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <label class="block text-xs font-bold text-gray-500 mb-1">Update Status</label>
                            <div class="flex space-x-2">
                                <select name="status"
                                    class="bg-gray-100 dark:bg-gray-900 border-gray-300 dark:border-gray-700 rounded text-sm py-1">
                                    <option value="new" {{ $alert->status == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="processed" {{ $alert->status == 'processed' ? 'selected' : '' }}>
                                        Processed</option>
                                    <option value="ignored" {{ $alert->status == 'ignored' ? 'selected' : '' }}>Ignored
                                    </option>
                                </select>
                                <button type="submit"
                                    class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Save</button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <h4 class="font-bold text-gray-900 dark:text-gray-100 mb-2">Create Ticket</h4>
                        <form action="{{ route('tickets.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="title" value="Wazuh Alert: {{ $alert->description }}">
                            <input type="hidden" name="summary" value="Auto-generated from alert {{ $alert->id }}">
                            <input type="hidden" name="severity" value="{{ $alert->severity }}">
                            <input type="hidden" name="alert_id" value="{{ $alert->id }}"> <!-- Simplified linkage -->
                            <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full">
                                Escalate to Ticket
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Raw JSON -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Raw Payload</h3>
                    <div class="bg-gray-900 text-green-400 p-4 rounded overflow-auto h-96 text-xs font-mono">
                        <pre>@json($alert->raw_json, JSON_PRETTY_PRINT)</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>