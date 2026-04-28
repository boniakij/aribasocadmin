<?php

namespace App\Console\Commands;

use App\Services\WazuhSyncService;
use App\Models\SystemSetting;
use Illuminate\Console\Command;

class WazuhSyncAlerts extends Command
{
    protected $signature = 'wazuh:sync-alerts {--since=2m : Time window for alerts (e.g., 2m, 1h, 24h)}';
    protected $description = 'Sync alerts from Wazuh to local database';

    public function handle(WazuhSyncService $syncService): int
    {
        // Check if enabled in database first, then config
        $enabled = SystemSetting::get('wazuh_enabled', config('services.wazuh.enabled'));

        if (!$enabled) {
            $this->error('Wazuh integration is disabled. Enable it in Settings → Integrations → Wazuh');
            return self::FAILURE;
        }

        $since = $this->option('since');
        $this->info("Starting Wazuh alert synchronization (since: {$since})...");

        try {
            $result = $syncService->syncAlerts($since);

            if ($result['success']) {
                $this->info("✓ Alert sync completed");

                if (isset($result['synced'])) {
                    $this->info("  Synced: {$result['synced']} alerts");
                }

                if (isset($result['message'])) {
                    $this->warn("  Note: {$result['message']}");
                }

                return self::SUCCESS;
            } else {
                $this->error("✗ Alert sync failed: {$result['error']}");
                return self::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error("✗ Fatal error: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
