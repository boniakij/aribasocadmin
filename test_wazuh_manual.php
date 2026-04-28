<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use App\Models\WazuhSource;
use App\Models\Alert;
use Illuminate\Support\Str;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();


function logOutput($msg)
{
    file_put_contents('test_output.txt', $msg . "\n", FILE_APPEND);
    echo $msg . "\n";
}

file_put_contents('test_output.txt', "--- STARTING MANUAL WAZUH TEST (DB: " . config('database.default') . ") ---\n");

// 1. Create Source
$plainKey = Str::random(64);
$hash = hash('sha256', $plainKey);
logOutput("\n1. Creating Test Source...");
$source = WazuhSource::create([
    'name' => 'MANUAL_TEST_SOURCE',
    'api_key_hash' => $hash,
    'status' => 'active'
]);
logOutput("   Source ID: " . $source->id);

// 2. Prepare Request
logOutput("\n2. Sending Valid POST Request...");
$payload = [
    'timestamp' => now()->toIso8601String(),
    'rule' => ['id' => '9999', 'level' => 10, 'description' => 'Manual Test Alert'],
    'agent' => ['id' => '001', 'name' => 'manual-agent'],
    'data' => ['srcip' => '8.8.8.8']
];

$request = Request::create(
    '/api/wazuh/alerts',
    'POST',
    [],
    [],
    [],
    [
        'HTTP_X_ARIBA_API_KEY' => $plainKey,
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json'
    ],
    json_encode($payload)
);

// 3. Handle Request
$response = $app->handle($request);

logOutput("   Status Code: " . $response->getStatusCode());
logOutput("   Content: " . $response->getContent());

if ($response->getStatusCode() !== 200) {
    logOutput("   [FAIL] Request failed.");
} else {
    logOutput("   [PASS] Request succeeded.");
}

// 4. Verify DB
logOutput("\n3. Verifying Database...");
$alert = Alert::where('wazuh_source_id', $source->id)->first();
if ($alert) {
    logOutput("   [PASS] Alert found with ID: " . $alert->id);
    $alert->delete();
    logOutput("   [CLEANUP] Alert deleted.");
} else {
    logOutput("   [FAIL] Alert NOT found in DB.");
}

// 5. Cleanup Source
$source->delete();
logOutput("\n[CLEANUP] Source deleted.");
logOutput("\n--- TEST COMPLETE ---");
