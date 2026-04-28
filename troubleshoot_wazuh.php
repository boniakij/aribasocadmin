<?php

use Illuminate\Support\Facades\Http;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// --- CONFIGURATION ---
$targetIp = '10.24.66.2';
$baseUrl = "https://{$targetIp}:55000";
$username = 'ariba_SOC';
$password = 'Ariba@#$SOC_1025';

echo "\n=========================================\n";
echo "   WAZUH CONNECTION DIAGNOSTIC (v2)    \n";
echo "=========================================\n";
echo "Target:  {$baseUrl}\n";
echo "User:    {$username}\n";
echo "Method:  POST (Basic Auth)\n\n";

try {
    // 1. Check Network
    echo "[1] Pinging {$targetIp}...\n";
    $ping = shell_exec("ping -n 3 {$targetIp}");
    if ($ping && strpos($ping, 'Received = 0') !== false) {
        throw new Exception("Ping failed. Host unreachable.");
    }
    echo "    OK: Ping successful.\n";

    // 2. Auth Test
    echo "\n[2] Attempting Authentication...\n";
    echo "    POST {$baseUrl}/security/user/authenticate?raw=true\n";

    // FIX: Passing raw=true in URL, not body
    $response = Http::withoutVerifying()
        ->withBasicAuth($username, $password)
        ->timeout(10)
        ->post("{$baseUrl}/security/user/authenticate?raw=true");

    echo "    HTTP Status: " . $response->status() . "\n";

    if ($response->successful()) {
        $token = $response->body();
        echo "    SUCCESS! Token received.\n";
        echo "    Token prefix: " . substr($token, 0, 20) . "...\n";

        // 3. API Test using Token
        echo "\n[3] Testing API Access (Manager Info)...\n";
        $infoResponse = Http::withoutVerifying()
            ->withToken($token)
            ->get("{$baseUrl}/manager/info");

        if ($infoResponse->successful()) {
            $data = $infoResponse->json();
            $version = $data['data']['version'] ?? 'Unknown';
            echo "    SUCCESS! Connected to Manager.\n";
            echo "    Wazuh Version: {$version}\n";
        } else {
            echo "    FAILED to get manager info: " . $infoResponse->body() . "\n";
        }

    } else {
        echo "    FAILED Authentication.\n";
        echo "    Response: " . $response->body() . "\n";
    }

} catch (Exception $e) {
    echo "\nCRITICAL ERROR: " . $e->getMessage() . "\n";
}
echo "\n=========================================\n";
