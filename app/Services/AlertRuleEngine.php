<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\AlertRule;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class AlertRuleEngine
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function evaluate(Alert $alert)
    {
        // 1. Load Enabled Rules
        $rules = AlertRule::where('enabled', true)->get();
        $matched = false;

        foreach ($rules as $rule) {
            if ($this->matches($alert, $rule)) {
                $this->executeAction($alert, $rule);
                $matched = true;
            }
        }

        // 2. Default Safety Net: Unmatched High/Critical alerts auto-create tickets
        if (!$matched && in_array($alert->severity, ['high', 'critical'])) {
            $this->ticketService->createOrLinkFromAlert($alert);
        }
    }

    protected function matches(Alert $alert, AlertRule $rule): bool
    {
        $conditions = $rule->match_json; // e.g. {"rule_level": 10}

        foreach ($conditions as $field => $value) {
            // Support simple equality or implicit check
            if ($field === 'rule_level') {
                if ($alert->rule_level < $value)
                    return false; // Treat as min level
            } else {
                if (($alert->$field ?? null) != $value)
                    return false;
            }
        }
        return true;
    }

    protected function executeAction(Alert $alert, AlertRule $rule)
    {
        $actions = $rule->action_json; // {"create_ticket": true}

        if (!empty($actions['create_ticket'])) {
            $this->ticketService->createOrLinkFromAlert($alert);
        }
    }
}
