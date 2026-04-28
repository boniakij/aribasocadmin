<?php

namespace App\Services;

use App\Models\Observable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ThreatIntelService
{
    protected $apiKey;
    protected $baseUrl = 'https://www.virustotal.com/api/v3';

    public function __construct()
    {
        $this->apiKey = \App\Models\SystemSetting::get('virustotal_api_key', config('services.virustotal.key'));
    }

    public function extractAndScan(string $text, ?int $ticketId = null, ?int $alertId = null): void
    {
        // Extract IPs
        if (preg_match_all('/\b\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\b/', $text, $ips)) {
            foreach (array_unique($ips[0]) as $ip) {
                // Filter private IPs? For now, keep all.
                $this->createAndScan($ip, 'ip', $ticketId, $alertId);
            }
        }

        // Extract MD5 (32 hex) and SHA256 (64 hex)
        if (preg_match_all('/\b[a-fA-F0-9]{32}\b|\b[a-fA-F0-9]{64}\b/', $text, $hashes)) {
            foreach (array_unique($hashes[0]) as $hash) {
                $type = strlen($hash) === 32 ? 'hash_md5' : 'hash_sha256';
                $this->createAndScan($hash, $type, $ticketId, $alertId);
            }
        }
    }

    protected function createAndScan(string $value, string $type, ?int $ticketId, ?int $alertId)
    {
        // Avoid duplicate for same ticket/alert
        $exists = Observable::where('value', $value)
            ->where('type', $type)
            ->where(function ($q) use ($ticketId, $alertId) {
                if ($ticketId)
                    $q->where('ticket_id', $ticketId);
                elseif ($alertId)
                    $q->where('alert_id', $alertId);
            })
            ->exists();

        if ($exists)
            return;

        $obs = Observable::create([
            'ticket_id' => $ticketId,
            'alert_id' => $alertId,
            'type' => $type,
            'value' => $value,
            'source' => 'auto_extraction'
        ]);

        try {
            $this->scan($obs);
        } catch (\Exception $e) {
            Log::error("ThreatIntel Scan Failed: " . $e->getMessage());
        }
    }

    public function scan(Observable $obs)
    {
        if (empty($this->apiKey))
            return;

        $endpoint = '';
        if ($obs->type === 'ip') {
            $endpoint = "ip_addresses/{$obs->value}";
        } elseif (str_contains($obs->type, 'hash')) {
            $endpoint = "files/{$obs->value}";
        } else {
            return;
        }

        $response = Http::withHeader('x-apikey', $this->apiKey)->get("{$this->baseUrl}/{$endpoint}");

        if ($response->successful()) {
            $data = $response->json()['data']['attributes'] ?? [];
            $stats = $data['last_analysis_stats'] ?? [];
            $malicious = $stats['malicious'] ?? 0;
            $suspicious = $stats['suspicious'] ?? 0;

            // Calculate Reputation (0-100)
            // If any malicious, strict 100.
            $score = ($malicious + $suspicious) > 0 ? 100 : 0;

            $obs->update([
                'reputation_score' => $score,
                'meta_data' => $data
            ]);
        }
    }
}
