<?php

namespace App\Console\Commands;

use App\Services\WazuhSyncService;
use App\Models\SystemSetting;
use Illuminate\Console\Command;

class WazuhSyncAgents extends Command
{
    protected $signature = 'wazuh:sync-agents';
    protected $description = 'Sync agents from Wazuh Manager to local database';

    public function handle(WazuhSyncService $syncService): int
    {
        // Check if enabled in database first, then config
        $enabled = SystemSetting::get('wazuh_enabled', config('services.wazuh.enabled'));

        if (!$enabled) {
            $this->error('Wazuh integration is disabled. Enable it in Settings → Integrations → Wazuh');
            return self::FAILURE;
        }

        $this->info('Starting Wazuh agent synchronization...');

        try {
            $result = $syncService->syncAgents();

            if ($result['success']) {
                $this->info("✓ Successfully synced {$result['synced']} agents");

                if (!empty($result['errors'])) {
                    $this->warn("⚠ Encountered " . count($result['errors']) . " errors:");
                    foreach ($result['errors'] as $error) {
                        $this->line("  - {$error}");
                    }
                }

                return self::SUCCESS;
            } else {
                $this->error("✗ Agent sync failed: {$result['error']}");
                return self::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error("✗ Fatal error: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
