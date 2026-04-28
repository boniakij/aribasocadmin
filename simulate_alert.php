<?php

use App\Services\AlertIngestService;
use App\Models\WazuhSource;

$service = new AlertIngestService();
$source = WazuhSource::first() ?? WazuhSource::create(['name' => 'Test', 'url' => 'https://test', 'api_key' => 'test']);

$payload = [
    'timestamp' => now()->toIso8601String(),
    'rule' => [
        'id' => '1000' . rand(100, 999),
        'level' => 12, // Critical level
        'description' => 'Test Critical Indication for Automation Verification',
    ],
    'agent' => [
        'id' => '001',
        'name' => 'simulated-agent',
        'ip' => '192.168.1.100'
    ],
    'data' => [
        'srcip' => '10.0.0.5',
        'dstip' => '8.8.8.8'
    ]
];

echo "Ingesting Test Alert...\n";
$alert = $service->ingest($payload, $source);

echo "Alert Created: ID #{$alert->id}\n";
echo "Severity: {$alert->severity}\n";

$ticket = $alert->tickets()->first();
if ($ticket) {
    echo "SUCCESS: Auto-Ticket Created #{$ticket->ticket_no}\n";
} else {
    echo "Check: Ticket NOT created (Automation might be disabled or severity too low)\n";
}
