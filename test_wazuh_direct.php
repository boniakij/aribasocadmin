<?php
// Test Wazuh connection directly
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\WazuhClient;

echo "=== Testing Wazuh Connection ===\n\n";

try {
    $client = app(WazuhClient::class);

    echo "1. Testing authentication...\n";
    $token = $client->token();
    echo "   ✓ Token received: " . substr($token, 0, 50) . "...\n\n";

    echo "2. Testing manager info...\n";
    $info = $client->managerInfo();
    echo "   ✓ Wazuh Version: " . ($info['version'] ?? 'Unknown') . "\n\n";

    echo "3. Testing agents list...\n";
    $agents = $client->agents(['limit' => 5]);
    echo "   ✓ Total Agents: " . ($agents['total_affected_items'] ?? 0) . "\n";
    echo "   ✓ Agents retrieved: " . count($agents['affected_items'] ?? []) . "\n\n";

    echo "=== ✓ All tests passed! ===\n";

} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nFull trace:\n";
    echo $e->getTraceAsString() . "\n";
}
