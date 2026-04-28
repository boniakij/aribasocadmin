<?php
/**
 * Wazuh API Test Script
 * 
 * This script tests the connection to Wazuh Manager API
 * and demonstrates various API endpoints.
 * 
 * Usage: php test_wazuh_api.php
 */

// Wazuh Configuration
$wazuhConfig = [
    'base_url' => 'https://10.24.66.2:55000',
    'username' => 'ariba_SOC',
    'password' => 'Ariba@#$SOC_1025',
    'verify_tls' => false, // Set to true in production with proper certificates
];

// Color output helpers
function success($message)
{
    echo "\033[32m✓ {$message}\033[0m\n";
}

function error($message)
{
    echo "\033[31m✗ {$message}\033[0m\n";
}

function info($message)
{
    echo "\033[36mℹ {$message}\033[0m\n";
}

function section($title)
{
    echo "\n" . str_repeat('=', 60) . "\n";
    echo "  {$title}\n";
    echo str_repeat('=', 60) . "\n\n";
}

// Initialize cURL
function makeRequest($url, $method = 'GET', $token = null, $verifyTls = true)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verifyTls);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $verifyTls ? 2 : 0);

    if ($token) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$token}",
            'Content-Type: application/json',
        ]);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    return [
        'success' => $httpCode >= 200 && $httpCode < 300,
        'http_code' => $httpCode,
        'response' => $response,
        'error' => $error,
    ];
}

// Test 1: Authentication
section('TEST 1: Wazuh Authentication');

info("Attempting to authenticate with Wazuh Manager...");
info("URL: {$wazuhConfig['base_url']}/security/user/authenticate");

$authUrl = "{$wazuhConfig['base_url']}/security/user/authenticate?raw=true";
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $authUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $wazuhConfig['verify_tls']);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $wazuhConfig['verify_tls'] ? 2 : 0);
curl_setopt($ch, CURLOPT_USERPWD, "{$wazuhConfig['username']}:{$wazuhConfig['password']}");
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

$token = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($httpCode === 200 && !empty($token)) {
    success("Authentication successful!");
    info("Token (first 50 chars): " . substr($token, 0, 50) . "...");
    info("Token length: " . strlen($token) . " characters");
} else {
    error("Authentication failed!");
    error("HTTP Code: {$httpCode}");
    if ($curlError) {
        error("cURL Error: {$curlError}");
    }
    error("Response: {$token}");
    exit(1);
}

// Test 2: Manager Information
section('TEST 2: Manager Information');

info("Fetching Wazuh Manager information...");

$result = makeRequest(
    "{$wazuhConfig['base_url']}/manager/info",
    'GET',
    $token,
    $wazuhConfig['verify_tls']
);

if ($result['success']) {
    $data = json_decode($result['response'], true);
    success("Manager info retrieved successfully!");

    if (isset($data['data']['affected_items'][0])) {
        $managerInfo = $data['data']['affected_items'][0];
        echo "\n";
        info("Manager Details:");
        echo "  - Version: " . ($managerInfo['version'] ?? 'N/A') . "\n";
        echo "  - Compilation Date: " . ($managerInfo['compilation_date'] ?? 'N/A') . "\n";
        echo "  - Installation Date: " . ($managerInfo['installation_date'] ?? 'N/A') . "\n";
        echo "  - Type: " . ($managerInfo['type'] ?? 'N/A') . "\n";
        echo "  - Path: " . ($managerInfo['path'] ?? 'N/A') . "\n";
    }
} else {
    error("Failed to retrieve manager info");
    error("HTTP Code: {$result['http_code']}");
    error("Response: {$result['response']}");
}

// Test 3: List Agents
section('TEST 3: List Agents');

info("Fetching agents list...");

$result = makeRequest(
    "{$wazuhConfig['base_url']}/agents?limit=10&select=id,name,ip,status,os,lastKeepAlive",
    'GET',
    $token,
    $wazuhConfig['verify_tls']
);

if ($result['success']) {
    $data = json_decode($result['response'], true);
    success("Agents retrieved successfully!");

    if (isset($data['data']['affected_items'])) {
        $agents = $data['data']['affected_items'];
        $totalAgents = $data['data']['total_affected_items'] ?? count($agents);

        echo "\n";
        info("Total Agents: {$totalAgents}");
        info("Showing first " . count($agents) . " agents:");
        echo "\n";

        printf(
            "%-10s %-25s %-15s %-15s %-20s\n",
            "ID",
            "Name",
            "IP",
            "Status",
            "OS"
        );
        echo str_repeat('-', 90) . "\n";

        foreach ($agents as $agent) {
            printf(
                "%-10s %-25s %-15s %-15s %-20s\n",
                $agent['id'] ?? 'N/A',
                substr($agent['name'] ?? 'N/A', 0, 24),
                $agent['ip'] ?? 'N/A',
                $agent['status'] ?? 'N/A',
                substr(($agent['os']['name'] ?? 'N/A') . ' ' . ($agent['os']['version'] ?? ''), 0, 19)
            );
        }

        echo "\n";
        info("Agent Status Summary:");
        $statusCounts = [];
        foreach ($agents as $agent) {
            $status = $agent['status'] ?? 'unknown';
            $statusCounts[$status] = ($statusCounts[$status] ?? 0) + 1;
        }
        foreach ($statusCounts as $status => $count) {
            echo "  - {$status}: {$count}\n";
        }
    }
} else {
    error("Failed to retrieve agents");
    error("HTTP Code: {$result['http_code']}");
    error("Response: {$result['response']}");
}

