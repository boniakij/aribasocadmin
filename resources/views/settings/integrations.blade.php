<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Integrations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Threat Intelligence') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ __('Configure API keys for external threat intelligence providers.') }}
                        </p>
                    </header>

                    <form method="post" action="{{ route('settings.integrations.update') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="virustotal_api_key" :value="__('VirusTotal API Key')" />
                            <x-text-input id="virustotal_api_key" name="virustotal_api_key" type="password"
                                class="mt-1 block w-full" :value="old('virustotal_api_key', $vtKey)"
                                autocomplete="off" />
                            <x-input-error :messages="$errors->get('virustotal_api_key')" class="mt-2" />
                            <p class="text-xs text-gray-500 mt-2">Required for auto-enrichment of IPs and Hashes.</p>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            @if(session('success'))
                                <p class="text-sm text-green-600 dark:text-green-400">{{ session('success') }}</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>