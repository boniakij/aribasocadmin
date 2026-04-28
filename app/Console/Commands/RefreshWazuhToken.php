<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RefreshWazuhToken extends Command
{
    protected $signature = 'wazuh:refresh-token';
    protected $description = 'Force refresh of the Wazuh API token';

    public function handle()
    {
        $this->info("Refreshing Wazuh API Token...");

        try {
            // Instantiate Client
            $client = new \App\Services\WazuhClient();

            // Force clear cache
            $client->clearTokenCache();

            // Re-authenticate
            $token = $client->token();

            $this->info("Success! New token retrieved and cached.");
            // $this->line(substr($token, 0, 20) . "...");

        } catch (\Exception $e) {
            $this->error("Failed to refresh token: " . $e->getMessage());
            \Log::error("Scheduled Token Refresh Failed: " . $e->getMessage());
            return 1;
        }
    }
}