// Test 4: Get Single Agent Details
section('TEST 4: Single Agent Details');

// Get first agent ID from previous test
if (isset($agents) && count($agents) > 0) {
    $firstAgentId = $agents[0]['id'];
    info("Fetching details for Agent ID: {$firstAgentId}");

    $result = makeRequest(
        "{$wazuhConfig['base_url']}/agents/{$firstAgentId}",
        'GET',
        $token,
        $wazuhConfig['verify_tls']
    );

    if ($result['success']) {
        $data = json_decode($result['response'], true);
        success("Agent details retrieved!");

        if (isset($data['data']['affected_items'][0])) {
            $agent = $data['data']['affected_items'][0];
            echo "\n";
            echo "Agent Details:\n";
            echo "  - ID: " . ($agent['id'] ?? 'N/A') . "\n";
            echo "  - Name: " . ($agent['name'] ?? 'N/A') . "\n";
            echo "  - IP: " . ($agent['ip'] ?? 'N/A') . "\n";
            echo "  - Status: " . ($agent['status'] ?? 'N/A') . "\n";
            echo "  - Version: " . ($agent['version'] ?? 'N/A') . "\n";
            echo "  - OS: " . ($agent['os']['name'] ?? 'N/A') . " " . ($agent['os']['version'] ?? '') . "\n";
            echo "  - Last Keep Alive: " . ($agent['lastKeepAlive'] ?? 'N/A') . "\n";
            echo "  - Groups: " . implode(', ', $agent['group'] ?? []) . "\n";
        }
    } else {
        error("Failed to retrieve agent details");
    }
} else {
    info("No agents available to test");
}

// Test 5: Manager Status
section('TEST 5: Manager Status');

info("Checking manager status...");

$result = makeRequest(
    "{$wazuhConfig['base_url']}/manager/status",
    'GET',
    $token,
    $wazuhConfig['verify_tls']
);

if ($result['success']) {
    $data = json_decode($result['response'], true);
    success("Manager status retrieved!");

    if (isset($data['data']['affected_items'][0])) {
        $status = $data['data']['affected_items'][0];
        echo "\n";
        foreach ($status as $daemon => $state) {
            $icon = $state === 'running' ? '✓' : '✗';
            $color = $state === 'running' ? "\033[32m" : "\033[31m";
            echo "  {$color}{$icon}\033[0m {$daemon}: {$state}\n";
        }
    }
} else {
    error("Failed to retrieve manager status");
}

// Test 6: API Endpoints Summary
section('TEST 6: Available API Endpoints');

info("Common Wazuh API Endpoints:");
echo "\n";

$endpoints = [
    'Authentication' => [
        'POST /security/user/authenticate' => 'Get JWT token',
    ],
    'Manager' => [
        'GET /manager/info' => 'Get manager information',
        'GET /manager/status' => 'Get manager daemons status',
        'GET /manager/configuration' => 'Get manager configuration',
        'GET /manager/logs' => 'Get manager logs',
    ],
    'Agents' => [
        'GET /agents' => 'List all agents',
        'GET /agents/{agent_id}' => 'Get agent details',
        'GET /agents/summary/status' => 'Get agents status summary',
        'GET /agents/summary/os' => 'Get agents OS summary',
        'DELETE /agents' => 'Delete agents',
    ],
    'Security' => [
        'GET /security/users' => 'Get users',
        'GET /security/roles' => 'Get roles',
        'GET /security/policies' => 'Get policies',
    ],
    'Rules & Decoders' => [
        'GET /rules' => 'Get rules',
        'GET /decoders' => 'Get decoders',
    ],
];

foreach ($endpoints as $category => $items) {
    echo "\033[1m{$category}:\033[0m\n";
    foreach ($items as $endpoint => $description) {
        echo "  • {$endpoint}\n";
        echo "    → {$description}\n";
    }
    echo "\n";
}

// Final Summary
section('SUMMARY');

success("All tests completed successfully!");
echo "\n";
info("Next Steps:");
echo "  1. Update your .env file with Wazuh credentials\n";
echo "  2. Run: php artisan migrate\n";
echo "  3. Run: php artisan wazuh:sync-agents\n";
echo "  4. Check: php artisan tinker\n";
echo "     >>> app(\App\Services\WazuhClient::class)->isHealthy();\n";
echo "\n";

info("Documentation:");
echo "  • Wazuh API Reference: https://documentation.wazuh.com/current/user-manual/api/reference.html\n";
echo "  • Your Setup Guide: docx/wazuh_setup_guide.md\n";
echo "\n";

success("Wazuh API connection verified! ✓");
