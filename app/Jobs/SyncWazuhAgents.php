<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\WazuhSyncService;
use Illuminate\Support\Facades\Log;

class SyncWazuhAgents implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(WazuhSyncService $syncService): void
    {
        Log::info('Job: SyncWazuhAgents started');

        try {
            $result = $syncService->syncAgents();

            if (!$result['success']) {
                Log::error('Job: SyncWazuhAgents failed', ['error' => $result['error']]);
                // Ideally notify admins via notification system
                return;
            }

            Log::info('Job: SyncWazuhAgents completed', ['processed' => $result['processed'] ?? 0]);

        } catch (\Exception $e) {
            Log::error('Job: SyncWazuhAgents exception', ['message' => $e->getMessage()]);
            $this->fail($e);
        }
    }
}
