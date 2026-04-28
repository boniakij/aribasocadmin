<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Ticket;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Global search across multiple entities
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'results' => [],
                'message' => 'Query too short'
            ]);
        }

        $results = [
            'alerts' => $this->searchAlerts($query),
            'tickets' => $this->searchTickets($query),
            'agents' => $this->searchAgents($query),
            'pages' => $this->searchPages($query),
        ];

        // Add users for admins
        if (auth()->user()->hasRole(['SOC_ADMIN', 'MANAGER'])) {
            $results['users'] = $this->searchUsers($query);
        }

        // Flatten and sort by relevance
        $flatResults = $this->flattenResults($results);

        return response()->json([
            'results' => $flatResults,
            'query' => $query,
            'total' => count($flatResults),
        ]);
    }

    protected function searchPages(string $query): array
    {
        $pages = [
            ['title' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'home'],
            ['title' => 'Alerts', 'url' => route('alerts.all'), 'icon' => 'bell'],
            ['title' => 'Tickets', 'url' => route('tickets.index'), 'icon' => 'ticket'],
            ['title' => 'Agents', 'url' => route('agents.index'), 'icon' => 'server'],
            ['title' => 'Attack Surface', 'url' => route('attack-surface'), 'icon' => 'shield'],
            ['title' => 'Reports', 'url' => route('reports.index'), 'icon' => 'file-text'],
            ['title' => 'Chatbot', 'url' => route('chatbot'), 'icon' => 'message-square'],
            ['title' => 'SOC Chat', 'url' => route('chat.index'), 'icon' => 'message-circle'],
            ['title' => 'My Profile', 'url' => route('profile.edit'), 'icon' => 'user'],
        ];

        // Admin Pages
        if (auth()->user()->hasRole('SOC_ADMIN')) {
            $adminPages = [
                ['title' => 'Settings > General', 'url' => route('settings.general'), 'icon' => 'settings'],
                ['title' => 'Settings > Users', 'url' => route('settings.users'), 'icon' => 'users'],
                ['title' => 'Settings > Roles', 'url' => route('settings.roles'), 'icon' => 'lock'],
                ['title' => 'Settings > Wazuh Integration', 'url' => route('settings.integrations.wazuh'), 'icon' => 'link'],
                ['title' => 'Settings > Notifications', 'url' => route('settings.notifications'), 'icon' => 'bell'],
                ['title' => 'Settings > Audit Logs', 'url' => route('settings.audit'), 'icon' => 'list'],
                ['title' => 'Settings > Scheduler', 'url' => route('settings.scheduler'), 'icon' => 'clock'],
            ];
            $pages = array_merge($pages, $adminPages);
        }

        return collect($pages)->filter(function ($page) use ($query) {
            return stripos($page['title'], $query) !== false;
        })->map(function ($page) {
            return [
                'type' => 'page',
                'id' => null,
                'title' => $page['title'],
                'subtitle' => 'Navigation',
                'severity' => null,
                'url' => $page['url'],
                'icon' => $page['icon'],
                'timestamp' => null,
            ];
        })->values()->toArray();
    }

    protected function searchAlerts(string $query): array
    {
        $alerts = Alert::where(function ($q) use ($query) {
            $q->where('description', 'LIKE', "%{$query}%")
                ->orWhere('rule_id', 'LIKE', "%{$query}%")
                ->orWhere('agent_name', 'LIKE', "%{$query}%")
                ->orWhere('agent_ip', 'LIKE', "%{$query}%");
        })
            ->latest()
            ->limit(5)
            ->get();

        return $alerts->map(function ($alert) {
            return [
                'type' => 'alert',
                'id' => $alert->id,
                'title' => $alert->description,
                'subtitle' => "Rule: {$alert->rule_id} | Agent: {$alert->agent_name}",
                'severity' => $alert->severity,
                'url' => route('alerts.all'),
                'icon' => 'bell',
                'timestamp' => $alert->received_at?->diffForHumans(),
            ];
        })->toArray();
    }

    protected function searchTickets(string $query): array
    {
        $tickets = Ticket::where(function ($q) use ($query) {
            $q->where('ticket_no', 'LIKE', "%{$query}%")
                ->orWhere('title', 'LIKE', "%{$query}%")
                ->orWhere('summary', 'LIKE', "%{$query}%");
        })
            ->with('assignedTo')
            ->latest()
            ->limit(5)
            ->get();

        return $tickets->map(function ($ticket) {
            return [
                'type' => 'ticket',
                'id' => $ticket->id,
                'title' => "#{$ticket->ticket_no}: {$ticket->title}",
                'subtitle' => "Status: {$ticket->status} | Assigned: " . ($ticket->assignedTo?->name ?? 'Unassigned'),
                'severity' => $ticket->severity,
                'url' => route('operations.tickets.show', $ticket->id),
                'icon' => 'ticket',
                'timestamp' => $ticket->created_at->diffForHumans(),
            ];
        })->toArray();
    }

    protected function searchAgents(string $query): array
    {
        $agents = Agent::where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
                ->orWhere('ip', 'LIKE', "%{$query}%")
                ->orWhere('hostname', 'LIKE', "%{$query}%");
        })
            ->latest()
            ->limit(5)
            ->get();

        return $agents->map(function ($agent) {
            return [
                'type' => 'agent',
                'id' => $agent->id,
                'title' => $agent->name,
                'subtitle' => "IP: {$agent->ip} | OS: {$agent->os_name}",
                'severity' => null,
                'url' => route('agents.index'),
                'icon' => 'server',
                'timestamp' => $agent->last_seen?->diffForHumans() ?? 'Never',
            ];
        })->toArray();
    }

    protected function searchUsers(string $query): array
    {
        $users = User::where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%");
        })
            ->latest()
            ->limit(5)
            ->get();

        return $users->map(function ($user) {
            return [
                'type' => 'user',
                'id' => $user->id,
                'title' => $user->name,
                'subtitle' => $user->email . " | Role: " . ($user->getRoleNames()->first() ?? 'N/A'),
                'severity' => null,
                'url' => route('settings.users'),
                'icon' => 'user',
                'timestamp' => null,
            ];
        })->toArray();
    }

    protected function flattenResults(array $results): array
    {
        $flat = [];
        foreach ($results as $type => $items) {
            $flat = array_merge($flat, $items);
        }

        // Sort by relevance (you can implement more sophisticated scoring)
        usort($flat, function ($a, $b) {
            // Prioritize by severity for alerts/tickets
            $severityOrder = ['critical' => 0, 'high' => 1, 'medium' => 2, 'low' => 3];

            if ($a['severity'] && $b['severity']) {
                return ($severityOrder[$a['severity']] ?? 99) <=> ($severityOrder[$b['severity']] ?? 99);
            }

            return 0;
        });

        return array_slice($flat, 0, 10); // Return top 10 results
    }
}
