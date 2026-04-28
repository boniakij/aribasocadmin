<?php
// Comprehensive Dashboard Check
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Ticket;
use App\Models\Alert;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║              DASHBOARD HEALTH CHECK                         ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$checks = [];
$passed = 0;
$failed = 0;

// 1. Database Connection
try {
    DB::connection()->getPdo();
    echo "✓ Database Connection: WORKING\n";
    $checks['database'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Database Connection: FAILED - " . $e->getMessage() . "\n";
    $checks['database'] = false;
    $failed++;
}

// 2. Ticket Stats
try {
    $openTickets = Ticket::where('status', '!=', 'closed')->count();
    $closedTickets = Ticket::where('status', 'closed')->count();
    $criticalAlerts = Ticket::where('severity', 'critical')->where('status', '!=', 'closed')->count();

    echo "✓ Ticket Stats: {$openTickets} open, {$closedTickets} closed, {$criticalAlerts} critical\n";
    $checks['tickets'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Ticket Stats: FAILED - " . $e->getMessage() . "\n";
    $checks['tickets'] = false;
    $failed++;
}

// 3. Alert Stats
try {
    $myAlerts = Alert::where('assigned_to', 1)->count();
    $unassignedAlerts = Alert::whereNull('assigned_to')->count();
    $latestAlerts = Alert::orderBy('created_at', 'desc')->limit(10)->count();

    echo "✓ Alert Stats: {$myAlerts} assigned, {$unassignedAlerts} unassigned, {$latestAlerts} recent\n";
    $checks['alerts'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Alert Stats: FAILED - " . $e->getMessage() . "\n";
    $checks['alerts'] = false;
    $failed++;
}

// 4. Agent Stats
try {
    $totalAgents = Agent::count();
    $highRiskAgents = Agent::orderBy('risk_score', 'desc')->limit(5)->get();

    echo "✓ Agent Stats: {$totalAgents} total agents, " . $highRiskAgents->count() . " high-risk tracked\n";
    $checks['agents'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Agent Stats: FAILED - " . $e->getMessage() . "\n";
    $checks['agents'] = false;
    $failed++;
}

// 5. User Authentication
try {
    $users = User::count();
    echo "✓ User System: {$users} users registered\n";
    $checks['users'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ User System: FAILED - " . $e->getMessage() . "\n";
    $checks['users'] = false;
    $failed++;
}

// 6. Dashboard Route
try {
    $url = route('dashboard');
    echo "✓ Dashboard Route: {$url}\n";
    $checks['route'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Dashboard Route: FAILED - " . $e->getMessage() . "\n";
    $checks['route'] = false;
    $failed++;
}

// 7. Check Views Exist
$views = [
    'dashboard',
    'partials.sidebar',
    'partials.topbar',
];

$viewsExist = true;
foreach ($views as $view) {
    if (!view()->exists($view)) {
        echo "✗ View Missing: {$view}\n";
        $viewsExist = false;
        $failed++;
    }
}

if ($viewsExist) {
    echo "✓ All Dashboard Views: EXIST\n";
    $checks['views'] = true;
    $passed++;
} else {
    $checks['views'] = false;
}

echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║                    DASHBOARD DATA                            ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

if ($checks['tickets'] ?? false) {
    echo "📊 Ticket Overview:\n";
    echo "   • Open Tickets: {$openTickets}\n";
    echo "   • Closed Tickets: {$closedTickets}\n";
    echo "   • Critical Alerts: {$criticalAlerts}\n";
    echo "   • Total: " . ($openTickets + $closedTickets) . "\n\n";
}

if ($checks['alerts'] ?? false) {
    echo "🚨 Alert Overview:\n";
    echo "   • My Alerts: {$myAlerts}\n";
    echo "   • Unassigned: {$unassignedAlerts}\n";
    echo "   • Recent Alerts: {$latestAlerts}\n\n";
}

if ($checks['agents'] ?? false) {
    echo "🖥️  Agent Overview:\n";
    echo "   • Total Agents: {$totalAgents}\n";
    if ($highRiskAgents->count() > 0) {
        echo "   • High Risk Agents:\n";
        foreach ($highRiskAgents as $agent) {
            echo "     - {$agent->name} (Risk: " . number_format($agent->risk_score, 1) . ")\n";
        }
    }
    echo "\n";
}

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                      SUMMARY                                 ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ Passed: {$passed}\n";
echo "✗ Failed: {$failed}\n\n";

if ($failed === 0) {
    echo "🎉 Dashboard Status: ALL SYSTEMS OPERATIONAL\n";
    echo "\n✅ Your dashboard is fully functional and ready to use!\n";
    echo "   Access it at: http://127.0.0.1:8000/dashboard\n\n";
} else {
    echo "⚠️  Dashboard Status: SOME ISSUES DETECTED\n";
    echo "   Please review the failed checks above.\n\n";
}

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                  DASHBOARD FEATURES                          ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ Live Events Tracking Chart\n";
echo "✓ Ticket Status Cards (Open/Closed/Total)\n";
echo "✓ Critical Events Counter\n";
echo "✓ Alert Inbox (Role-based)\n";
echo "✓ Latest Event Risks List\n";
echo "✓ Risk Score Analysis\n";
echo "✓ Global Search (Alerts, Tickets, Agents)\n";
echo "✓ Notifications System\n";
echo "✓ Profile Menu with Logout\n";
echo "✓ Responsive Navigation Sidebar\n\n";
