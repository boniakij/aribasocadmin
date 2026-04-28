<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ActiveAlarm;
use App\Models\AlarmAuditLog;
use Illuminate\Support\Facades\Auth;

class TestAlarmCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wazuh:test-alarm';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trigger a test critical alarm broadcast';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Triggering test alarm...');

        // Prevent duplicate test if one is active
        if (ActiveAlarm::where('status', 'active')->exists()) {
            $this->error('An alarm is already active. Stop it first.');
            return;
        }

        $id = 'TEST-' . time();

        ActiveAlarm::create([
            'alert_id' => $id,
            'severity' => 'critical',
            'triggered_at' => now(),
            'status' => 'active'
        ]);

        // Broadcast event
        event(new \App\Events\AlarmTriggered($id, 'critical', 'Test alarm triggered via CLI.'));

        AlarmAuditLog::create([
            'action' => 'test_trigger',
            'user_id' => 1, // Assume system/admin
            'details' => 'Test alarm triggered via CLI.',
        ]);

        $this->info("Alarm {$id} triggered and broadcasted successfully.");
    }
}
