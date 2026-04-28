<?php
// Create Test Alerts for Auto-Ticket Demo (Fixed)
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Alert;
use App\Models\Agent;
use App\Models\WazuhSource;
use Illuminate\Support\Facades\DB;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║         AUTO-TICKET SYSTEM - TEST ALERT GENERATOR            ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Get or create a Wazuh source
$source = WazuhSource::first();
if (!$source) {
    $source = WazuhSource::create([
        'name' => 'Test Source',
        'status' => 'active',
        'api_key_hash' => hash('sha256', 'test_key'),
        'allowed_ips' => ['127.0.0.1'],
    ]);
    echo "✓ Created test Wazuh source\n";
}

// Get a test agent
$agent = Agent::first();

if (!$agent) {
    echo "❌ No agents found! Please run: php artisan wazuh:sync-agents\n";
    exit(1);
}

echo "Using Agent: {$agent->name} (ID: {$agent->id})\n";
echo "Using Source: {$source->name} (ID: {$source->id})\n\n";

// Clear old test alerts
DB::table('alerts')->where('event_hash', 'like', 'test_%')->delete();
echo "🧹 Cleaned up old test alerts\n\n";

$testAlerts = [
    // CRITICAL Alert (Level 15) - Should ALWAYS create ticket
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '100001',
        'rule_level' => 15,
        'severity' => 'critical',
        'description' => 'Rootkit detected - Possible system compromise',
        'event_hash' => 'test_' . md5('rootkit_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'Rootkit detection']),
    ],

    // CRITICAL Alert (Level 12) - Should ALWAYS create ticket
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '100002',
        'rule_level' => 12,
        'severity' => 'critical',
        'description' => 'Active malware detected in /tmp/suspicious.exe',
        'event_hash' => 'test_' . md5('malware_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'Malware detection']),
    ],

    // HIGH Alert (Level 10) - Should create ticket if not duplicate
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '5710',
        'rule_level' => 10,
        'severity' => 'high',
        'description' => 'sshd: Multiple authentication failures from 192.168.1.100',
        'src_ip' => '192.168.1.100',
        'event_hash' => 'test_' . md5('ssh_fail_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'SSH brute force']),
    ],

    // HIGH Alert (Level 9) - Should create ticket if not duplicate
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '100003',
        'rule_level' => 9,
        'severity' => 'high',
        'description' => 'Privilege escalation attempt detected - User tried to gain root access',
        'event_hash' => 'test_' . md5('priv_esc_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'Privilege escalation']),
    ],

    // MEDIUM Alert (Level 7) - Conditional creation
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '100004',
        'rule_level' => 7,
        'severity' => 'medium',
        'description' => 'Port scan detected from 192.168.1.50',
        'src_ip' => '192.168.1.50',
        'event_hash' => 'test_' . md5('port_scan_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'Port scan']),
    ],

    // LOW Alert (Level 3) - Should NOT create ticket
    [
        'wazuh_source_id' => $source->id,
        'received_at' => now(),
        'agent_id' => $agent->id,
        'agent_name' => $agent->name,
        'agent_ip' => $agent->ip,
        'rule_id' => '100006',
        'rule_level' => 3,
        'severity' => 'low',
        'description' => 'Successful user login - User admin logged in',
        'event_hash' => 'test_' . md5('login_success_' . time()),
        'status' => 'new',
        'raw_json' => json_encode(['test' => true, 'rule' => 'Successful login']),
    ],
];

echo "📝 Creating test alerts...\n\n";

$created = 0;
foreach ($testAlerts as $alertData) {
    try {
        $alert = Alert::create($alertData);
        $created++;

        $emoji = match ($alertData['severity']) {
            'critical' => '🔴',
            'high' => '🟠',
            'medium' => '🟡',
            'low' => '🔵',
            default => '⚪',
        };

        echo "{$emoji} Level {$alertData['rule_level']} - {$alertData['description']}\n";
    } catch (\Exception $e) {
        echo "❌ Error creating alert: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Created {$created} test alerts\n\n";

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                    EXPECTED RESULTS                          ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "When you run: php artisan wazuh:auto-ticket\n\n";

echo "Expected Ticket Creation:\n";
echo "  🔴 CRITICAL (Level 15) → ✅ Ticket (Rootkit)\n";
echo "  🔴 CRITICAL (Level 12) → ✅ Ticket (Malware)\n";
echo "  🟠 HIGH (Level 10)     → ✅ Ticket (SSH failures)\n";
echo "  🟠 HIGH (Level 9)      → ✅ Ticket (Privilege escalation)\n";
echo "  🟡 MEDIUM (Level 7)    → ⚠️  Maybe (Port scan)\n";
echo "  🔵 LOW (Level 3)       → ❌ No ticket (Login success)\n\n";

echo "Expected: 4-5 tickets created\n\n";

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                    NEXT STEPS                                ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "1. Run auto-ticket command:\n";
echo "   \u001b[1;32mphp artisan wazuh:auto-ticket\u001b[0m\n\n";

echo "2. Check created tickets:\n";
echo "   http://127.0.0.1:8000/tickets\n\n";

echo "3. View test alerts:\n";
echo "   http://127.0.0.1:8000/wazuh/alerts\n\n";

echo "4. Clean up test data (optional):\n";
echo "   php cleanup_test_data.php\n\n";
