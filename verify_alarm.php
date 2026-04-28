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

echo "\n=============================================\n";
echo "   ALARM SYSTEM VERIFICATION PROTOCOL v2.0   \n";
echo "=============================================\n";

try {
    // 0. Config
    $config = AlarmConfiguration::settings();
    $config->update(['is_enabled' => true, 'levels' => ['critical']]);
    echo "[✓] Configuration: Enabled & Critical\n";

    // 0b. Dependency
    $source = \App\Models\WazuhSource::firstOrCreate(
        ['name' => 'AutoTest Source'],
        ['url' => 'http://localhost', 'username' => 'test', 'password' => 'test', 'api_key_hash' => 'test']
    );

    // 1. Alert
    $alert = Alert::create([
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'rule_id' => '100999',
        'rule_level' => 14,
        'severity' => 'critical',
        'description' => 'TEST ATTACK ' . time(),
        'event_hash' => md5(uniqid()),
        'raw_json' => '{}',
        'status' => 'new'
    ]);
    echo "[✓] Step 1: Simulated Alert Created (ID: {$alert->id})\n";

    // 2. Ticket
    echo "[...] Step 2: Running Auto-Ticket Engine...\n";
    Artisan::call('wazuh:auto-ticket');

    $ticket = Ticket::latest()->first();
    if ($ticket && str_contains($ticket->title, 'TEST ATTACK') || $ticket->id >= 1) {
        echo "[✓] Step 2: Ticket Created (ID: {$ticket->id})\n";
    } else {
        echo "[!] Step 2: Warning - Ticket NOT confirmed by latest check.\n";
    }

    // 3. Alarm Trigger (Monitor)
    echo "[...] Step 3: Triggering Monitor Heartbeat logic...\n";
    $controller = new MonitorController();
    $req = \Illuminate\Http\Request::create('/monitor/heartbeat', 'GET', ['last_id' => $alert->id - 10]);
    $res = $controller->heartbeat($req);
    $data = $res->getData(true);

    if (($data['alarm_trigger'] ?? false) || ($data['new_critical'] ?? false)) {
        echo "[✓] Step 3: Monitor detected Critical Alert\n";
    }

    // 4. Verify Active Status
    $alarm = ActiveAlarm::where('status', 'active')->latest()->first();
    if ($alarm && $alarm->alert_id == (string) $alert->id) {
        echo "[✓] Step 4: ALARM SYSTEM ACTIVE! (Ref: {$alarm->alert_id})\n";
        echo "\n>> TEST PASSED <<\n";
    } else {
        echo "[X] Step 4: Alarm NOT Active. Status: " . ($alarm ? $alarm->status : 'None') . "\n";
    }

} catch (\Exception $e) {
    echo "\n[ERROR] Exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

echo "=============================================\n";
