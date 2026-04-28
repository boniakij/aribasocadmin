<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SystemSetting;
use Exception;

class WazuhClient
{
    protected ?string $baseUrl;
    protected ?string $username;
    protected ?string $password;
    protected bool $verifyTls;
    protected int $tokenCacheMinutes;
    protected int $retryAttempts;
    protected int $retryDelayMs;

    public function __construct()
    {
        $config = config('services.wazuh');

        // Try to get from SystemSettings first (database), then fall back to config
        $this->baseUrl = SystemSetting::get('wazuh_base_url')
            ?? $config['base_url']
            ?? null;

        $this->username = SystemSetting::get('wazuh_username')
            ?? $config['username']
            ?? null;

        // Decrypt password if stored in database
        $dbPassword = SystemSetting::get('wazuh_password');
        if ($dbPassword) {
            try {
                $this->password = decrypt($dbPassword);
            } catch (\Exception $e) {
                $this->password = $dbPassword; // If not encrypted, use as-is
            }
        } else {
            $this->password = $config['password'] ?? null;
        }

        if ($this->baseUrl) {
            $this->baseUrl = rtrim($this->baseUrl, '/');
        }

        $this->verifyTls = SystemSetting::get('wazuh_verify_tls', $config['verify_tls'] ?? false);
        $this->tokenCacheMinutes = $config['token_cache_minutes'] ?? 50;
        $this->retryAttempts = $config['retry_attempts'] ?? 3;
        $this->retryDelayMs = $config['retry_delay_ms'] ?? 1000;
    }

    /**
     * Check if Wazuh is configured
     */
    protected function ensureConfigured(): void
    {
        if (empty($this->baseUrl) || empty($this->username) || empty($this->password)) {
            throw new Exception('Wazuh is not configured. Please configure Wazuh in Settings → Integrations → Wazuh');
        }
    }

    /**
     * Get JWT token with caching
     */
    public function token(): string
    {
        $cacheKey = 'wazuh_jwt_token';

        return Cache::remember($cacheKey, now()->addMinutes($this->tokenCacheMinutes), function () {
            return $this->authenticate();
        });
    }

    /**
     * Authenticate with Wazuh and get JWT token
     */
    protected function authenticate(): string
    {
        $this->ensureConfigured();

        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->withOptions(['verify' => $this->verifyTls])
                ->timeout(10)
                ->post("{$this->baseUrl}/security/user/authenticate?raw=true");

            // Ensure the response is fully received before checking status or body
            // In Laravel's Http client, `get()` is synchronous, so the response is
            // already "resolved" here. The following checks are standard.

            if (!$response->successful()) {
                throw new Exception("Wazuh authentication failed: {$response->status()} - {$response->body()}");
            }

            $token = $response->body();

            if (empty($token)) {
                throw new Exception("Wazuh returned empty token");
            }

            Log::info('Wazuh: Successfully authenticated and cached token');

            return $token;

        } catch (Exception $e) {
            Log::error('Wazuh: Authentication failed', [
                'error' => $e->getMessage(),
                'base_url' => $this->baseUrl,
            ]);
            throw $e;
        }
    }

    /**
     * Generic GET request with retry logic
     */
    public function get(string $endpoint, array $params = []): array
    {
        $endpoint = ltrim($endpoint, '/');
        $attempt = 0;

        while ($attempt < $this->retryAttempts) {
            try {
                $token = $this->token();

                $response = Http::withToken($token)
                    ->withOptions(['verify' => $this->verifyTls])
                    ->timeout(30)
                    ->get("{$this->baseUrl}/{$endpoint}", $params);

                if ($response->status() === 429) {
                    $retryAfter = $response->header('Retry-After') ?? $this->retryDelayMs / 1000;
                    Log::warning("Wazuh: Rate limit hit, waiting {$retryAfter}s...");
                    sleep((int) $retryAfter);
                    $attempt++;
                    continue;
                }

                // Token expired, clear cache and retry
                if ($response->status() === 401) {
                    Log::warning('Wazuh: Token expired, refreshing...');
                    $this->clearTokenCache();
                    $attempt++;
                    usleep($this->retryDelayMs * 1000);
                    continue;
                }

                if (!$response->successful()) {
                    Log::error('Wazuh: API Error', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'endpoint' => $endpoint
                    ]);
                    throw new Exception("Wazuh API error: {$response->status()} - {$response->body()}");
                }

                $data = $response->json();

                // Wazuh API returns data in 'data' key
                if (isset($data['data'])) {
                    return $data['data'];
                }

                return $data;

            } catch (Exception $e) {
                $attempt++;

                if ($attempt >= $this->retryAttempts) {
                    Log::error('Wazuh: API request failed after retries', [
                        'endpoint' => $endpoint,
                        'params' => $params,
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }

                Log::warning("Wazuh: Retry attempt {$attempt}/{$this->retryAttempts}", [
                    'endpoint' => $endpoint,
                    'error' => $e->getMessage(),
                ]);

                // Exponential backoff
                usleep($this->retryDelayMs * 1000 * $attempt);
            }
        }

        throw new Exception('Wazuh: Max retry attempts reached');
    }

    /**
     * Get all agents
     */
    public function agents(array $params = []): array
    {
        return $this->get('agents', $params);
    }

    /**
     * Get single agent details
     */
    public function agent(string $agentId): array
    {
        return $this->get("agents/{$agentId}");
    }

    /**
     * Get alerts (from Manager API - limited)
     * For production, consider using Wazuh Indexer (OpenSearch) for richer queries
     */
    public function alerts(array $params = []): array
    {
        // Note: Wazuh Manager API has limited alert endpoints
        // This is a placeholder - you may need to use /manager/logs or Indexer
        return $this->get('alerts', $params);
    }

    /**
     * Get manager information
     */
    public function managerInfo(): array
    {
        $data = $this->get('manager/info');

        // Unwrap affected_items if present (failed health check fix)
        if (isset($data['affected_items'][0])) {
            return $data['affected_items'][0];
        }

        return $data;
    }

    /**
     * Get cluster nodes
     */
    public function clusterNodes(): array
    {
        $data = $this->get('cluster/nodes');
        return $data['items'] ?? [];
    }

    /**
     * Check Wazuh connectivity and health
     */
    public function isHealthy(): bool
    {
        try {
            $info = $this->managerInfo();
            return isset($info['version']);
        } catch (Exception $e) {
            Log::error('Wazuh: Health check failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Clear cached token (useful for testing)
     */
    public function clearTokenCache(): void
    {
        Cache::forget('wazuh_jwt_token');
        Log::info('Wazuh: Token cache cleared');
    }
}
