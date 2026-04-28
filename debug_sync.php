<?php
// Debug sync directly
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\WazuhSyncService;
use App\Services\WazuhClient;

echo "=== Testing Wazuh Agent Sync ===\n\n";

try {
    $client = app(WazuhClient::class);
    $syncService = new WazuhSyncService($client);

    echo "Calling syncAgents()...\n";
    $result = $syncService->syncAgents();

    echo "\nResult:\n";
    print_r($result);

} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
