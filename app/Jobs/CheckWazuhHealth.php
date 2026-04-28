<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\WazuhClient;
use Illuminate\Support\Facades\Log;
use App\Models\SystemSetting;

class CheckWazuhHealth implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(WazuhClient $client): void
    {
        try {
            $isHealthy = $client->isHealthy();

            if (!$isHealthy) {
                $this->notifyAdmins("Wazuh Manager Unreachable", "Heartbeat failed.");
                return;
            }

            // Optional: Check specific API stats
            // $info = $client->managerInfo();

        } catch (\Exception $e) {
            $this->notifyAdmins("Wazuh Connection Error", $e->getMessage());
        }
    }

    protected function notifyAdmins($title, $message)
    {
        Log::critical("HEALTH CHECK: {$title} - {$message}");
        // Here we would trigger the NotificationService to alert admins
        // \App\Services\NotificationService::sendAdminAlert(...)
    }
}
