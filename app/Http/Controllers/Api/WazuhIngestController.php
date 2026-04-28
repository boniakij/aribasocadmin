<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WazuhSource;
use App\Services\AlertIngestService;
use App\Jobs\ProcessIncomingAlert;
use Illuminate\Support\Facades\Log;

class WazuhIngestController extends Controller
{
    protected AlertIngestService $ingestService;

    public function __construct(AlertIngestService $ingestService)
    {
        $this->ingestService = $ingestService;
    }

    public function store(Request $request)
    {
        // 1. Authenticate Source
        $apiKey = $request->header('X-ARIBA-API-KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'Missing API Key'], 401);
        }

        // Hash check
        // Ideally cache this lookup
        // Use sha256 of the incoming key
        $hash = hash('sha256', $apiKey);
        $source = WazuhSource::where('api_key_hash', $hash)->where('status', 'active')->first();

        if (!$source) {
            return response()->json(['error' => 'Invalid API Key'], 401);
        }

        // 2. IP Allowlist Check
        $ip = $request->ip();
        if (!empty($source->allowed_ips)) {
            if (!in_array($ip, $source->allowed_ips)) {
                // Check CIDR support if needed, simple match for now
                // return response()->json(['error' => 'IP not authorized'], 403);
            }
        }

        // 3. Rate Limit (handled by middleware usually, but manual check here if needed)

        // 4. Decode & Validate
        $payload = $request->all();
        if (empty($payload)) {
            return response()->json(['error' => 'Empty payload'], 400);
        }

        // 5. Ingest
        try {
            $alert = $this->ingestService->ingest($payload, $source);

            // 6. Dispatch Job
            ProcessIncomingAlert::dispatch($alert);

            return response()->json([
                'status' => 'ok',
                'alert_id' => $alert->id,
                'deduplicated' => false // Logic inside ingest could tell us, but keep simple
            ]);
        } catch (\Exception $e) {
            Log::error("Ingest failed: " . $e->getMessage());
            return response()->json(['error' => 'Internal Error'], 500);
        }
    }
}
