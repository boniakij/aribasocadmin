<?php

namespace App\Http\Controllers\Settings\Integrations;

use App\Http\Controllers\Controller;
use App\Models\WazuhSource;
use App\Models\SystemSetting;
use App\Services\WazuhClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WazuhSourceController extends Controller
{
    public function index()
    {
        $sources = WazuhSource::all();

        // Fetch Wazuh API settings
        $wazuhConfig = [
            'enabled' => SystemSetting::get('wazuh_enabled', false),
            'base_url' => SystemSetting::get('wazuh_base_url', ''),
            'username' => SystemSetting::get('wazuh_username', ''),
            'auto_ticket_enabled' => SystemSetting::get('wazuh_auto_ticket_enabled', false),
        ];

        $connectedNodes = [];
        $connectionError = null;

        if ($wazuhConfig['enabled'] && $wazuhConfig['base_url']) {
            try {
                $client = app(WazuhClient::class);
                if ($client->isHealthy()) {
                    // Get all cluster nodes as 'API List'
                    $connectedNodes = $client->clusterNodes();
                }
            } catch (\Exception $e) {
                // Silence error on index page to avoid breaking UI if wazuh is down
                // The 'Test Connection' button is for debugging.
                $connectionError = $e->getMessage();
            }
        }

        return view('settings.integrations.wazuh', compact('sources', 'wazuhConfig', 'connectedNodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'allowed_ips' => 'nullable|string', // comma separated input
        ]);

        // Generate Secure Key
        $plainKey = \Illuminate\Support\Str::random(64);

        // Parse IPs
        $ips = $request->allowed_ips ? array_map('trim', explode(',', $request->allowed_ips)) : null;

        WazuhSource::create([
            'name' => $request->name,
            'api_key_hash' => hash('sha256', $plainKey),
            'allowed_ips' => $ips,
            'status' => 'active',
        ]);

        // Flash plain key to session ONCE
        return redirect()->route('settings.integrations.wazuh')
            ->with('status', 'Source created successfully.')
            ->with('new_api_key', $plainKey);
    }

    public function toggleStatus($id)
    {
        $source = WazuhSource::findOrFail($id);
        $source->status = $source->status === 'active' ? 'inactive' : 'active';
        $source->save();

        return redirect()->route('settings.integrations.wazuh')->with('status', 'Source status updated.');
    }

    public function destroy($id)
    {
        $source = WazuhSource::findOrFail($id);
        $source->delete();

        return redirect()->route('settings.integrations.wazuh')->with('status', 'Source deleted.');
    }

    /**
     * Save Wazuh API Configuration
     */
    public function saveApiConfig(Request $request)
    {
        $request->validate([
            'base_url' => 'required|url',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Save to system settings
        SystemSetting::set('wazuh_base_url', $request->base_url, 'wazuh');
        SystemSetting::set('wazuh_username', $request->username, 'wazuh');
        SystemSetting::set('wazuh_password', encrypt($request->password), 'wazuh');
        SystemSetting::set('wazuh_enabled', $request->has('enabled'), 'wazuh');
        SystemSetting::set('wazuh_verify_tls', false, 'wazuh'); // Default to false for lab environment

        // Update .env file (optional - for persistence)
        $this->updateEnvFile([
            'WAZUH_BASE_URL' => $request->base_url,
            'WAZUH_USERNAME' => $request->username,
            'WAZUH_PASSWORD' => '"' . $request->password . '"',
            'WAZUH_ENABLED' => $request->has('enabled') ? 'true' : 'false',
            'WAZUH_VERIFY_TLS' => 'false',
        ]);

        return redirect()->route('settings.integrations.wazuh')
            ->with('success', 'Wazuh API configuration saved successfully!');
    }

    /**
     * Test Wazuh API Connection
     */
    public function testConnection(Request $request)
    {
        try {
            $client = app(WazuhClient::class);

            // Test authentication
            $token = $client->token();

            if (empty($token)) {
                throw new \Exception('Unable to get authentication token');
            }

            // Test health check
            $healthy = $client->isHealthy();

            if (!$healthy) {
                throw new \Exception('Wazuh manager is not responding');
            }

            // Get manager info
            $info = $client->managerInfo();
            $version = $info['version'] ?? 'Unknown';
            $message = "✓ Connection successful! Wazuh version: {$version}";

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }

            return redirect()->route('settings.integrations.wazuh')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Wazuh connection test failed', [
                'error' => $e->getMessage(),
            ]);

            $message = 'Connection failed: ' . $e->getMessage();

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }

            return redirect()->route('settings.integrations.wazuh')
                ->with('error', $message);
        }
    }

    /**
     * Toggle Auto-Ticket Generation
     */
    public function toggleAutoTicket(Request $request)
    {
        $enabled = $request->has('enabled');
        SystemSetting::set('wazuh_auto_ticket_enabled', $enabled, 'wazuh');

        return redirect()->route('settings.integrations.wazuh')
            ->with('success', 'Auto-ticket generation ' . ($enabled ? 'enabled' : 'disabled'));
    }

    /**
     * Update .env file with new values
     */
    protected function updateEnvFile(array $data)
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath)) {
            return;
        }

        $envContent = file_get_contents($envPath);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envPath, $envContent);
    }
}
