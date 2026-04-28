<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Email Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

                <!-- SMTP Configuration Card -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg mb-8">
                    <div class="p-8 border-b border-slate-100 dark:border-slate-700">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg mr-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 dark:text-white">SMTP Server Configuration</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Configure the outgoing mail server for system alerts.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <form method="post" action="{{ route('settings.notifications.update') }}" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Mail Protocol -->
                                <div>
                                    <x-input-label for="mail_mailer" :value="__('Mailer Protocol')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <div class="relative">
                                        <select id="mail_mailer" name="mail_mailer"
                                            class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700/50 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 pl-4">
                                            <option value="smtp" {{ \App\Models\SystemSetting::get('mail_mailer', config('mail.default')) === 'smtp' ? 'selected' : '' }}>SMTP</option>
                                            <option value="sendmail" {{ \App\Models\SystemSetting::get('mail_mailer', config('mail.default')) === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                            <option value="log" {{ \App\Models\SystemSetting::get('mail_mailer', config('mail.default')) === 'log' ? 'selected' : '' }}>Log (Testing)</option>
                                        </select>
                                    </div>
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_mailer')" />
                                </div>

                                <!-- Host -->
                                <div>
                                    <x-input-label for="mail_host" :value="__('SMTP Host')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <x-text-input id="mail_host" name="mail_host" type="text" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700/50 py-3"
                                        :value="\App\Models\SystemSetting::get('mail_host', config('mail.mailers.smtp.host'))"
                                        required placeholder="smtp.mailtrap.io" />
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_host')" />
                                </div>

                                <!-- Port -->
                                <div>
                                    <x-input-label for="mail_port" :value="__('SMTP Port')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <x-text-input id="mail_port" name="mail_port" type="number" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700/50 py-3"
                                        :value="\App\Models\SystemSetting::get('mail_port', config('mail.mailers.smtp.port'))"
                                        required placeholder="2525" />
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_port')" />
                                </div>

                                <!-- Username -->
                                <div>
                                    <x-input-label for="mail_username" :value="__('SMTP Username')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <x-text-input id="mail_username" name="mail_username" type="text" class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700/50 py-3"
                                        :value="\App\Models\SystemSetting::get('mail_username', config('mail.mailers.smtp.username'))" autocomplete="off" />
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_username')" />
                                </div>

                                <!-- Password -->
                                <div>
                                    <x-input-label for="mail_password" :value="__('SMTP Password')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <x-text-input id="mail_password" name="mail_password" type="password"
                                        class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700/50 py-3" placeholder="Leave blank to keep current"
                                        autocomplete="new-password" />
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_password')" />
                                </div>

                                <!-- Encryption -->
                                <div>
                                    <x-input-label for="mail_encryption" :value="__('Encryption')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                    <select id="mail_encryption" name="mail_encryption"
                                        class="mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-700/50 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 pl-4">
                                        <option value="tls" {{ \App\Models\SystemSetting::get('mail_encryption', config('mail.mailers.smtp.encryption')) === 'tls' ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ \App\Models\SystemSetting::get('mail_encryption', config('mail.mailers.smtp.encryption')) === 'ssl' ? 'selected' : '' }}>SSL</option>
                                        <option value="null" {{ \App\Models\SystemSetting::get('mail_encryption', config('mail.mailers.smtp.encryption')) === null ? 'selected' : '' }}>None</option>
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('mail_encryption')" />
                                </div>

                                <!-- FROM Settings -->
                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-100 dark:border-slate-700">
                                     <!-- From Address -->
                                    <div>
                                        <x-input-label for="mail_from_address" :value="__('From Address')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                        <x-text-input id="mail_from_address" name="mail_from_address" type="email"
                                            class="mt-1 block w-full rounded-lg border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800" :value="\App\Models\SystemSetting::get('mail_from_address', config('mail.from.address'))" required placeholder="noreply@domain.com" />
                                        <x-input-error class="mt-2" :messages="$errors->get('mail_from_address')" />
                                    </div>
    
                                    <!-- From Name -->
                                    <div>
                                        <x-input-label for="mail_from_name" :value="__('Sender Name')" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                                        <x-text-input id="mail_from_name" name="mail_from_name" type="text"
                                            class="mt-1 block w-full rounded-lg border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800" :value="\App\Models\SystemSetting::get('mail_from_name', config('mail.from.name'))" required placeholder="Ariba SOAR" />
                                        <x-input-error class="mt-2" :messages="$errors->get('mail_from_name')" />
                                    </div>
                                </div>
                            </div>

                            <!-- Notification Channels Section -->
                            <div class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-700">
                                <div class="flex items-center mb-8">
                                    <div class="p-2 bg-purple-50 dark:bg-purple-900/30 rounded-lg mr-4">
                                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-slate-800 dark:text-white">Active Channels</h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">Manage external integration points for alerts.</p>
                                    </div>
                                </div>

                                <div class="space-y-6">
                                    <!-- Email Alerts -->
                                    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm transition hover:shadow-md">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center mr-4">
                                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-slate-900 dark:text-white">Email Alerts</h4>
                                                    <p class="text-xs text-slate-500">Send alerts to specified email addresses.</p>
                                                </div>
                                            </div>
                                             <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="email_enabled" value="1" class="sr-only peer" {{ $settings['alarm_email_enabled'] ? 'checked' : '' }}>
                                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                                            </label>
                                        </div>
                                        <div class="ml-14">
                                            <x-input-label for="email_recipients" :value="__('Recipients (Comma Separated)')" class="text-xs font-bold text-slate-500 uppercase mb-1" />
                                            <x-text-input id="email_recipients" name="email_recipients" type="text" class="mt-1 block w-full text-sm rounded-lg"
                                                :value="$settings['alarm_email_recipients']" placeholder="admin@example.com, security@example.com" />
                                        </div>
                                    </div>

                                    <!-- Slack Webhook -->
                                    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm transition hover:shadow-md">
                                         <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center mr-4">
                                                    <span class="text-lg font-black text-purple-600 dark:text-purple-400">#</span>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-slate-900 dark:text-white">Slack Integration</h4>
                                                    <p class="text-xs text-slate-500">Post alerts to a Slack channel via Webhook.</p>
                                                </div>
                                            </div>
                                             <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="slack_enabled" value="1" class="sr-only peer" {{ $settings['alarm_slack_enabled'] ? 'checked' : '' }}>
                                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                                            </label>
                                        </div>
                                        <div class="ml-14">
                                            <x-input-label for="slack_webhook" :value="__('Slack Webhook URL')" class="text-xs font-bold text-slate-500 uppercase mb-1" />
                                            <x-text-input id="slack_webhook" name="slack_webhook" type="url" class="mt-1 block w-full text-sm rounded-lg"
                                                :value="$settings['alarm_slack_webhook']" placeholder="https://hooks.slack.com/services/..." />
                                        </div>
                                    </div>

                                     <!-- Teams Webhook -->
                                    <div class="p-6 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm transition hover:shadow-md">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center mr-4">
                                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="currentColor" viewBox="0 0 24 24"><path d="M23 20a5 5 0 0 0-5-5H2.4A5 5 0 0 0 3 20v2h20v-2ZM6 13a4.5 4.5 0 1 1 5-4.5A4.5 4.5 0 0 1 6 13Zm11-7h-4v2h1.5v2.5h-1v1h3v-1h-1V8H17V6Z"/></svg>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-slate-900 dark:text-white">Microsoft Teams</h4>
                                                    <p class="text-xs text-slate-500">Post alerts via Office 365 Webhook.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ml-14">
                                            <x-input-label for="teams_webhook" :value="__('Teams Webhook URL')" class="text-xs font-bold text-slate-500 uppercase mb-1" />
                                            <x-text-input id="teams_webhook" name="teams_webhook" type="url" class="mt-1 block w-full text-sm rounded-lg"
                                                :value="$settings['alarm_teams_webhook']" placeholder="https://outlook.office.com/webhook/..." />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end pt-6 border-t border-slate-100 dark:border-slate-700">
                                <x-primary-button class="px-8 py-3 text-base">{{ __('Save Configuration') }}</x-primary-button>

                                @if (session('status') === 'settings-updated')
                                    <p x-data="{ show: true }" x-show="show" x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-emerald-600 dark:text-emerald-400 ml-4 font-bold">{{ __('Changes Saved Successfully.') }}</p>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
    </div>
    </div>
</x-app-layout>