<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketService
{
    /**
     * Create or Link a ticket from an Alert.
     */
    public function createOrLinkFromAlert(Alert $alert): Ticket
    {
        return DB::transaction(function () use ($alert) {
            // 1. Check for existing OPEN ticket for this specific Agent + Rule combo
            // Logic: Group alerts by "Incident" (Same Rule on Same Host within window? Or just Open Ticket?)
            // Requirement: "Same Agent + Same Rule + Same Time Window" -> Link

            // We search for an open ticket linked to alerts with same rule_id and agent_id/ip
            // For simplicity/performance: finding most recent open ticket for this agent & rule.

            $existingTicket = Ticket::whereHas('alerts', function ($q) use ($alert) {
                $q->where('rule_id', $alert->rule_id)
                    ->where(function ($sq) use ($alert) {
                        $sq->where('agent_name', $alert->agent_name) // prefer name if available
                            ->orWhere('agent_ip', $alert->agent_ip);
                    });
            })->open()->latest()->first();

            if ($existingTicket) {
                // LINK to existing
                $this->linkAlert($existingTicket, $alert);
                return $existingTicket;
            }

            // CREATE new
            return $this->createTicket($alert);
        });
    }

    public function createTicket(Alert $alert): Ticket
    {
        // Auto-assign to first available admin/analyst or a dedicated "System" user?
        // Ideally we pick a default user or leave null (Unassigned).
        // Schema says assigned_to is nullable.
        // created_by needs a user. Let's pick ID 1 (Admin) or finding a system user.
        $systemUser = User::first(); // Fallback

        $severity = $alert->severity;

        $ticket = Ticket::create([
            'ticket_no' => 'ARIBA-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'title' => 'Incident: ' . $alert->description,
            'severity' => $severity,
            'status' => Ticket::STATUS_NEW,
            'category' => $this->mapCategory($alert->description),
            'created_by' => $systemUser ? $systemUser->id : 1,
            'sla_due_at' => Ticket::calculateSlaDueAt($severity),
            'summary' => "Auto-created from Wazuh Alert ID: {$alert->id}\nRule: {$alert->rule_id} (Level {$alert->rule_level})",
        ]);

        $this->linkAlert($ticket, $alert);

        // create initial activity
        $ticket->activities()->create([
            'user_id' => $systemUser ? $systemUser->id : 1,
            'action' => 'created',
            'meta_json' => ['source' => 'Wazuh Automation'],
        ]);

        return $ticket;
    }

    public function linkAlert(Ticket $ticket, Alert $alert)
    {
        // Don't link if already linked
        if (!$ticket->alerts()->where('alert_id', $alert->id)->exists()) {
            $ticket->alerts()->attach($alert->id);
            $alert->update(['status' => 'linked']);
        }
    }

    protected function mapCategory(string $desc): string
    {
        $desc = strtolower($desc);
        if (str_contains($desc, 'ssh') || str_contains($desc, 'login') || str_contains($desc, 'auth'))
            return 'bruteforce';
        if (str_contains($desc, 'malware') || str_contains($desc, 'virus') || str_contains($desc, 'trojan'))
            return 'malware';
        if (str_contains($desc, 'policy') || str_contains($desc, 'compliance'))
            return 'policy';
        if (str_contains($desc, 'network') || str_contains($desc, 'traffic'))
            return 'network';
        return 'other';
    }
}
