<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Agent;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\TicketService;

class WazuhWebhookController extends Controller
{
    /**
     * Handle incoming Wazuh Alert Webhook
     * 
     * Configure in ossec.conf:
     * <integration>
     *   <name>custom-webhook</name>
     *   <hook_url>http://YOUR_DASHBOARD_IP/api/wazuh/webhook</hook_url>
     *   <alert_format>json</alert_format>
     * </integration>
     */
    public function handle(Request $request, TicketService $ticketService)
    {
        try {
            $data = $request->all();

            if (!$this->passesSecretValidation($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized webhook secret'
                ], 401);
            }

            if (!isset($data['rule']) || !isset($data['rule']['id']) || !isset($data['rule']['level'])) {
                return response()->json(['success' => false, 'message' => 'Invalid format'], 400);
            }

            $agentId = $data['agent']['id'] ?? '000';
            $agentName = $data['agent']['name'] ?? 'manager';
            $agentIp = $data['agent']['ip'] ?? '127.0.0.1';

            $agent = Agent::firstOrCreate(
                ['wazuh_agent_id' => $agentId],
                [
                    'name' => $agentName,
                    'ip' => $agentIp,
                    'status' => 'active',
                    'last_keepalive' => now(),
                ]
            );

            $source = \App\Models\WazuhSource::firstOrCreate(
                ['name' => 'Webhook Integration'],
                [
                    'status' => 'active',
                    'api_key_hash' => 'webhook_reserved',
                    'allowed_ips' => []
                ]
            );

            $level = $data['rule']['level'] ?? 0;
            $severity = $this->mapSeverity($level);
            $ruleId = (string) ($data['rule']['id'] ?? '0');
            $description = (string) ($data['rule']['description'] ?? '');
            $groups = $data['rule']['groups'] ?? [];
            $fullLog = (string) ($data['full_log'] ?? '');
            $srcIp = $data['data']['srcip'] ?? null;
            $dstIp = $data['data']['dstip'] ?? null;

            $eventHash = hash('sha256', implode('|', [
                $ruleId,
                $agentId,
                $agentName,
                $agentIp,
                Str::limit($description, 180, ''),
                floor(strtotime((string) ($data['timestamp'] ?? now())) / 300),
                Str::limit($fullLog, 200, ''),
            ]));
            $fingerprint = hash('sha256', implode('|', [
                $ruleId,
                $agentName,
                $agentIp,
                Str::limit($fullLog, 500, ''),
            ]));

            $alert = Alert::firstOrCreate(
                ['event_hash' => $eventHash],
                [
                    'wazuh_source_id' => $source->id,
                    'agent_id' => $agent->id,
                    'agent_name' => $agentName,
                    'agent_ip' => $agentIp,
                    'rule_id' => $ruleId,
                    'rule_level' => $level,
                    'severity' => $severity,
                    'description' => $description,
                    'src_ip' => $srcIp,
                    'dst_ip' => $dstIp,
                    'fingerprint' => $fingerprint,
                    'raw_json' => $data,
                    'received_at' => Carbon::parse($data['timestamp'] ?? now()),
                ]
            );

            $ticketCreated = false;
            $ticketId = null;
            $matchedRule = null;

            if ($alert->wasRecentlyCreated) {
                $mapping = $this->resolveMapping($level, $groups, $description);
                $matchedRule = $mapping['matched_rule'];

                if ($this->shouldAutoTicket($level, $mapping['should_ticket'])) {
                    $windowMinutes = (int) config('wazuh_ticket.dedup_window_minutes', 30);
                    $duplicate = Ticket::whereHas('alerts', function ($q) use ($ruleId, $agentName, $agentIp, $fingerprint) {
                        $q->where('rule_id', $ruleId)
                            ->where(function ($sq) use ($agentName, $agentIp) {
                                $sq->where('agent_name', $agentName)->orWhere('agent_ip', $agentIp);
                            })
                            ->where('fingerprint', $fingerprint);
                    })
                        ->open()
                        ->where('created_at', '>=', now()->subMinutes($windowMinutes))
                        ->latest()
                        ->first();

                    if ($duplicate) {
                        $ticketService->linkAlert($duplicate, $alert);
                        $ticketId = $duplicate->id;
                    } else {
                        $ticket = $ticketService->createOrLinkFromAlert($alert);
                        if ($ticket) {
                            $ticket->update([
                                'category' => $mapping['category'],
                                'summary' => trim(($ticket->summary ?? '') . "\nAgent: {$agentName} ({$agentIp})\nRule Group: {$mapping['matched_rule']}"),
                                'assigned_to' => $this->resolveAssigneeId(),
                            ]);
                            $ticketCreated = true;
                            $ticketId = $ticket->id;
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'alert_saved' => true,
                'alert_id' => $alert->id,
                'ticket_created' => $ticketCreated,
                'ticket_id' => $ticketId,
                'matched_rule' => $matchedRule,
            ]);

        } catch (\Exception $e) {
            Log::error('Wazuh Webhook Error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    protected function passesSecretValidation(Request $request): bool
    {
        $expected = (string) env('WAZUH_WEBHOOK_SECRET', '');
        if ($expected === '') {
            return true;
        }

        $provided = (string) $request->header('X-Wazuh-Webhook-Secret', '');
        if (hash_equals($expected, $provided)) {
            return true;
        }

        if (!config('wazuh_ticket.enforce_secret', false)) {
            Log::warning('Wazuh webhook secret mismatch in non-enforcing mode');
            return true;
        }

        return false;
    }

    protected function shouldAutoTicket(int $level, bool $mappingAllows): bool
    {
        if (!config('wazuh_ticket.auto_ticket', true)) {
            return false;
        }

        $min = (int) config('wazuh_ticket.min_level', 7);
        return $mappingAllows && $level >= $min;
    }

    protected function resolveAssigneeId(): ?int
    {
        $email = (string) config('wazuh_ticket.default_assignee_email', '');
        if ($email !== '') {
            return User::where('email', $email)->value('id');
        }

        return User::role('L1_ANALYST')->value('id');
    }

    protected function resolveMapping(int $level, array $groups, string $description): array
    {
        $g = array_map('strtolower', $groups);
        $d = strtolower($description);

        $mappings = config('wazuh_ticket.group_mappings', []);
        foreach ($mappings as $ruleName => $cfg) {
            $needles = $cfg['groups'] ?? [];
            foreach ($needles as $needle) {
                $needle = strtolower((string) $needle);
                if (in_array($needle, $g, true) || str_contains($d, $needle)) {
                    return [
                        'matched_rule' => $ruleName,
                        'category' => $cfg['category'] ?? 'other',
                        'should_ticket' => (bool) ($cfg['auto_ticket'] ?? true),
                    ];
                }
            }
        }

        return [
            'matched_rule' => 'general_soc',
            'category' => 'other',
            'should_ticket' => $level >= (int) config('wazuh_ticket.min_level', 7),
        ];
    }

    protected function mapSeverity(int $level): string
    {
        if ($level >= 12)
            return 'critical';
        if ($level >= 9)
            return 'high';
        if ($level >= 5)
            return 'medium';
        return 'low';
    }
}
