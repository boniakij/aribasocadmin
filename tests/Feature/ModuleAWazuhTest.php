<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\WazuhSource;
use App\Models\Alert;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ModuleAWazuhTest extends TestCase
{
    // We do NOT use RefreshDatabase to avoid wiping the user's dev data
    // We manage cleanup manually in tearDown

    protected $source;
    protected $plainKey;
    protected $alertIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create a Test Source
        $this->plainKey = Str::random(64);
        $this->source = WazuhSource::create([
            'name' => 'Automated_Test_Source_' . Str::random(5),
            'api_key_hash' => hash('sha256', $this->plainKey),
            'status' => 'active',
            'allowed_ips' => ['127.0.0.1'],
        ]);
    }

    protected function tearDown(): void
    {
        // Cleanup Alerts
        Alert::where('wazuh_source_id', $this->source->id)->delete();

        // Cleanup Source
        $this->source->delete();

        parent::tearDown();
    }

    public function test_can_ingest_valid_alert()
    {
        $payload = [
            'timestamp' => now()->toIso8601String(),
            'rule' => ['id' => '1001', 'level' => 10, 'description' => 'Test Rule'],
            'agent' => ['id' => '001', 'name' => 'test-agent', 'ip' => '10.0.0.1'],
            'data' => ['srcip' => '1.1.1.1']
        ];

        $response = $this->withHeaders([
            'X-ARIBA-API-KEY' => $this->plainKey,
            'Accept' => 'application/json',
        ])->postJson('/api/wazuh/alerts', $payload);

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'alert_id']);

        $this->assertDatabaseHas('alerts', [
            'wazuh_source_id' => $this->source->id,
            'description' => 'Test Rule',
        ]);
    }

    public function test_rejects_invalid_key()
    {
        $response = $this->withHeaders([
            'X-ARIBA-API-KEY' => 'wrong-key',
            'Accept' => 'application/json',
        ])->postJson('/api/wazuh/alerts', []);

        $response->assertStatus(401);
    }

    // Deduplication test (optional, depends on logic implementation)
    public function test_deduplication_logic()
    {
        $payload = [
            'timestamp' => now()->toIso8601String(), // Same TS = Same Bucket
            'rule' => ['id' => '5555', 'level' => 12, 'description' => 'Dedup Check'],
            'agent' => ['id' => '001', 'name' => 'dedup-agent'],
        ];

        // First Hit
        $r1 = $this->withHeaders(['X-ARIBA-API-KEY' => $this->plainKey])
            ->postJson('/api/wazuh/alerts', $payload);
        $r1->assertStatus(200);

        // Second Hit (Same Hash)
        $r2 = $this->withHeaders(['X-ARIBA-API-KEY' => $this->plainKey])
            ->postJson('/api/wazuh/alerts', $payload);

        // Should succeed but return existing ID (or different status if logic implemented)
        $r2->assertStatus(200);

        // Check only 1 record exists
        $cnt = Alert::where('wazuh_source_id', $this->source->id)
            ->where('description', 'Dedup Check')
            ->count();

        // If strict dedup is ON, should be 1. If loose, maybe 2?
        // Our service uses firstOrCreate logic or unique constraint.
        // Assuming unique constraint on event_hash is enforcing 1.
        $this->assertEquals(1, $cnt, "Duplicate alert was created, dedup failed.");
    }
}
