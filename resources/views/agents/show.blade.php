<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Agent: {{ $agent->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="text-gray-900 dark:text-gray-100">
                    <h3 class="font-bold text-lg mb-4">Details</h3>
                    <ul class="space-y-2 mb-6">
                        <li><strong>UID:</strong> {{ $agent->agent_uid }}</li>
                        <li><strong>IP:</strong> {{ $agent->ip }}</li>
                        <li><strong>OS:</strong> {{ $agent->os_name }} {{ $agent->os_version }}</li>
                        <li><strong>Group:</strong> {{ $agent->group_name }}</li>
                        <li><strong>Risk Score:</strong> {{ $agent->risk_score }}</li>
                    </ul>

                    <h3 class="font-bold text-lg mb-4">Recent Alerts</h3>
                    <ul class="list-disc pl-5">
                        @foreach($agent->alerts()->latest()->take(10)->get() as $alert)
                            <li>
                                <a href="{{ route('alerts.show', $alert) }}" class="text-blue-500 hover:underline">
                                    {{ $alert->created_at }} - {{ $alert->description }} ({{ $alert->severity }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>