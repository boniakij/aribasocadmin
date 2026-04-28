<?php

namespace App\Services;

use App\Models\Playbook;
use App\Models\PlaybookRun;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class PlaybookService
{
    public function run(Playbook $playbook, Ticket $ticket)
    {
        // Create Run Record
        $run = PlaybookRun::create([
            'playbook_id' => $playbook->id,
            'ticket_id' => $ticket->id,
            'status' => 'running',
            'started_at' => now(),
            'trigger_context' => 'manual', // or 'automation'
            'logs_json' => []
        ]);

        $logs = [];
        $success = true;

        try {
            foreach ($playbook->actions_json as $step) {
                $action = $step['action'] ?? 'unknown';
                $params = $step['params'] ?? [];

                $logEntry = [
                    'step' => $step['name'] ?? $action,
                    'timestamp' => now()->toIso8601String(),
                    'status' => 'pending'
                ];

                try {
                    $result = $this->executeAction($action, $params, $ticket);
                    $logEntry['status'] = 'success';
                    $logEntry['output'] = $result;
                } catch (\Exception $e) {
                    $logEntry['status'] = 'error';
                    $logEntry['error'] = $e->getMessage();
                    $success = false;
                    // Break on error? or continue?
                    // usually break
                    break;
                }

                $logs[] = $logEntry;
            }
        } catch (\Exception $e) {
            $success = false;
            Log::error("Playbook failed: " . $e->getMessage());
        }

        $run->update([
            'status' => $success ? 'completed' : 'failed',
            'finished_at' => now(),
            'logs_json' => $logs
        ]);

        return $run;
    }

    protected function executeAction(string $action, array $params, Ticket $ticket)
    {
        return match ($action) {
            'block_ip' => $this->actionBlockIp($params, $ticket),
            'isolate_host' => $this->actionIsolateHost($params, $ticket),
            'enrich_data' => $this->actionEnrichData($params, $ticket),
            'notify_email' => $this->actionNotifyEmail($params, $ticket),
            default => throw new \Exception("Unknown action: $action")
        };
    }

    // --- Simulated Actions ---

    protected function actionBlockIp(array $params, Ticket $ticket)
    {
        // Logic to call Firewall API
        $ip = $params['ip'] ?? $this->extractIpFromTicket($ticket);
        if (!$ip)
            throw new \Exception("No IP found to block");

        // Simulate API delay
        sleep(1);

        return "IP $ip has been blocked on Edge Firewall (Simulated)";
    }

    protected function actionIsolateHost(array $params, Ticket $ticket)
    {
        // Logic to call Wazuh Active Response
        $agentId = $params['agent_id'] ?? $this->extractAgentFromTicket($ticket);
        if (!$agentId)
            throw new \Exception("No Agent ID found");

        sleep(1);

        return "Agent $agentId isolation command sent to Wazuh Manager.";
    }

    protected function actionEnrichData(array $params, Ticket $ticket)
    {
        $ip = $params['ip'] ?? $this->extractIpFromTicket($ticket);

        // Mock VirusTotal Result
        return [
            'virus_total_score' => rand(0, 100) > 80 ? 'MALICIOUS' : 'CLEAN',
            'location' => 'Unknown Country',
            'isp' => 'Cloud Provider'
        ];
    }

    protected function actionNotifyEmail(array $params, Ticket $ticket)
    {
        $email = $params['to'] ?? 'soc@ariba.example.com';
        // Mail::to($email)...
        return "Notification sent to $email";
    }

    // --- Helpers ---

    protected function extractIpFromTicket(Ticket $ticket)
    {
        // Try to find IP in linked alerts or ticket summary
        foreach ($ticket->alerts as $alert) {
            if ($alert->src_ip)
                return $alert->src_ip;
        }
        return '192.168.1.100'; // Fallback for demo
    }

    protected function extractAgentFromTicket(Ticket $ticket)
    {
        foreach ($ticket->alerts as $alert) {
            if ($alert->agent_id)
                return $alert->agent_id;
        }
        return '000';
    }
}
