<?php
// Test all Settings submenu routes
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use Illuminate\Support\Facades\Route;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║           SETTINGS SUBMENU ROUTES TEST                      ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$settingsRoutes = [
    'settings.general' => 'General Settings',
    'settings.users' => 'User Management',
    'settings.roles' => 'Roles & Permissions',
    'settings.integrations.wazuh' => 'Wazuh Integration',
    'settings.integrations.api_keys' => 'API Keys',
    'settings.alert_rules' => 'Alert Rules',
    'settings.sla' => 'SLA Policy',
    'settings.notifications' => 'Notifications',
    'settings.audit_logs' => 'Audit Logs',
];

$passed = 0;
$failed = 0;

foreach ($settingsRoutes as $routeName => $label) {
    try {
        $url = route($routeName);
        echo "✓ {$label}\n";
        echo "  Route: {$routeName}\n";
        echo "  URL: {$url}\n\n";
        $passed++;
    } catch (\Exception $e) {
        echo "✗ {$label}\n";
        echo "  Route: {$routeName}\n";
        echo "  Error: " . $e->getMessage() . "\n\n";
        $failed++;
    }
}

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                      SUMMARY                                 ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ Passed: {$passed}\n";
echo "✗ Failed: {$failed}\n";

if ($failed === 0) {
    echo "\n🎉 All settings routes are working!\n";
} else {
    echo "\n⚠️  Some routes need attention.\n";
}
