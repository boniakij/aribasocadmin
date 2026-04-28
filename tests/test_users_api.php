<?php

use App\Models\User;
use Illuminate\Http\Request;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Mock Auth
$admin = User::find(1);
Illuminate\Support\Facades\Auth::login($admin);

$controller = new \App\Http\Controllers\Chat\ChatApiController();
$response = $controller->users(new Request());

$data = $response->getData(); // It's a JsonResponse

echo "Found " . count($data) . " users for New Chat list.\n";
foreach ($data as $u) {
    echo "- [{$u->id}] {$u->name} ({$u->role_name})\n";
}
