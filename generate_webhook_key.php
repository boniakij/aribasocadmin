<?php
use Illuminate\Support\Str;
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$key = Str::random(60);
$hash = hash('sha256', $key);

$source = \App\Models\WazuhSource::updateOrCreate(
    ['name' => 'Wazuh Webhook Integration'],
    [
        'base_url' => 'webhook',
        'username' => 'webhook',
        'password' => 'webhook',
        'api_key_hash' => $hash,
        'status' => 'active'
    ]
);

echo "KEY:" . $key;
