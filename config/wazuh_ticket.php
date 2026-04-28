<?php

return [
    'auto_ticket' => env('WAZUH_AUTO_TICKET', true),
    'min_level' => (int) env('WAZUH_TICKET_MIN_LEVEL', 7),
    'dedup_window_minutes' => (int) env('WAZUH_TICKET_DEDUP_MINUTES', 30),
    'enforce_secret' => env('WAZUH_ENFORCE_WEBHOOK_SECRET', false),
    'default_assignee_email' => env('WAZUH_DEFAULT_ASSIGNEE_EMAIL', ''),

    'group_mappings' => [
        'ssh_bruteforce' => [
            'groups' => ['sshd', 'authentication_failed', 'bruteforce'],
            'category' => 'bruteforce',
            'auto_ticket' => true,
        ],
        'malware_incident' => [
            'groups' => ['malware', 'virustotal', 'virus', 'trojan', 'ransomware'],
            'category' => 'malware',
            'auto_ticket' => true,
        ],
        'vulnerability_management' => [
            'groups' => ['vulnerability', 'cve', 'vuln'],
            'category' => 'policy',
            'auto_ticket' => true,
        ],
        'integrity_monitoring' => [
            'groups' => ['syscheck', 'integrity', 'fim', 'file_integrity'],
            'category' => 'integrity',
            'auto_ticket' => true,
        ],
        'privilege_escalation' => [
            'groups' => ['rootcheck', 'privilege', 'sudo', 'root'],
            'category' => 'anomaly',
            'auto_ticket' => true,
        ],
        'access_control' => [
            'groups' => ['authentication', 'pam', 'login_failed', 'access_denied'],
            'category' => 'bruteforce',
            'auto_ticket' => true,
        ],
    ],
];
