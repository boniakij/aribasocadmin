<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\WazuhSource;
use App\Models\Alert;

class WazuhIngestTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_rejects_missing_key()
    {
        $response = $this->postJson('/api/wazuh/alerts', []);
        $response->assertStatus(401);
    }

    public function test_api_accepts_valid_alert()
    {
        $this->withoutExceptionHandling();

        // Create System User for TicketService
        \App\Models\User::factory()->create(['id' => 1]);

        // Setup Source
        $key = 'secret-api-key';
        WazuhSource::create([
            'name' => 'Test Source',
            'api_key_hash' => hash('sha256', $key),
            'status' => 'active',
            'allowed_ips' => ['127.0.0.1']
        ]);

        $payload = [
            'timestamp' => now()->toIso8601String(),
            'rule' => [
                'id' => '1002',
                'level' => 12,
                'description' => 'Test Critical Alert',
            ],
            'agent' => [
                'id' => '001',
                'name' => 'win-server',
                'ip' => '192.168.1.10'
            ],
            'data' => [
                'srcip' => '1.1.1.1',
            ]
        ];

        $response = $this->postJson('/api/wazuh/alerts', $payload, [
            'X-ARIBA-API-KEY' => $key
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('alerts', [
            'description' => 'Test Critical Alert',
            'severity' => 'critical', // Level 12 -> critical
            'src_ip' => '1.1.1.1',
        ]);

        // Assert Job was dispatched (if we mock queue, but checking side effect of ProcessIncomingAlert job if synchronous for test env)
        // By default Laravel tests use 'sync' queue driver unless configured otherwise.
    }
}
