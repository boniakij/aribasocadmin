<?php

use App\Models\Alert;
use App\Models\Ticket;
use App\Models\ActiveAlarm;
use App\Models\AlarmConfiguration;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\MonitorController;
use Illuminate\Http\Request;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n--- STARTING CRITICAL FLOW TEST ---\n";

// 0. Ensure Alarm Config
$config = AlarmConfiguration::settings();
$config->update(['is_enabled' => true, 'levels' => ['critical']]);
echo "[Config] Alarm System Enabled.\n";

// 0b. Validate Dependencies
$source = \App\Models\WazuhSource::firstOrCreate(
    ['name' => 'Test Source'],
    ['url' => 'https://test', 'username' => 'test', 'password' => 'test', 'api_key_hash' => 'dummy_hash']
);

// 1. Simulate Wazuh Alert
$alertId = 'TEST-' . time();
$alert = Alert::create([
    'wazuh_source_id' => $source->id,
    'received_at' => now(),
    // 'alert_id' => $alertId, // REMOVED: Column does not exist
    // 'agent_id' => null, // Leave null to avoid constraint/sync issues
    'rule_id' => '100500',
    'rule_level' => 14,
    'severity' => 'critical',
    'description' => 'Simulated Critical Attack: Rootkit Detected',
    'event_hash' => md5($alertId . rand()),
    'raw_json' => json_encode(['srcip' => '192.168.1.100']),
    'status' => 'new'
]);
echo "[Step 1] Alert Created: ID {$alert->id} | Level 14 | {$alert->description}\n";

// 2. Run Auto-Ticket Command
echo "[Step 2] Running wazuh:auto-ticket command...\n";
Artisan::call('wazuh:auto-ticket');
echo Artisan::output();

// Verify Ticket
$ticket = Ticket::where('description', 'like', "%{$alert->description}%")->orWhere('title', 'like', "%Rootkit%")->latest()->first();
if ($ticket) {
    echo "[SUCCESS] Ticket Found: #{$ticket->id} | Status: {$ticket->status} | {$ticket->title}\n";
} else {
    // Debug: List last ticket
    $last = Ticket::latest()->first();
    echo "[FAILURE] Ticket not found. Last ticket: " . ($last ? $last->title : 'None') . "\n";
}

// 3. Simulate Monitor Heartbeat
echo "[Step 3] Simulating Monitor Heartbeat...\n";
$controller = new MonitorController();
$request = new Request(['last_id' => $alert->id - 1]);
$response = $controller->heartbeat($request);
$data = $response->getData(true);

echo "[Monitor] Triggered: " . (($data['alarm_trigger'] ?? false) ? 'YES' : 'NO') . "\n";

// Verify Active Alarm
// In MonitorController, we use $alert->alert_id ?? $alert->id. Since alert_id col missing, it uses ->id.
$expectedId = (string) $alert->id;
$alarm = ActiveAlarm::where('alert_id', $expectedId)->where('status', 'active')->first();

if ($alarm) {
    echo "[SUCCESS] Active Alarm Triggered: ID {$alarm->id} | Ref: {$alarm->alert_id} | Time: {$alarm->triggered_at}\n";
} else {
    echo "[FAILURE] No active alarm found for Ref '{$expectedId}'.\n";
    // Debug
    $lastAlarm = ActiveAlarm::latest()->first();
    if ($lastAlarm)
        echo "Last Alarm in DB: " . $lastAlarm->alert_id . " (" . $lastAlarm->status . ")\n";
}

echo "--- TEST COMPLETE ---\n";
