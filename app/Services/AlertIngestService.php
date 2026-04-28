<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\WazuhSource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AlertIngestService
{
    public function ingest(array $payload, WazuhSource $source): Alert
    {
        // 1. Normalize
        $normalized = $this->normalize($payload, $source);

        // 2. Deduplicate Check
        // We use firstOrCreate logic based on event_hash
        // If hash collision, we might want to update last seen or just ignore?
        // Plan says: "Repeated alerts deduplicate for a short window".
        // Use database unique constraint on event_hash.

        // However, if we want to update the existing alert (e.g. increase count), we need to find it first.
        // For now, let's try to create. If it fails (duplicate entry), we return the existing one.

        // Wait, event_hash includes time bucket (minute_bucket). So it's unique per bucket.
        // If duplicate, it's really the same alert.

        try {
            $alert = Alert::create($normalized);

            // Broadcast Alarm (If enabled and meets severity)
            if (\App\Models\SystemSetting::get('alarm_automation_enabled', true)) {
                $minAlarmSev = \App\Models\SystemSetting::get('alarm_min_severity', 'high');
                $weights = ['low' => 1, 'medium' => 2, 'high' => 3, 'critical' => 4];

                if (($weights[$alert->severity] ?? 0) >= ($weights[$minAlarmSev] ?? 3)) {
                    event(new \App\Events\AlarmTriggered(
                        $alert->id,
                        $alert->severity,
                        $alert->description
                    ));
                }
            }

            // return $alert; // Moved to end
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Already exists
            $existing = Alert::where('event_hash', $normalized['event_hash'])->first();
            return $existing;
        }

        // 3. Auto-Ticketing Rules
        // We do this AFTER creation to ensure we have an ID
        $this->evaluateRules($alert);

        return $alert;
    }

    protected function evaluateRules(Alert $alert): void
    {
        // 1. Check Global Auto-Ticket Settings
        if (\App\Models\SystemSetting::get('ticket_automation_enabled', true)) {
            $minSeverity = \App\Models\SystemSetting::get('ticket_min_severity', 'high');
            $defaultAssignee = \App\Models\SystemSetting::get('ticket_default_assignee');
            $ignoredRules = explode(',', \App\Models\SystemSetting::get('ticket_ignored_rules', ''));
            $dedupWindow = (int) \App\Models\SystemSetting::get('ticket_dedup_window', 24);

            // Clean ignored rules (trim whitespace)
            $ignoredRules = array_map('trim', $ignoredRules);

            // Exclusion Check
            if (in_array($alert->rule_id, $ignoredRules)) {
                return; // Skip ignored rules
            }

            // Map severity to weight for comparison
            $weights = ['low' => 1, 'medium' => 2, 'high' => 3, 'critical' => 4];
            $alertWeight = $weights[$alert->severity] ?? 0;
            $minWeight = $weights[$minSeverity] ?? 3; // Default High

            if ($alertWeight >= $minWeight) {
                // Deduplication Logic: Find open ticket for same Rule+Agent in window
                $existingTicket = \App\Models\Ticket::whereHas('alerts', function ($q) use ($alert) {
                    $q->where('rule_id', $alert->rule_id)
                        ->where('agent_name', $alert->agent_name);
                })
                    ->where('created_at', '>=', now()->subHours($dedupWindow))
                    ->where('status', '!=', 'closed')
                    ->latest()
                    ->first();

                if ($existingTicket) {
                    // Update existing ticket
                    if (!$existingTicket->alerts()->where('alerts.id', $alert->id)->exists()) {
                        $existingTicket->alerts()->attach($alert->id);
                        $existingTicket->touch(); // Bump updated_at
                    }
                } else {
                    // Create new ticket if not already attached
                    if (!$alert->tickets()->exists()) {
                        $this->createAutoTicket($alert, $defaultAssignee);
                    }
                }
            }
        }

        // 2. Fetch specific granular rules (AlertRule model)
        $rules = \App\Models\AlertRule::where('enabled', true)->get();

        foreach ($rules as $rule) {
            if ($this->matchesRule($alert, $rule->match_json)) {
                $this->executeAction($alert, $rule->action_json);
            }
        }
    }

    protected function createAutoTicket(Alert $alert, ?int $assigneeId): void
    {
        // Generate Ticket No
        $ticketNo = 'ARIBA-' . date('Y') . '-' . str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);

        // Create Ticket
        $ticket = \App\Models\Ticket::create([
            'ticket_no' => $ticketNo,
            'title' => 'Auto-Ticket: ' . Str::limit($alert->description, 100),
            'summary' => "Automatically created from Alert #{$alert->id}\nRule: {$alert->rule_id}\n\n{$alert->description}",
            'status' => 'new',
            'severity' => $alert->severity,
            'category' => 'other',
            // 'priority' => $alert->severity, // Removed: Column does not exist
            'created_by' => \App\Models\User::first()->id ?? 1, // System User
            'assigned_to' => $assigneeId,
        ]);

        // Link Alert
        $ticket->alerts()->attach($alert->id);
    }

    protected function matchesRule(Alert $alert, ?array $match): bool
    {
        if (!$match)
            return false;

        // Example match: {"severity": "critical", "rule_id": "1002"}
        foreach ($match as $key => $value) {
            if ($key === 'severity' && $alert->severity !== $value)
                return false;
            // if ($key === 'rule_id' && (string)$alert->rule_id !== (string)$value) return false; 
            // Add more conditions as needed
        }
        return true;
    }

    protected function executeAction(Alert $alert, ?array $action): void
    {
        if (!$action)
            return;

        if (!empty($action['create_ticket'])) {
            // Deduplication: Check if alert is already attached to ANY ticket
            if ($alert->tickets()->exists())
                return;

            // Generate Ticket No
            $ticketNo = 'ARIBA-' . date('Y') . '-' . str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);

            // Create Ticket
            $ticket = \App\Models\Ticket::create([
                'ticket_no' => $ticketNo,
                'title' => 'Auto-Ticket: ' . Str::limit($alert->description, 100),
                'summary' => "Automatically created from Alert #{$alert->id}\nRule: {$alert->rule_id}\n\n{$alert->description}",
                'status' => 'new',
                'severity' => $action['severity'] ?? $alert->severity,
                'category' => 'other',
                'created_by' => \App\Models\User::first()->id ?? 1,
            ]);

            // Link Alert
            $ticket->alerts()->attach($alert->id);
        }
    }

    protected function normalize(array $payload, WazuhSource $source): array
    {
        // Extract fields safely
        $agent = $payload['agent'] ?? [];
        $rule = $payload['rule'] ?? [];
        $data = $payload['data'] ?? []; // wazuh often puts srcip here

        $timestamp = $payload['timestamp'] ?? now();
        // Wazuh timestamp is ISO8601 usually.

        $srcIp = $data['srcip'] ?? null;
        $dstIp = $data['dstip'] ?? null;
        $description = $rule['description'] ?? 'Unknown Alert';

        // Compute Hash
        // hash = sha256(source_id + rule_id + agent_uid + src_ip + dst_ip + minute_bucket)
        // Minute bucket = round to nearest 5 mins? Plan says 5 min.
        // timestamp / 300
        $ts = strtotime($timestamp);
        $bucket = floor($ts / 300);

        $hashString = $source->id .
            ($rule['id'] ?? '') .
            ($agent['id'] ?? '') .
            $srcIp .
            $dstIp .
            $description .
            $bucket;

        $eventHash = hash('sha256', $hashString);

        return [
            'wazuh_source_id' => $source->id,
            'received_at' => $timestamp,
            'agent_id' => null, // We need to resolve agent_id from DB if possible using agent_uid
            // 'agent_uid' => $agent['id'] ?? '000', // Removed as not in alerts table schema
            // Wait, schema for alerts: agent_id(nullable), agent_name, ...
            // I should try to find the agent or create dynamic?
            // "agent_id(nullable), agent_name, agent_ip(nullable)"
            // I'll stick to schema. I'll just store name/ip.
            // But for hash we need ID.
            'agent_name' => $agent['name'] ?? 'unknown',
            'agent_ip' => $agent['ip'] ?? null,
            'rule_id' => $rule['id'] ?? '0000',
            'rule_level' => $rule['level'] ?? 0,
            'severity' => $this->mapSeverity($rule['level'] ?? 0),
            'description' => $description,
            'src_ip' => $srcIp,
            'dst_ip' => $dstIp,
            'event_hash' => $eventHash,
            'raw_json' => $payload,
            'status' => 'new',
        ];
    }

    protected function mapSeverity(int $level): string
    {
        if ($level >= 12)
            return 'critical';
        if ($level >= 8)
            return 'high';
        if ($level >= 5)
            return 'medium';
        return 'low';
    }
}
