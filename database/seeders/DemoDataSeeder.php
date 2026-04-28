<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\WazuhSource;
use App\Models\AlertRule;
use App\Models\SlaPolicy;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::factory()->create([
            'name' => 'SOC Admin',
            'email' => 'admin@ariba.soc',
            'password' => 'password',
        ]);
        $admin->assignRole('SOC_ADMIN');

        $l1 = User::factory()->create([
            'name' => 'L1 Analyst',
            'email' => 'analyst@ariba.soc',
            'password' => 'password',
        ]);
        $l1->assignRole('L1_ANALYST');

        $audit = User::factory()->create([
            'name' => 'Audit User',
            'email' => 'audit@ariba.soc',
            'password' => 'password',
        ]);
        $audit->assignRole('L2_ANALYST'); // Audit users typically need L2 access

        // Wazuh Source
        WazuhSource::create([
            'name' => 'Main Wazuh Manager',
            'api_key_hash' => hash('sha256', 'secret-api-key'),
            'status' => 'active',
            'allowed_ips' => ['127.0.0.1']
        ]);

        // SLA Policies
        SlaPolicy::create(['severity' => 'critical', 'minutes_to_due' => 60]); // 1 hour
        SlaPolicy::create(['severity' => 'high', 'minutes_to_due' => 240]); // 4 hours
        SlaPolicy::create(['severity' => 'medium', 'minutes_to_due' => 1440]); // 24 hours
        SlaPolicy::create(['severity' => 'low', 'minutes_to_due' => 2880]); // 48 hours

        // Alert Rules
        AlertRule::create([
            'name' => 'Auto-Ticket Criticals',
            'enabled' => true,
            'match_json' => ['rule_level' => 12],
            'action_json' => ['create_ticket' => true, 'severity' => 'critical']
        ]);
    }
}
