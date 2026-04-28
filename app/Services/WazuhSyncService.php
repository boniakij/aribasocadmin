<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\Alert;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class WazuhSyncService
{
    protected WazuhClient $client;

    public function __construct(WazuhClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sync agents from Wazuh to local database
     */
    public function syncAgents(): array
    {
        try {
            $wazuhAgents = $this->client->agents([
                'select' => 'id,name,ip,status,os.name,os.version,os.platform,version,manager,dateAdd,group,lastKeepAlive,node_name',
                'limit' => 10000,
            ]);

            $affected_items = $wazuhAgents['affected_items'] ?? $wazuhAgents;
            $synced = 0;
            $errors = [];

            foreach ($affected_items as $wazuhAgent) {
                try {
                    $agentData = [
                        'wazuh_agent_id' => $wazuhAgent['id'],
                        'agent_uid' => str_pad($wazuhAgent['id'], 3, '0', STR_PAD_LEFT),
                        'name' => $wazuhAgent['name'] ?? 'Unknown',
                        'ip' => $wazuhAgent['ip'] ?? null,
                        'os_name' => isset($wazuhAgent['os']['name']) ? $wazuhAgent['os']['name'] : null,
                        'os_version' => isset($wazuhAgent['os']['version']) ? $wazuhAgent['os']['version'] : null,
                        'status' => $this->mapAgentStatus($wazuhAgent['status'] ?? 'unknown'),
                        'groups' => isset($wazuhAgent['group']) ? json_encode($wazuhAgent['group']) : json_encode([]),
                        'version' => $wazuhAgent['version'] ?? null,
                        'last_keepalive' => isset($wazuhAgent['lastKeepAlive']) && $wazuhAgent['lastKeepAlive'] !== '9999-12-31T23:59:59+00:00'
                            ? Carbon::parse($wazuhAgent['lastKeepAlive'])
                            : null,
                        'last_seen_at' => isset($wazuhAgent['lastKeepAlive']) && $wazuhAgent['lastKeepAlive'] !== '9999-12-31T23:59:59+00:00'
                            ? Carbon::parse($wazuhAgent['lastKeepAlive'])
                            : now(),
                    ];

                    Agent::updateOrCreate(
                        ['wazuh_agent_id' => $wazuhAgent['id']],
                        $agentData
                    );

                    $synced++;
                } catch (Exception $e) {
                    $errors[] = "Agent {$wazuhAgent['id']}: {$e->getMessage()}";
                    Log::error('Wazuh: Failed to sync agent', [
                        'agent_id' => $wazuhAgent['id'],
                        'error' => $e->getMessage(),
                        'agent_data' => $wazuhAgent,
                    ]);
                }
            }

            Log::info('Wazuh: Agent sync completed', [
                'synced' => $synced,
                'errors' => count($errors),
            ]);

            return [
                'success' => true,
                'synced' => $synced,
                'errors' => $errors,
            ];

        } catch (Exception $e) {
            Log::error('Wazuh: Agent sync failed', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Map Wazuh agent status to our enum
     */
    protected function mapAgentStatus(string $wazuhStatus): string
    {
        return match (strtolower($wazuhStatus)) {
            'active' => 'active',
            'disconnected' => 'disconnected',
            'never_connected', 'never connected' => 'never_connected',
            'pending' => 'pending',
            default => 'disconnected',
        };
    }

    /**
     * Sync alerts from Wazuh
     * Note: This is a simplified version using Manager API
     * For production, use Wazuh Indexer (OpenSearch) for better alert querying
     */
    public function syncAlerts(string $since = '2m'): array
    {
        try {
            // For now, we'll use a placeholder since Wazuh Manager API
            // doesn't have a direct alerts endpoint
            // In production, you should query the Wazuh Indexer (OpenSearch)

            Log::warning('Wazuh: Alert sync via Manager API is limited. Consider using Wazuh Indexer for production.');

            // Placeholder return
            return [
                'success' => true,
                'synced' => 0,
                'message' => 'Alert sync requires Wazuh Indexer integration (Phase 2)',
            ];

        } catch (Exception $e) {
            Log::error('Wazuh: Alert sync failed', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Normalize Wazuh rule level to severity
     */
    protected function mapSeverity(int $ruleLevel): string
    {
        if ($ruleLevel >= 12) {
            return 'critical';
        } elseif ($ruleLevel >= 9) {
            return 'high';
        } elseif ($ruleLevel >= 6) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Generate fingerprint for deduplication
     */
    protected function generateFingerprint(array $alert): string
    {
        $agentId = $alert['agent']['id'] ?? 'unknown';
        $ruleId = $alert['rule']['id'] ?? 'unknown';
        $description = $alert['rule']['description'] ?? '';

        // 5-minute time bucket for deduplication
        $timeBucket = floor(time() / 300) * 300;

        return sha1("{$agentId}:{$ruleId}:{$description}:{$timeBucket}");
    }
}
