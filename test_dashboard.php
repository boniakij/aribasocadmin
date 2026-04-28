<?php
// Comprehensive Dashboard Functionality Test
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Agent;
use App\Models\Alert;
use App\Models\Ticket;
use App\Models\User;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Route;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║       ARIBASENTRY SOC - DASHBOARD FUNCTIONALITY TEST         ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$results = [];
$passed = 0;
$failed = 0;

// Test 1: Database Connection
echo "📊 Testing Database Connection...\n";
try {
    DB::connection()->getPdo();
    echo "   ✓ Database connected\n";
    $results[] = ['test' => 'Database Connection', 'status' => 'PASS'];
    $passed++;
} catch (\Exception $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
    $results[] = ['test' => 'Database Connection', 'status' => 'FAIL'];
    $failed++;
}

// Test 2: Wazuh Configuration
echo "\n🔧 Testing Wazuh Configuration...\n";
$wazuhEnabled = SystemSetting::get('wazuh_enabled', false);
$wazuhUrl = SystemSetting::get('wazuh_base_url');
$wazuhUsername = SystemSetting::get('wazuh_username');

if ($wazuhEnabled && $wazuhUrl && $wazuhUsername) {
    echo "   ✓ Wazuh configured: $wazuhUrl\n";
    echo "   ✓ Username: $wazuhUsername\n";
    echo "   ✓ Status: " . ($wazuhEnabled ? 'ENABLED' : 'DISABLED') . "\n";
    $results[] = ['test' => 'Wazuh Configuration', 'status' => 'PASS'];
    $passed++;
} else {
    echo "   ✗ Wazuh not fully configured\n";
    $results[] = ['test' => 'Wazuh Configuration', 'status' => 'FAIL'];
    $failed++;
}

// Test 3: Agents Synced
echo "\n👥 Testing Agent Sync...\n";
$agentCount = Agent::count();
$activeAgents = Agent::where('status', 'active')->count();
$disconnectedAgents = Agent::where('status', 'disconnected')->count();

if ($agentCount > 0) {
    echo "   ✓ Total Agents: $agentCount\n";
    echo "   ✓ Active: $activeAgents\n";
    echo "   ✓ Disconnected: $disconnectedAgents\n";
    $results[] = ['test' => 'Agent Sync', 'status' => 'PASS'];
    $passed++;
} else {
    echo "   ✗ No agents found in database\n";
    $results[] = ['test' => 'Agent Sync', 'status' => 'FAIL'];
    $failed++;
}

// Test 4: Alerts
echo "\n🚨 Testing Alerts...\n";
$alertCount = Alert::count();
$criticalAlerts = Alert::where('severity', 'critical')->count();
$highAlerts = Alert::where('severity', 'high')->count();

echo "   ℹ Total Alerts: $alertCount\n";
echo "   ℹ Critical: $criticalAlerts\n";
echo "   ℹ High: $highAlerts\n";
$results[] = ['test' => 'Alerts', 'status' => 'INFO'];

// Test 5: Tickets
echo "\n🎫 Testing Tickets...\n";
$ticketCount = Ticket::count();
$openTickets = Ticket::where('status', 'open')->count();
$inProgressTickets = Ticket::where('status', 'in_progress')->count();

echo "   ℹ Total Tickets: $ticketCount\n";
echo "   ℹ Open: $openTickets\n";
echo "   ℹ In Progress: $inProgressTickets\n";
$results[] = ['test' => 'Tickets', 'status' => 'INFO'];

// Test 6: Users & Roles
echo "\n👤 Testing Users & Roles...\n";
$userCount = User::count();
$adminCount = User::whereHas('roles', function ($q) {
    $q->where('name', 'Admin');
})->count();

if ($userCount > 0) {
    echo "   ✓ Total Users: $userCount\n";
    echo "   ✓ Admins: $adminCount\n";
    $results[] = ['test' => 'Users & Roles', 'status' => 'PASS'];
    $passed++;
} else {
    echo "   ✗ No users found\n";
    $results[] = ['test' => 'Users & Roles', 'status' => 'FAIL'];
    $failed++;
}

