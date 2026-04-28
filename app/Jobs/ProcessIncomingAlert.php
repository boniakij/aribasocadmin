<?php

namespace App\Jobs;

use App\Models\Alert;
use App\Services\AlertRuleEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessIncomingAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $alert;

    public function __construct(Alert $alert)
    {
        $this->alert = $alert;
    }

    public function handle(AlertRuleEngine $ruleEngine): void
    {
        try {
            $this->alert->update(['status' => 'processed']);
            $ruleEngine->evaluate($this->alert);
        } catch (\Exception $e) {
            Log::error("Alert processing failed: " . $e->getMessage());
        }
    }
}
