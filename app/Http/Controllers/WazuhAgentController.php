<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Services\WazuhClient;
use App\Services\WazuhSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WazuhAgentController extends Controller
{
    protected WazuhClient $client;
    protected WazuhSyncService $syncService;

    public function __construct(WazuhClient $client, WazuhSyncService $syncService)
    {
        $this->client = $client;
        $this->syncService = $syncService;
    }

    /**
     * Display a listing of agents
     */
    public function index(Request $request)
    {
        $query = Agent::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('ip', 'like', "%{$search}%")
                    ->orWhere('wazuh_agent_id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by OS
        if ($request->filled('os')) {
            $query->where('os_name', 'like', "%{$request->os}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'last_keepalive');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $agents = $query->with('alerts')->paginate(20);

        // Get statistics
        $stats = [
            'total' => Agent::count(),
            'active' => Agent::where('status', 'active')->count(),
            'disconnected' => Agent::where('status', 'disconnected')->count(),
            'never_connected' => Agent::where('status', 'never_connected')->count(),
        ];

        return view('wazuh.agents.index', compact('agents', 'stats'));
    }

    /**
     * Display the specified agent
     */
    public function show(Agent $agent)
    {
        $agent->load([
            'alerts' => function ($query) {
                $query->latest()->limit(50);
            }
        ]);

        // Get alert severity distribution
        $alertStats = [
            'critical' => $agent->alerts()->where('severity', 'critical')->count(),
            'high' => $agent->alerts()->where('severity', 'high')->count(),
            'medium' => $agent->alerts()->where('severity', 'medium')->count(),
            'low' => $agent->alerts()->where('severity', 'low')->count(),
        ];

        return view('wazuh.agents.show', compact('agent', 'alertStats'));
    }

    /**
     * Force sync single agent
     */
    public function sync(Agent $agent)
    {
        $this->authorize('sync', $agent);

        try {
            // Dispatch async job
            \App\Jobs\SyncWazuhAgents::dispatch();

            return redirect()
                ->route('wazuh.agents.show', $agent)
                ->with('success', 'Agent sync started in background.');

        } catch (\Exception $e) {
            Log::error('Wazuh: Manual agent sync failed', [
                'agent_id' => $agent->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('wazuh.agents.show', $agent)
                ->with('error', 'Agent sync failed to start: ' . $e->getMessage());
        }
    }
}
