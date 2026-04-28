<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\WazuhSource;
use App\Services\AlertIngestService;

try {
    // Ensure DB connection
    \Illuminate\Support\Facades\DB::connection()->getPdo();

    // Setup Source
    $source = WazuhSource::first();
    if (!$source) {
        $source = WazuhSource::create([
            'name' => 'Test',
            'api_key_hash' => 'hash',
            'status' => 'active'
        ]);
    }

    $service = new AlertIngestService();

    $payload = [
        'timestamp' => now()->toIso8601String(),
        'rule' => [
            'id' => '1002',
            'level' => 12,
            'description' => 'Test Critical Alert'
        ],
        'agent' => [
            'id' => '001',
            'name' => 'win',
            'ip' => '1.1.1.1'
        ],
        'data' => []
    ];

    $alert = $service->ingest($payload, $source);
    echo "Success: Alert ID " . $alert->id . "\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    // echo $e->getTraceAsString();
}
