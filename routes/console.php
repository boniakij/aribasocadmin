<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Wazuh SIEM Integration Scheduling
Schedule::command('wazuh:sync-agents')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onSuccess(function () {
        \Log::info('Wazuh: Agent sync completed successfully');
    })
    ->onFailure(function () {
        \Log::error('Wazuh: Agent sync failed');
    });

Schedule::command('wazuh:sync-alerts --since=2m')
    ->everyTwoMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onSuccess(function () {
        \Log::info('Wazuh: Alert sync completed successfully');
    })
    ->onFailure(function () {
        \Log::error('Wazuh: Alert sync failed');
    });

Schedule::command('wazuh:auto-ticket')
    ->everyTwoMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onSuccess(function () {
        \Log::info('Wazuh: Auto-ticket generation completed successfully');
    })
    ->onFailure(function () {
        \Log::error('Wazuh: Auto-ticket generation failed');
    });

// New System Jobs
Schedule::job(new \App\Jobs\CheckSlaBreaches)->everyFiveMinutes();
Schedule::command('reports:generate-scheduled')->dailyAt('08:00');
Schedule::command('alerts:cleanup')->dailyAt('00:00');
Schedule::command('wazuh:refresh-token')->everyThirtyMinutes();
Schedule::command('risk:calculate')->everyFiveMinutes()->withoutOverlapping();

