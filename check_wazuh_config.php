<?php
// Quick script to check and set Wazuh configuration
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\SystemSetting;

echo "=== Checking Wazuh Configuration ===\n\n";

$settings = SystemSetting::where('group', 'wazuh')->get();

if ($settings->isEmpty()) {
    echo "❌ No Wazuh settings found in database.\n";
    echo "Please configure via UI: Settings → Integrations → Wazuh\n\n";
} else {
    echo "✓ Found " . $settings->count() . " Wazuh settings:\n\n";
    foreach ($settings as $setting) {
        $value = $setting->key === 'wazuh_password' ? '***HIDDEN***' : $setting->value;
        echo "  {$setting->key} = {$value}\n";
    }
    echo "\n";
}

// Check if enabled
$enabled = SystemSetting::get('wazuh_enabled', false);
echo "Integration Status: " . ($enabled ? "✓ ENABLED" : "❌ DISABLED") . "\n";

// Check configuration
$baseUrl = SystemSetting::get('wazuh_base_url');
$username = SystemSetting::get('wazuh_username');
$password = SystemSetting::get('wazuh_password');

if ($baseUrl && $username && $password) {
    echo "Configuration: ✓ COMPLETE\n";
    echo "  URL: {$baseUrl}\n";
    echo "  Username: {$username}\n";
    echo "  Password: ***\n";
} else {
    echo "Configuration: ❌ INCOMPLETE\n";
    echo "  Missing: ";
    $missing = [];
    if (!$baseUrl)
        $missing[] = 'URL';
    if (!$username)
        $missing[] = 'Username';
    if (!$password)
        $missing[] = 'Password';
    echo implode(', ', $missing) . "\n";
}

echo "\n=== Next Steps ===\n";
if (!$enabled || !$baseUrl || !$username || !$password) {
    echo "1. Go to: http://127.0.0.1:8000/settings/integrations/wazuh\n";
    echo "2. Fill in the configuration form\n";
    echo "3. Click 'Save Configuration'\n";
    echo "4. Click 'Test Connection'\n";
    echo "5. Run: php artisan wazuh:sync-agents\n";
} else {
    echo "✓ Configuration complete! You can now run:\n";
    echo "  php artisan wazuh:sync-agents\n";
}