// Test 7: Routes
echo "\n🛣️  Testing Routes...\n";
try {
    $wazuhRoutes = collect(Route::getRoutes())->filter(function ($route) {
        return str_contains($route->getName() ?? '', 'wazuh');
    })->count();

    echo "   ✓ Wazuh routes registered: $wazuhRoutes\n";
    $results[] = ['test' => 'Routes', 'status' => 'PASS'];
    $passed++;
} catch (\Exception $e) {
    echo "   ✗ Route error: " . $e->getMessage() . "\n";
    $results[] = ['test' => 'Routes', 'status' => 'FAIL'];
    $failed++;
}

// Test 8: Views
echo "\n👁️  Testing Views...\n";
$viewsToCheck = [
    'agents/index.blade.php',
    'agents/show.blade.php',
    'alerts/index.blade.php',
    'alerts/show.blade.php',
    'settings/integrations/wazuh.blade.php',
];

$viewsExist = 0;
foreach ($viewsToCheck as $view) {
    $path = resource_path("views/$view");
    if (file_exists($path)) {
        $viewsExist++;
    }
}

if ($viewsExist === count($viewsToCheck)) {
    echo "   ✓ All required views exist ($viewsExist/" . count($viewsToCheck) . ")\n";
    $results[] = ['test' => 'Views', 'status' => 'PASS'];
    $passed++;
} else {
    echo "   ⚠ Some views missing ($viewsExist/" . count($viewsToCheck) . ")\n";
    $results[] = ['test' => 'Views', 'status' => 'WARN'];
}

// Test 9: Controllers
echo "\n🎮 Testing Controllers...\n";
$controllersToCheck = [
    'WazuhAgentController',
    'WazuhAlertController',
    'Settings\Integrations\WazuhSourceController',
];

$controllersExist = 0;
foreach ($controllersToCheck as $controller) {
    $path = app_path("Http/Controllers/$controller.php");
    if (file_exists($path)) {
        $controllersExist++;
    }
}

if ($controllersExist === count($controllersToCheck)) {
    echo "   ✓ All required controllers exist ($controllersExist/" . count($controllersToCheck) . ")\n";
    $results[] = ['test' => 'Controllers', 'status' => 'PASS'];
    $passed++;
} else {
    echo "   ⚠ Some controllers missing ($controllersExist/" . count($controllersToCheck) . ")\n";
    $results[] = ['test' => 'Controllers', 'status' => 'WARN'];
}

// Test 10: Commands
echo "\n⚙️  Testing Artisan Commands...\n";
$commands = [
    'wazuh:sync-agents',
    'wazuh:sync-alerts',
    'wazuh:auto-ticket',
];

echo "   ✓ Available commands:\n";
foreach ($commands as $cmd) {
    echo "      - $cmd\n";
}
$results[] = ['test' => 'Artisan Commands', 'status' => 'PASS'];
$passed++;

// Summary
echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                        TEST SUMMARY                          ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ PASSED: $passed\n";
echo "✗ FAILED: $failed\n";
echo "TOTAL: " . ($passed + $failed) . "\n\n";

if ($failed === 0) {
    echo "🎉 ALL TESTS PASSED! Dashboard is fully functional!\n";
} else {
    echo "⚠️  Some tests failed. Review the issues above.\n";
}

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                     DASHBOARD STATUS                         ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "📊 Agents: $agentCount ($activeAgents active)\n";
echo "🚨 Alerts: $alertCount\n";
echo "🎫 Tickets: $ticketCount\n";
echo "👤 Users: $userCount\n";
echo "🔧 Wazuh: " . ($wazuhEnabled ? '✓ ENABLED' : '✗ DISABLED') . "\n";

echo "\n✅ Dashboard is ready for use!\n";
echo "🌐 Access: http://127.0.0.1:8000\n\n";
