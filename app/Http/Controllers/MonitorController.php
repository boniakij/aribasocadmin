<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alert;

class MonitorController extends Controller
{
    public function heartbeat(Request $request)
    {
        $lastId = $request->input('last_id', 0);

        // Fetch new alerts
        $newAlerts = Alert::where('id', '>', $lastId)->get();

        $isEnabled = \App\Models\SystemSetting::get('alarm_automation_enabled', true);
        $activeSeverity = \App\Models\SystemSetting::get('alarm_min_severity', 'high');

        if ($isEnabled) {
            $severityLevels = ['low', 'medium', 'high', 'critical'];
            $activeIndex = array_search($activeSeverity, $severityLevels);

            foreach ($newAlerts as $alert) {
                $alertIndex = array_search($alert->severity, $severityLevels);

                // Threshold logic: trigger if alert severity is at or above active setting
                if ($alertIndex !== false && $activeIndex !== false && $alertIndex >= $activeIndex) {
                    // Check if an alarm is already active to prevent duplicates
                    $active = \App\Models\ActiveAlarm::where('status', 'active')->exists();
                    if (!$active) {
                        \App\Models\ActiveAlarm::create([
                            'alert_id' => $alert->alert_id ?? (string) $alert->id,
                            'severity' => $alert->severity,
                            'triggered_at' => now(),
                            'status' => 'active'
                        ]);

                        broadcast(new \App\Events\AlarmTriggered(
                            $alert->alert_id ?? (string) $alert->id,
                            $alert->severity,
                            'Alarm triggered automatically by ' . strtoupper($alert->severity) . ' alert.'
                        ));

                        \App\Models\AlarmAuditLog::create([
                            'action' => 'trigger',
                            'details' => 'Alarm triggered automatically by ' . strtoupper($alert->severity) . ' alert. Rule ID: ' . $alert->rule_id
                        ]);
                    }
                }
            }
        }

        $newCritical = $newAlerts->where('severity', 'critical')->count() > 0;
        $latestId = Alert::max('id') ?? $lastId;

        return response()->json([
            'new_critical' => $newCritical,
            'latest_id' => $latestId
        ]);
    }
}
