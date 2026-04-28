<?php

namespace App\Console\Commands;

use App\Models\Alert;
use App\Models\Ticket;
use App\Models\User;
use App\Models\SystemSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WazuhAutoTicket extends Command
{
    protected $signature = 'wazuh:auto-ticket';
    protected $description = 'Automatically generate tickets from Wazuh alerts based on severity rules';

    public function handle(): int
    {
        // Check if enabled in database first, then config
        $enabled = SystemSetting::get('wazuh_enabled', config('services.wazuh.enabled'));

        if (!$enabled) {
            $this->error('Wazuh integration is disabled. Enable it in Settings → Integrations → Wazuh');
            return self::FAILURE;
        }

        $this->info('Processing new alerts for auto-ticket generation...');

        try {
            // Get system user for auto-created tickets
            $systemUser = User::where('email', 'system@aribasentry.local')->first();

            if (!$systemUser) {
                $this->warn('System user not found. Creating tickets without creator.');
            }

            // Get new alerts that haven't been processed
            $newAlerts = Alert::where('status', 'new')
                ->whereDoesntHave('tickets')
                ->orderBy('severity')
                ->orderBy('created_at')
                ->get();

            $ticketsCreated = 0;
            $alertsProcessed = 0;
            $alertsSkipped = 0;

            foreach ($newAlerts as $alert) {
                if ($this->shouldCreateTicket($alert)) {
                    // Check for duplicate based on fingerprint
                    if ($alert->fingerprint) {
                        $existingTicket = $this->findDuplicateTicket($alert->fingerprint);

                        if ($existingTicket) {
                            // Link alert to existing ticket instead of creating new one
                            $existingTicket->alerts()->attach($alert->id);
                            $alert->update(['status' => 'linked']);
                            $alertsSkipped++;
                            $this->line("  ↳ Linked to existing ticket: {$existingTicket->ticket_no}");
                            continue;
                        }
                    }

                    // Create new ticket
                    $ticket = $this->createTicketFromAlert($alert, $systemUser);
                    $ticketsCreated++;
                    $this->info("  ✓ Created ticket: {$ticket->ticket_no} (Severity: {$alert->severity})");
                } else {
                    // Mark as processed but don't create ticket
                    $alert->update(['status' => 'processed']);
                    $alertsProcessed++;
                }
            }

            $this->info("\n" . str_repeat('─', 50));
            $this->info("Summary:");
            $this->info("  Tickets created: {$ticketsCreated}");
            $this->info("  Alerts linked to existing: {$alertsSkipped}");
            $this->info("  Alerts processed (no ticket): {$alertsProcessed}");
            $this->info(str_repeat('─', 50));

            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error("✗ Fatal error: {$e->getMessage()}");
            Log::error('Wazuh: Auto-ticket generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return self::FAILURE;
        }
    }

    /**
     * Determine if ticket should be created based on severity rules
     */
    protected function shouldCreateTicket(Alert $alert): bool
    {
        // Critical (rule_level >= 12): Always create ticket
        if ($alert->severity === 'critical') {
            return true;
        }

        // High (rule_level 9-11): Create if not duplicate
        if ($alert->severity === 'high') {
            return true;
        }

        // Medium (rule_level 6-8): Create only for specific conditions
        if ($alert->severity === 'medium') {
            // For now, create tickets for medium severity
            // In production, add more sophisticated rules here
            return true;
        }

        // Low (rule_level <= 5): Don't create ticket by default
        return false;
    }

    /**
     * Find duplicate ticket based on fingerprint
     */
    protected function findDuplicateTicket(string $fingerprint): ?Ticket
    {
        return Ticket::whereHas('alerts', function ($query) use ($fingerprint) {
            $query->where('fingerprint', $fingerprint);
        })
            ->where('status', '!=', Ticket::STATUS_CLOSED)
            ->first();
    }

    /**
     * Create ticket from alert
     */
    protected function createTicketFromAlert(Alert $alert, ?User $creator): Ticket
    {
        DB::beginTransaction();

        try {
            // Generate ticket number
            $year = now()->year;
            $lastTicket = Ticket::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            $sequence = $lastTicket ? (int) substr($lastTicket->ticket_no, -6) + 1 : 1;
            $ticketNo = sprintf('ARIBA-%d-%06d', $year, $sequence);

            // Create ticket
            $ticket = Ticket::create([
                'ticket_no' => $ticketNo,
                'title' => $alert->description,
                'severity' => $alert->severity,
                'status' => Ticket::STATUS_NEW,
                'category' => $this->determineCategory($alert),
                'escalation_level' => 'l1',
                'created_by' => $creator?->id ?? 1,
                'sla_due_at' => Ticket::calculateSlaDueAt($alert->severity),
                'summary' => "Auto-generated from Wazuh alert (Rule: {$alert->rule_id})",
            ]);

            // Link alert to ticket
            $ticket->alerts()->attach($alert->id);

            // Update alert status
            $alert->update(['status' => 'linked']);

            // Log activity
            $ticket->activities()->create([
                'user_id' => $creator?->id ?? 1,
                'action' => 'created',
                'meta_json' => json_encode([
                    'source' => 'wazuh_auto_ticket',
                    'alert_id' => $alert->id,
                    'rule_id' => $alert->rule_id,
                ]),
            ]);

            DB::commit();

            return $ticket;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Determine ticket category from alert
     */
    protected function determineCategory(Alert $alert): string
    {
        $description = strtolower($alert->description);
        $ruleId = $alert->rule_id ?? '';

        // Malware & Rootkit Detection
        if (
            str_contains($description, 'malware') ||
            str_contains($description, 'virus') ||
            str_contains($description, 'trojan') ||
            str_contains($description, 'rootkit') ||
            str_contains($description, 'ransomware')
        ) {
            return 'malware';
        }

        // Authentication & Brute Force
        if (
            str_contains($description, 'brute') ||
            str_contains($description, 'authentication') ||
            str_contains($description, 'login') ||
            str_contains($description, 'password') ||
            str_contains($description, 'failed') ||
            str_contains($description, 'ssh') ||
            str_contains($description, 'rdp')
        ) {
            return 'bruteforce';
        }

        // Privilege Escalation
        if (
            str_contains($description, 'privilege') ||
            str_contains($description, 'escalation') ||
            str_contains($description, 'root') ||
            str_contains($description, 'sudo')
        ) {
            return 'privilege_escalation';
        }

        // Web Attacks
        if (
            str_contains($description, 'sql injection') ||
            str_contains($description, 'xss') ||
            str_contains($description, 'web attack') ||
            str_contains($description, 'apache') ||
            str_contains($description, 'nginx')
        ) {
            return 'web_attack';
        }

        // Network Security
        if (
            str_contains($description, 'network') ||
            str_contains($description, 'connection') ||
            str_contains($description, 'port') ||
            str_contains($description, 'scan') ||
            str_contains($description, 'firewall')
        ) {
            return 'network';
        }

        // File Integrity
        if (
            str_contains($description, 'integrity') ||
            str_contains($description, 'file') ||
            str_contains($description, 'modified') ||
            str_contains($description, 'deleted')
        ) {
            return 'integrity';
        }

        // Policy & Compliance
        if (
            str_contains($description, 'policy') ||
            str_contains($description, 'compliance') ||
            str_contains($description, 'pci') ||
            str_contains($description, 'hipaa')
        ) {
            return 'policy';
        }

        // Database Security
        if (
            str_contains($description, 'database') ||
            str_contains($description, 'mysql') ||
            str_contains($description, 'postgres')
        ) {
            return 'database';
        }

        // System Events
        if (
            str_contains($description, 'service') ||
            str_contains($description, 'process') ||
            str_contains($description, 'system')
        ) {
            return 'system';
        }

        return 'other';
    }
}
